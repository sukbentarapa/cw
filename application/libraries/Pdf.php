<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class Pdf extends TCPDF
{
    function __construct()
    {
        parent::__construct();
    }
	
	public function Header() {
        // Logo//hanya boleh guna format jpg//jika guna png gambar akan pecah dan bergaris//
        //$image_file = 'assets/img/melaka_logo.jpg';
        //$this->Image($image_file, 10, 1, 16, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // // Set font
        // $this->SetFont('helvetica', 'B', 20);
        // // Title
        // $this->Cell(0, 15, 'Laporan', 0, false, 'C', 0, '', 0, false, 'M', 'M');
		
    }

}