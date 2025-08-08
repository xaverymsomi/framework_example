<?php

namespace Modules\Invoice\PDF_Generators;

use DateTime;
use Libs\Database as DB;
use Fpdf\Fpdf;

class InvoicePDFGenerator extends Fpdf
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
        $this->SetXY(50, -25);

        $this->SetFont('Arial', 'B', 13);
        $this->Cell(91, 13, "NOTICE", 0, 0, 'C', false);
        $this->Ln();
        $this->SetXY(50, -18);

        // Set text color to red
        $this->SetTextColor(255, 0, 0);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(91, 13, "This invoice is temporary, please pay within 30 days to avoid inconvenience.", 0, 0, 'C', false);

        // Reset text color to black if needed for further text
        $this->SetTextColor(0, 0, 0);
    }

    function init($data)
    {
        $report = new InvoicePDFGenerator();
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
                $report->writeInvoice();
	            $invoice = $_array['invoice'];

               mkdirIfNotExists(API_APP_ROOT . '/assets/insurance_fee_invoices/');

                $filepath = "/assets/insurance_fee_invoices/" . $invoice['control_number'] . ".pdf";
                $filename = API_APP_ROOT . $filepath;

                $fileurl = URL . $filepath;
                $report->Output($filename, 'F');

                return [
                    'invoice_file' => $fileurl,
                ];
            } else {
                return [];
            }
        } else {
            return [];
        }
    }

    function getGeneralReport($data)
    {
		$getReference = $this->getReference($data);
		$reference = $getReference[0]['txt_application_reference'];
		$id = $getReference[0]['id'];
		$application_id = $getReference[0]['applicant_id'];
		$applicant_name = $getReference[0]['applicant_name'];
		$percent = $getReference[0]['percentage'];
	    $application = $getReference[0]['opt_mx_insurance_type_id'];
		$getDependants = $this->getAllApplication($id);

	    $combinedApplications = [];
	    $mainApplication = [
		    'application_id' => $application_id,
		    'reference_number' => $reference,
		    'applicant_name' => $applicant_name,
	    ];

	    $combinedApplications[] = $mainApplication;
	    foreach ($getDependants as $dependent) {
		    $combinedApplications[] = [
			    'application_id' => $dependent['applicant_id'],
			    'reference_number' => $dependent['txt_application_reference'],
			    'applicant_name' => $dependent['applicant_name']
		    ];
	    }
		$getDOB = $this->getDOB($combinedApplications);

	    $age = $this->getDOBAndCalculateAge($getDOB);

	    $applications = $this->calculateCostForApplications($age, $application, $percent);

		$invoice = $this->getInvoiceInfo($data);

        return [
			'invoice' => $invoice,
	        'applications' => $applications,
        ];
    }

	private function calculateCostForApplications($combinedApplications, $application, $percent)
	{
		$resultArray = [];
		$price1 = $this->getPrice();
		$price = $price1['price'];

		if (!$price1['status']) {
			return 100;
		}

		$community = $this->communityNationality($combinedApplications);

		$communitize = $community['community'];
		// Check if each key ('EAC', 'SADC', 'OTHER') exists in the $communitize array
		$EAC1 = $communitize['EAC'] ?? []; // Default to an empty array if not found
		$SADC1 = $communitize['SADC'] ?? []; // Default to an empty array if not found
		$OTHER = $communitize['OTHER'] ?? [];



		$sql = "SELECT * FROM mx_policy_configuration_view WHERE mx_policy_configuration_view.opt_mx_state_id = 1";
		$price_configuration = (new DB())->select($sql);
		$infant_amount = $price;
		$child_amount = $price;
		$group_amount = $price;
		$actual_amount = 0;
		$discount_percent = 0;
		$EAC = $price;
		$SADC = $price;
		$adultCost = 0;
		if (!empty($price_configuration)) {
			foreach ($price_configuration as $configuration) {

				if ($configuration['opt_mx_policy_group_id'] == 1) {
					$group_amount = $configuration['Discount Price'];
				} elseif ($configuration['opt_mx_policy_group_id'] == 2) {
					$infant_amount = $configuration['Discount Price'];
				} elseif ($configuration['opt_mx_policy_group_id'] == 3) {
					$child_amount = $configuration['Discount Price'];
				} elseif ($configuration['opt_mx_policy_group_id'] == 7) {
					$EAC = $configuration['Discount Price'];
				} elseif ($configuration['opt_mx_policy_group_id'] == 8) {
					$SADC = $configuration['Discount Price'];
				}
			}
		}

		foreach ($combinedApplications as $applicant) {
			$age = $applicant['age'];
			$applicationType = (int)$application; // Ensure $application is set
			$cost = 0;

			if ($age < 3) {
				$cost = $infant_amount;
				$actual_amount = $price;
				$discount_percent = ($cost/$actual_amount) * 100;
				$discount_percent = 100 - $discount_percent;
			} elseif ($age >= 3 && $age < 18) {
				$cost = $child_amount;
				$actual_amount = $price;
				$discount_percent = ($cost/$actual_amount) * 100;
				$discount_percent = 100 - $discount_percent;
			} elseif ($age >= 18) {
				if ($applicationType === 3) {
					foreach($EAC1 as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $EAC; // Override cost for EAC
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}

					foreach($SADC1 as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $SADC; // Override cost for EAC
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}

					foreach($OTHER as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $this->CalculateDiscountForGroup($price, $adultCost, $percent);
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}
				} else {
					foreach($EAC1 as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $EAC;
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}
					foreach($SADC1 as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $SADC;
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}
					foreach($OTHER as $item){
						if ($item['reference'] === $applicant['reference_number']) {
							$cost = $price;
							$actual_amount = $price;
							$discount_percent = ($cost/$actual_amount) * 100;
							$discount_percent = 100 - $discount_percent;
						}
					}
				}
			}

			// Add the cost to the result array along with the original data
			$resultArray[] = [
				'reference_number' => $applicant['reference_number'],
				'application_id' => $applicant['application_id'],
				'applicant_name' => $applicant['applicant_name'],
				'date_of_birth' => $applicant['date_of_birth'],
				'age' => $age,
				'cost' => $cost,
				'discount' => $discount_percent,
				'actual_amount' => $actual_amount
			];
		}
		return $resultArray;
	}


	private function CalculateDiscount($price, $discountPercentage)
	{
		return ($price * (1 - ($discountPercentage / 100)));
	}

	private function CalculateDiscountForGroup($price, $adult, $percent)
	{
		$calculates = $price * (1 - ($adult / 100));
		if($percent !== NULL){
			return ($calculates * (1 - ($percent / 100)));
		}
		return ($calculates * (1 - (10 / 100)));
	}
	private function getPrice(): array
	{
		$params = [
			':id' => 1
		];

		$sql = "SELECT
    				mx_insuarance_price.dbl_price as price,
                    mx_currency.txt_name as currency
               FROM mx_insuarance_price 
               JOIN mx_currency ON mx_insuarance_price.opt_mx_currency_id = mx_currency.id
               WHERE mx_insuarance_price.opt_mx_state_id = :id";

		$result = (new DB())->select($sql, $params);

		return ['status' => true, 'currency' => $result[0]['currency'], 'price' => $result[0]['price']];
	}
	private function calculateAge($getDOB): int
	{
		$dobTimestamp = strtotime($getDOB);
		$currentTimestamp = time();
		$age = date('Y', $currentTimestamp) - date('Y', $dobTimestamp);

		// Check if the birthday has already occurred this year
		if (date('md', $currentTimestamp) < date('md', $dobTimestamp)) {
			$age--;
		}
		return $age;
	}

	function getDOBAndCalculateAge($combinedApplications)
	{
		$resultArray = [];

		foreach ($combinedApplications as $applicant) {

			$params = [
				':id' => $applicant['application_id']
			];

			$sql = "SELECT mx_applicant.dat_date_of_birth AS DOB
                FROM mx_applicant
                WHERE mx_applicant.id = :id";

			$dobResult = (new DB())->select($sql, $params);

			if (!empty($dobResult)) {
				$dob = $dobResult[0]['DOB'];
				$age = $this->calculateAge($dob);

				$resultArray[] = [
					'reference_number' => $applicant['reference_number'],
					'application_id' => $applicant['application_id'],
					'applicant_name' => $applicant['applicant_name'],
					'date_of_birth' => $dob,
					'age' => $age
				];
			} else {
				$resultArray[] = [
					'reference_number' => $applicant['reference_number'],
					'application_id' => $applicant['application_id'],
					'applicant_name' => $applicant['applicant_name'],
					'date_of_birth' => 'DOB not found',
					'age' => 'N/A'
				];
			}
		}

		return $resultArray;
	}

	function getDOB($combinedApplications)
	{
		$resultArray = [];

		foreach ($combinedApplications as $applicant) {

			$params = [
				':id' => $applicant['application_id']
			];

			$sql = "SELECT mx_applicant.dat_date_of_birth AS DOB
                FROM mx_applicant
                WHERE mx_applicant.id = :id";

			$dobResult = (new DB())->select($sql, $params);

			if (!empty($dobResult)) {
				$resultArray[] = [
					'reference_number' => $applicant['reference_number'],
					'application_id' => $applicant['application_id'],
					'applicant_name' => $applicant['applicant_name'],
					'date_of_birth' => $dobResult[0]['DOB']
				];
			} else {
				$resultArray[] = [
					'reference_number' => $applicant['reference_number'],
					'application_id' => $applicant['application_id'],
					'applicant_name' => $applicant['applicant_name'],
					'date_of_birth' => 'DOB not found'
				];
			}
		}

		return $resultArray;
	}
	function getAllApplication($application_id){
		$params = [
			':id' => $application_id,
		];

		$sql = "SELECT mx_insuarence_application.txt_reference AS txt_application_reference,
       				   mx_insuarence_application.opt_mx_applicant_id AS applicant_id,
       				   mx_applicant.txt_name AS applicant_name
		FROM mx_insuarence_application
		JOIN mx_applicant ON mx_applicant.id = mx_insuarence_application.opt_mx_applicant_id
		WHERE mx_insuarence_application.main_application_id = :id";

		return (new DB())->select($sql, $params);
	}

	function getReference($data){

		$params = [
			':invoice_number' => $data['invoice_number'],
		];

		$sql = "SELECT mx_insuarence_application.txt_reference AS txt_application_reference,
       					mx_applicant.txt_name AS applicant_name,
       					mx_insuarence_application.id AS id,
       					mx_insuarence_application.opt_mx_applicant_id AS applicant_id,
       					mx_insuarence_application.opt_mx_insurance_type_id AS opt_mx_insurance_type_id,
       					mx_invoice.int_discoint_percent AS percentage
		FROM mx_invoice
			JOIN mx_insuarence_application ON mx_insuarence_application.txt_reference = mx_invoice.txt_application_reference
			JOIN mx_applicant ON mx_applicant.id = mx_insuarence_application.opt_mx_applicant_id
			WHERE mx_invoice.txt_invoice_number = :invoice_number";

		return (new DB())->select($sql, $params);

	}

    function getInvoiceInfo($data)
    {

        $condition = "mx_invoice.txt_invoice_number = :invoice_number";
        $params = [
            ':invoice_number' => $data['invoice_number'],
        ];

        $sql = "SELECT
			    mx_invoice.dbl_amount AS invoice_amount,
			    mx_invoice.txt_control_number AS control_number,
			    mx_invoice.txt_invoice_number AS invoice_number,
			    mx_invoice.dat_added_date AS invoiced_date,
			    mx_invoice.opt_mx_invoice_type_id AS invoice_type_id,
			    mx_insuarence_application.opt_mx_applicant_id AS applicant_id,
			    mx_insurance_type.txt_name AS application_name,
			    mx_insuarence_application.int_beneficiary_count AS int_beneficiary_count,
			    mx_insuarence_application.txt_reference AS txt_application_reference,
			    mx_applicant.txt_name AS name,
			    mx_applicant.txt_name AS invoice_for,
			    mx_applicant.txt_email AS email,
			    mx_invoice_type.txt_name AS invoice_type,
			    mx_invoice.txt_currency AS currency
			FROM mx_invoice
			JOIN mx_insuarence_application ON mx_insuarence_application.txt_reference = mx_invoice.txt_application_reference
			JOIN mx_applicant ON mx_applicant.id = mx_insuarence_application.opt_mx_applicant_id
			JOIN mx_insurance_type ON mx_insurance_type.id = mx_insuarence_application.opt_mx_insurance_type_id
			JOIN mx_invoice_type ON mx_invoice_type.id = mx_invoice.opt_mx_invoice_type_id
			WHERE {$condition}";

        $results = (new DB())->select($sql, $params);
        $invoice_info = $results;
        return $invoice_info[0];
    }

    function setPageSize($size)
    {
        $this->pagesizes = $size;
    }

    function setHeader($header)
    {
        $this->header = $header;
    }

	function writeInvoice()
	{
		$data = $this->array_data;
		$invoice = $data['invoice'];
		$applications = $data['applications'];

		// NPL Logo
		$logoPath = MX17_APP_ROOT . "/assets/images/zic_logo.png";
		$this->SetFont('Arial', 'B', 35);
		$this->Cell(190, 15, $this->Image($logoPath, 85, 5, 40), 0, 5, 'C');
		$this->Ln(15);

		// Title
		$this->SetFont('Arial', 'B', 16);
		$this->Cell(190, 20, "INVOICE", 0, 1, 'C');
		$this->Ln(10);

		// Control Number and Invoice Date
		$this->SetFont('Arial', '', 12);
		$this->Cell(50, 6, 'Control Number:', 0, 0, 'L');
		$this->Cell(140, 6, 'Invoice Date:', 0, 1, 'R');
		$this->SetFont('Arial', 'B', 13);
		$this->Cell(50, 6, $invoice['control_number'], 0, 0, 'L');
		$this->Cell(140, 6, date('d-M-Y', strtotime($invoice['invoiced_date'])), 0, 1, 'R');
		$this->Ln(8);

		// Application Number and Invoice Number
		$this->SetFont('Arial', '', 12);
		$this->Cell(50, 6, 'Insurance Application Number:', 0, 0, 'L');
		$this->Cell(140, 6, 'Invoice Number:', 0, 1, 'R');
		$this->SetFont('Arial', 'B', 12);
		$this->Cell(50, 6, $invoice['txt_application_reference'], 0, 0, 'L');
		$this->Cell(140, 6, $invoice['invoice_number'], 0, 1, 'R');
		$this->Ln(8);

		// Bill to and Application Type
		$this->SetFont('Arial', '', 12);
		$this->Cell(50, 6, 'Bill to:', 0, 0, 'L');
		$this->Cell(140, 6, 'Application Type:', 0, 1, 'R');
		$this->SetFont('Arial', 'B', 12);
		$this->Cell(50, 6, $invoice['name'], 0, 0, 'L');
		$this->Cell(140, 6, $invoice['application_name'], 0, 1, 'R');
		$this->Ln(12);

		// Print invoice product details
		$this->WriteInvoiceProduct($applications, $invoice);
	}
	function WriteInvoiceProduct($data, $invoice)
	{
		// Define column widths
		$beneficiaryWidth = 50;
		$paymentForWidth = 10;
		$amountWidth = 40;
		$actualAmountWidth = 35;
		$discountWidth = 30;
		$totalWidthCol = 25;

		// Define headers
		$headers = [
			["title" => "APPLICANT NAME", "width" => $beneficiaryWidth],
			["title" => "AGE", "width" => $paymentForWidth],
			["title" => "NPL-NUMBER", "width" => $amountWidth],
			["title" => "ACTUAL AMOUNT", "width" => $actualAmountWidth],
			["title" => "DISCOUNT (%)", "width" => $discountWidth],
			["title" => "AMOUNT", "width" => $totalWidthCol],
		];

		// Set header styles
		$this->SetFillColor(70, 70, 70);
		$this->SetTextColor(255, 255, 255);
		$this->SetFont('Arial', '', 10);

		// Print headers
		foreach ($headers as $header) {
			$this->Cell($header['width'], 12, $header['title'], 1, 0, 'C', true);
		}
		$this->Ln();

		// Reset font and text color for data rows
		$this->SetTextColor(0, 0, 0);
		$this->SetFont('Arial', '', 10);

		$totalBeneficiaries = 0;
		$totalAmount = 0;

		foreach ($data as $app) {
			// Calculate number of lines the name will wrap
			$rowHeight = 12;
			$nameLines = ceil($this->GetStringWidth($app['applicant_name']) / ($beneficiaryWidth - 2));
			$height = $rowHeight * max(1, $nameLines);

			// Check for page break
			if ($this->GetY() + $height > $this->PageBreakTrigger) {
				$this->AddPage();
				// Reprint header on new page
				$this->SetFillColor(70, 70, 70);
				$this->SetTextColor(255, 255, 255);
				$this->SetFont('Arial', '', 10);
				foreach ($headers as $header) {
					$this->Cell($header['width'], 12, $header['title'], 1, 0, 'C', true);
				}
				$this->Ln();
				$this->SetTextColor(0, 0, 0);
				$this->SetFont('Arial', '', 10);
			}

			// Save X and Y
			$x = $this->GetX();
			$y = $this->GetY();

			// Applicant Name
			$this->MultiCell($beneficiaryWidth, $rowHeight, $app['applicant_name'], 1, 'C');
			$this->SetXY($x + $beneficiaryWidth, $y);

			// Age
			$this->Cell($paymentForWidth, $height, $app['age'], 1, 0, 'C');

			// ZIC Number
			$this->Cell($amountWidth, $height, $app['reference_number'], 1, 0, 'C');

			// Actual Amount
			$this->Cell($actualAmountWidth, $height, number_format($app['actual_amount'], 2), 1, 0, 'C');

			// Discount
			$this->Cell($discountWidth, $height, number_format($app['discount'], 0), 1, 0, 'C');

			// Final Amount
			$this->Cell($totalWidthCol, $height, number_format($app['cost'], 2), 1, 0, 'C');

			// Move to the next line
			$this->Ln($height);

			// Update totals
			$totalBeneficiaries++;
			$totalAmount += $app['cost'];
		}

		// Space before summary
		$this->Ln(5);

		// Summary headers
		$summaryHeaders = [
			["title" => "BILL FOR", "width" => 65],
			["title" => "TOTAL BENEFICIARIES", "width" => 65],
			["title" => "TOTAL AMOUNT", "width" => 60],
		];

		// Header styles
		$this->SetFillColor(70, 70, 70);
		$this->SetTextColor(255, 255, 255);
		$this->SetFont('Arial', '', 11);

		foreach ($summaryHeaders as $header) {
			$this->Cell($header['width'], 12, $header['title'], 1, 0, 'C', true);
		}
		$this->Ln();

		// Data row for summary
		$this->SetTextColor(0, 0, 0);
		$this->SetFont('Arial', '', 12);
		$this->Cell(65, 12, $invoice['invoice_type'], 1, 0, 'C');
		$this->Cell(65, 12, $totalBeneficiaries, 1, 0, 'C');
		$this->Cell(60, 12, number_format($totalAmount, 2), 1, 0, 'C');
		$this->Ln();
	}

	private function communityNationality($data)
	{
		$resultArray = [];
		$national = [];
		foreach ($data as $nationality) {
			$reference_number = $nationality['reference_number'];
			$param = [':id' => $reference_number];
			$sql =  "SELECT mx_applicant.opt_mx_nationality_id AS nationality
                FROM mx_insuarence_application
                JOIN mx_applicant on mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
                WHERE mx_insuarence_application.txt_reference = :id";

			$result = (new DB())->select($sql, $param);

			$resultArray[] = [
				'reference_number' => $reference_number,
				'nationality' => $result[0]['nationality'] ?? 'Unknown'
			];
			$national[] = [
				'nationality' => $result[0]['nationality'] ?? 'Unknown'
			];
		}
		$result =  $this->categorizeCommunity($resultArray);

		return [
			'community' => $result,
			'nationality' => $national
		];

	}
	private function categorizeCommunity($resultArray)
	{
		// Initialize the categorized communities array
		$categorizedCommunities = [];

		// Initialize an array to keep track of nationalities that belong to communities
		$nationalitiesInCommunity = [];

		// Loop through each nationality in the result array
		foreach ($resultArray as $item) {
			$nationalityId = $item['nationality']; // Get the nationality ID
			$reference = $item['reference_number']; // Get the reference number

			$param = [':nationalityId' => $nationalityId];
			// Fetch communities for this nationality
			$sql =
				"SELECT ct.txt_code AS community_type
             FROM mx_community c
             INNER JOIN mx_community_type ct ON c.opt_mx_community_type_id = ct.id
             WHERE c.opt_mx_nationality_id = :nationalityId AND c.opt_mx_state_id = 1";

			$communities = (new DB())->select($sql, $param);

			// Check if communities are found for the nationality
			if (!empty($communities)) {
				// Mark the nationality as belonging to a community
				$nationalitiesInCommunity[$nationalityId] = true;

				// Categorize by community type
				foreach ($communities as $community) {
					$communityType = strtoupper($community['community_type']); // Normalize to uppercase

					// Initialize the category if it doesn't exist
					if (!isset($categorizedCommunities[$communityType])) {
						$categorizedCommunities[$communityType] = [];
					}

					// Use an associative array to track unique entries
					$uniqueKey = $nationalityId . '|' . $reference; // Create a unique key

					// Check if this entry is already added to avoid duplicates
					if (!isset($categorizedCommunities[$communityType]['unique'][$uniqueKey])) {
						// Add the nationality and reference to the community category
						$categorizedCommunities[$communityType]['unique'][$uniqueKey] = [
							'nationality' => $nationalityId,
							'reference' => $reference
						];
					}
				}
			}
		}

		// Assign nationalities without communities to "OTHER"
		foreach ($resultArray as $item) {
			$nationalityId = $item['nationality']; // Get the nationality ID
			$reference = $item['reference_number']; // Get the reference number

			if (!isset($nationalitiesInCommunity[$nationalityId])) {
				// Initialize the "OTHER" category if not set
				if (!isset($categorizedCommunities['OTHER'])) {
					$categorizedCommunities['OTHER'] = [];
				}

				// Create a unique key for the OTHER category as well
				$uniqueKey = $nationalityId . '|' . $reference; // Create a unique key

				// Check if this entry is already added to avoid duplicates
				if (!isset($categorizedCommunities['OTHER']['unique'][$uniqueKey])) {
					// Add the nationality and reference to "OTHER"
					$categorizedCommunities['OTHER']['unique'][$uniqueKey] = [
						'nationality' => $nationalityId,
						'reference' => $reference
					];
				}
			}
		}

		// Clean up the categorized communities to extract unique entries
		foreach ($categorizedCommunities as $communityType => $data) {
			if (isset($data['unique'])) {
				// Reset to only include unique entries
				$categorizedCommunities[$communityType] = array_values($data['unique']);
			}
		}

		return $categorizedCommunities;
	}


}