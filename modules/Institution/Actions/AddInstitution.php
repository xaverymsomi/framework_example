<?php

namespace Modules\Institution\Actions;

use Modules\Institution\Institution_Model;

class AddInstitution
{
	private Institution_Model $model;
	private array $submitted_data;

	public function __construct(array $submitted_data, ?Institution_Model $model = null)
	{
		$this->model = $model ?? new Institution_Model();
		$this->submitted_data = $submitted_data;
	}

	public function init(): array
	{
		$this->model->db->beginTransaction();
		// prepare new institution data
		$save_data = [
			'txt_name'=> filter_var($this->submitted_data['txt_name'], FILTER_SANITIZE_SPECIAL_CHARS),
			'txt_contact_person_name' => filter_var($this->submitted_data['txt_contact_person_name'], FILTER_SANITIZE_SPECIAL_CHARS),
			'txt_contact_email' => filter_var($this->submitted_data['txt_contact_email'], FILTER_SANITIZE_SPECIAL_CHARS),
			'txt_contact_phone' => filter_var($this->submitted_data['txt_contact_phone'], FILTER_SANITIZE_SPECIAL_CHARS),
			'opt_mx_state_id' => filter_var(ACTIVE, FILTER_SANITIZE_NUMBER_INT),
			'opt_mx_institution_type_id' => filter_var($this->submitted_data['opt_mx_institution_type_id'], FILTER_SANITIZE_NUMBER_INT),
			'txt_added_by' => filter_var($_SESSION['id'], FILTER_SANITIZE_SPECIAL_CHARS),
			'dat_added_date' => date('Y-m-d H:i:s')
		];
		// save new institution
		$add_institution = $this->model->db->save($this->model->getTable(), $save_data, 'INSTITUTION_TYPE_MODEL');
		if (!$add_institution) {
			$this->model->db->rollBack();
			return ['status' => false, 'code' => 100, 'message' => 'Failed to add institution'];
		}
		$this->model->db->commit();
		return ['status' => true, 'code' => 200, 'message' => 'Institution added successfully'];
	}
}