<?php

namespace Modules\Invoice;

use Libs\Model;

class Invoice_Model extends Model
{
	private string $table = "mx_invoice";
	private string $title = "Invoice";
	private string $title_plural = "Invoices";
	private string $parent_key = "invoice_id";
	private string $view_table = "mx_invoice_view";

	public function getHiddenFields(): array
	{
		return [
			'id', 'row_id', 'color', 'Status', 'Invoice Type', 'invoice_type_color', 'txt_row_value', 'txt_added_by',
			'opt_mx_service_id', 'application_reference','Offline'
		];
	}

	function getProfileButtons(): array
	{
		return [
			["action" => "view_invoice", "controller" => "Invoice", "label" => "View Invoice", "disabled" => "", "cssclass" => "btn btn-primary", "show" => "1==1",
				"params" => "initial_tab_data.row_id","function" => "showProfileActionForm"],
			["action" => "view_receipt", "controller" => "Invoice", "label" => "View Receipt", "disabled" => "", "cssclass" => "btn btn-primary", "show" => "initial_tab_data.opt_mx_invoice_status_id == 1",
				"params" => "initial_tab_data.row_id","function" => "showProfileActionForm"],
			["action" => "share_invoice", "controller" => "Invoice", "label" => "Share Invoice", "disabled" => "", "cssclass" => "btn btn-success", "show" => "1==1",
				"params" => "initial_tab_data.row_id","function" => "showProfileActionForm"],
			["action" => "share_receipt", "controller" => "Invoice", "label" => "Share Receipt", "disabled" => "", "cssclass" => "btn btn-success", "show" => "initial_tab_data.opt_mx_invoice_status_id == 1",
				"params" => "initial_tab_data.row_id","function" => "showProfileActionForm"],
		];
	}

	public function getFormHiddenFields(): array
	{
		return [];
	}

	function getControls(): array
	{
		return [];
	}

	function getActions(): array
	{
		return [];
	}

	function getAssociatedRecordActions($caller): array
	{
		return [];
	}

	function getTabs(): array
	{
		return ['Payments', 'Receipts'];
	}

	function getProfileHiddenColumns(): array
	{
		return ["id", "row_id", "inspector_type_id", "status_id"];
	}

	function getAssociatedRecordDetails($caller = null): array
	{
		return match ($caller) {
			'Payments' => [ 'hiddens' => [ 'invoice_id', 'Request Invoice Number', 'row_id', 'id', 'payment_provider_id', 'payment_status_id', 'opt_mx_payment_status_id', 'color', 'request_id', 'vehicle_id', 'business_id', 'invoice_id', 'Third Party Reference Number', 'Control Number', ], 'formatters' => [ 'Amount' => [ 'format' => 'number', 'color' => 'red', ], 'Status' => [ 'format' => 'label', 'labels' => getLabels('mx_payment_status', 'txt_name', 'txt_color') ], 'Payment Provider' => [ 'format' => 'label', 'labels' => getLabels('mx_payment_provider', 'txt_name', 'txt_color') ], 'Date Paid' => [ 'format' => 'date', 'type' => 'dd/MM/yyyy @ h:mm a' ], ], ],
			'Receipts' => [ 'hiddens' => [ 'id', 'invoice_id', 'row_id', 'id', 'payment_provider_id', 'payment_status_id', 'opt_mx_payment_status_id', 'color', 'request_id', 'vehicle_id', 'business_id', 'row_id', 'invoice_id', 'Added By', 'Control Number', ], 'formatters' => [ 'Amount' => [ 'format' => 'number', 'color' => 'red', ], 'Status' => [ 'format' => 'label', 'labels' => getLabels('mx_invoice_status', 'txt_name', 'txt_color') ], 'Payment Provider' => [ 'format' => 'label', 'labels' => getLabels('mx_payment_provider', 'txt_name', 'txt_color') ], 'Date Paid' => [ 'format' => 'date', 'type' => 'dd/MM/yyyy @ h:mm a' ], ], ],
			default => [],
		};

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

	public function getFormDropdowns(): array
	{
		return [];
	}

	public function getTableLabels(): array
	{
		$labels = [
			'opt_mx_invoice_type_id' => [
				'query' => "SELECT id, txt_name, txt_color FROM mx_invoice_type",
				'key' => "id", 'value' => "txt_name", 'color' => 'txt_color'
			],
			'opt_mx_invoice_status_id' => [
				'query' => "SELECT id, txt_name, txt_color FROM mx_invoice_status",
				'key' => "id", 'value' => "txt_name", 'color' => 'txt_color'
			],
		];

		return parent::generateTableLabels($labels);
	}
}