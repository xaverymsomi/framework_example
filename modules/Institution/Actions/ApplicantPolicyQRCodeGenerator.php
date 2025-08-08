<?php

namespace Modules\Institution\Actions;

use PHPQRCode\QRcode;

class ApplicantPolicyQRCodeGenerator

{
	private string $permit_reference;
	public string $site_id;
	private  $qr_data;
	private string $filename;

	function __construct($site_id, $reference)
	{
		$this->permit_reference = $reference;
		$this->site_id = $site_id;
		$this->qr_data = $reference;
	}
	function generateQR() : void
	{
		// Update the filename to a filesystem path
		$this->filename = '../api/assets/policies_qr/' . $this->permit_reference . ".png";
		// Ensure the directory exists
		if (!file_exists(dirname($this->filename))) {
			mkdir(dirname($this->filename), 0755, true);
		}
		// Prepare the QR data
		$qrString = json_encode($this->qr_data);
		// Generate the QR code and save it to the specified file path
		QRcode::png($qrString, $this->filename, "L", 7, 2);
	}
	function displayQRCode() : string
	{
		return $this->filename;
	}
}