<?php


namespace Modules\Invoice\Actions;


use Libs\Model;
use Libs\MXMailGun;

class ShareReceiptPDF
{
    private $model;
    private $receipt_data;
    private $submitted_data;

    public function __construct($submitted_data, $receipt)
    {
        $this->model = new Model();
        $this->submitted_data = $submitted_data;
        $this->receipt_data = $receipt;
    }

    public function init(): array
    {
        $receipt_file = $this->generateReceiptPDF();
        return $this->saveNotificationData($receipt_file);
    }

    private function generateReceiptPDF(): array
    {
        return (new GenerateReceiptPDFs($this->receipt_data['opt_mx_invoice_id']))->generateReceipt();
    }

    private function saveNotificationData($receipt_file): array
    {
        $receipt_url = $receipt_file['receipt_file']['receipt_file'];

        $labels = ['_filetype'];
        $values = ['RECEIPT'];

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
        $result = $mail->sendEmail($email_queue_data['opt_mx_source_id'], $email_queue_data['txt_recipient'], $receipt_url, $labels, $values);
        if ($result == 100) {
            return ['status' => false, 'code' => 100, 'message' => 'Failed to send email'];
        }
        return ['status' => true, 'code' => 200, 'message' => 'Receipt PDF sent successfully'];
    }
}