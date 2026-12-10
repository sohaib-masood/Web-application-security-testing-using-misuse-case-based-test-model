<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Doc extends CI_Controller {
  function __construct()
  {
    parent::__construct();
    $this->load->library('pdf'); // Load library
    $this->pdf->fontpath = 'font/'; // Specify font folder
  }
 function create_pdf(){
      define('FPDF_FONTPATH',APPPATH .'plugins/font/');
      require(APPPATH .'plugins/fpdf.php');
     
      $pdf = new FPDF('p','mm','A4');
      $pdf -> AddPage();
     
      $pdf -> setDisplayMode ('fullpage');
     
      $pdf -> setFont ('times','B',20);
      $pdf -> cell(200,30,"Title",0,1);
     
      $pdf -> setFont ('times','B','20');
      $pdf -> write (10,"Description");
     
      $pdf -> output ('your_file_pdf.pdf','E');     
  }

}
?>