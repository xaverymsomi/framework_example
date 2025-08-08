<?php

namespace Modules\Inspection;

use Libs\Controller;

class Inspection extends Controller
{
	public $model;

	public function __construct()
	{
		$this->model = new Inspection_Model();
		parent::__construct();
	}

	public function index() : void
	{
		$permission = 'view_inspections';
		$data = $this->model->getAllRecords($this->model->getTable(true));
		$title = "All " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}

	public function in_use() : void
	{
		$permission = 'view_inspections';
		$data = $this->model->getFilteredRecords($this->model->getTable(true), ['opt_mx_insuarance_status_id'], [4]);
		$title = "All In Use " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}

	public function seized() : void
	{
		$permission = 'view_inspections';
		$data = $this->model->getFilteredRecords($this->model->getTable(true), ['opt_mx_insuarance_status_id'], [5]);
		$title = "All Seized " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}
}