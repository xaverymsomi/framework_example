<?php

namespace Modules\Applicant;

use Libs\Model;

class Applicant_Model extends Model
{
	private string $table = "mx_applicant";
	private string $view_dir = "applicant/";
	private string $title = "Visitor";
	private string $title_plural = "Visitors";
	private string $parent_key = "applicant_id";
	private string $view_table = "mx_applicant_view_idx";

	public function getHiddenFields() : array
	{
		return ['txt_area_color','txt_mobile','txt_email',
			'Arrival Date','Departure Date',
			'txt_color','txt_state','Area', 'opt_mx_nationality_id',
			'opt_mx_state_id','opt_mx_gender_id',
			'opt_mx_occupation_id','opt_mx_travel_mode_id'
		];
	}

	function getProfileButtons() : array
	{
		return [];
	}

	public function getFormHiddenFields() : array
	{
		return [];
	}

	function getControls() : array
	{
		return [];
	}

	function getActions() : array
	{
		return [];
	}


	public function getAssociatedRecordActions($caller) : array
	{
		return[];
	}

	function getAssociatedRecordDetails($caller = null) : array
	{
		return [];
	}

	function getTabs() : array
	{
		return [];
	}

	function getProfileHiddenColumns() : array
	{
		return [];
	}

	function getTable($view_table = false) : string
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

	function getViewDir() : string
	{
		return $this->view_dir;
	}

	function getParentKey() : string
	{
		return $this->parent_key;
	}

	public function getFormDropdowns() : array
	{
		return [];
	}

	public function getTableLabels() : array
	{
		$labels = [];

		return parent::generateTableLabels($labels);
	}
}