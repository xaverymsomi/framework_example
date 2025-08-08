<?php

namespace Modules\Invoice\Actions;

use Libs\Model;
use Modules\Invoice\PDF_Generators\InvoicePDFGenerator;

class GenerateInvoicePDFs
{
    private $model;
    private $invoice_id;

    public function __construct($invoice)
    {
        $this->model = new Model();
        $this->invoice_id = $invoice;
    }

    public function generateInvoice(): array
    {
        $invoice = $this->model->getRecord($this->invoice_id, 'mx_invoice');
        $data = [];

        //Check the invoice type to generate respective invoices
        if (count($invoice) > 0) {
            $invoice_data = [
                'invoice_number' => $invoice['txt_invoice_number'],
                'application_reference' => $invoice['txt_application_reference'],
                'txt_application_reference' => $invoice['txt_application_reference'],
                'invoice_type_id' => $invoice['opt_mx_invoice_type_id'],
                'txt_control_number' => $invoice['txt_control_number'],
            ];
            

            $invoice_file = $this->generateInvoicePDF($invoice_data);

            $data['invoice_file'] = $invoice_file['invoice_file'];
            $data['title'] = 'Insurance Invoice';
            $data['form_title'] = 'INSURANCE PAYMENT INVOICE';
        }
        return $data;
    }

    private function generateInvoicePDF($invoice_data): ?array
    {
        $control_number = $invoice_data['txt_control_number'] ?? null;
        
	    if ($control_number) {

		        mkdirIfNotExists(API_APP_ROOT . '/assets/insurance_fee_invoices/');

                $filepath = "/assets/insurance_fee_invoices/" . $invoice_data['txt_control_number'] . ".pdf";

                $filename = API_APP_ROOT . $filepath;

                $fileurl = URL . $filepath;

		    if (file_exists($filename)) {

			    return [
				    'invoice_file' => $fileurl,
			    ];
			}
		}
	
	    return (new InvoicePDFGenerator())->init($invoice_data);
    }
}