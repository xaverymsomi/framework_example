<?php

namespace Modules\Institution\Actions;


use Exception;
use Libs\Database;
use Libs\MXMailGun;
use Modules\Institution\Institution_Model;

class GetAllApplicationsReference
{

	private Database $db;
	public Institution_Model $model;
	private $reference;
	private array $data;

	public function __construct($model, $reference, $data)
	{
		$this->db = new Database();
		$this->model = $model;
		$this->reference = $reference;
		$this->data = $data;
	}

	public function init() : array
	{
		$this->db->beginTransaction();
		$results = $this->generatePdfCertificates($this->reference);

		$generateCode = $this->generateCode($this->reference);

		$notify = $this->notifyApplicants($generateCode);

		$updates = $this->UpdatesApplicationInsurance($generateCode, $this->data);
		if (!$updates['status']) {
			$this->db->rollBack();
			return [ 'status' => false, 'code' => 100, 'message' => "Failed to update Application"];
		}
		$updatesInstitute = $this->UpdatesInstitution($this->data);
		if (!$updatesInstitute['status']) {
			$this->db->rollBack();
			return [ 'status' => false, 'code' => 100, 'message' => "Failed to update Institution"];
		}
		$this->db->commit();
		return [ 'status' => true, 'code' => 200, 'message' => "Applications Updated successfully"];
	}

	private function generatePdfCertificates($references) : array
	{
		$responses = [];
		$pdf_data_array = []; // Array to hold data for all PDFs

		foreach ($references as $reference) {
			// Fetch the main application ID using the provided reference
			$main_application_result = $this->db->select(
				"SELECT id as main_application_id 
            FROM mx_insuarence_application 
            WHERE txt_reference = :reference",
				[':reference' => $reference]
			);

			// Check if the main application was found
			if (empty($main_application_result)) {
				$responses[] = ['status' => false, 'reference' => $reference, 'message' => 'No application found for the provided reference'];
				continue;
			}

			$main_application_id = $main_application_result[0]['main_application_id'];

			// Fetch passport number and reference for all applications under this main application
			$application_data = $this->db->select(
				"SELECT mx_insuarence_application.txt_reference as reference, mx_passport.txt_passport_number as passport
            FROM mx_insuarence_application
            JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
            WHERE mx_insuarence_application.id = :main_application_id",
				[':main_application_id' => $main_application_id]
			);

			// Check if application data was found
			if (empty($application_data)) {
				$responses[] = ['status' => false, 'reference' => $reference, 'message' => 'No passport data found for this application'];
				continue;
			}

			$application_reference = $application_data[0]['reference'];

			// Prepare data for PDF generation
			$pdf_data_array[] = [
				'reference_number' => $application_reference,
				'passport_number' => $application_data[0]['passport'] // Collect passport number as well
			];

			// Prepare the response
			$responses[] = [
				'status' => true,
				'reference' => $application_reference,
				'policy' => [
					'passport_number' => $application_data[0]['passport'],
					'policy_file' => URL . "/api/assets/policies/" . $application_reference . ".pdf"
				]
			];
		}

		if (!empty($pdf_data_array)) {
			(new ApplicantPolicyPdfGenerator())->init($pdf_data_array);
		}

		return $responses;
	}

	private function generateCode($DataReference) : array
	{
		$processedData = [];

		foreach ($DataReference as $reference) {
			// Generate a code for the reference
			$granted_code = $this->generateLoginCode(4);

			// Store the reference and generated code in the processed data array
			$processedData[] = [
				'reference' => $reference,
				'txt_granted_code' => $granted_code
			];
		}
		return $processedData;

	}


	private function notifyApplicants(array $responses)
	{
		// Iterate over each response
		foreach ($responses as $response) {
			// Ensure the reference key exists
			if (isset($response['reference'])) {
				$reference = $response['reference'];

				// Fetch all applicants for the given reference
				$applicants = $this->db->select("
                SELECT mx_applicant.txt_name AS applicant,
                       mx_applicant.txt_email AS email,
                       mx_insuarence_application.txt_reference AS reference,
                       mx_insuarence_application.txt_granted_code AS code,
                       mx_insuarence_application.id AS id,
                       mx_passport.txt_passport_number AS passport 
                FROM mx_insuarence_application
                JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
                JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
                WHERE mx_insuarence_application.txt_reference = :txt_reference",
					[':txt_reference' => $reference]
				);

				// Iterate over each applicant and send an email
				foreach ($applicants as $applicant) {
					$attachment = URL . "/api/assets/policies/" . $reference . ".pdf";

					$labels = ['_name', '_refNum', '_passport', '_link', '_code'];
					$values = [$applicant['applicant'], $applicant['reference'], $applicant['passport'], PORTAL_NEW_URL, $applicant['code']];

					$mail = new MXMailGun();
					$mail->sendEmail(SEND_EMAIL_TO_GRANTED_INSURANCE, $applicant['email'], $attachment, $labels, $values);

				}
				return 200;
			} else {
				// Handle the case where 'reference' does not exist
				error_log("Missing 'reference' in response: " . json_encode($response));
			}
		}
	}


	private function generateLoginCode($length = 5) : string
	{
		$characters = '1234567890';
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$character = $characters[rand(0, strlen($characters) - 1)];
			if ($i == 0 && $character == 0) {
				$charactersStart = '123456789';
				$character = $charactersStart[rand(0, strlen($charactersStart) - 1)];
			}
			$randomString .= $character;
		}

		return $randomString;
	}

	private function UpdatesApplicationInsurance(array $generatedCodes, array $data) : array
	{
		if (empty($generatedCodes)) {
			return [ 'status' => false, 'code' => 100, 'message' => "No codes generated"];
		}

		$sql = "UPDATE mx_insuarence_application 
            SET opt_mx_insuarance_application_status_id = 6, opt_mx_insuarance_status_id = 9, int_checks_for_institutions = ?, txt_remarks_comment = ?, txt_granted_code = ? 
            WHERE txt_reference = ?";

		$stmt = $this->db->prepare($sql);

		try {
			foreach ($generatedCodes as $row) {
				$stmt->execute([
					$data['checkme'],
					$data['txt_remarks'],
					$row['txt_granted_code'],
					$row['reference']
				]);
			}
			return [ 'status' => true, 'code' => 200];
		} catch (Exception $e) {
			// Rollback on error
			$this->db->rollBack();
			return [ 'status' => false, 'code' => 100];
		}
	}

	private function UpdatesInstitution($data) : array
	{
		$sql = "UPDATE mx_institution 
            SET int_disable_button = 0
            WHERE id = ?";
		$stmt = $this->db->prepare($sql);

		// Execute with the id wrapped in an array
		$stmt->execute([$data['id']]);

		return [ 'status' => true, 'code' => 200];
	}

}