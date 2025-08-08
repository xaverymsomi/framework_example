<?php


namespace Modules\Invoice\PDF_Generators;

use Libs\Database as DB;
use Fpdf\Fpdf;

class ReceiptPDFGenerator extends Fpdf
{
    private $array_data;
    private $report_subtitle;
    private $status;
    private $report_type;
    private $header;
    private $filter_criteria;
    private $filter_value;
    private $pagesizes;
    private $array_footer;
    private string $table_title;
    private $widths;
    private $aligns;
    private $total_rows;
    private $channel_name;
    private $referenceNumber;
    private DB $db;

    function setChannelName($channel)
    {
        $this->channel_name = $channel;
    }

    function getArray_footer()
    {
        return $this->array_footer;
    }

    function setArray_footer($array_footer)
    {
        $this->array_footer = $array_footer;
    }

    function setArray_title($array_title)
    {
        $this->array_title = $array_title;
    }

    function getTable_title()
    {
        return $this->table_title;
    }

    function setTable_title($table_title)
    {
        $this->table_title = $table_title;
    }

    function getWidths()
    {
        return $this->widths;
    }

    function setWidths($widths)
    {
        $this->widths = $widths;
    }

    function getAligns()
    {
        return $this->aligns;
    }

    function setAligns($aligns)
    {
        $this->aligns = $aligns;
    }

    function getTotal_rows()
    {
        return $this->total_rows;
    }

    function setTotal_rows($total_rows)
    {
        $this->total_rows = $total_rows;
    }

    function getPageSize()
    {
        return $this->pagesizes;
    }

    function setFilterValue($filter)
    {
        $this->filter_value = $filter;
    }

    function setFilterCriteria($filter)
    {
        $this->filter_criteria = $filter;
    }

    function report_type($type)
    {
        $this->report_type = $type;
    }

    function getArray_data()
    {
        return $this->array_data;
    }

    function setArray_data($array_data)
    {
        $this->array_data = $array_data;
    }

    function getStatus()
    {
        return $this->status;
    }

    function setStatus($status)
    {
        $this->status = $status;
    }

    function setReferenceNumber($ref)
    {
        $this->referenceNumber = $ref;
    }

    function getReport_subtitle()
    {
        return $this->report_subtitle;
    }

    function setReport_subtitle($report_subtitle)
    {
        $this->report_subtitle = $report_subtitle;
    }

    function Header()
    {
        if ($this->header) {
            $this->ReportHeader();
        }
    }

    function reportHeader()
    {
        $by_value = '';
        if (!empty($this->filter_value)) {
            $by_value = ' BY ' . $this->filter_value;
            echo $by_value;
        }
        $this->SetFont('Arial', '', 11);
        $this->SetFillColor(224, 224, 224); //fill color
        $this->SetTextColor(0, 115, 153); // text color
        $this->SetDrawColor(196, 196, 196); //border color
        $this->SetFont('', 'B');
        $x = $this->GetX();
        $this->Cell($x + 170, 10, $this->filter_criteria, '', 1, 'L', false);
        $this->SetFont('Arial', '', 12);
        $this->Ln(2);
    }

    function Footer()
    {

    }

    function init($data): array
    {
        $report = new ReceiptPDFGenerator();
        $_arrays = $report->getGeneralReport($data);

        if ($_arrays) {
            $report->AliasNbPages();
            $report->setPageSize(200);
            $report->setHeader(0);
            $report->AddPage();
            $_array = [];

            foreach ($_arrays as $key => $data) {
                $_array[$key] = $data;
            }

            if (sizeof($_array)) {
                $report->setArray_data($_array);
                $report->writeApplicationReceipt();

                mkdirIfNotExists(MX17_APP_ROOT . '/pdf/tmp/insurance_fee_receipts/');

                $filepath = "/pdf/tmp/insurance_fee_receipts/" . $_arrays[0]['txt_receipt_number'] . ".pdf";

                $filename = MX17_APP_ROOT . $filepath;
                $fileurl = URL . $filepath;

                $report->Output($filename, 'F');
                return [
                    'receipt_file' => $fileurl,
                ];
            } else {
                return [];
            }
        } else {
            return [];
        }
    }

    private function getGeneralReport($data): array
    {
        return $this->getReceiptInfo($data);
    }

    function getReceiptInfo($data): array
    {
        $sql = "SELECT mx_receipt.*,
                mx_invoice.txt_invoice_number as invoice_number,
                mx_insuarence_application.int_beneficiary_count as int_beneficiary_count,
                mx_invoice.txt_control_number as txt_control_number,
                mx_invoice_type.txt_name as invoice_type,
                mx_applicant.txt_name AS invoice_for,
                mx_applicant.id as applicant_id,
                mx_invoice.txt_application_reference,
                mx_invoice.opt_mx_invoice_type_id as invoice_type_id,
                mx_payment_provider.txt_name as provider,
                mx_invoice.txt_application_reference as application_reference,
                mx_invoice.txt_currency as currency
            FROM mx_receipt
                JOIN mx_invoice ON mx_receipt.opt_mx_invoice_id = mx_invoice.id
                LEFT JOIN mx_payment_provider ON mx_receipt.opt_mx_payment_provider_id = mx_payment_provider.id
                JOIN mx_insuarence_application ON mx_insuarence_application.txt_reference = mx_invoice.txt_application_reference
                JOIN mx_applicant ON mx_applicant.id = mx_insuarence_application.opt_mx_applicant_id
                JOIN mx_invoice_type ON mx_invoice_type.id = mx_invoice.opt_mx_invoice_type_id
            WHERE mx_receipt.id = :receipt_id";

        $receipt_data = (new DB())->select($sql, [':receipt_id' => $data['receipt_id']]);

        $applicant_data = $this->getApplicationInfo($receipt_data[0]['applicant_id']);

        return array($receipt_data[0], $applicant_data);
    }

    function getApplicationInfo($applicant_id)
    {
        $sql = "SELECT * FROM mx_applicant WHERE id =:applicant_id";
        $applicant_data = (new DB())->select($sql, [':applicant_id' => $applicant_id]);
        return $applicant_data[0];
    }

    function setPageSize($size)
    {
        $this->pagesizes = $size;
    }

    function setHeader($header)
    {
        $this->header = $header;
    }

    function writeApplicationReceipt()
    {
        $data = $this->array_data;

        $image = MX17_APP_ROOT . "/assets/images/zic_logo.png";
        $this->SetFont('Arial', 'B', 35);
        $this->setFillColor(37, 37, 37);
        $this->Cell(190, 15, $this->Image($image, 85, 5, 40), 0, 5, 'C', false);
        $this->Ln(10);

        $this->SetFont('Arial', '', 13);
        // $this->Cell(190, 3, 'ZANZIBAR INSURANCE CORPORATION (ZIC)', 0, 0, 'C');
        $this->Ln(3);
        $this->SetFont('Arial', '', 12);
        $this->Ln(4);

        $this->SetFont('Arial', 'B', 28);
        $this->setFillColor(37, 37, 37);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(190, 20, "RECEIPT", 0, 5, 'C', false);
        $this->Ln(15);

        // First Row: Control Number and Receipt Date
        $this->SetFont('Arial', '', 12);
        $this->Cell(50, 1, 'Control Number', 0, 0, 'L');
        $this->Cell(140, 1, 'Receipt Date', 0, 0, 'R');
        $this->Ln(6);
        $this->SetFont('Arial', 'B', 13);
        $this->Cell(50, 1, $data[0]['txt_control_number'], 0, 0, 'L');
        $this->Cell(140, 1, date('d-M-Y', strtotime($data[0]['dat_date_paid'])), 0, 0, 'R');
        $this->Ln(12);

        // Second Row: Insurance Number and Receipt Number
        $this->SetFont('Arial', '', 12);
        $this->Cell(50, 1, 'Insurance Application Number', 0, 0, 'L');
        $this->Cell(140, 1, 'Receipt Number', 0, 0, 'R');
        $this->Ln(7);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(50, 1, $data[0]['application_reference'], 0, 0, 'L');
        $this->Cell(140, 1, $data[0]['txt_receipt_number'], 0, 0, 'R');
        $this->Ln(12);

        // 3 Row: Insurance Number and Receipt Number
        $this->SetFont('Arial', '', 12);
        $this->Cell(50, 1, 'Paid by', 0, 0, 'L');
        $this->Cell(140, 1, 'Provider', 0, 0, 'R');
        $this->Ln(7);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(50, 1, $data[1]['txt_name'], 0, 0, 'L');
        $this->Cell(140, 1, $data[0]['provider'], 0, 0, 'R');
        $this->Ln(12);


        $this->Ln(15);
        $this->WriteReceiptProduct($data);
    }

    function WriteReceiptProduct($data)
    {
        // Set total page width (adjust based on paper size)
        $totalWidth = 190; // Approximate available width for content in mm

        // Define column widths based on total width
        $paymentForWidth = 90;  // Width for "PAYMENT FOR"
        $beneficiaryWidth = 55; // Width for "BENEFICIARY"
        $amountWidth = 45;      // Width for "AMOUNT"

        // Define headers including "TOTAL"
        $headers = array(
            array("title" => "PAYMENT FOR", "width" => $paymentForWidth),
            array("title" => "BENEFICIARY", "width" => $beneficiaryWidth),
            array("title" => "AMOUNT (" . $data[0]['currency'] . ")", "width" => $amountWidth)
        );

        // Set colors for header row
        $this->SetFillColor(70, 70, 70); // Fill color
        $this->SetTextColor(255, 255, 255); // Text color
        $this->SetFont('Arial', '', 11);

        // Print the headers
        foreach ($headers as $header) {
            $this->Cell($header['width'], 12, $header['title'], 1, 0, 'C', true);
        }

        $this->Ln(); // Move to the next line

        // Set text color for the data rows
        $this->SetTextColor(0, 0, 0); // Text color
        $this->SetFont('Arial', '', 12);

        // Determine the appropriate "PAYMENT FOR" text
        if (isset($data[0]['invoice_for'])) {
            $this->Cell($paymentForWidth, 12, $data[0]['invoice_type'], 1, 0, 'C');
        } elseif (isset($data[0]['txt_application_reference'])) {
            $this->Cell($paymentForWidth, 12, $data[0]['invoice_type'] . ' - ' . $data[0]['txt_application_reference'], 1, 0, 'C');
        } else {
            $this->Cell($paymentForWidth, 12, $data[0]['invoice_type'], 1, 0, 'C');
        }

        // Get the amount and beneficiary count
        $amount = number_format($data[0]['dbl_amount'], 2);
        $qty = $data[0]['int_beneficiary_count'];


        // Print other columns for data
        $this->Cell($beneficiaryWidth, 12, "$qty", 1, 0, 'C'); // Beneficiary count
        $this->Cell($amountWidth, 12, "$amount", 1, 0, 'C');   // Individual amount

        $this->Ln(); // Move to the next line
    }


}