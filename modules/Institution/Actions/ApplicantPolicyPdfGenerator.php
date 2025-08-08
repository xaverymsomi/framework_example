<?php

namespace Modules\Institution\Actions;

use Dompdf\Dompdf;
use Libs\Database;

class ApplicantPolicyPdfGenerator
{
	private Database $db;
	public function __construct()
	{
		$this->db = new Database();
	}
	private function generatePdf($application_references) : array
	{
		$results = [];
		$errors = []; // Array to collect error messages

		foreach ($application_references as $application_reference) {
			// Ensure $application_reference is an array and has the required key
			if (is_array($application_reference) && isset($application_reference['reference_number'])) {
				$main_application = $this->db->select(
					"SELECT mx_insuarence_application.*, mx_destination.txt_name [Destination] 
                FROM mx_insuarence_application 
                JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
                WHERE mx_insuarence_application.txt_reference = :application_reference",
					[':application_reference' => $application_reference['reference_number']]
				);

				// Check if a result was found
				if (!empty($main_application)) {
					$results[] = $main_application[0];
				} else {
					// Collect the error message
					$errors[] = "No application found for reference: " . $application_reference['reference_number'];
				}
			} else {
				// Handle invalid reference format
				$errors[] = "Invalid reference format: " . json_encode($application_reference);
			}
		}

		// Handle errors if any were collected
		if (!empty($errors)) {
			foreach ($errors as $error) {
				mxPublicError(2, $error, __FILE__, __LINE__);
			}
		}

		return $results; // Return the array of results
	}
	private function imageToBase64(string $imageName): string
	{
		$imagePath = URL . '/api/assets/images/' . $imageName;
		if (!file_exists($imagePath)) {
			return '';
		}

		$imageData = file_get_contents($imagePath);
		$base64 = base64_encode($imageData);
		$mime = mime_content_type($imagePath);

		return 'data:' . $mime . ';base64,' . $base64;
	}
	public function qrToBase64($image) : string
	{
		$path = $image;
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$data = file_get_contents($path);
		return 'data:image/' . $type . ';base64,' . base64_encode($data);
	}

	public function init($insurance_references): bool
	{
		$applications = $this->generatePdf($insurance_references);

		foreach ($applications as $application) {
			if (!$application) {
				continue;
			}

			$dompdf = new Dompdf();

			// Fetch applicant
			$applicant = $this->db->select(
				"SELECT * FROM mx_applicant WHERE id = :applicant_id",
				[':applicant_id' => $application['opt_mx_applicant_id']]
			);
			if (empty($applicant)) {
				echo "Missing applicant for ID: " . $application['opt_mx_applicant_id'];
				exit;
			}

			// Gender
			$gender = $this->db->select(
				"SELECT * FROM mx_gender WHERE id = :gender_id",
				[':gender_id' => $applicant[0]['opt_mx_gender_id']]
			);
			if (empty($gender)) {
				echo "Missing gender for applicant ID: " . $applicant[0]['id'];
				exit;
			}

			// Nationality
			$nationality = $this->db->select(
				"SELECT * FROM mx_nationality WHERE id = :nationality_id",
				[':nationality_id' => $applicant[0]['opt_mx_nationality_id']]
			);
			if (empty($nationality)) {
				echo "Missing nationality for applicant ID: " . $applicant[0]['id'];
				exit;
			}

			// Passport details
			$sql = $this->db->select(
				"SELECT mx_passport.txt_passport_number 
			FROM mx_applicant_passport 
			JOIN mx_applicant ON mx_applicant_passport.opt_mx_applicant_id = mx_applicant.id
			JOIN mx_passport ON mx_applicant_passport.opt_mx_passport_id = mx_passport.id
			WHERE mx_applicant_passport.opt_mx_state_id = 1 AND mx_applicant.id = :applicant_id",
				[':applicant_id' => $applicant[0]['id']]
			);

			$passport_number = count($sql) > 0 ? $sql[0]['txt_passport_number'] : '';

			$html = file_get_contents(URL . "/api/controllers/PDFGenerator/generateApplicantPolicy_granted.html");

			$permitQr = new ApplicantPolicyQRCodeGenerator($passport_number, $application['txt_reference']);
			$permitQr->generateQR();
			$qr_code = $permitQr->displayQRCode();

			$configs = [
				'referenceNum' => ['name' => '_referenceNum_', 'value' => $application['txt_reference']],
				'applicantName' => ['name' => '_applicantName_', 'value' => $applicant[0]['txt_name']],
				'passportNum' => ['name' => '_passportNum_', 'value' => $passport_number],
				'gender' => ['name' => '_gender_', 'value' => $gender[0]['txt_name']],
				'dob' => ['name' => '_dob_', 'value' => $applicant[0]['dat_date_of_birth']],
				'nationality' => ['name' => '_nationality_', 'value' => $nationality[0]['txt_nationality']],
				'arrivalDate' => ['name' => '_arrivalDate_', 'value' => $application['dat_start_date']],
				'departureDate' => ['name' => '_departureDate_', 'value' => $application['dat_end_date']],
				'Destination' => ['name' => '_Destination_', 'value' => $application['Destination'] ?? ''],
				'smzLogo' => ['name' => '_smzLogo_', 'value' => $this->imageToBase64('smz_logo.png')],
				'zicLogo' => ['name' => '_zicLogo_', 'value' => $this->imageToBase64('zic_logo.png')],
				'certificateQr' => ['name' => '_certificateQr_', 'value' => $this->qrToBase64($qr_code)],
				'givenDate' => ['name' => '_givenDate_', 'value' => date('d-M-Y', strtotime($application['dat_added_date']))],
				'birthDate' => ['name' => '_birthDate_', 'value' => date('d-M-Y', strtotime($applicant[0]['dat_date_of_birth']))],
			];

			foreach ($configs as $config) {
				$html = str_replace($config['name'], $config['value'], $html);
			}

			$dompdf->loadHtml($html);
			$dompdf->setPaper('A5', 'landscape');
			$dompdf->render();
			$output = $dompdf->output();

			$relativePath = 'api/assets/policies/';
			$fullFilePath = __DIR__ . '/../../../' . $relativePath;

			if (!file_exists($fullFilePath)) {
				mkdir($fullFilePath, 0755, true);
			}

			$filename = $application['txt_reference'] . '.pdf';
			file_put_contents($fullFilePath . '/' . $filename, $output);
		}

		return true;
	}
}