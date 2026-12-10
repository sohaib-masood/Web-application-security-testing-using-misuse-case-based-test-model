<?php 

 //date formate change
// $formdate=strtotime($date1);
 $editdate=date('F j,Y',$formdate);
 $formdate2=strtotime($date2);
 $editdate2=date('F j,Y',$formdate2);

require('fpdf/fpdf.php');

include("lib/config.php");
$q1="select * from user where username='$user'";
$run1=mysql_query($q1);
$row1=mysql_fetch_array($run1);
$su=$row1['user_id'];

class PDF_result extends FPDF {
	function __construct ($orientation = 'P', $unit = 'pt', $format = 'Letter', $margin = 40) {
		$this->FPDF($orientation, $unit, $format);
		$this->SetTopMargin($margin);
		$this->SetLeftMargin($margin);
		$this->SetRightMargin($margin);
		
		$this->SetAutoPageBreak(true, $margin);
	}
	
	/*function Header () {
	     $this->Image('logo.png',40,30,100);
		 
	}*/
	
 function Footer()
{
    //Position at 1.5 cm from bottom
    $this->SetY(-20);
    //Arial italic 8
    $this->SetFont('Arial','I',8);
    //Page number
    $this->Cell(10,15,'Generated at me',0,0,'L');
}
		
}

//$name1=$row['username'];

$pdf = new PDF_result();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetY(70);

$pdf->Image('logo.png', 40, 50, 100, 40);

$pdf->Cell(120, 13, "");
$pdf->SetFont('Arial', 'B');

$pdf->Cell(70, 13, "COMAND COLLEGE");
$pdf->Ln(20);

$pdf->Cell(120, 13, "");
$pdf->SetFont('Arial', 'B');

$pdf->Cell(70, 13, "Jail Road Sahiwal");
$pdf->Ln(20);

$pdf->Cell(120, 13, "");
$pdf->SetFont('Arial', 'B');

$pdf->Cell(70, 13, "Phone No 000-000-00 web (www.comandcollege.com.pk)");
$pdf->Ln(30);

$pdf->Cell(70, 13, "----------------------------------------------------------------------------------------------------------------------------");
$pdf->Ln(60);
$pdf->Image('logo.png', 40, 185, 100, 70);

$pdf->Cell(120, 13, "");
$pdf->SetFont('Arial', '');

//$pdf->Cell(100, 13, $name1);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(73, 13, "Student_ID :");
$pdf->SetFont('Arial', '');
$pdf->Cell(130, 13, 23, 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(73, 13, "Enrolled_In :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, 'BSC', 0, 0);

$pdf->Ln(20);
$pdf->SetFont('Arial', 'B');
$pdf->Cell(120, 13, "");

$pdf->SetFont('Arial', 'B');
$pdf->Cell(90, 13, "Student Name :");
$pdf->SetFont('Arial', '');
$pdf->Cell(110, 13, 'Zeeshan Waseem', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(90, 13, "Affiliated With :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, 'Universty', 0, 0);

$pdf->Ln(20);
$pdf->SetFont('Arial', 'B');
$pdf->Cell(120, 13, "");

$pdf->SetFont('Arial', 'B');
$pdf->Cell(90, 13, "Father Name :");
$pdf->SetFont('Arial', '');
$pdf->Cell(110, 13, 'Waseem Ahmed', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(113, 13, "Date of Admission :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, '29-17-2015', 0, 0);
$pdf->Ln(70);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(90, 13, "Student Detail :");
$pdf->Ln(15);
$pdf->Cell(70, 13, "----------------------------------------------------------------------------------------------------------------------------");
$pdf->Ln(30);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(70, 13, "Full Name :");
$pdf->SetFont('Arial', '');
$pdf->Cell(180, 13, 'Zeeshan Waseem', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(130, 13, "Father's Occupation :");
$pdf->SetFont('Arial', '');
$pdf->Cell(10, 13, 'Doctor', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(100, 13, "Guardian Name :");
$pdf->SetFont('Arial', '');
$pdf->Cell(148, 13, 'Waseem Ahmed', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(50, 13, "Gender :");
$pdf->SetFont('Arial', '');
$pdf->Cell(60, 13, 'Male', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(60, 13, "Religion :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, 'Islam', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(60, 13, "CNIC No :");
$pdf->SetFont('Arial', '');
$pdf->Cell(190, 13, '36502-1111111-3', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(80, 13, "Telephone# :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, '040-5434342', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(115, 13, "Guardian CNIC No :");
$pdf->SetFont('Arial', '');
$pdf->Cell(135, 13, '36502-1111111-3', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(55, 13, "Mobile# :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, '040-5434342', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(113, 13, "Mailing Address :");
$pdf->SetFont('Arial', '');
$pdf->Cell(125, 13, '23/u main market tariq bin ziad colony sahiwal', 0, 0);

$pdf->Ln(100);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(90, 13, "Admission Detail :");
$pdf->Ln(15);
$pdf->Cell(70, 13, "----------------------------------------------------------------------------------------------------------------------------");
$pdf->Ln(30);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(105, 13, "Admission Date :");
$pdf->SetFont('Arial', '');
$pdf->Cell(145, 13, '21-aug-2015', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(105, 13, "Enrolled Course :");
$pdf->SetFont('Arial', '');
$pdf->Cell(10, 13, 'Bsc Mathematics', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(60, 13, "Session :");
$pdf->SetFont('Arial', '');
$pdf->Cell(190, 13, '2015 - 2017', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(105, 13, "Education Level :");
$pdf->SetFont('Arial', '');
$pdf->Cell(10, 13, 'Masters', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(60, 13, "Campus :");
$pdf->SetFont('Arial', '');
$pdf->Cell(190, 13, 'Comand Sahiwal', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(120, 13, "Affiliated Institute :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, 'University of Sarghoda', 0, 0);
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(60, 13, "");
$pdf->SetFont('Arial', '');
$pdf->Cell(190, 13, '', 0, 0);

$pdf->SetFont('Arial', 'B');
$pdf->Cell(85, 13, "Course Type :");
$pdf->SetFont('Arial', '');
$pdf->Cell(100, 13, 'Semester System', 0, 0);


$pdf->Output();

?>