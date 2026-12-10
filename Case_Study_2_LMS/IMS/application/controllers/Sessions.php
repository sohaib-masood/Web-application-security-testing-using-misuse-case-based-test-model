<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Sessions extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('session_model');
	}
	public function index(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data']= $this->session_model->show_list();
			$this->load->view('sessions_list',$data);	
	}
		else{
			redirect('dashboard');	
			
			}	
	}
	public function addSession(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->load->view('sessions');
		 }
		 else{	
			redirect('dashboard');
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$name=$this->input->post('name');
			$start_date=$this->input->post('start_date');
			$status=$this->input->post('status');
			if($status=='Active'){
				$status ='1';
		
		}
		else{
			$status='0';
			}
		
		$this->session_model->add($name,$start_date,$status);
		$this->session->set_flashdata('success_msg', 'Session Added Successfully');
		redirect('sessions');
		}
		else{
			redirect('dashboard');
			}
	}
		
	public function delete($id){
		  if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$this->session_model->del($id);
				redirect('sessions');
			}
		else{	
			redirect('dashboard');
		}	
		}
	public function selected($id){
		  		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
					$data['result_data'] = $this->session_model->getRecordsById($id);
					$data['menu_id'] = $id;
					$this->load->view('update_sessions',$data);
		}
		else{	
			redirect('dashboard');
		}	
		}
	public function update(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$name = $this->input->post('name');
				$start_date = $this->input->post('start_date');
				$status=$this->input->post('status');
				$menu_id = $this->input->post('menu_id');
				
				$data = array(
					'name' =>$name,
					'start_date' => $start_date,          
					'is_active' =>$status
				
				  );
				 
			$this->session_model->update_record($menu_id,$data);
			$this->session->set_flashdata('success_msg', 'Session Updated Successfully');
			redirect('sessions'); 	
			}
			else{	
				redirect('dashboard');
				}	
		}
		
}