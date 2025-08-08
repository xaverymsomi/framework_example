<?php

namespace Modules\Institution\Actions;

use DateTime;
use Exception;
use Libs\Database;
use Libs\MXMailGun;
use Modules\Institution\Actions\ApplicantPolicyPdfGenerator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception as ReaderException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExcelImporter
{
	private string $filePath;
	private Database $db;
	private int $id;

	public function __construct($filePath, $institution_id)
	{
		$this->filePath = $filePath;
		$this->id = $institution_id;
		$this->db = new Database();
	}
	// Validate the file path and extension
	private function validateFilePath($filePath) : array
	{
		$allowedExtensions = ['xlsx', 'xls', 'csv'];
		$extension = pathinfo($filePath, PATHINFO_EXTENSION);

		if (!file_exists($filePath) || !in_array($extension, $allowedExtensions)) {
			return [
				'status' => false,
				'message' => 'Invalid file type or file does not exist.'
			];
		}

		return [
			'status' => true,
			'filePath' => $filePath,
		];
	}

	// Method to load Excel file
	public function loadFile() : Spreadsheet
	{
		try {
			// Identify the file type (Xlsx, Xls, Csv, etc.)
			return IOFactory::load($this->filePath);
		} catch (ReaderException $e) {
			throw new Exception('Error loading file: ' . $e->getMessage());
		}
	}

	// Method to extract data from Excel

	/**
	 * @throws Exception
	 */
	public function importData() : array
	{
		$spreadsheet = $this->loadFile();
		$worksheet = $spreadsheet->getActiveSheet();
		$dataArray = $worksheet->toArray();

        if (empty($dataArray) || count($dataArray) === 1) {
            $this->db->rollBack();
            response(['status' => false, 'code' => 100, 'message' => 'Uploaded Excel file is empty or contains no data.']);
        }
		$counter = 0;
		$insurance_data = [];
		$invoice_data = [];
		$passportDetail = [];

		foreach ($dataArray as $row) {

			if ($counter == 0) {
				$counter++;
				continue;
			}

			$insurance_data[$counter]['Full Name'] = $row[0];
			$insurance_data[$counter]['Gender'] = $row[1];

			$insurance_data[$counter]['Date Of Birth'] = $row[2];

			$insurance_data[$counter]['Place Of Birth'] = $row[3];
			$insurance_data[$counter]['Nationality'] = $row[4];
			$insurance_data[$counter]['Country of Residence(current)'] = $row[5];
			$insurance_data[$counter]['Occupation'] = $row[6];
			$insurance_data[$counter]['Email'] = $row[7];
			$invoice_data[$counter]['Email'] = $row[7];
			$passportDetail[$counter]['Email'] = $row[7];
			$insurance_data[$counter]['Phone Number'] = $row[8];
			$invoice_data[$counter]['Passport Number'] = $row[9];
			$passportDetail[$counter]['Passport Number'] = $row[9];
			$invoice_data[$counter]['Arrival Date'] = $row[10];
			$invoice_data[$counter]['Departure Date'] = $row[11];

			$counter++;
		}

		foreach ($passportDetail as $key => $applicant) {
			$result = $this->verifyApplicant($applicant);

			if ($result['status']) {
				$this->db->rollBack();
				response(['status' => false, 'code' => 100, 'message' => 'Emails and Passport Number already exists.']);
			}
		}

		$applicantData = $this->extractApplicantData($insurance_data);

		$applicantId = $this->insertApplicant($applicantData);
		 if(!$applicantId){
			 $this->db->rollBack();
			 return (['status' => false, 'code' => 100, 'message' => $applicantId['message']]);
		 }

		$passportData = $this->extractPassportData($passportDetail);
		$insertPassportData = $this->insertApplicantPassport($passportData);
		if(!$insertPassportData){
			$this->db->rollBack();
			return (['status' => false, 'code' => 100, 'message' => $passportData['message']]);
		}

		$applicant_passportData = $this->extractApplicantPassportData($passportDetail);
		$ApplicantPassportData = $this->insertApplicantPassportData($applicant_passportData);
		if(!$ApplicantPassportData['status']){
			$this->db->rollBack();
			return (['status' => false, 'code' => 100, 'message' => $ApplicantPassportData['message']]);
		}
		$insuranceData = $this->extractInsuranceApplicationData($invoice_data);
		$insuranceAppId = $this->insertInsuranceApplication($insuranceData);
		if(!$insuranceAppId['status']){
			$this->db->rollBack();
			return (['status' => false, 'code' => 100, 'message' => $insuranceAppId['message']]);
		}

		$updateInsurance = $this->UpdateInsurances();

		return [
			'status' => true,
		];

	}

	private function verifyApplicant($applicant): array
	{
		// Check if the applicant exists by passport number and email
		$sql = $this->db->select(
			"SELECT
            mx_applicant_passport.opt_mx_applicant_id as applicant_id,
            mx_insuarence_application.txt_reference as reference,
            mx_applicant.txt_email as email,
            mx_passport.txt_passport_number as passport_number
        FROM mx_applicant_passport
            JOIN mx_passport ON mx_applicant_passport.opt_mx_passport_id = mx_passport.id
            JOIN mx_applicant ON mx_applicant_passport.opt_mx_applicant_id = mx_applicant.id
            JOIN mx_insuarence_application ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id 
                AND mx_insuarence_application.opt_mx_insuarance_status_id NOT IN (6)
        WHERE mx_applicant_passport.opt_mx_state_id = 1 
        AND mx_passport.txt_passport_number = :passport_number
        AND mx_applicant.txt_email = :email",
			[
				':passport_number' => $applicant['Passport Number'],
				':email' => $applicant['Email']
			]
		);

		// If no records are found, return false status
		if (count($sql) <= 0) {
			return ['status' => false, 'data' => []];
		}

		// Return matching records
		return ['status' => true, 'data' => $sql];
	}

	private function extractApplicantData($rowData) : array
	{

		$nationality = $this->db->select(
			"SELECT id, txt_nationality FROM mx_nationality"
		);

		$nationalityIds = [];
		foreach ($nationality as $name) {
			$nationalityIds[$name['txt_nationality']] = $name['id'];
		}

		foreach ($rowData as $key => $row) {
			$gender_code = ($row["Gender"] === "Male") ? 1 : 2;
			$nationality_id = $nationalityIds[$row["Nationality"]] ?? 0;
			$processedData[] = [
				'txt_name' => $row['Full Name'] ?? 'N/A',
				'txt_place_of_birth' => $row['Place Of Birth'] ?? 'N/A',
				'txt_occupation' => $row['Occupation'] ?? 'N/A',
				'txt_email' => $row['Email'] ?? 'N/A',
				'txt_mobile' => $row['Phone Number'] ?? 'N/A',
				'opt_mx_state_id' => 1,
				'dat_date_of_birth' => $row['Date Of Birth'] ?? 'N/A',
				'dat_added_date' => date('Y-m-d H:i:s'),
				'opt_mx_nationality_id' => $nationality_id ?? 'N/A',
				'opt_mx_gender_id' => $gender_code
			];
		}

		return $processedData;
	}

	private function extractInsuranceApplicationData($rowData): array
	{
		$nationality = $this->db->select(
			"SELECT id, txt_email FROM mx_applicant"
		);
		$nationalityIds = [];
		foreach ($nationality as $name) {
			$nationalityIds[$name['txt_email']] = $name['id'];
		}

		$passport = $this->db->select(
			"SELECT id, txt_passport_number FROM mx_passport"
		);
		$passports = [];
		foreach ($passport as $passport_id) {
			$passports[$passport_id['txt_passport_number']] = $passport_id['id'];
		}

		$processedData = []; // ensure it's initialized

		foreach ($rowData as $key => $row) {
			$arrivalDate = $this->parseDateFlexible($row['Arrival Date']);
			$departureDate = $this->parseDateFlexible($row['Departure Date']);

			// Skip row or handle error if either date is invalid
			if (!$arrivalDate || !$departureDate) {
				error_log("Invalid date format in row $key: Arrival '{$row['Arrival Date']}', Departure '{$row['Departure Date']}'");
				continue; // skip this row or handle accordingly
			}

			$nationality_id = $nationalityIds[$row["Email"]] ?? 0;
			$pass_id = $passports[$row["Passport Number"]] ?? 0;

			$processedData[] = [
				'opt_mx_applicant_id' => $nationality_id,
				'txt_reference' => $this->generateApplicationReference(),
				'opt_mx_insuarance_application_status_id' => 5,
				'opt_mx_insuarance_status_id' => 8,
				'opt_mx_passport_id' => $pass_id,
				'dat_added_date' => date('Y-m-d H:i:s'),
				'txt_composition' => 'single',
				'dat_start_date' => $arrivalDate->format('Y-m-d'),
				'dat_end_date' => $departureDate->format('Y-m-d'),
				'dat_depture_date' => $departureDate->format('Y-m-d'),
				'int_has_dependants' => 0,
				'int_beneficiary_count' => 1,
				'opt_mx_insurance_type_id' => 6,
				'opt_mx_destination_id' => 2,
				'opt_mx_institution_id' => $this->id,
			];

		}

		return $processedData;
	}

	private function extractPassportData(array $rowData) : array
	{
		$nationality = $this->db->select(
			"SELECT id, txt_email FROM mx_applicant"
		);
		$nationalityIds = [];
		foreach ($nationality as $name) {
			$nationalityIds[$name['txt_email']] = $name['id'];
		}

		foreach ($rowData as $key => $row) {
			$nationality_id = $nationalityIds[$row["Email"]] ?? 0;
			$processedData[] = [
				'txt_passport_number' => $row['Passport Number'],
				'dat_added_date' => date('Y-m-d H:i:s'),
				'int_added_by' => $nationality_id
			];
		}
		return $processedData;
	}

	private function extractApplicantPassportData(array $rowData) : array
	{
		$nationality = $this->db->select(
			"SELECT id, txt_email FROM mx_applicant"
		);
		$nationalityIds = [];
		foreach ($nationality as $name) {
			$nationalityIds[$name['txt_email']] = $name['id'];
		}

		$passport = $this->db->select(
			"SELECT id, txt_passport_number FROM mx_passport"
		);
		$passports = [];
		foreach ($passport as $passport_id) {
			$passports[$passport_id['txt_passport_number']] = $passport_id['id'];
		}

		foreach ($rowData as $key => $row) {
			$nationality_id = $nationalityIds[$row["Email"]] ?? 0;
			$pass_id = $passports[$row["Passport Number"]] ?? 0;
			$processedData[] = [
				'opt_mx_applicant_id' => $nationality_id,
				'opt_mx_passport_id' => $pass_id,
				'opt_mx_state_id' => 1,
				'dat_added_date' => date('Y-m-d H:i:s'),
				'int_added_by' => $nationality_id
			];
		}

		return $processedData;
	}
	private function insertApplicant($data) : array
	{
		$user_id = filter_var($_SESSION['id'], FILTER_SANITIZE_SPECIAL_CHARS);

		$sql = "INSERT INTO mx_applicant (txt_name, txt_added_by, txt_place_of_birth,
                                             opt_mx_nationality_id, opt_mx_gender_id, txt_occupation, txt_mobile,
                                             txt_email, opt_mx_state_id, dat_date_of_birth, dat_added_date)
VALUES (:txt_name, :txt_added_by, :txt_place_of_birth, :opt_mx_nationality_id, :opt_mx_gender_id, :txt_occupation, :txt_mobile, :txt_email, :opt_mx_state_id, :dat_date_of_birth, :dat_added_date)";
		$stmt = $this->db->prepare($sql);

		foreach ($data as $row) {
			$stmt->bindParam(':txt_name', $row['txt_name']);
			$stmt->bindParam(':txt_added_by', $user_id);
			$stmt->bindParam(':txt_place_of_birth', $row['txt_place_of_birth']);
			$stmt->bindParam(':opt_mx_nationality_id', $row['opt_mx_nationality_id']);
			$stmt->bindParam(':opt_mx_gender_id', $row['opt_mx_gender_id']);
			$stmt->bindParam(':txt_occupation', $row['txt_occupation']);
			$stmt->bindParam(':txt_mobile', $row['txt_mobile']);
			$stmt->bindParam(':txt_email', $row['txt_email']);
			$stmt->bindParam(':opt_mx_state_id', $row['opt_mx_state_id']);
			$stmt->bindParam(':dat_date_of_birth', $row['dat_date_of_birth']);
			$stmt->bindParam(':dat_added_date', $row['dat_added_date']);

			$stmt->execute();
		}
		return [
			'status' => true,
			'message' => 'Applicant inserted successfully'
		];
	}

	private function insertApplicantPassportData(array $applicant_passportData) : array
	{

		$sql = "INSERT INTO mx_applicant_passport (opt_mx_applicant_id, opt_mx_passport_id, opt_mx_state_id,
		 dat_added_date, int_added_by)
				VALUES (:opt_mx_applicant_id, :opt_mx_passport_id, :opt_mx_state_id, :dat_added_date, :int_added_by)";
		$stmt = $this->db->prepare($sql);

		foreach ($applicant_passportData as $row) {
			$stmt->bindParam(':opt_mx_applicant_id', $row['opt_mx_applicant_id']);
			$stmt->bindParam(':opt_mx_passport_id', $row['opt_mx_passport_id']);
			$stmt->bindParam(':opt_mx_state_id', $row['opt_mx_state_id']);
			$stmt->bindParam(':dat_added_date', $row['dat_added_date']);
			$stmt->bindParam(':int_added_by', $row['int_added_by']);
			// Execute the insert query
			$stmt->execute();
		}

		return [
			'status' => true,
			'message' => 'Applicant Passport inserted successfully'
		];
	}
	private function insertApplicantPassport(array $passportData) : array
	{

		$sql = "INSERT INTO mx_passport (txt_passport_number, 
                         dat_added_date, int_added_by)
				VALUES (:txt_passport_number, :dat_added_date, :int_added_by)";
		$stmt = $this->db->prepare($sql);

		foreach ($passportData as $row) {
			$stmt->bindParam(':txt_passport_number', $row['txt_passport_number']);
			$stmt->bindParam(':dat_added_date', $row['dat_added_date']);
			$stmt->bindParam(':int_added_by', $row['int_added_by']);
			// Execute the insert query
			$stmt->execute();
		}
		return [
			'status' => true,
			'message' => 'Passport inserted successfully'
		];
	}
	private function insertInsuranceApplication($data) : array
	{

		$sql = "INSERT INTO mx_insuarence_application 
    (opt_mx_applicant_id, txt_reference, dat_added_date,
		opt_mx_insuarance_application_status_id, opt_mx_passport_id,
		opt_mx_destination_id, dat_start_date, dat_end_date,
		txt_composition, int_beneficiary_count, int_has_dependants,
		opt_mx_insurance_type_id,
	    opt_mx_insuarance_status_id,
		dat_depture_date, opt_mx_institution_id)
VALUES (:opt_mx_applicant_id, :txt_reference, :dat_added_date, :opt_mx_insuarance_application_status_id,
        :opt_mx_passport_id, :opt_mx_destination_id, :dat_start_date, :dat_end_date,
        :txt_composition, :int_beneficiary_count, :int_has_dependants, :opt_mx_insurance_type_id,
         :opt_mx_insuarance_status_id, :dat_depture_date, :opt_mx_institution_id)";
		$stmt = $this->db->prepare($sql);
		foreach ($data as $row) {
			$stmt->bindParam(':opt_mx_applicant_id', $row['opt_mx_applicant_id']);
			$stmt->bindParam(':txt_reference', $row['txt_reference']);
			$stmt->bindParam(':opt_mx_insuarance_application_status_id', $row['opt_mx_insuarance_application_status_id']);
			$stmt->bindParam(':opt_mx_insuarance_status_id', $row['opt_mx_insuarance_status_id']);
			$stmt->bindParam(':opt_mx_passport_id', $row['opt_mx_passport_id']);
			$stmt->bindParam(':dat_added_date', $row['dat_added_date']);
			$stmt->bindParam(':txt_composition', $row['txt_composition']);
			$stmt->bindParam(':dat_start_date', $row['dat_start_date']);
			$stmt->bindParam(':dat_end_date', $row['dat_end_date']);
			$stmt->bindParam(':dat_depture_date', $row['dat_depture_date']);
			$stmt->bindParam(':int_has_dependants', $row['int_has_dependants']);
			$stmt->bindParam(':int_beneficiary_count', $row['int_beneficiary_count']);
			$stmt->bindParam(':opt_mx_insurance_type_id', $row['opt_mx_insurance_type_id']);
			$stmt->bindParam(':opt_mx_destination_id', $row['opt_mx_destination_id']);
			$stmt->bindParam(':opt_mx_institution_id', $row['opt_mx_institution_id']);
			// Execute the insert query
			$stmt->execute();
		}

		$references = [];
		foreach ($data as $items) {
			if (isset($items['txt_reference'])) {
				$references[] = $items['txt_reference'];
			}
		}

		return [
			'status' => true,
			'message' => 'Application inserted successfully',
			'reference' => $references
		];
	}

	public function init()
	{
		$this->db->beginTransaction();

		$validate = $this->validateFilePath($this->filePath);
		if (!$validate) {
			exit;
		}

		$data = $this->importData();
		if (!$data) {
			$this->db->rollBack();
			return (['status' => false, 'code' => 100, 'message' => 'No data to insert']);
		}
		$this->db->commit();
		return [ 'status' => true];

	}

	private function generateApplicationReference() : string
	{
		return "NPL-S" . hrtime()[1];
	}

	private function UpdateInsurances() : array
	{
		$sql = "UPDATE mx_institution 
            SET int_disable_button = 1
            WHERE id = ?";
		$stmt = $this->db->prepare($sql);

		// Execute with the id wrapped in an array
		$stmt->execute([$this->id]);

		return [ 'status' => true, 'code' => 200 ];
	}

	private function parseDateFlexible($dateStr): ?DateTime
	{
		$formats = ['n/j/Y', 'j/n/Y', 'Y-m-d', 'd-M-y', 'j-M-y', 'm/d/Y'];

		foreach ($formats as $format) {
			$date = DateTime::createFromFormat($format, $dateStr);
			if ($date && $date->format($format) === $dateStr) {
				return $date;
			}
		}

		// Fallback for Excel numeric date (if needed)
		if (is_numeric($dateStr)) {
			return DateTime::createFromFormat('U', (string)((($dateStr - 25569) * 86400)));
		}

		return null; // couldn't parse
	}

}
