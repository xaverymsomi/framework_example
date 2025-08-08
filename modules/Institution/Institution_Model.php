<?php

namespace Modules\Institution;

use Libs\Model;
use Libs\Perm_Auth;

class Institution_Model extends Model
{
	public string $table = "mx_institution";
	private string $title = "Institution";
	private string $title_plural = "Institutions";
	private string $parent_key = "institution_id";
	private string $view_table = "mx_institution_view";
	private string $form_title = "Institution";

	public function getHiddenFields(): array
	{
		return [
			'id', 'row_id', 'txt_row_value', 'txt_added_by', 'color', 'State',
			'txt_color', 'opt_mx_institution_type_id', 'int_disable_button', ''
		];
	}

	public function getControls(): array
	{
		$permitted_sections = [];
		$permissions = Perm_Auth::getPermissions();
		$data = [
			[
				"action" => "create",
				"permission" => "add_institution",
				"color" => "success",
				"title" => "New Institution",
				"name" => "New Institution",
				"url" => "'Institution'",
			],
		];
		foreach ($data as $key => $permission) {
			if ($permissions->verifyPermission($permission['permission'])) {
				$permitted_sections[] = $permission;
			}
		}
		return $permitted_sections;
	}

	public function getTableLabels(): array
	{
		$labels = [
			'opt_mx_state_id' => [
				'query' => "SELECT id, txt_name, txt_color FROM mx_state",
				'key' => "id", 'value' => "txt_name", 'color' => 'txt_color'
			]
		];

		return parent::generateTableLabels($labels);
	}

	public function getActions(): array
	{
		return [];
	}

	public function getTabs(): array
	{
		return [];
	}

	public function getProfileButtons(): array
	{
		return [
			[
				"action" => "uploads_application_details",
				'controller' => 'Institution',
				"permission" => 'uploads_application_details',
				"label" => "Uploads Details",
				"disabled" => "",
				"icon" => "pe-7s-cloud-upload",
				"cssclass" => "btn btn-info",
				"show" => "initial_tab_data.opt_mx_state_id = 1",
				"params" => "initial_tab_data.row_id",
				"function" => "showProfileActionForm"
			],
			[
				"action" => "approve_institution_details",
				'controller' => 'Institution',
				"permission" => 'approve_institution_details',
				"label" => "Approve Institutions Details",
				"disabled" => "",
				"icon" => "",
				"cssclass" => "btn btn-success",
				"show" => "initial_tab_data.int_disable_button === 1",
				"params" => "initial_tab_data.row_id",
				"function" => "showProfileActionForm"
			],
		];
	}

	public function getProfileHiddenColumns(): array
	{
		return [
			"id", "row_id",
		];
	}

	public function getAssociatedRecordActions($caller): array
	{
		switch ($caller) {
		default:
			return [];
		}
	}

	public function getFormHiddenFields(): array
	{
		return [];
	}

	public function getFormDropdowns(): array
	{
		$data = [];

		$sql = "SELECT * FROM mx_institution_type";
		$result = $this->db->select($sql);
		if ($result) {
			foreach ($result as $value) {
				$data['opt_mx_institution_type_ids'][] = ['id' => $value['id'], 'name' => $value['txt_name']];
			}
		}


		return $data;
	}

	public function getTable($view_table = false): string
	{
		if ($view_table) {
			return $this->view_table;
		}
		return $this->table;
	}

	public function getTitle($plural = false): string
	{
		if ($plural) {
			return $this->title_plural;
		}
		return $this->title;
	}

	public function getParentKey(): string
	{
		return $this->parent_key;
	}

	public function getFormTitle(): string
	{
		return $this->form_title;
	}
}