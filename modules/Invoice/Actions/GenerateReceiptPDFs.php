<?php

namespace Modules\Invoice\Actions;

use Libs\Model;
use Modules\Invoice\PDF_Generators\ReceiptPDFGenerator;

class GenerateReceiptPDFs
{
    private $model;
    private $invoice_id;

    public function __construct($invoice)
    {
        $this->model = new Model();
        $this->invoice_id = $invoice;
    }

    public function generateReceipt(): array
    {
        //Check invoice type
        $invoice = $this->model->getRecord($this->invoice_id, 'mx_invoice');

        $receipt_data = $this->model->db->select("SELECT * FROM mx_receipt WHERE opt_mx_invoice_id = :invoice_id",
            [':invoice_id' => $this->invoice_id]);


        if (count($receipt_data) <= 0) {
            return ['status' => false, 'code' => 100, 'message' => 'Receipt data not found'];
        }

        if (count($invoice) <= 0) {
            return ['status' => false, 'code' => 100, 'message' => 'Invoice not found'];
        }

        //Prepare receipt data for PDF Generation
        $data = [
            'receipt_id' => $receipt_data[0]['id']
        ];

        $receipt_file = $this->generateReceiptPDF($data);

        $receipt_details = [];
        $receipt_details['title'] = 'Insurance Fee Payment Receipts';
        $receipt_details['form_title'] = 'INSURANCE FEE PAYMENT RECEIPTS';

        //Call Receipt generator Class
        $receipt_details['receipt_file'] = $receipt_file;

        return $receipt_details;
    }

    private function generateReceiptPDF($receipt_data): array
    {
        return (new ReceiptPDFGenerator())->init($receipt_data);
    }
}