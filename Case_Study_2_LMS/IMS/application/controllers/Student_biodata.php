<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_biodata extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('student_biodata_model');
		$this->load->model('program_model');
	}
	public function index(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$this->load->view('add_student_biodata');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function add(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if( $this->input->post('form_submitted') ) {
					$admission_date = trim($this->input->post('admission_date'));
				  	$college_roll_number = trim($this->input->post('college_roll_number'));
					$serial_number = trim($this->input->post('serial_number'));
					$session = trim($this->input->post('session'));
					$campus = trim($this->input->post('campus'));
					$full_name = trim($this->input->post('full_name'));
					$guardian_name = trim($this->input->post('guardian_name'));
					$student_cnic = trim($this->input->post('student_cnic'));
					$guardian_cnic = trim($this->input->post('guardian_cnic'));
					$dob = trim($this->input->post('dob'));
					$caste = trim($this->input->post('caste'));
					$father_occupation = trim($this->input->post('father_occupation'));
					$gender = trim($this->input->post('gender'));
					$relegion = trim($this->input->post('relegion'));
					$mailing_address = trim($this->input->post('mailing_address'));
					$telephone_number = trim($this->input->post('telephone_number'));
					$mobile_number = trim($this->input->post('mobile_number'));
					$compulsory_subjects = trim($this->input->post('compulsory_subjects'));
					$optional_subjects = trim($this->input->post('optional_subjects'));
					$relative_name1 = trim($this->input->post('relative_name1'));
					$relative_name2 = trim($this->input->post('relative_name2'));
					$relative_name3 = trim($this->input->post('relative_name3'));
					$relative_relation1 = trim($this->input->post('relative_relation1'));
					$relative_relation2 = trim($this->input->post('relative_relation2'));
					$relative_relation3 = trim($this->input->post('relative_relation3'));
					$relative_class1 = trim($this->input->post('relative_class1'));
					$relative_class2 = trim($this->input->post('relative_class2'));
					$relative_class3 = trim($this->input->post('relative_class3'));
					
					$committee_recommendation = trim($this->input->post('committee_recommendation'));
					$admission_status =	trim($this->input->post('admission_status'));				
					$university = trim($this->input->post('university'));
					$degree = trim($this->input->post('degree'));
					$program = trim($this->input->post('program'));
					$program_type = trim($this->input->post('program_type'));
					
					$metric_roll_number = trim($this->input->post('metric_roll_number'));
					$metric_board = trim($this->input->post('metric_board'));
					$metric_year = trim($this->input->post('metric_year'));
					$metric_subjects = trim($this->input->post('metric_subjects'));
					$metric_total_marks = trim($this->input->post('metric_total_marks'));
					$metric_obtained_marks =  trim($this->input->post('metric_obtained_marks'));
					$metric_division = trim($this->input->post('metric_division'));
					
					$fsc_roll_number = trim($this->input->post('fsc_roll_number'));
					$fsc_board = trim($this->input->post('fsc_board'));
					$fsc_year = trim($this->input->post('fsc_year'));
					$fsc_subjects = trim($this->input->post('fsc_subjects'));
					$fsc_total_marks =trim($this->input->post('fsc_total_marks'));
					$fsc_obtained_marks =  trim($this->input->post('fsc_obtained_marks'));
					$fsc_division = trim($this->input->post('fsc_division'));
					
					$bachelors_roll_number = trim($this->input->post('bachelors_roll_number'));
					$bachelors_board = trim($this->input->post('bachelors_board'));
					$bachelors_year = trim($this->input->post('bachelors_year'));
					$bachelors_subjects = trim($this->input->post('bachelors_subjects'));
					$bachelors_total_marks =trim($this->input->post('bachelors_total_marks'));
					$bachelors_obtained_marks =  trim($this->input->post('bachelors_obtained_marks'));
					$bachelors_division = trim($this->input->post('bachelors_division'));
					
					$master_roll_number = trim($this->input->post('master_roll_number'));
					$master_board = trim($this->input->post('master_board'));
					$master_year = trim($this->input->post('master_year'));
					$master_subjects = trim($this->input->post('master_subjects'));
					$master_total_marks =trim($this->input->post('master_total_marks'));
					$master_obtained_marks =  trim($this->input->post('master_obtained_marks'));
					$master_division = trim($this->input->post('master_division'));
					
					$other_roll_number = trim($this->input->post('other_roll_number'));
					$other_board = trim($this->input->post('other_board'));
					$other_year = trim($this->input->post('other_year'));
					$other_subjects = trim($this->input->post('other_subjects'));
					$other_total_marks =trim($this->input->post('other_total_marks'));
					$other_obtained_marks =  trim($this->input->post('other_obtained_marks'));
					$other_division = trim($this->input->post('other_division'));
					$fee_structure = trim($this->input->post('fee_structure'));
					
					$data = array(
						'admission_date' => $admission_date,
						'college_roll_number' => $college_roll_number,
						'form_serial_number' => $serial_number,
						'session' => $session,
						'campus' => $campus,
						'full_name' => $full_name,
						'guardian_name' => $guardian_name,
						'student_cnic' => $student_cnic,
						'guardian_cnic' => $guardian_cnic,
						'dob' => $dob,
						'caste' => $caste,
						'father_occupation' => $father_occupation,
						'gender' => $gender,
						'relegion' => $relegion,
						'mailing_address' => $mailing_address,
						'telephone_number' => $telephone_number,
						'mobile_number' => $mobile_number,
						'compulsory_subjects' => $compulsory_subjects,
						'optional_subjects' => $optional_subjects,
						'relative_name1' => $relative_name1,
						'relative_name2' => $relative_name2,
						'relative_name3' => $relative_name3,
						'relative_relation1' => $relative_relation1,
						'relative_relation2' => $relative_relation2,
						'relative_relation3' => $relative_relation3,
						'relative_class1' => $relative_class1,
						'relative_class2' => $relative_class2,
						'relative_class3' => $relative_class3,
						'committee_recommendation' => $committee_recommendation,
						'admission_status' => $admission_status,
						'university' => $university,
						'degree' => $degree,
						'program' => $program,
						'program_type' => $program_type,
						'metric_roll_number' => $metric_roll_number,
						'metric_board' => $metric_board,
						'metric_year' => $metric_year,
						'metric_subjects' => $metric_subjects,
						'metric_total_marks' => $metric_total_marks,
						'metric_obtained_marks' => $metric_obtained_marks,
						'metric_division' => $metric_division,
						'fsc_roll_number' => $fsc_roll_number,
						'fsc_board' => $fsc_board,
						'fsc_year' => $fsc_year,
						'fsc_subjects' => $fsc_subjects,
						'fsc_total_marks' => $fsc_total_marks,
						'fsc_obtained_marks' => $fsc_obtained_marks,
						'fsc_division' => $fsc_division,
						'bachelors_roll_number' => $bachelors_roll_number,
						'bachelors_board' => $bachelors_board,
						'bachelors_year' => $bachelors_year,
						'bachelors_subjects' => $bachelors_subjects,
						'bachelors_total_marks' => $bachelors_total_marks,
						'bachelors_obtained_marks' => $bachelors_obtained_marks,
						'bachelors_division' => $bachelors_division,
						'master_roll_number' => $master_roll_number,
						'master_board' => $master_board,
						'master_year' => $master_year,
						'master_subjects' => $master_subjects,
						'master_total_marks' => $master_total_marks,
						'master_obtained_marks' => $master_obtained_marks,
						'master_division' => $master_division,
						'other_roll_number' => $other_roll_number,
						'other_board' => $other_board,
						'other_year' => $other_year,
						'other_subjects' => $other_subjects,
						'other_total_marks' => $other_total_marks,
						'other_obtained_marks' => $other_obtained_marks,
						'other_division' => $other_division,
						'fee_structure' => $fee_structure
					);
					$this->student_biodata_model->addStudent($data);
					redirect('student_biodata');
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function edit(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') <= USER_IS_MAIN_SUB_ADMIN ){
			//$this->load->view('add_student_biodata');
			if($this->input->post('edit_roll_number')){
				$data['student_biodata'] = $this->student_biodata_model->getStudentByRollNumber(trim($this->input->post('edit_roll_number')));
				if($data['student_biodata']){
					$data['degree_list'] = $this->program_model->getDegreeListByUniversity($data['student_biodata'][0]->university);
					$data['program_list'] = $this->program_model->getProgramByUniversityAndDegree($data['student_biodata'][0]->university, $data['student_biodata'][0]->degree);
					$this->load->view('update_student_biodata', $data);
				}
				else{
					$this->session->set_flashdata('error_msg', 'Roll number not found in database. ');
					redirect('student_biodata');
				}
			}
			else{
				redirect('student_biodata');
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function update(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') <= USER_IS_MAIN_SUB_ADMIN ){
			//$this->load->view('add_student_biodata');
			if($this->input->post('roll_number_to_be_edited')){
				//$data['student_biodata'] = $this->student_biodata_model->getStudentByRollNumber(trim($this->input->post('edit_roll_number')));
				//$this->load->view('update_student_biodata', $data);
				$admission_date = trim($this->input->post('admission_date'));
				$college_roll_number = trim($this->input->post('college_roll_number'));
				$serial_number = trim($this->input->post('serial_number'));
				$session = trim($this->input->post('session'));
				$campus = trim($this->input->post('campus'));
				$full_name = trim($this->input->post('full_name'));
				$guardian_name = trim($this->input->post('guardian_name'));
				$student_cnic = trim($this->input->post('student_cnic'));
				$guardian_cnic = trim($this->input->post('guardian_cnic'));
				$dob = trim($this->input->post('dob'));
				$caste = trim($this->input->post('caste'));
				$father_occupation = trim($this->input->post('father_occupation'));
				$gender = trim($this->input->post('gender'));
				$relegion = trim($this->input->post('relegion'));
				$mailing_address = trim($this->input->post('mailing_address'));
				$telephone_number = trim($this->input->post('telephone_number'));
				$mobile_number = trim($this->input->post('mobile_number'));
				$compulsory_subjects = trim($this->input->post('compulsory_subjects'));
				$optional_subjects = trim($this->input->post('optional_subjects'));
				$relative_name1 = trim($this->input->post('relative_name1'));
				$relative_name2 = trim($this->input->post('relative_name2'));
				$relative_name3 = trim($this->input->post('relative_name3'));
				$relative_relation1 = trim($this->input->post('relative_relation1'));
				$relative_relation2 = trim($this->input->post('relative_relation2'));
				$relative_relation3 = trim($this->input->post('relative_relation3'));
				$relative_class1 = trim($this->input->post('relative_class1'));
				$relative_class2 = trim($this->input->post('relative_class2'));
				$relative_class3 = trim($this->input->post('relative_class3'));
				
				$committee_recommendation = trim($this->input->post('committee_recommendation'));
				$admission_status =	trim($this->input->post('admission_status'));				
				$university = trim($this->input->post('university'));
				$degree = trim($this->input->post('degree'));
				$program = trim($this->input->post('program'));
				$program_type = trim($this->input->post('program_type'));
				
				$metric_roll_number = trim($this->input->post('metric_roll_number'));
				$metric_board = trim($this->input->post('metric_board'));
				$metric_year = trim($this->input->post('metric_year'));
				$metric_subjects = trim($this->input->post('metric_subjects'));
				$metric_total_marks = trim($this->input->post('metric_total_marks'));
				$metric_obtained_marks =  trim($this->input->post('metric_obtained_marks'));
				$metric_division = trim($this->input->post('metric_division'));
				
				$fsc_roll_number = trim($this->input->post('fsc_roll_number'));
				$fsc_board = trim($this->input->post('fsc_board'));
				$fsc_year = trim($this->input->post('fsc_year'));
				$fsc_subjects = trim($this->input->post('fsc_subjects'));
				$fsc_total_marks =trim($this->input->post('fsc_total_marks'));
				$fsc_obtained_marks =  trim($this->input->post('fsc_obtained_marks'));
				$fsc_division = trim($this->input->post('fsc_division'));
				
				$bachelors_roll_number = trim($this->input->post('bachelors_roll_number'));
				$bachelors_board = trim($this->input->post('bachelors_board'));
				$bachelors_year = trim($this->input->post('bachelors_year'));
				$bachelors_subjects = trim($this->input->post('bachelors_subjects'));
				$bachelors_total_marks =trim($this->input->post('bachelors_total_marks'));
				$bachelors_obtained_marks =  trim($this->input->post('bachelors_obtained_marks'));
				$bachelors_division = trim($this->input->post('bachelors_division'));
				
				$master_roll_number = trim($this->input->post('master_roll_number'));
				$master_board = trim($this->input->post('master_board'));
				$master_year = trim($this->input->post('master_year'));
				$master_subjects = trim($this->input->post('master_subjects'));
				$master_total_marks =trim($this->input->post('master_total_marks'));
				$master_obtained_marks =  trim($this->input->post('master_obtained_marks'));
				$master_division = trim($this->input->post('master_division'));
				
				$other_roll_number = trim($this->input->post('other_roll_number'));
				$other_board = trim($this->input->post('other_board'));
				$other_year = trim($this->input->post('other_year'));
				$other_subjects = trim($this->input->post('other_subjects'));
				$other_total_marks =trim($this->input->post('other_total_marks'));
				$other_obtained_marks =  trim($this->input->post('other_obtained_marks'));
				$other_division = trim($this->input->post('other_division'));
				$fee_structure = trim($this->input->post('fee_structure'));
				
				$data = array(
					'admission_date' => $admission_date,
					'college_roll_number' => $college_roll_number,
					'form_serial_number' => $serial_number,
					'session' => $session,
					'campus' => $campus,
					'full_name' => $full_name,
					'guardian_name' => $guardian_name,
					'student_cnic' => $student_cnic,
					'guardian_cnic' => $guardian_cnic,
					'dob' => $dob,
					'caste' => $caste,
					'father_occupation' => $father_occupation,
					'gender' => $gender,
					'relegion' => $relegion,
					'mailing_address' => $mailing_address,
					'telephone_number' => $telephone_number,
					'mobile_number' => $mobile_number,
					'compulsory_subjects' => $compulsory_subjects,
					'optional_subjects' => $optional_subjects,
					'relative_name1' => $relative_name1,
					'relative_name2' => $relative_name2,
					'relative_name3' => $relative_name3,
					'relative_relation1' => $relative_relation1,
					'relative_relation2' => $relative_relation2,
					'relative_relation3' => $relative_relation3,
					'relative_class1' => $relative_class1,
					'relative_class2' => $relative_class2,
					'relative_class3' => $relative_class3,
					'committee_recommendation' => $committee_recommendation,
					'admission_status' => $admission_status,
					'university' => $university,
					'degree' => $degree,
					'program' => $program,
					'program_type' => $program_type,
					'metric_roll_number' => $metric_roll_number,
					'metric_board' => $metric_board,
					'metric_year' => $metric_year,
					'metric_subjects' => $metric_subjects,
					'metric_total_marks' => $metric_total_marks,
					'metric_obtained_marks' => $metric_obtained_marks,
					'metric_division' => $metric_division,
					'fsc_roll_number' => $fsc_roll_number,
					'fsc_board' => $fsc_board,
					'fsc_year' => $fsc_year,
					'fsc_subjects' => $fsc_subjects,
					'fsc_total_marks' => $fsc_total_marks,
					'fsc_obtained_marks' => $fsc_obtained_marks,
					'fsc_division' => $fsc_division,
					'bachelors_roll_number' => $bachelors_roll_number,
					'bachelors_board' => $bachelors_board,
					'bachelors_year' => $bachelors_year,
					'bachelors_subjects' => $bachelors_subjects,
					'bachelors_total_marks' => $bachelors_total_marks,
					'bachelors_obtained_marks' => $bachelors_obtained_marks,
					'bachelors_division' => $bachelors_division,
					'master_roll_number' => $master_roll_number,
					'master_board' => $master_board,
					'master_year' => $master_year,
					'master_subjects' => $master_subjects,
					'master_total_marks' => $master_total_marks,
					'master_obtained_marks' => $master_obtained_marks,
					'master_division' => $master_division,
					'other_roll_number' => $other_roll_number,
					'other_board' => $other_board,
					'other_year' => $other_year,
					'other_subjects' => $other_subjects,
					'other_total_marks' => $other_total_marks,
					'other_obtained_marks' => $other_obtained_marks,
					'other_division' => $other_division,
					'fee_structure' => $fee_structure
				);
				$this->student_biodata_model->updateStudentByRollNumber($this->input->post('roll_number_to_be_edited'), $data);
				redirect('student_biodata');
			}
			else{
				redirect('student_biodata');
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
}
