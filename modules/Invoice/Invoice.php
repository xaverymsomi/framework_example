<?php

namespace Modules\Invoice;

use Libs\Controller;
use Libs\Perm_Auth;
use Modules\Invoice\Actions\GenerateInvoicePDFs;
use Modules\Invoice\Actions\GenerateReceiptPDFs;
use Modules\Invoice\Actions\ShareInvoicePDF;
use Modules\Invoice\Actions\ShareReceiptPDF;

class Invoice extends Controller
{
	public $model;

	public function __construct()
	{
		$this->model = new Invoice_Model();
		parent::__construct();
	}

	public function index() : void
	{
		$permission = "view_invoices";
		$data = $this->model->getAllRecords($this->model->getTable(true));
		$title = "All " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}
	public function paid() : void
	{
		$permission = 'view_invoices';
		$data = $this->model->getFilteredRecords($this->model->getTable(true), ['opt_mx_invoice_status_id'], [PAID_INVOICE]);
		$title = "All Paid " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}
	public function pending_payment() : void
	{
		$permission = 'view_invoices';
		$data = $this->model->getFilteredRecords($this->model->getTable(true), ['opt_mx_invoice_status_id'], [INVOICE_PENDING_PAYMENT]);
		$title = "All Pending Payment " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}
	public function cancelled() : void
	{
		$permission = 'view_invoices';
		$data = $this->model->getFilteredRecords($this->model->getTable(true), ['opt_mx_invoice_status_id'], [CANCELLED_INVOICE]);
		$title = "All Cancelled " . $this->model->getTitle(true);
		$this->pageFilter($title, $data, $permission);
	}

	public function profile($id) : void
	{
		$record_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = 'view_invoices';
		$extra_data = [];
		parent::getProfile($record_id, $permission, $extra_data);
	}

	public function associated_records($id, $caller) : void
	{
		$call_mappers = [
			'Payments' => "mx_invoice_payment",
			'Receipts' => "mx_invoice_receipt",
		];

		$permission = 'view_invoices';
		$record_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$valid_caller = filter_var($caller, FILTER_SANITIZE_SPECIAL_CHARS);
		parent::getAssociatedRecords($record_id, $valid_caller, $call_mappers, $permission);
	}

	public function view_invoice($id)
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = Perm_Auth::getPermissions();

		if ($permission->verifyPermission('view_invoice')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);
			if ($returned_id > -1) {

				//Call Action Class to generate Invoices
				$generateInvoices = (new GenerateInvoicePDFs($returned_id))->generateInvoice();

				$this->view->title = $generateInvoices['title'];
				$this->view->form_title = $generateInvoices['form_title'];
				$this->view->subtitle = "View Invoice";
				$this->view->controller = "Invoice";
				$this->view->action = "";
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->name = "";
				$this->view->data = ['invoice_file' => $generateInvoices['invoice_file']];
				$this->render('view_invoice');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}

	public function view_receipt($id)
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = Perm_Auth::getPermissions();

		if ($permission->verifyPermission('view_receipt')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);
			if ($returned_id > -1) {

				//Call Action Class to generate Invoices
				$generateReceipts = (new GenerateReceiptPDFs($returned_id))->generateReceipt();

				$this->view->title = $generateReceipts['title'];
				$this->view->form_title = $generateReceipts['form_title'];
				$this->view->subtitle = "View Receipt";
				$this->view->controller = "Invoice";
				$this->view->action = "";
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->name = "";
				$this->view->data = ['receipt_file' => $generateReceipts['receipt_file']['receipt_file']];
				$this->render('view_receipt');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}

	public function share_invoice($id)
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = Perm_Auth::getPermissions();
		if ($permission->verifyPermission('share_invoices')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);
			if ($returned_id > -1) {
				$data = [
					'id' => $valid_id,
					'has_extra' => 0,
					'invoice_id' => $valid_id
				];
				$this->view->title = 'Share Invoice PDF';
				$this->view->controller = 'Invoice';
				$this->view->action = 'post_share_invoice';
				$this->view->form_title = "Fill the form to share invoice PDF";
				$this->view->icon = 'share';
				$this->view->data = $data;
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->disabled = [];
				$this->render('share_invoice');
			} else {
				$this->renderFull('views/templates/not_found');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}

	public function post_share_invoice()
	{
		$post_data = json_decode(file_get_contents("php://input"), true);

		$invoice = $this->model->getRecordByRowValue('mx_invoice', $post_data['invoice_id']);

		//Call Action Class to share invoice
		$shareInvoice = (new ShareInvoicePDF($invoice))->sendInvoice();
		if (!$shareInvoice) {
			response(['status' => true, 'code' => 100, 'message' => 'An Error occurred, Failed to send invoice PDF']);
		}

		response(['status' => false, 'code' => 200, 'message' => 'Invoice PDF Sent Successful']);

	}

	public function share_receipt($id)
	{
		$valid_id = filter_var($id, FILTER_SANITIZE_SPECIAL_CHARS);
		$permission = Perm_Auth::getPermissions();
		if ($permission->verifyPermission('share_receipts')) {
			$returned_id = filter_var($this->model->getRecordIdByRowValue($this->model->getTable(), $valid_id), FILTER_SANITIZE_NUMBER_INT);
			if ($returned_id > -1) {
				$data = [
					'id' => $valid_id,
					'has_extra' => 0,
					'invoice_id' => $valid_id
				];
				$this->view->title = 'Share Receipt PDF';
				$this->view->controller = 'Invoice';
				$this->view->action = 'post_share_receipt';
				$this->view->form_title = "Fill the form to share receipt PDF";
				$this->view->icon = 'share';
				$this->view->data = $data;
				$this->view->dropdowns = $this->model->getFormDropdowns();
				$this->view->disabled = [];
				$this->render('share_receipt');
			} else {
				$this->renderFull('views/templates/not_found');
			}
		} else {
			$this->_permissionDenied(__METHOD__);
		}
	}

	public function post_share_receipt()
	{
		$post_data = json_decode(file_get_contents("php://input"), true);
		$invoice = $this->model->getRecordByRowValue('mx_invoice', $post_data['invoice_id']);

		//Get Receipt details
		$sql = $this->model->db->select("SELECT * FROM mx_receipt WHERE opt_mx_invoice_id = :invoice_id",
			[':invoice_id' => $invoice['id']]);
		if (count($sql) <= 0) {
			response(['status' => true, 'code' => 100, 'message' => 'An Error occurred, Failed to send receipt PDF']);
		}

		//Call Action Class To Share Receipt
		$shareReceipt = (new ShareReceiptPDF($sql[0]))->sendReceipt();
		if (!$shareReceipt) {
			response(['status' => true, 'code' => 100, 'message' => 'An Error occurred, Failed to send receipt PDF']);
		}

		response(['status' => false, 'code' => 200, 'message' => 'Receipt PDF Sent Successful']);
	}
}