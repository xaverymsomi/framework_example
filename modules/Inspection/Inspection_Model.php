<?php

namespace Modules\Inspection;

use Libs\Model;

class Inspection_Model extends Model
{
	public string $table = "mx_insuarance_application_log";
	private string $title = "Inspection";
	private string $title_plural = "Inspections";
	private string $parent_key = "inspection_id";
	private string $view_table = "mx_insurance_application_log_view";

	public function getHiddenFields(): array
	{
		return [
			'id', 'row_id', 'Insurance Status', 'insurance_status_color'
		];
	}

	public function getControls(): array
	{
		return [];
	}

	public function getTableLabels(): array
	{
		$labels = [
			'opt_mx_insuarance_status_id' => [
				'query' => "SELECT id, txt_name, txt_color FROM mx_insuarance_status",
				'key' => "id", 'value' => "txt_name", 'color' => 'txt_color'
			],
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
		return [];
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
		return [];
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
}

