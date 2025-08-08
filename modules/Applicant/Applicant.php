<?php

namespace Modules\Applicant;

use Libs\Controller;

class Applicant extends Controller
{
	public $model;

	public function __construct() {
		$this->model = new Applicant_Model();
		parent::__construct();
	}

	public function index() : void
	{
		$permission = "view_visitors";
		$data = $this->model->getAllRecords($this->model->getTable(true));
		$title = "All " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}
}