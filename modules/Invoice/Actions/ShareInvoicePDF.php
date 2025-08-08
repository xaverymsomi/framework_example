<?php


namespace Modules\Invoice\Actions;

use Libs\Model;
use Libs\MXMailGun;

class ShareInvoicePDF
{
    private $model;
    private $invoice_data;
    private $submitted_data;

    public function __construct(array $submitted_data, array $invoice)
    {
        $this->model = new Model();
        $this->submitted_data = $submitted_data;
        $this->invoice_data = $invoice;
    }

    public function init(): array
    {
        $invoice_file = $this->generateInvoicePDF();
        return $this->saveNotificationData($invoice_file);
    }

    private function generateInvoicePDF(): array
    {
        return (new GenerateInvoicePDFs($this->invoice_data['id']))->generateInvoice();
    }

    private function saveNotificationData($invoice_file): array
    {
        $invoice_url = $invoice_file['invoice_file'];
        $labels = ['_filetype'];
        $values = ['INVOICE'];

        $email_queue_data = [
            'txt_recipient' => filter_var($this->submitted_data['email'], FILTER_SANITIZE_SPECIAL_CHARS),
            'opt_mx_source_id' => 14,
            'txt_type' => 'EMAIL',
            'txt_labels' => json_encode($labels),
            'txt_values' => json_encode($values)
        ];

        $save_email = $this->model->db->save('mx_queue', $email_queue_data, 'QUEUE-DATA');
        if (!$save_email) {
            return ['status' => false, 'code' => 100, 'message' => 'Failed to save email queue'];
        }

        $mail = new MXMailGun();

        $result = $mail->sendEmail($email_queue_data['opt_mx_source_id'], $email_queue_data['txt_recipient'], $invoice_url, $labels, $values);
        if ($result == 100) {
            return ['status' => false, 'code' => 100, 'message' => 'Failed to send email'];
        }
        return ['status' => true, 'code' => 200, 'message' => 'Invoice PDF sent successfully'];
    }
}