<?php

namespace Modules\Institution;

use Exception;
use Libs\Controller;
use Libs\Database;
use Libs\Log;
use Libs\Perm_Auth;
use Modules\Institution\Actions\AddInstitution;
use Modules\Institution\Actions\ExcelImporter;
use Modules\Institution\Actions\GetAllApplicationsReference;

class Institution extends Controller
{
	public $model;
	public Database $db;

	public function __construct()
	{
		$this->model = new Institution_Model();
		$this->db = new Database();
		parent::__construct();
	}
	public function index() : void
	{
		$permission = "view_institutions";
		$data = $this->model->getAllRecords($this->model->getTable(true));
		$title = "All " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}

	public function profile($id) : void
	{
		$record_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = 'view_institutions';
		$extra_data = [];
		parent::getProfile($record_id, $permission, $extra_data);
	}

	public function create() : void
	{
		$perm = Perm_Auth::getPermissions();
		if ($perm->verifyPermission('add_institution')) { //checking permission
			$this->view->class = getClassName(get_class($this->model));
			echo $this->view->class;
			$this->view->title = 'New ' . $this->model->getFormTitle();
			$this->view->data = ['has_extra' => 0];
			$this->view->dropdowns = $this->model->getFormDropdowns();
			$this->view->form_title = "Fill the form to add new Service";
			$this->view->disabled = [];
			$this->render('create');
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}

	public function save() : void
	{
		$posted_data = json_decode(file_get_contents("php://input"), true);
		try {
			$result = (new AddInstitution($posted_data, $this->model))->init();
			response($result);
		} catch (Exception $exception) {
			Log::sysLog($exception->getMessage());
			response(['status' => false, 'code' => 100, 'message' => 'Something went wrong with the operation']);
		}
	}

	public function uploads_application_details($id) : void
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);

		$permission = Perm_Auth::getPermissions();
		if ($permission->verifyPermission('uploads_application_details')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);

			$sql = $this->model->db->select(
				"SELECT *
                    FROM mx_institution
                    WHERE id = :id",
				[':id' => $returned_id]
			);

			$details = $sql[0];

			if ($returned_id > -1) {
				$data = [
					'id' => $returned_id,
					'has_extra' => 0,
					'txt_name' => $details['txt_name'],
					'opt_mx_institution_type_id' => $details['opt_mx_institution_type_id'],
					'txt_contact_person_name' => $details['txt_contact_person_name'],
					'txt_contact_email' => $details['txt_contact_email'],
					'txt_contact_phone' => $details['txt_contact_phone'],
					'txt_added_by' => $details['txt_added_by'],
					'dat_added_date' => $details['dat_added_date']
				];
				$this->view->title = 'Uploads Institution ';
				$this->view->controller = 'Institution';
				$this->view->action = 'post_institution_details';
				$this->view->form_title = "Fill the form to Uploads Institution Details";
				$this->view->icon = 'cloud-upload';
				$this->view->data = $data;
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->disabled = [];
				$this->render('uploads_application_details');
			} else {
				$this->renderFull('views/templates/not_found');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}
	public function post_institution_details() : void
	{
		$posted_data = $_POST;
		$checkingFiles = isset($_FILES['institution_details']) && $_FILES['institution_details']['error'] == 0;

		if (!$checkingFiles) {
			response(['status' => false, 'code' => 100, 'message' => 'An error Occurred while checking your File.']);
		}

		$fileTmpPath = $_FILES['institution_details']['tmp_name'];

		$fileName = $_FILES['institution_details']['name'];

		// Set the destination path for the uploaded file
		$uploadFileDir = MX17_APP_ROOT . '/uploads/excel/';

		$dest_path = $uploadFileDir . $fileName;

		$move = move_uploaded_file($fileTmpPath, $dest_path);
		// Move the uploaded file to the desired directory
		if (!$move) {
			response(['status' => false, 'code' => 100, 'message' => 'An error Occurred while Moving your File.']);
		}
		$import = (new ExcelImporter($dest_path, $posted_data['id']))->init();
		if(!$import){
			response(['status' => false, 'code' => 100, 'message' => 'An error Occurred while inserting your File.']);
		}
		response(['status' => true, 'code' => 200, 'message' => 'Excel file Data inserted successfully']);
	}
	private function getPostedData() : array
	{
		$data = $_POST;
		$files = $_FILES;
		return array_merge($data, $files);
	}
	public  function approve_institution_details($id) : void
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);

		$permission = Perm_Auth::getPermissions();
		if ($permission->verifyPermission('approve_institution_details')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);

			$sql = $this->model->db->select(
				"SELECT *
                    FROM mx_insuarence_application
                    WHERE opt_mx_institution_id = :id AND int_checks_for_institutions = 0",
				[':id' => $returned_id]
			);

			// Initialize an array to hold the references
			$references = array();

			// Loop through each array and get the 'txt_reference'
			foreach ($sql as $item) {
				$references[] = $item['txt_reference'];
			}

			if ($returned_id > -1) {
				$data = [
					'id' => $returned_id,
					'has_extra' => 0,
				];
				$this->view->title = 'Approve Institutions Details';
				$this->view->controller = 'Institution';
				$this->view->action = 'approve_details';
				$this->view->form_title = "Fill the form to Approve Institution Details";
				$this->view->icon = 'cloud-upload';
				$this->view->data = array_merge($data, $references);
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->disabled = [];
				$this->render('approves');
			} else {
				$this->renderFull('views/templates/not_found');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}
	public function approve_details() : void
	{
		$posted_data = json_decode(file_get_contents("php://input"), true);
		$numeric_keys = array_filter($posted_data, function($key) {
			return is_int($key);
		}, ARRAY_FILTER_USE_KEY);

		// Separate associative keys
		$associative_keys = array_filter($posted_data, function($key) {
			return !is_int($key);
		}, ARRAY_FILTER_USE_KEY);

		$getAllReference = (new GetAllApplicationsReference($this->model, $numeric_keys, $associative_keys))->init();
		if($getAllReference['code'] != 200){
			response(['status' => false, 'code' => 100, 'message' => 'An error Occurred while Approved your request.']);
		}
		response(['status' => true, 'code' => 200, 'message' => 'Applications Approved successfully']);

	}
}