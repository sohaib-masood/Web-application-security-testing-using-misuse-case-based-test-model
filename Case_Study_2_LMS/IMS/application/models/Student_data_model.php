<?php
class Student_data_model extends CI_Model{
	public function DropDownList(){
		$query = $this->db->select('*')->from('student_biodata')->get()->result_array();
		return $query;
		
	}
	public function add($college_roll_number,$date,$form_serial_no,$session,$campus,$university,$degree,$course,$student_full_name,$student_father_name,
		$student_cnic,$student_father_cnic,$date_of_birth,$caste,$student_image,$father_occupation,$gender,$religion,$telephone,$mobile,$mail_address,
		$matric_roll_no,$matric_board,$matric_year,$matric_subject,$matric_total_marks,$matric_obtain_marks,$matric_devision,$inter_roll_no,$inter_board,
		$inter_year,$inter_subject,$inter_total_marks,$inter_obtain_marks,$inter_devision,$bs_board,$bs_devision,$bs_obtain_marks,$bs_roll_no,
		$bs_subject,$bs_total_marks,$bs_year,$master_board,$master_devision,$master_obtain_marks,$master_roll_no,$master_subject,$master_total_marks,
		$master_year,$other_board,$other_devision,$other_obtain_marks,$other_roll_no,$other_subject,$other_total_marks,$other_year,$complusry_subject,
		$optional_subject,$relation1,$relation2,$relation3,$relation4,$relation5,$relation6,$relative_class1,$relative_class2,$relative_class3,$relative_class4,
		$relative_class5,$relative_class6,$relative_name1,$relative_name2,$relative_name3,$relative_name4,$relative_name5,$relative_name6,$admission_status,$committee_views){
			
			$data = array(
			'is_active'=>true,
			'admission_date'=>$date,
			'form_serial_no'=>$form_serial_no,
			'session'=>$session,
			'campus'=>$campus,
			'college_roll_number'=>$college_roll_number,
			'university'=>$university,
			'level'=>$degree,
			'program'=>$course,
			'student_full_name'=>$student_full_name,
			'student_father_name'=>$student_father_name,
			'student_cnic'=>$student_cnic,
			'student_father_cnic'=>$student_father_cnic,
			'date_of_birth'=>$date_of_birth,
			'caste'=>$caste,
			'student_image'=>$student_image,
			'father_occupation'=>$father_occupation,
			'gender'=>$gender,
			'religion'=>$religion,
			'telephone'=>$telephone,
			'mobile'=>$mobile,
			'mail_address'=>$mail_address,
			
			'matric_roll_no'=>$matric_roll_no,
			'matric_board'=>$matric_board,
			'matric_year'=>$matric_year,
			'matric_subject'=>$matric_subject,
			'matric_total_marks'=>$matric_total_marks,
			'matric_obtain_marks'=>$matric_obtain_marks,
			'matric_devision'=>$matric_devision,
			
			'inter_roll_no'=>$inter_roll_no,
			'inter_board'=>$inter_board,
			'inter_year'=>$inter_year,
			'inter_subject'=>$inter_subject,
			'inter_total_marks'=>$inter_total_marks,
			'inter_obtain_marks'=>$inter_obtain_marks,
			'inter_devision'=>$inter_devision,
			
			'bs_roll_no'=>$bs_roll_no,
			'bs_board'=>$bs_board,
			'bs_year'=>$bs_year,
			'bs_subject'=>$bs_subject,
			'bs_total_marks'=>$bs_total_marks,
			'bs_obtain_marks'=>$bs_obtain_marks,
			'bs_devision'=>$bs_devision,
			
			'master_roll_no'=>$master_roll_no,
			'master_board'=>$master_board,
			'master_year'=>$master_year,
			'master_subject'=>$master_subject,
			'master_total_marks'=>$master_total_marks,
			'master_obtain_marks'=>$master_obtain_marks,
			'master_devision'=>$master_devision,
			
			'other_roll_no'=>$other_roll_no,
			'other_board'=>$other_board,
			'other_year'=>$other_year,
			'other_subject'=>$other_subject,
			'other_total_marks'=>$other_total_marks,
			'other_obtain_marks'=>$other_obtain_marks,
			'other_devision'=>$other_devision,
			
			'complusry_subject'=>$complusry_subject,
			'optional_subject'=>$optional_subject,
			
			'relation1'=>$relation1,
			'relation2'=>$relation2,
			'relation3'=>$relation3,
			'relation4'=>$relation4,
			'relation5'=>$relation5,
			'relation6'=>$relation6,
			
			'relative_class1'=>$relative_class1,
			'relative_class2'=>$relative_class2,
			'relative_class3'=>$relative_class3,
			'relative_class4'=>$relative_class4,
			'relative_class5'=>$relative_class5,
			'relative_class6'=>$relative_class6,
			
			'relative_name1'=>$relative_name1,
			'relative_name2'=>$relative_name2,
			'relative_name3'=>$relative_name3,
			'relative_name4'=>$relative_name4,
			'relative_name5'=>$relative_name5,
			'relative_name6'=>$relative_name6,
			
			'admission_status'=>$admission_status,
			'committee_views'=>$committee_views
			);
			
			$this->db->insert('student_detail',$data);
			return $this->db->insert_id();
			
		}
		public function highest_id(){
			$data = $this->db->select_max('id', 'row_id')->from('student_detail')->get()->result();
			return $data;
		}
		public function show_data($id){
			$data = $this->db->select('*')->from('student_detail')->where('id', $row_id)->get()->result_array();
			return $data;
		}
		/*public function show_result($id){
			$query= $this->db->select('*')->from('student_detail')->where('id', $id)->get()->result_array();
			return $query;
			
			
		}*/
		public function GetSession(){
			$query = $this->db->select('*')->from('sessions')->where('is_active', '1')->get()->result_array();
			return $query;
		}
		public function search_key($edit_roll_number){
				$query = $this->db->select('*')->from('student_detail')->where('id', $edit_roll_number)->get()->result_array();  
				return $query;
	}
	public function get_records($id){
		$query = $this->db->select('*')->from('student_detail')->where('id', $id)->get()->result_array();
		return $query;
	}
	public function getStdImage($id){
		$result = $this->db->select('student_image')->from('student_detail')->where('id', $id)->get()->result();
		return $result[0]->student_image;
	}
	public function update_record($menu_id,$data){
		$this->db->where('id',$menu_id);
	    $this->db->update('student_detail',$data); 
	    return $data; 
		}
		public function updateStudentData($id,$data){
		$this->db->where('id',$id);
	    $this->db->update('student_detail',$data); 
	    return $data; 
		}
		
		public function show_list(){
		$query = $this->db->select('*')->from('student_detail')->get()->result_array();
		return $query;
		}
	public function del($id){
		$query = $this->db->select('*')->from('student_detail')->where('id', $id)->get()->result_array();
		if( $query ){
			 	if(file_exists(STUDENT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY.$query[0]['student_image']))
				unlink(STUDENT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY_WITH_FORWARD_SLASH.$query[0]['student_image']);
				$this->db->delete('student_detail', array('id' => $id));
				$this->db->delete('student_fee_structure', array('student_id' => $id));
				return true;		
		}
		return false;
	}
	public function getTotalRowsCount(){
		return $this->db->count_all_results('student_detail');
		}
	public function page_pagination($offset){
		$data = $this->db->select('*')->from('student_detail')->limit(3,$offset)->get()->result_array();
		return $data;
	}
	public function getRecordsByPagination($per_page, $offset){
		$this->db->select('sd.*, pd.program_name as program_name');
		$this->db->join('program_detail as pd', 'sd.program = pd.id', 'inner');
		return $this->db->order_by('date_last_updated','desc')->get('student_detail as sd',$per_page, $offset)->result_array();
	}
	public function add_fee($student_id, $income_head_id,$payment_period_in_month,$amount_period,$fee_due_after_months, $program_type_components_id){
		$data = array(
			'student_id' =>$student_id,
			'income_head_id'=>$income_head_id,
			'payment_period_id'=>$payment_period_in_month,
			'amount_period'=>$amount_period,
			'fee_due_after_id'=>$fee_due_after_months,
			'program_type_components_id' => $program_type_components_id,
			'is_active'=>true
		);
		$this->db->insert('student_fee_structure',$data);
		
	}
	public function multi_del($single_list){ 
		$query = 'delete from student_detail where id = ' . $single_list;
		$this->db->query($query);		
	}
	public function getStudentDetailByStudentId($id){
		$this->db->select('sd.*, u.uni_name');
		$this->db->from('student_detail as sd');
		$this->db->join('university as u', 'sd.university = u.id', 'inner');
		$this->db->where('sd.id', $id);
		return $this->db->get()->result();
	}
	public function getSessionData($id){
		$this->db->select('sd.*, u.name');
		$this->db->from('student_detail as sd');
		$this->db->join('sessions as u', 'sd.session = u.id', 'inner');
		$this->db->where('sd.id', $id);
		return $this->db->get()->result();
		
	}	
	public function getFeeData($id){
		$data = $this->db->select('*')->from('student_fee_structure')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function maximum_id(){
			$data = $this->db->select_max('id', 'row_id')->from('program_detail')->get()->result();
			return $data;
			}
	public function getProgram($id){
		$data = $this->db->select('*')->from('program_fee_structure')->where('program_id', $id)->get()->result_array();
		return $data;
	}
	public function Program($id){				
		$data = $this->db->select('*')->from('program_detail')->where('id', $id)->get()->result_array();		
		return $data;
	}
	public function getStudentDetailsById($id){
		$this->db->select('sd.*, s.name as session_name, u.uni_name as university_name, p.program_name as program_name')->from('student_detail as sd');
		$this->db->join('university as u', 'sd.university = u.id', 'inner');
		$this->db->join('program_detail as p', 'sd.program = p.id', 'inner');
		$this->db->join('sessions as s', 'sd.session = s.id', 'inner');
		return $this->db->where('sd.id', $id)->get()->result();
	}
	public function getStudentFeeStructure($student_id){
		return $this->db->select('*')->from('student_fee_structure')->where('student_id', $student_id)->get()->result();
	}
	public function deleteStudentFeeStructure($student_id){
		$this->db->where('student_id', $student_id);
		$this->db->delete('student_fee_structure');
		$this->db->where('student_id', $student_id);
		$this->db->delete('generated_student_fee_structure');
	}
	public function update($student_id,$college_roll_number,$date,$form_serial_no,$session,$campus,$university,$degree,$course,$student_full_name,$student_father_name,
		$student_cnic,$student_father_cnic,$date_of_birth,$caste,$student_image,$father_occupation,$gender,$religion,$telephone,$mobile,$mail_address,
		$matric_roll_no,$matric_board,$matric_year,$matric_subject,$matric_total_marks,$matric_obtain_marks,$matric_devision,$inter_roll_no,$inter_board,
		$inter_year,$inter_subject,$inter_total_marks,$inter_obtain_marks,$inter_devision,$bs_board,$bs_devision,$bs_obtain_marks,$bs_roll_no,
		$bs_subject,$bs_total_marks,$bs_year,$master_board,$master_devision,$master_obtain_marks,$master_roll_no,$master_subject,$master_total_marks,
		$master_year,$other_board,$other_devision,$other_obtain_marks,$other_roll_no,$other_subject,$other_total_marks,$other_year,$complusry_subject,
		$optional_subject,$relation1,$relation2,$relation3,$relation4,$relation5,$relation6,$relative_class1,$relative_class2,$relative_class3,$relative_class4,
		$relative_class5,$relative_class6,$relative_name1,$relative_name2,$relative_name3,$relative_name4,$relative_name5,$relative_name6,$admission_status,$committee_views){
			
		$data = array(
			'is_active'=>true,
			'admission_date'=>$date,
			'form_serial_no'=>$form_serial_no,
			'session'=>$session,
			'campus'=>$campus,
			'college_roll_number'=>$college_roll_number,
			'university'=>$university,
			'level'=>$degree,
			'program'=>$course,
			'student_full_name'=>$student_full_name,
			'student_father_name'=>$student_father_name,
			'student_cnic'=>$student_cnic,
			'student_father_cnic'=>$student_father_cnic,
			'date_of_birth'=>$date_of_birth,
			'caste'=>$caste,
			'father_occupation'=>$father_occupation,
			'gender'=>$gender,
			'religion'=>$religion,
			'telephone'=>$telephone,
			'mobile'=>$mobile,
			'mail_address'=>$mail_address,
			
			'matric_roll_no'=>$matric_roll_no,
			'matric_board'=>$matric_board,
			'matric_year'=>$matric_year,
			'matric_subject'=>$matric_subject,
			'matric_total_marks'=>$matric_total_marks,
			'matric_obtain_marks'=>$matric_obtain_marks,
			'matric_devision'=>$matric_devision,
			
			'inter_roll_no'=>$inter_roll_no,
			'inter_board'=>$inter_board,
			'inter_year'=>$inter_year,
			'inter_subject'=>$inter_subject,
			'inter_total_marks'=>$inter_total_marks,
			'inter_obtain_marks'=>$inter_obtain_marks,
			'inter_devision'=>$inter_devision,
			
			'bs_roll_no'=>$bs_roll_no,
			'bs_board'=>$bs_board,
			'bs_year'=>$bs_year,
			'bs_subject'=>$bs_subject,
			'bs_total_marks'=>$bs_total_marks,
			'bs_obtain_marks'=>$bs_obtain_marks,
			'bs_devision'=>$bs_devision,
			
			'master_roll_no'=>$master_roll_no,
			'master_board'=>$master_board,
			'master_year'=>$master_year,
			'master_subject'=>$master_subject,
			'master_total_marks'=>$master_total_marks,
			'master_obtain_marks'=>$master_obtain_marks,
			'master_devision'=>$master_devision,
			
			'other_roll_no'=>$other_roll_no,
			'other_board'=>$other_board,
			'other_year'=>$other_year,
			'other_subject'=>$other_subject,
			'other_total_marks'=>$other_total_marks,
			'other_obtain_marks'=>$other_obtain_marks,
			'other_devision'=>$other_devision,
			
			'complusry_subject'=>$complusry_subject,
			'optional_subject'=>$optional_subject,
			
			'relation1'=>$relation1,
			'relation2'=>$relation2,
			'relation3'=>$relation3,
			'relation4'=>$relation4,
			'relation5'=>$relation5,
			'relation6'=>$relation6,
			
			'relative_class1'=>$relative_class1,
			'relative_class2'=>$relative_class2,
			'relative_class3'=>$relative_class3,
			'relative_class4'=>$relative_class4,
			'relative_class5'=>$relative_class5,
			'relative_class6'=>$relative_class6,
			
			'relative_name1'=>$relative_name1,
			'relative_name2'=>$relative_name2,
			'relative_name3'=>$relative_name3,
			'relative_name4'=>$relative_name4,
			'relative_name5'=>$relative_name5,
			'relative_name6'=>$relative_name6,
			
			'admission_status'=>$admission_status,
			'committee_views'=>$committee_views
		);
		if($student_image){
			$data['student_image'] = $student_image;
		}
		$this->db->where('id', $student_id);
		$this->db->update('student_detail',$data);
		
	}
	public function getFilteredStudents($parameters){
		$this->db->select('sd.*, pd.program_name as program_name');
		$this->db->join('program_detail as pd', 'sd.program = pd.id', 'inner');
		$this->db->where($parameters);
		return $this->db->order_by('date_last_updated','desc')->get('student_detail as sd')->result_array();
		//echo $this->db->last_query();
	}
	
	
	public function getFeeInfo($id){
		$data=$this->db->select('g.*, i.description as income_head_description')->from('generated_student_fee_structure as g')->join('income_heads as i', 'g.income_head_id = i.id', 'left' )->where('g.student_id',$id)->order_by('due_date', 'asc')->order_by('i.id', 'asc')->get()->result_array();
		//var_dump($data);die();
		return $data;
	}
	public function receivedFeeInfo($id){
		$data=$this->db->select('*')->from('voucher')->where('student_id',$id)->get()->result_array();
		return $data;	
	}
	public function totalFeePackage($id){	
	
		$fee = $this->db->select('SUM(amount_pending) as amount_pending')->from('generated_student_fee_structure')->where('student_id', $id)->get()->result_array();
		return $fee[0]['amount_pending'];
		}
		public function totalSemesterFeePackage($program_component_id,$id){	
		//echo $id;die();
		$fee = $this->db->select('SUM(amount_pending) as amount_pending')->from('generated_student_fee_structure')->where('program_type_components_id', $program_component_id)->where('student_id', $id)->get()->result_array();
		return $fee[0]['amount_pending'];
		}
		
	public function totalPaid($id){
		$paid = $this->db->select('SUM(voucher_amount) as voucher_amount')->from('voucher')->where('student_id', $id)->get()->result_array();
		return $paid[0]['voucher_amount'];
	}
	public function totalPending($id){
		return ($this->totalFeePackage($id) - $this->totalPaid($id) - $this->getStudentPaidDiscount($id));
	}
	public function studentDecidedAmountByHeads($id){
		$result = $this->db->select('i.id as generated_income_head_id, i.name as income_head_name, SUM(g.amount_pending) as total_amount_pending')->from('student_detail as s')->join('generated_student_fee_structure as g', 's.id = g.student_id', 'left')->join('income_heads as i', 'g.income_head_id = i.id', 'left')->where('s.id', $id)->group_by('i.id', 'asc')->get()->result();
		return $result;
		/*var_dump($result);
		die();*/
	}
	public function studentReceivedAmountByHeads($id){
		$result = $this->db->select('i.id as received_income_head_id, i.name as income_head_name, SUM(r.amount) as total_amount_received')->from('student_detail as s')->join('received_payment_record as r', 'r.student_id = s.id', 'left')->join('income_heads as i', 'r.income_head_id = i.id', 'left')->where('s.id', $id)->group_by('i.id', 'asc')->get()->result();		
		//var_dump($result);
		return $result;
	}
	public function insertVoucher($generated_date,$student_id,$voucher_amount,$comments,$voucher_discount){
		$data=array(
			'no_of_time_generated'=>1,
			'generated_date'=>$generated_date,
			'student_id'=>$student_id,
			'voucher_amount'=>$voucher_amount,
			'comments'=>$comments,
			'voucher_discount' => $voucher_discount,
		);
		$this->db->insert('voucher',$data);
		return $this->db->insert_id();
	}
	public function insertReceivedFee($voucher_no,$generated_date,$student_id,$amount_received,$income_head_id,$received_by){
		$data=array(
			'voucher_no'=>$voucher_no,
			'transaction_date'=>$generated_date,
			'student_id'=>$student_id,
			'income_head_id'=>$income_head_id,
			'amount'=>$amount_received,
			'received_by'=>$received_by
		);
		$this->db->insert('received_payment_record',$data);		
	}
	public function generatedFeeData($student_id,$amount_pending,$income_head_id,$generated_date){
		
		$data=array(
		'student_id'=>$student_id,
		'amount_pending'=>$amount_pending,
		'income_head_id'=>$income_head_id,
		'due_date'=>$generated_date
		
		);
		$this->db->insert('generated_student_fee_structure',$data);
	}
	public function insertGeneratedFeeRow($student_id, $income_head_id, $amount_pending, $due_date, $program_type_component){
		$data=array(
			'student_id'=>$student_id,
			'amount_pending'=>$amount_pending,
			'income_head_id'=>$income_head_id,
			'due_date'=>$due_date,
			'program_type_components_id'=>$program_type_component		
		); 
		$this->db->insert('generated_student_fee_structure',$data);
	}	
	public function getStudentPaidDiscount($id){
		$result = $this->db->select('SUM(voucher_discount) as voucher_discount')->from('voucher')->where('student_id', $id)->get()->result();
		return $result[0]->voucher_discount;
	}
	public function voucherFeeInfo($id){		
		$this->db->select('*');
		$this->db->from('income_heads');
		$this->db->join('received_payment_record', 'received_payment_record.income_head_id = income_heads.id');
		$this->db->where('received_payment_record.student_id',$id);
 		$query = $this->db->get()->result_array();
		return $query;
	}
	
	public function totalFeeReceive($id){		
		$fee = $this->db->select('SUM(amount) as amount')->from('received_payment_record')->where('student_id', $id)->get()->result_array();
		return $fee[0]['amount'];
	}

	public function getStudentProgramTotalDuration($student_id){
		$result = $this->db->select('pt.total_duration_in_months as total_program_duration')->from('student_detail as s')->join('program_detail as pd', 's.program = pd.id', 'inner')->join('program_type as pt', 'pd.program_type = pt.id', 'inner')->where('s.id', $student_id)->get()->result();
		return $result[0]->total_program_duration;
	}
	public function getStudentFeeStructureWithDetails($student_id){
		return $this->db->select('sfs.*, pp.payment_period_in_month')->from('student_fee_structure as sfs')->join('payment_period as pp', 'sfs.payment_period_id = pp.id', 'inner')->where('sfs.student_id', $student_id)->get()->result();
	}
	public function getStudentSessionStartDate($student_id){
		$result = $this->db->select('s.start_date as start_date')->from('student_detail as sd')->join('sessions as s', 'sd.session = s.id')->where('sd.id', $student_id)->get()->result();
		return $result[0]->start_date;
	}
	public function getProgramComponentsByStudentId($student_id){
		$result = $this->db->select('ptc.*')->from('student_detail as sd')->join('program_detail as pd', 'sd.program = pd.id', 'inner')->join('program_type as pt', 'pd.program_type = pt.id', 'inner')->join('program_type_components as ptc', 'ptc.program_type_id = pt.id', 'inner')->where('sd.id', $student_id)->order_by('ptc.internal_sort_order')->get()->result();		
		return $result;		
	}
	public function getStudentCurrentProgramComponent($student_id){
		//NEED TO UPDATE THIS FUNCTION
		$result = $this->db->select('ptc.id as id')->join('program_detail as pd', 'sd.program = pd.id', 'inner')->join('program_type as pt', 'pd.program_type = pt.id', 'inner')->join('program_type_components as ptc', 'ptc.program_type_id = pt.id', 'inner')->where('sd.id', $student_id)->order_by('ptc.internal_sort_order')->get('student_detail as sd', 1, 0)->result();		
		return $result[0]->id;	
	}
	function searchStd($search_value,$keyword){
		$this->db->select('sd.*, s.name as session_name, u.uni_name as university_name, p.program_name as program_name')->from('student_detail as sd');
		$this->db->join('university as u', 'sd.university = u.id', 'inner');
		$this->db->join('program_detail as p', 'sd.program = p.id', 'inner');
		$this->db->join('sessions as s', 'sd.session = s.id', 'inner');
		return $this->db->where('sd.'.$search_value,$keyword)->get()->result_array();
	
	}
	function isStudentUpdatable($student_id){
		return $this->db->from('voucher')->where('student_id', $student_id)->count_all_results();
	}
	public function getOption(){
		$query = $this->db->select('*')->from('options')->where('tag', 'deactivate_reason')->get()->result_array();
		return $query;
		
	}
	public function getProgramLevelId($student_id){
		$query = $this->db->select('*')->from('student_detail')->where('id', $student_id)->get()->result_array();
		return $query;
		
	}
	public function getStudentProgramId($id){
		$query = $this->db->select('program_component_id')->from('student_program_components')->where('student_id', $id)->get()->result_array();
		return $query;
		
	}
	
	public function addSemester($student_id,$semester){
		
		$data=array(
		
		'student_id'=>$student_id,
		'program_component_id'=>$semester,
		'is_active'=>true
		);
		//var_dump($data);die();
		$this->db->insert('student_program_components',$data);
	}
	
}
?>