<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Student extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('university_model');
		$this->load->library('pagination');
		$this->load->model('student_data_model');
		$this->load->model('program_detail_model');
		$this->load->model('general_model');
		$this->load->model('payment_heads_model');
		$this->load->model('campus_model');
		$this->load->model('income_model');
	}
	public function index(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$config['base_url'] = basic_url('student/index');
			$config['total_rows'] = $this->student_data_model->getTotalRowsCount();
			$config['per_page'] = PER_PAGE_ITEMS;
			$config['num_links'] = 10;
			$config['uri_segment'] = 3;
			$config['full_tag_open'] = '<div class="pagination pagination-centered"><ul>';
			$config['full_tag_close'] = '</ul></div>';		
			$config['num_tag_open'] = '<li>';
			$config['num_tag_close'] = '</li>';				
			$config['cur_tag_open'] = '<li class="active"><a href="#">';
			$config['cur_tag_close'] = '</a></li>';
			$config['prev_tag_open'] = '<li>';
			$config['prev_tag_close'] = '</li>';				
			$config['next_tag_open'] = '<li>';
			$config['next_tag_close'] = '</li>';
			
			$data['result_data'] = $this->student_data_model->getRecordsByPagination($config['per_page'], $this->uri->segment(3));
			$data['university_name']= $this->university_model->getRecords();
			
			$this->pagination->initialize($config);
			$this->load->view('students_components/student',$data);			
		}
		else{
			redirect('dashboard');
		}
	}
	
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->student_data_model->del($id);
			$this->session->set_flashdata('success_msg', 'Student record deleted successfully.');
			redirect('student');
		}
		else{
			redirect('dashboard');
		}	
	}
	function addStudent(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$data['std_session']= $this->student_data_model->GetSession();
			$data['university_name']= $this->university_model->getRecords();
			$data['admission_status'] = $this->general_model->getAdmissionStatus();
			$data['campus'] = $this->campus_model->getAllCampuses();
			$this->load->view('students_components/add_Student',$data);	
		}
		else{
			redirect('dashboard');				
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
		
			$date = $this->input->post('date');
			$form_serial_no = $this->input->post('form_serial_no');
			$session = $this->input->post('session');
			$campus = $this->input->post('campus');
			$college_roll_number =$this->input->post('college_roll_number');
			$university = $this->input->post('university');
			$degree = $this->input->post('degree');
			$course = $this->input->post('course');
			$student_full_name = $this->input->post('student_full_name');
			$student_father_name = $this->input->post('student_father_name');
			$student_cnic = $this->input->post('student_cnic');
			$student_father_cnic = $this->input->post('student_father_cnic');
			$date_of_birth = $this->input->post('date_of_birth');
			$caste = $this->input->post('caste');
			$student_image = $this->input->post('student_image');
			$father_occupation = $this->input->post('father_occupation');
			$gender = $this->input->post('gender');
			$religion = $this->input->post('religion');
			$telephone = $this->input->post('telephone');
			$mobile = $this->input->post('mobile');
			$mail_address = $this->input->post('mail_address');
			
			$matric_roll_no = $this->input->post('matric_roll_no');
			$matric_board = $this->input->post('matric_board');
			$matric_year = $this->input->post('matric_year');
			$matric_subject = $this->input->post('matric_subject');
			$matric_total_marks = $this->input->post('matric_total_marks');
			$matric_obtain_marks = $this->input->post('matric_obtain_marks');
			$matric_devision = $this->input->post('matric_devision');
			
			$inter_roll_no = $this->input->post('inter_roll_no');
			$inter_board = $this->input->post('inter_board');
			$inter_year = $this->input->post('inter_year');
			$inter_subject = $this->input->post('inter_subject');
			$inter_total_marks = $this->input->post('inter_total_marks');
			$inter_obtain_marks = $this->input->post('inter_obtain_marks');
			$inter_devision = $this->input->post('inter_devision');
			
			$bs_roll_no = $this->input->post('bs_roll_no');
			$bs_board = $this->input->post('bs_board');
			$bs_year = $this->input->post('bs_year');
			$bs_subject = $this->input->post('bs_subject');
			$bs_total_marks = $this->input->post('bs_total_marks');
			$bs_obtain_marks = $this->input->post('bs_obtain_marks');
			$bs_devision = $this->input->post('bs_devision');
			
			$master_roll_no = $this->input->post('master_roll_no');
			$master_board = $this->input->post('master_board');
			$master_year = $this->input->post('master_year');
			$master_subject = $this->input->post('master_subject');
			$master_total_marks = $this->input->post('master_total_marks');
			$master_obtain_marks = $this->input->post('master_obtain_marks');
			$master_devision = $this->input->post('master_devision');
			
			$other_roll_no = $this->input->post('other_roll_no');
			$other_board = $this->input->post('other_board');
			$other_year = $this->input->post('other_year');
			$other_subject = $this->input->post('other_subject');
			$other_total_marks = $this->input->post('other_total_marks');
			$other_obtain_marks = $this->input->post('other_obtain_marks');
			$other_devision = $this->input->post('other_devision');
			
			$complusry_subject = $this->input->post('complusry_subject');
			$optional_subject = $this->input->post('optional_subject');
			
			$relative_name1 = $this->input->post('relative_name1');
			$relative_name2 = $this->input->post('relative_name2');
			$relative_name3 = $this->input->post('relative_name3');
			$relative_name4 = $this->input->post('relative_name4');
			$relative_name5 = $this->input->post('relative_name5');
			$relative_name6 = $this->input->post('relative_name6');
			
			$relation1 = $this->input->post('relation1');
			$relation2 = $this->input->post('relation2');
			$relation3 = $this->input->post('relation3');
			$relation4 = $this->input->post('relation4');
			$relation5 = $this->input->post('relation5');
			$relation6 = $this->input->post('relation6');
			
			$relative_class1 = $this->input->post('relative_class1');
			$relative_class2 = $this->input->post('relative_class2');
			$relative_class3 = $this->input->post('relative_class3');
			$relative_class4 = $this->input->post('relative_class4');
			$relative_class5 = $this->input->post('relative_class5');
			$relative_class6 = $this->input->post('relative_class6');
			
			$admission_status = $this->input->post('admission_status');
			$committee_views = $this->input->post('committee_views');
			//if( ($uploaded_file_name = ($this->do_upload($_FILES) ) == "" || $uploaded_file_name = $this->do_upload($_FILES) ) != ""){
			$uploaded_file_name = ($this->do_upload($_FILES) );
			$new_student_id = $this->student_data_model->add($college_roll_number,$date,$form_serial_no,$session,$campus,$university,$degree,$course,$student_full_name,$student_father_name, $student_cnic,$student_father_cnic,$date_of_birth,$caste,$uploaded_file_name,$father_occupation,$gender,$religion,$telephone,$mobile,$mail_address,$matric_roll_no,$matric_board,$matric_year,$matric_subject,$matric_total_marks,$matric_obtain_marks,$matric_devision,$inter_roll_no,$inter_board,
			$inter_year,$inter_subject,$inter_total_marks,$inter_obtain_marks,$inter_devision,$bs_board,$bs_devision,$bs_obtain_marks,$bs_roll_no,
			$bs_subject,$bs_total_marks,$bs_year,$master_board,$master_devision,$master_obtain_marks,$master_roll_no,$master_subject,$master_total_marks,
			$master_year,$other_board,$other_devision,$other_obtain_marks,$other_roll_no,$other_subject,$other_total_marks,$other_year,$complusry_subject,
			$optional_subject,$relation1,$relation2,$relation3,$relation4,$relation5,$relation6,$relative_class1,$relative_class2,$relative_class3,$relative_class4,
			$relative_class5,$relative_class6,$relative_name1,$relative_name2,$relative_name3,$relative_name4,$relative_name5,$relative_name6,$admission_status,$committee_views);
			//$student_id=$this->db->insert_id();
			 //$student_id=294;
			//$data['program_level']=$this->student_data_model->getProgramLevelId($new_student_id);
			//$program=$data['program_level'][0]['level'];
			$student_id=$new_student_id;
			$program=$this->input->post('degree');
			$data['program_level_part']=$this->program_detail_model->getProgramFirstPart($program);
			$semester=$data['program_level_part'][0]['id'];
			//echo $program."<br>"; echo $semester;die();
			$this->student_data_model->addSemester($student_id,$semester);
			$this->session->set_flashdata('last_student_id', $new_student_id);
			$this->session->set_flashdata('success_msg', 'Student Bio data added successfully');
			$this->session->set_flashdata('info_msg', 'Define student Fee Structure below.');
			redirect('student/defineFeePackage/'.$new_student_id);
		}
		else{
			redirect('dashboard');	
			
		}	
	}
	public function do_upload($files){
		$allowedExts = array("gif", "jpeg", "JPG", "jpg", "png");
		$temp = explode(".", $files["student_image"]["name"]);
		$extension = end($temp);
		if ((($files["student_image"]["type"] == "image/gif")
			|| ($files["student_image"]["type"] == "image/jpeg")
			|| ($files["student_image"]["type"] == "image/jpg")
			|| ($files["student_image"]["type"] == "image/pjpeg")
			|| ($files["student_image"]["type"] == "image/x-png")
			|| ($files["student_image"]["type"] == "image/png"))
			&& ($files["student_image"]["size"] < UPLOAD_IMAGE_FILE_SIZE)
			&& in_array($extension, $allowedExts)){
			if ($files["student_image"]["error"] > 0){
				return "";
			}
		  		else{				
					$location = STUDENT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY;
					if (file_exists($location . $files["student_image"]["name"])){
						$files["student_image"]["name"] = makeNewValidFileName($location, $files["student_image"]["name"]);
						move_uploaded_file($files["student_image"]["tmp_name"],
						$location . $files["student_image"]["name"]);	
						return $files["student_image"]["name"];
					}
					else{
						move_uploaded_file($files["student_image"]["tmp_name"], $location . $files["student_image"]["name"]);	
						return $files["student_image"]["name"];		  
			  	}
			}
		}
		else{
			return "";
		}		
	}
	public function editStudentDetails($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($id==""||$id<=0){
				$this->load->view('students_components/update_student',$data);
			}
			else{
			$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
			$data['student_id'] = $id;
			$data['university']= $this->university_model->getRecords();
			$data['admission_status'] = $this->general_model->getAdmissionStatus();
			$data['campus'] = $this->campus_model->getAllCampuses();
			
			$university_id = $data['student_detail'][0]->university;
			$level_id = $data['student_detail'][0]->level;
			$program_id = $data['student_detail'][0]->program;
	
			if($university_id != ""){
				$data['levels'] = $this->program_detail_model->getLevelsByUniversity($university_id);
			}
			if($university_id != "" && $level_id != ""){
				$data['programs'] = $this->program_detail_model->getProgramByUniversityAndLevel($university_id, $level_id); 
 			}
			if($program_id != ""){
				$data['sessions'] = $this->program_detail_model->getOfferedInSessions($program_id);
			}
			$data['is_student_updatable'] = $this->student_data_model->isStudentUpdatable($id);
			$this->load->view('students_components/update_student',$data);
		}
		}
		else{
			redirect('dashboard');
		}
	}
	public function update(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if(isset($_POST)){			
				$date = $this->input->post('date');
				$form_serial_no = $this->input->post('form_serial_no');
				$session = $this->input->post('session');
				$campus = $this->input->post('campus');
				$college_roll_number =$this->input->post('college_roll_number');
				$university = $this->input->post('university');
				$degree = $this->input->post('degree');
				$course = $this->input->post('course');
				$student_full_name = $this->input->post('student_full_name');
				$student_father_name = $this->input->post('student_father_name');
				$student_cnic = $this->input->post('student_cnic');
				$student_father_cnic = $this->input->post('student_father_cnic');
				$date_of_birth = $this->input->post('date_of_birth');
				$caste = $this->input->post('caste');
				$student_image = $this->input->post('student_image');
				$father_occupation = $this->input->post('father_occupation');
				$gender = $this->input->post('gender');
				$religion = $this->input->post('religion');
				$telephone = $this->input->post('telephone');
				$mobile = $this->input->post('mobile');
				$mail_address = $this->input->post('mail_address');
				
				$matric_roll_no = $this->input->post('matric_roll_no');
				$matric_board = $this->input->post('matric_board');
				$matric_year = $this->input->post('matric_year');
				$matric_subject = $this->input->post('matric_subject');
				$matric_total_marks = $this->input->post('matric_total_marks');
				$matric_obtain_marks = $this->input->post('matric_obtain_marks');
				$matric_devision = $this->input->post('matric_devision');
				
				$inter_roll_no = $this->input->post('inter_roll_no');
				$inter_board = $this->input->post('inter_board');
				$inter_year = $this->input->post('inter_year');
				$inter_subject = $this->input->post('inter_subject');
				$inter_total_marks = $this->input->post('inter_total_marks');
				$inter_obtain_marks = $this->input->post('inter_obtain_marks');
				$inter_devision = $this->input->post('inter_devision');
				
				$bs_roll_no = $this->input->post('bs_roll_no');
				$bs_board = $this->input->post('bs_board');
				$bs_year = $this->input->post('bs_year');
				$bs_subject = $this->input->post('bs_subject');
				$bs_total_marks = $this->input->post('bs_total_marks');
				$bs_obtain_marks = $this->input->post('bs_obtain_marks');
				$bs_devision = $this->input->post('bs_devision');
				
				$master_roll_no = $this->input->post('master_roll_no');
				$master_board = $this->input->post('master_board');
				$master_year = $this->input->post('master_year');
				$master_subject = $this->input->post('master_subject');
				$master_total_marks = $this->input->post('master_total_marks');
				$master_obtain_marks = $this->input->post('master_obtain_marks');
				$master_devision = $this->input->post('master_devision');
				
				$other_roll_no = $this->input->post('other_roll_no');
				$other_board = $this->input->post('other_board');
				$other_year = $this->input->post('other_year');
				$other_subject = $this->input->post('other_subject');
				$other_total_marks = $this->input->post('other_total_marks');
				$other_obtain_marks = $this->input->post('other_obtain_marks');
				$other_devision = $this->input->post('other_devision');
				
				$complusry_subject = $this->input->post('complusry_subject');
				$optional_subject = $this->input->post('optional_subject');
				
				$relative_name1 = $this->input->post('relative_name1');
				$relative_name2 = $this->input->post('relative_name2');
				$relative_name3 = $this->input->post('relative_name3');
				$relative_name4 = $this->input->post('relative_name4');
				$relative_name5 = $this->input->post('relative_name5');
				$relative_name6 = $this->input->post('relative_name6');
				
				$relation1 = $this->input->post('relation1');
				$relation2 = $this->input->post('relation2');
				$relation3 = $this->input->post('relation3');
				$relation4 = $this->input->post('relation4');
				$relation5 = $this->input->post('relation5');
				$relation6 = $this->input->post('relation6');
				
				$relative_class1 = $this->input->post('relative_class1');
				$relative_class2 = $this->input->post('relative_class2');
				$relative_class3 = $this->input->post('relative_class3');
				$relative_class4 = $this->input->post('relative_class4');
				$relative_class5 = $this->input->post('relative_class5');
				$relative_class6 = $this->input->post('relative_class6');
				
				$admission_status = $this->input->post('admission_status');
				$committee_views = $this->input->post('committee_views');
				$student_id = $this->input->post('student_id');

				if ($_FILES['student_image']['size'] == 0 && $_FILES['student_image']['error'] == 0)
				{
					$uploaded_file_name = false;
				}
				else{
					$uploaded_file_name = ($this->do_upload($_FILES) );
				}
				$this->student_data_model->update($student_id, $college_roll_number,$date,$form_serial_no,$session,$campus,$university,$degree,$course,$student_full_name,$student_father_name, $student_cnic,$student_father_cnic,$date_of_birth,$caste,$uploaded_file_name,$father_occupation,$gender,$religion,$telephone,$mobile,$mail_address,$matric_roll_no,$matric_board,$matric_year,$matric_subject,$matric_total_marks,$matric_obtain_marks,$matric_devision,$inter_roll_no,$inter_board,
				$inter_year,$inter_subject,$inter_total_marks,$inter_obtain_marks,$inter_devision,$bs_board,$bs_devision,$bs_obtain_marks,$bs_roll_no,
				$bs_subject,$bs_total_marks,$bs_year,$master_board,$master_devision,$master_obtain_marks,$master_roll_no,$master_subject,$master_total_marks,
				$master_year,$other_board,$other_devision,$other_obtain_marks,$other_roll_no,$other_subject,$other_total_marks,$other_year,$complusry_subject,
				$optional_subject,$relation1,$relation2,$relation3,$relation4,$relation5,$relation6,$relative_class1,$relative_class2,$relative_class3,$relative_class4,
				$relative_class5,$relative_class6,$relative_name1,$relative_name2,$relative_name3,$relative_name4,$relative_name5,$relative_name6,$admission_status,$committee_views);
												
				$this->session->set_flashdata('success_msg', 'Student Bio data updated successfully');
				$id=$student_id;
				redirect('student/viewStudent/'.$id);
				
			}
		}
		else{
			redirect('dashboard');	
			
		}
	}	
	public function multi_delete($id_list = ""){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$id_list = $this->input->post('id_list');
			$id_list = substr($id_list, 0, strlen($id_list)-1);
			$id_list = explode('_', $id_list);
			foreach($id_list as $single_list){
				$this->student_data_model->del($single_list);
			}
			$this->session->set_flashdata('success_msg', 'Students record deleted successfully.');
		}
		else
			redirect('dashboard');
     }	
	function search(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$edit_roll_number    =   $this->input->post('edit_roll_number');
			$data['result_data'] = $this->student_data_model->search_key($edit_roll_number);
			if($data['result_data']){
				$data ['row_id'] = $this->student_data_model->highest_id();
				$id=$data['row_id'][0]->row_id;
				$data['income_head'] = $this->income_model->getRecords();
				$data['program_type'] = $this->program_detail_model->GetProgramType();
				$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
				$data['amount'] = $this->program_detail_model->GetAllData();
				
				$this->load->view('students_components/show_data', $data);
				}
		
				else{
					$this->session->set_flashdata('error_msg', 'Roll number'." ".$edit_roll_number." ".'does not found in database.');
					$this->load->view('students_components/fetch_record');
				}
			}
		else{
			redirect('dashboard');	
		}
	}
	public function student_program_data(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$data['row_id']=$this->student_data_model->highest_id();
		 	$student_id = $data['row_id'][0]->row_id;
			$count =$this->input->post('count');
			for($i =0;$i <= $count;$i++){
				if($i < 1){
					$income_head_id = $this->input->post('income_head_id_');
					$payment_period_in_month= $this->input->post('payment_period_in_month_');
					$amount_period = $this->input->post('amount_period_');
					$fee_due_after_months = $this->input->post('fee_due_after_months_');
					$this->student_data_model->add_fee($income_head_id,$payment_period_in_month,$amount_period,$fee_due_after_months,$student_id,$count);
				}
				else{
				
					$income_head_id = $this->input->post('income_head_id_'.$i);
					$payment_period_in_month= $this->input->post('payment_period_in_month_'.$i);
					$amount_period = $this->input->post('amount_period_'.$i);
					$fee_due_after_months = $this->input->post('fee_due_after_months_'.$i);
					$this->student_data_model->add_fee($income_head_id,$payment_period_in_month,$amount_period,$fee_due_after_months,$student_id,$count);
				}
				
			}
			
			redirect('student');
		}
		else{
					redirect('dashboard');	
				}
	}
	public function show_data(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
		$row_id = $this->input->post('data');
		$data['detail'] = $this->student_data_model->show_data($row_id);
		}
		else{
			redirect('dashboard');	
		}
	}
	public function defineFeePackage($student_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
		if($student_id==""||$student_id <=0){
			redirect('student');
		}
		else {		
			$this->load->model('program_detail_model');	
			$data['student_details'] = $this->student_data_model->getStudentDetailsById($student_id);
			$data['program_type_components'] = $this->program_detail_model->getProgramTypeComponents($data['student_details'][0]->program);			
			$data['income_head'] = $this->payment_heads_model->getAllIncomeHeads();
			$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
			$data['fee_due_after'] = $this->program_detail_model->feeDue();
			$data['student_id'] = $student_id;
			$data['is_update'] = true;
			if(sizeof($data['student_details'])){
				$program_id = $data['student_details'][0]->program;
				$data['fee_structure'] = $this->student_data_model->getStudentFeeStructure($student_id);
				if(sizeof($data['fee_structure']) < 1){				
					$data['fee_structure'] = $this->program_detail_model->getProgramFeeStructureByProgramId($program_id);
					$data['is_update'] = false;
				}
				$data['is_student_updatable'] = $this->student_data_model->isStudentUpdatable($student_id);
				$this->load->view('students_components/add_fee_package',$data);
			}
			else{
				$this->session->set_flashdata('error_msg', 'Student does not exist in database.');
				redirect('student');
			}
		}
	}
		else{
			redirect('dashboard');
		}
	}
	public function addFeePackage(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			if(sizeof($_POST) > 0 && isset($_POST['total_count']) && $_POST['total_count'] > 0){
				$is_update = false;
				$row_count = $this->input->post('total_count');
				$student_id = $this->input->post('student_id'); 
				$previous_fee_structure = $this->student_data_model->getStudentFeeStructure($student_id); 
				$message = "";
				if(sizeof($previous_fee_structure) > 0){
					$this->student_data_model->deleteStudentFeeStructure($student_id);
					$message = "Student fee structure updated successfully";
				}
				for($i=1; $i <= $row_count; $i++){	
					if(isset($_POST['income_head_id_' . $i])){
						$program_type_components_id = $this->input->post('program_type_components_id_' . $i);
						$income_head_id = $this->input->post('income_head_id_' . $i); 
						$payment_period_in_month = $this->input->post('payment_period_in_month_' . $i);
						$amount_per_period = $this->input->post('amount_period_' . $i);
						$fee_due_after_months = $this->input->post('fee_due_after_months_'.$i);
						$this->student_data_model->add_fee($student_id, $income_head_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months, $program_type_components_id);
					}
				}
				if($message == ""){
					$message = "Student record added successfully";
				}
				$this->session->set_flashdata('success_msg', $message);
				$this->generateStudentFeeStructure($student_id);
			}
			if($message == ""){
				$message = "Student doesn't exist in database.";
				$this->session->set_flashdata('error_msg', $message);
			}			
			//redirect('student');
			$id=$student_id;
				redirect('student/viewStudent/'.$id);
		}
		else{
			redirect('dashboard');
		}
	}
	public function generateStudentFeeStructure($student_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$student_fee_structure = $this->student_data_model->getStudentFeeStructureWithDetails($student_id);			
			$program_total_duration = $this->student_data_model->getStudentProgramTotalDuration($student_id);
			$program_components_details = $this->student_data_model->getProgramComponentsByStudentId($student_id);
			$time_offset = array();
			$part_duration = array();
			$cumulative_total = 0;
			foreach($program_components_details as $single_component){
				$time_offset[$single_component->id] = $cumulative_total;
				$part_duration[$single_component->id] = $single_component->duration_in_months;
				$cumulative_total += $single_component->duration_in_months;
			}		
				
			$student_session_start_date = $this->student_data_model->getStudentSessionStartDate($student_id);			
			$this->db->trans_start();
		//	var_dump($student_fee_structure); die();
			foreach($student_fee_structure as $single_row){
				$payment_period_in_month = $single_row->payment_period_in_month;
				$entry_date = strtotime($student_session_start_date);
				$income_head_id = $single_row->income_head_id;
				$amount_pending = $single_row->amount_period;
				$row_program_type_component = $single_row->program_type_components_id;
				$program_component_offset = $time_offset[$row_program_type_component];
				$entry_date = $entry_date + ($program_component_offset * 30 * 24 * 60 * 60);
				/*echo "Payment period in month: ".$payment_period_in_month . "<br>";
				echo "Entry date: ". $entry_date . "<br>";
				echo "Income Head Id: " .$income_head_id. "<br>";
				echo "Amount pending: ". $amount_pending. "<br>";*/
			
				if($payment_period_in_month > 0){
					$no_of_rows = ceil($part_duration[$row_program_type_component] / $payment_period_in_month);	
					/*echo "ceil($part_duration[$row_program_type_component]/$payment_period_in_month)"."<br>"; 	
					echo "No of rows: ". $no_of_rows ."<br>";	*/		
					for($i = 0; $i < $no_of_rows; $i++){											
						$this->student_data_model->insertGeneratedFeeRow($student_id, $income_head_id, $amount_pending, date("Y-m-d", $entry_date), $row_program_type_component);
						$entry_date += (24 * 30 * 60 * 60 * $payment_period_in_month);
					}
				}
				else{
					$this->student_data_model->insertGeneratedFeeRow($student_id, $income_head_id, $amount_pending, date("Y-m-d", $entry_date), $row_program_type_component);
				}
				/*echo "<br><br>";*/
			}
			
			$this->db->trans_complete();
			//die();
		}
		else{
			redirect('dashboard');
		}
	}
	public function filter(){
		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$university = $this->input->post('university');
			$level = $this->input->post('levels');
			$program = $this->input->post('program');
			$session = $this->input->post('session');
			$semester= $this->input->post('semester');
			$parameters = array();
			if($university == ""){
				$this->session->set_flashdata('info_msg', "Select something to filter !!!");
				redirect('student');
			}
			else{
				$data['selected_university'] = $university;
				$data['university']= $this->university_model->getRecords();
				$parameters['university'] = $university;
				
			}
			if(isset($level) && $level != "" && $level != "0"){
				$data['selected_level'] = $level;
				$data['levels']= $this->program_detail_model->getLevelsByUniversity($university);
				$parameters['level'] = $level;
			}
			if(isset($program) && $program != ""){
				$data['selected_program'] = $program;
				$data['programs']= $this->program_detail_model->getProgramByUniversityAndLevel($university, $level);
				$parameters['program'] = $program;
			}
			if(isset($session) && $session != ""){
				$data['selected_session'] = $session;
				$data['sessions']= $this->program_detail_model->getOfferedInSessions($program);
				$parameters['session'] = $session;
			}
			$data['result_data'] = $this->student_data_model->getFilteredStudents($parameters);
			//var_dump($data);die();
			$this->load->view('students_components/filtered_students', $data);
			
			
		}
		else{
			redirect('dashboard');
		}
	}
	
	public function viewStudent($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($id == "" || $id <= 0){
				redirect('student');
			}
			else{
				$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
				
				$data['is_active'] = 1;
				if($data['student_detail'][0]->is_active == "0"){
					$data['is_active'] = 0;
				}
				$data['student_component_id']=$this->student_data_model->getStudentProgramId($id);
				$program_component_id=$data['student_component_id'][0]['program_component_id'];
				
				$data['totalSemesterFeePackage']=$this->student_data_model->totalSemesterFeePackage($program_component_id,$id);
				if($data['totalSemesterFeePackage'] == "" || $data['totalSemesterFeePackage'] == NULL)$data['totalSemesterFeePackage'] = "0";
				//var_dump($data['totalSemesterFeePackage']);die();
				//echo $program_component_id;die();
				$data['stdFeeStructure']=$this->student_data_model->getFeeInfo($id);
				
				$data['receivedFee']=$this->student_data_model->receivedFeeInfo($id);
				$data['totalFeePackage']=$this->student_data_model->totalFeePackage($id);
				
				if($data['totalFeePackage'] == "" || $data['totalFeePackage'] == NULL)$data['totalFeePackage'] = "0";
				$data['totalReceived']=$this->student_data_model->totalPaid($id);
				if($data['totalReceived'] == "" || $data['totalReceived'] == NULL)$data['totalReceived'] = "0";
				$data['totalPending']=$this->student_data_model->totalPending($id);
				if($data['totalPending'] == "" || $data['totalPending'] == NULL)$data['totalPending'] = "0";
				$data['paidDiscount'] = $this->student_data_model->getStudentPaidDiscount($id);
				if($data['paidDiscount'] == "" || $data['paidDiscount'] == NULL)$data['paidDiscount'] = "0";
				$this->load->view('students_components/view_student',$data);
		}
		}
		else{
			redirect('dashboard');
		}
	}
	public function printStudentData($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
			
			
			$this->load->view('students_components/biodata_form_student',$data);
		}
		else{
			redirect('dashboard');
		}
	}
	public function receiveStudentFee($student_id = ''){		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($student_id != ""){
				//$student_id = 276;//$_POST['student_id'];
				$student_detail = $this->student_data_model->getStudentDetailsById($student_id);
				if(sizeof($student_detail)){
					$data['student_detail'] = $student_detail;
					$data['student_id'] = $student_id;
					$generated_fee_record = $this->student_data_model->studentDecidedAmountByHeads($student_id);
					$received_fee_record = $this->student_data_model->studentReceivedAmountByHeads($student_id);				
					
					$result_array = array();
					$counter = 0;
					foreach($generated_fee_record as $single_fee_record){
						if($single_fee_record->generated_income_head_id == "" || $single_fee_record->generated_income_head_id == NULL){
							continue;
						}
						$result_array[$single_fee_record->generated_income_head_id] = array();
						$result_array[$single_fee_record->generated_income_head_id]['income_head_name'] =  $single_fee_record->income_head_name;
						$result_array[$single_fee_record->generated_income_head_id]['total_amount_pending'] =  $single_fee_record->total_amount_pending;
						$result_array[$single_fee_record->generated_income_head_id]['total_amount_received'] = "";
						$counter++;
					}
					
					
					//var_dump($received_fee_record);
				//	$counter = 0;
					foreach($received_fee_record as $single_fee_record){
						if($single_fee_record->received_income_head_id != NULL)
							$result_array[$single_fee_record->received_income_head_id]['total_amount_received'] = $single_fee_record->total_amount_received;	
					}
					//var_dump($result_array);//die();
					$result_array_sorted = array();
					$counter = 0;
					//var_dump($result_array);die();
					foreach($result_array as $key=>$single){
						$result_array_sorted[$counter] = array();
						$result_array_sorted[$counter]['income_head_id'] = $key;
						$result_array_sorted[$counter]['income_head_name'] =  $single['income_head_name'];
						$result_array_sorted[$counter]['total_amount_pending'] =  $single['total_amount_pending'] - $single['total_amount_received'];
						$counter++;
					}
					if(!sizeof($result_array_sorted)){
						$this->session->set_flashdata('error_msg', "No fee record found for student with id:".$student_id);
						redirect('student/viewStudent/'.$student_id);
					}
					//var_dump($result_array_sorted);
					$data['fee_record'] = $result_array_sorted;
					//var_dump($result_array_sorted);die();
					
					$data['incomeHeads']=$this->income_model->getRecords();
					//var_dump($data['incomeHeads']);die();
					$this->load->view('students_components/fee_receive',$data);
				}
				else{
					$this->session->set_flashdata('error_msg', "Student with id:". $student_id . " doesn't exist in our database");
					redirect('student');
				}
			}
			else{
				$this->session->set_flashdata('error_msg', "No student selected, to receive fee.");
				redirect('student');
			}
		}
		else{
			redirect('dashboard');
		}
	}
	public function voucherInfo(){		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if(isset($_POST['student_id']) && $_POST['student_id'] != ""){			
			//var_dump($_POST);die();
				$comments=$this->input->post('comments');
				$generated_date=date('Y-m-d');
				$student_id=$this->input->post('student_id');
				$voucher_amount = 0;
				$counter=$this->input->post('counter');
				$counter_original = $this->input->post('counter_original');
				$received_by= $this->session->userdata('user_id');
				$voucher_discount = $this->input->post('discount');
				$current_program_component = $this->student_data_model->getStudentCurrentProgramComponent($student_id);
				//echo $voucher_discount; die();
				for($i=1; $i < $counter;$i++){
					$voucher_amount += $this->input->post('amount_received_' . $i);
				}
				
				if($voucher_discount != "0"){
					$voucher_amount -= $voucher_discount;
				}
				if($voucher_amount <= 0){
					$this->session->set_flashdata('error_msg', "Add some fee values, to generate vocher!!");
					redirect('student/receiveStudentFee/'. $student_id);
				}
				
				//var_dump($voucher_amount);die();
				$voucher_no = $this->student_data_model->insertVoucher($generated_date,$student_id,$voucher_amount,$comments, $voucher_discount);
				
				for($j = $counter_original + 1;$j < $counter;$j++){
					if($this->input->post('amount_received_' . $j) > 0){
					$this->student_data_model->insertGeneratedFeeRow($student_id, $this->input->post('income_head_name_' . $j), $this->input->post('amount_received_' . $j), $generated_date, $current_program_component);
					}
				}
				
				for($j = 1;$j < $counter;$j++){					
					$income_head_id=$this->input->post('income_head_name_' . $j); 
					$amount_received=$this->input->post('amount_received_' . $j);
					if($amount_received > 0){
						$this->student_data_model->insertReceivedFee($voucher_no,$generated_date,$student_id,$amount_received,$income_head_id,$received_by);						
					}
				}
				redirect('student/viewStudent/'.$student_id);
			}
			else{
				$this->session->set_flashdata('error_msg', "Student with given id doesn't exist in our database");
				redirect('student');
			}
		}
		else{
			redirect('dashboard');
		}
	}
	public function printStudentFee($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($id == "" || $id <= 0){
				redirect('student');
			}
			else{
				$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
				$data['voucher'] = $this->student_data_model->receivedFeeInfo($id);
				$data['feeDetail']=$this->student_data_model->voucherFeeInfo($id);
				$data['totalAmount']=$this->student_data_model->totalFeeReceive($id);
				
				//var_dump($data);die();
				$this->load->view('students_components/fee_voucher',$data);
		}
		}
		else{
			redirect('dashboard');
		}
	}
	public function printStudentFeeRecord($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($id == "" || $id <= 0){
				redirect('student');
			}
			else{
				$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
				$data['studentFeePackage']=$this->student_data_model->getFeeInfo($id);
				$data['totalFeePackage']=$this->student_data_model->totalFeePackage($id);
				$data['receivedFee']=$this->student_data_model->receivedFeeInfo($id);
				$data['voucher'] = $this->student_data_model->receivedFeeInfo($id);
				$data['feeDetail']=$this->student_data_model->voucherFeeInfo($id);
				$data['totalAmount']=$this->student_data_model->totalFeeReceive($id);
			$this->load->view('students_components/studentFeeRecord',$data);
		}
		}
		else{
			redirect('dashboard');
		}
	}
	public function deActivate($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($id == "" || $id <= 0){
				redirect('student');
			}
			else{
		$data['student_detail'] = $this->student_data_model->getStudentDetailsById($id);
		//var_dump($data);die();
		$data['optionValue'] = $this->student_data_model->getOption();
		$this->load->view('students_components/deactivate_student',$data);
		}
		}
		else{
			redirect('dashboard');
		}
	}
	public function getOptionValues(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			//svar_dump($_POST);die();
			$deactivation_reason = $this->input->post('gen');
			if($deactivation_reason == "other"){
				$deactivation_reason = $this->input->post('other');
			}
			$id=$this->input->post('student_id');
			//echo $deactivation_reason;die();
			$data = array(
					'deactivation_reason'=>$deactivation_reason,
					'is_active'=>false
			);
			$this->student_data_model->updateStudentData($id, $data);
			$this->session->set_flashdata('success_msg', "Student de-activated successfully");
			redirect('student/viewStudent/'.$id);		
		}
	
		else{
			redirect('dashboard');
		}
	}
	public function searchStudent(){
		//var_dump($_POST);die();
			$search_value    =   $this->input->post('search_value');
			$keyword    =   $this->input->post('keyword');
			$data['result_data'] = $this->student_data_model->searchStd($search_value,$keyword);
			//var_dump($data);die();
			if($data['result_data']){
			$this->session->set_flashdata('success_msg', "Student record found successfully");
			}
			else{
				$this->session->set_flashdata('error_msg', "Student record not found ");
				}
			$this->load->view('students_components/student',$data);	
			 }
			
		
}