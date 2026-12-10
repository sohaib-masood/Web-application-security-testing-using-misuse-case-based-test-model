<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Program_detail extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('program_detail_model');
		$this->load->model('university_model');
		$this->load->model('payment_heads_model');
	}
	public function index(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->program_detail_model->GetProgramLevelName();
			$data['uni_name'] = $this->university_model->getRecords();
			$data['program_details'] = $this->program_detail_model->getActivePrograms();
			$program_offered_sessions = $this->program_detail_model->getAllSessionsByAllPrograms();
			$data['program_sessions'] = $this->sortSessionsByProgram($program_offered_sessions);					
			$this->load->view('program_components/programs',$data);	
		}
		else{
			redirect('dashboard');				
		}	
	}
	public function sortSessionsByProgram($program_offered_sessions){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$result = array();
			foreach($program_offered_sessions as $single){
				$program_id = $single->program_id;
				$sessions_id = $single->sessions_id;
				$sessions_name = $single->sessions_name;
				if(!isset($result[$program_id])){
					$result[$program_id] = array();				
			}
			$result[$program_id][$sessions_id] = $sessions_name;
			//$result[$program_id][$sessions_id]['session_name'] = 
		}
		return $result;
	}
	else{
			redirect('dashboard');				
		}	
	}
	
	public function filter(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$university = $this->input->post('university');
			$level = $this->input->post('levels');
			if($university == ""){
				redirect('program_detail');
			}
			if($level == "" || $level == "0"){
				$level == "";
				$parameter = array(
					'p.affiliative_body' => $university
				);
			}
			else{
				$parameter = array(
					'p.affiliative_body' => $university,
					'p.program_level' => $level
				);
			}
			//var_dump($parameter);die();
			$data['uni_name'] = $this->university_model->getRecords();
			$data['program_details'] = $this->program_detail_model->getProgramByParameters($parameter);
			$data['selected_uni_id'] = $university;
			$data['selected_level_id'] = $level;
			$data['selected_uni_levels'] = $this->program_detail_model->getLevelsByUniversity($data['selected_uni_id']);					
			
			$programs_ids = array();
			foreach($data['program_details'] as $single_program){
				$programs_ids[] = $single_program->program_id;
			}
			$data['program_sessions'] = NULL;
			if(sizeof($programs_ids) > 0){
				$program_offered_sessions = $this->program_detail_model->getSessionsByProgramIds($programs_ids);
				$data['program_sessions'] = $this->sortSessionsByProgram($program_offered_sessions);
			}
			unset ($_POST);
			$this->load->view('program_components/filtered_programs',$data);
		}
	}
	public function addProgram(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->program_detail_model->GetProgramLevelName();
			$data['uni_name'] = $this->university_model->getRecords();
			$data['income_head'] = $this->payment_heads_model->getAllIncomeHeads();
			$data['program_type'] = $this->program_detail_model->GetProgramType();
			$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
			$data['fee_due_after'] = $this->program_detail_model->feeDue();
			$this->load->view('program_components/add_program',$data);	
		}
		else{
			redirect('dashboard');				
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$program_name =$this->input->post('program_name');
			$program_level=$this->input->post('program_level');
			$affiliative_body=$this->input->post('affiliative_body');
			$program_type=$this->input->post('program_type');
			$this->program_detail_model->add($program_name,$program_level,$affiliative_body,$program_type);
			$this->session->set_flashdata('success_msg', 'New Program Added Successfully');
			redirect('program_detail');
		}
		else{
			redirect('dashboard');				
		}
	}	
	public function changeStatus(){		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){			
			$this->program_detail_model->changeProgramStatus($this->input->post('id'), $this->input->post('status_to'));
		}
		else{
			redirect('dashboard');
		}
	}
	public function getLevelsByUniversity(){
		//echo "HERE"; die();		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			if($this->input->post('university')){						
				$data['levels_list'] = $this->program_detail_model->getLevelsByUniversity($this->input->post('university'));
				$this->load->view('program_components/makeLevelsOptionList', $data);
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function getProgramByUniversityAndLevel(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($this->input->post('university') && $this->input->post('level')){
				$data['program_list'] = $this->program_detail_model->getProgramByUniversityAndLevel($this->input->post('university'), $this->input->post('level'));
				$this->load->view('program_components/makeProgramOptionList', $data);
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function getOfferedInSessions(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			if($this->input->post('program')){
				$data['sessions_list'] = $this->program_detail_model->getOfferedInSessions($this->input->post('program'));
				$this->load->view('program_components/makeSessionsOptionList', $data);
			}
		}
		else{	
			redirect('dashboard');
		}
	}
	public function deleteProgram(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			if($this->input->post('program_id')){
				$this->program_detail_model->deleteProgramById($this->input->post('program_id'));
				$this->session->set_flashdata('success_msg', 'Program deleted successfully.');
				//echo "SUCCESS";
			}
		}
		else{	
			redirect('dashboard');
		}
	}
	public function updateProgram($program_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->program_detail_model->GetProgramLevelName();
			$data['uni_name'] = $this->university_model->getRecords();
			$data['income_head'] = $this->payment_heads_model->getAllIncomeHeads();
			$data['program_type'] = $this->program_detail_model->GetProgramType();
			$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
			$data['fee_due_after'] = $this->program_detail_model->feeDue();
			$data['program_data'] = $this->program_detail_model->getProgramById($program_id);
			$data['program_id'] = $program_id;
			if(!$data['program_data']){
				redirect('program_detail');
			}
			$data['program_fee_structure'] = $this->program_detail_model->getProgramFeeStructureById($program_id);
			//var_dump($data['program_fee_structure']);die();
			$this->load->view('program_components/update_program',$data);			
		}
		else{	
			redirect('dashboard');
		}
	}
	public function update(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$program_name = $this->input->post('program_name');
			$program_level = $this->input->post('program_level');
			$affiliative_body = $this->input->post('affiliative_body');
			$program_type = $this->input->post('program_type');
			$program_id = $this->input->post('program_id');
			//$total_count = $this->input->post('total_count');
			$this->program_detail_model->updateProgramById($program_id, $program_name,$program_level,$affiliative_body,$program_type);
			$this->session->set_flashdata('success_msg', 'Program updated successfully!');
			redirect('program_detail');
		}
		else{
			redirect('dashboard');				
		}
	}
	public function programSessions($program_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['program_id'] = $program_id;
			$data['program_data'] = $this->program_detail_model->getProgramById($program_id);
			$data['allSessions']=$this->program_detail_model->getAllSessions();
			$current_program_sessions = $this->program_detail_model->getProgramSessions($program_id);
			$data['current_program_sessions'] = $this->makeIdArrayOfProgramSessions($current_program_sessions);
			
			$this->load->view('program_components/offeredInSessions',$data);
		}
		else{
			redirect('dashboard');				
		}
	}
	public function makeIdArrayOfProgramSessions($current_program_sessions){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		if(sizeof($current_program_sessions)){
			$id = "";
			foreach($current_program_sessions as $single_session){
				$id[] = $single_session->session_id;
			}
			return $id;
		}
		}
		else{
			redirect('dashboard');
			}
	}
	public function defineProgramSessions(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			if(isset($_POST['program_id'])){
				$program_id = $this->input->post('program_id');
				$allSessions = $this->program_detail_model->getAllSessions();
				foreach($allSessions as $single_session){
					if(isset($_POST['session_' . $single_session['id']]) &&  ($this->input->post('session_' . $single_session['id']) != "0")){
						if(!$this->program_detail_model->sessionDefinedForProgram($program_id, $single_session['id']) )
							$this->program_detail_model->defineProgramSession($program_id, $single_session['id']);
					}
					else{
						if($this->program_detail_model->sessionDefinedForProgram($program_id, $single_session['id']) ){
							$this->program_detail_model->deleteProgramSession($program_id, $single_session['id']);
						}
					}
				}
				//die();
				$this->session->set_flashdata('success_msg', 'Program sessions updated successfully!');
				redirect('program_detail');
			}
			else{
				redirect('program_detail');
			}
		}
		else{
			redirect('dashboard');				
		}
	}
	public function defineProgramFeeStructure($program_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			if($program_id == "" || $program_id < 1){
				$this->session->set_flashdata('error_msg', 'Select some valid program');
				redirect('program_detail');
			}
			$id = $program_id;
			$program_prev_fee_structure = $this->program_detail_model->getProgramFeeStructureById($program_id);
			$data['program_prev_fee_structure'] = array();
			if(sizeof($program_prev_fee_structure)){
				$data['program_prev_fee_structure'] = $program_prev_fee_structure;
			}
			$data['programId'] = $program_id;
			$data['income_head'] = $this->payment_heads_model->getAllIncomeHeads();
			$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
			$data['fee_due_after'] = $this->program_detail_model->feeDue();
			$data['program_type_components'] = $this->program_detail_model->getProgramTypeComponents($program_id);
			$data['program_details'] = $this->program_detail_model->getProgramByParameters(array('p.id' => $program_id));
						
			if(sizeof($data['program_type_components'])){
				$this->load->view('program_components/addProgramPackage',$data);
			}
			else{
				$this->session->set_flashdata('error_msg', 'Program components does not exist. They are needed for defining fee structure');
				redirect('program_detail');
			}
		}
		else{
			redirect('dashboard');				
		}	
	}
	public function createProgramFeeStructure(){		
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$count =$this->input->post('total_count');
			$program_id =$this->input->post('programId');
			//echo $count;die();
			$this->db->trans_start();
			if($program_id == "" || $program_id < 1){
				$this->session->set_flashdata('error_msg', 'Select some valid program to add fee for.');
				redirect('program_detail');
			}
			$is_update = $this->input->post('is_update');
			if($is_update == "true"){
				$this->program_detail_model->deleteProgramHeadsByProgramId($program_id);
			}
			for($i=1; $i <= $count; $i++){			
				if(isset($_POST['income_head_id_' . $i])){	
					$income_head_id=$this->input->post('income_head_id_' . $i); 
					$program_type_components_id=$this->input->post('program_type_components_id_'.$i);
					$payment_period_in_month=$this->input->post('payment_period_in_month_' . $i);
					$amount_per_period=$this->input->post('amount_per_period_' . $i);
					$fee_due_after_months=$this->input->post('fee_due_after_months_'.$i);
					$this->program_detail_model->add_heads($income_head_id,$program_type_components_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id);
				}
			}
			$this->db->trans_complete();			
			if($i > 1){
				if($is_update == "true")
					$this->session->set_flashdata('success_msg', 'New Program Fee Structure updated Successfully');
				else
					$this->session->set_flashdata('success_msg', 'New Program Fee Structure added Successfully');
			}
			else{
				$this->session->set_flashdata('error_msg', 'No record to add.');
			}
			redirect('program_detail');
		}			
		else{
			redirect('dashboard');				
		}
	}	
	public function editProgramFeeStructure($program_id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$id=$program_id;
			/*$data['result_data'] = $this->program_detail_model->GetProgramLevelName();*/
			$data['programId'] = $program_id;
			/*$data['uni_name'] = $this->university_model->getRecords();*/
			$data['income_head'] = $this->payment_heads_model->getAllIncomeHeads();
			/*$data['program_type'] = $this->program_detail_model->GetProgramType();*/
			//var_dump($data['program_type']);die();
			$data['payment'] = $this->program_detail_model->GetPaymentPeriod();
			$data['programId'] = $this->program_detail_model->getSingleProgram($id);
			$data['fee_due_after'] = $this->program_detail_model->feeDue();
			$data['amount'] = $this->program_detail_model->getAmount($id);
			$data['program_type_components'] = $this->program_detail_model->getProgramTypeComponents($program_id);
			//var_dump($data);die();
		$this->load->view('program_components/updateProgramFee',$data);
		}
		else{
			redirect('dashboard');				
		}	
	
		}
		public function updateProgramFeeStructure(){
		//var_dump($_POST);die();
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$count =$this->input->post('count');
			$program_id =$this->input->post('programId');
			
			//echo $count;die();
			for($i=0;$i<=$count;$i++){
				if($i < 1){
					$income_head_id=$this->input->post('income_head_id_'); 
					$program_type_components_id=$this->input->post('program_type_components_id_');
					$payment_period_in_month=$this->input->post('payment_period_in_month_');
					$amount_per_period=$this->input->post('amount_per_period_');
					$fee_due_after_months=$this->input->post('fee_due_after_months_');
					$this->program_detail_model->update_heads($income_head_id,$program_type_components_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id);
				}
				else{
					$income_head_id=$this->input->post('income_head_id_' . $i); 
					$program_type_components_id=$this->input->post('program_type_components_'.$i);
					$payment_period_in_month=$this->input->post('payment_period_in_month_' . $i);
					$amount_per_period=$this->input->post('amount_per_period_' . $i);
					$fee_due_after_months=$this->input->post('fee_due_after_months_'.$i);
					$this->program_detail_model->update_heads($income_head_id,$program_type_components_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id);
					}
					$this->session->set_flashdata('success_msg', 'Program Fee Structure Updated Successfully');
					redirect('program_detail');
	}
		}
			
			
		else{
			redirect('dashboard');				
		}
	}	
	
}
?>
