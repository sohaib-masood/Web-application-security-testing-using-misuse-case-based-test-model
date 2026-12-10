<?php 
class Test extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('test_model');
		}
	
		public function index($program_id = 163){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			$data['program_id'] = $program_id;
			/*var_dump($data);
			die();*/
			$data['program_data'] = $this->test_model->getProgramById($program_id);
			$data['allSessions']=$this->test_model->getAllSessions();
			$current_program_sessions = $this->test_model->getProgramSessions($program_id);
			$data['current_program_sessions'] = $this->makeIdArrayOfProgramSessions($current_program_sessions);
			
			$this->load->view('program_components/offeredInSessions',$data);
		}
		else{
			redirect('dashboard');				
		}
	}
	public function makeIdArrayOfProgramSessions($current_program_sessions){
		if(sizeof($current_program_sessions)){
			$id = "";
			foreach($current_program_sessions as $single_session){
				$id[] = $single_session->session_id;
			}
			return $id;
		}
	}
	public function defineProgramSessions(){
	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){	
			if(isset($_POST['program_id'])){
			$program_id = $this->input->post('program_id');
			$allSessions = $this->test_model->getAllSessions();
			foreach($allSessions as $single_session){
					if(isset($_POST['session_' . $single_session['id']]) &&  ($this->input->post('session_' . $single_session['id']) != "0")){
					if(!$this->test_model->sessionDefinedForProgram($program_id, $single_session['id']) )
						$this->test_model->defineProgramSession($program_id, $single_session['id']);
					}
					else{
						if($this->test_model->sessionDefinedForProgram($program_id, $single_session['id']) ){
							$this->test_model->deleteProgramSession($program_id, $single_session['id']);
						}
					}
				}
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
	
	
	}

?>