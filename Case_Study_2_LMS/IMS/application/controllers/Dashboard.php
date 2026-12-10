<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('user_model');
	}
	public function index(){		
		$this->showDashboard();		
	}
	private function showDashboard(){			
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$this->load->view("dashboard");
		}
		else{
			$this->load->view('login_form');
		}			
	}
	public function load(){
		$this->load->library('form_validation');
		$this->form_validation->set_rules('user_name', 'User name', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		if ($this->form_validation->run() == FALSE){
			$this->load->view('login_form');
		}
		else{					
			$user_name = $this->input->post("user_name");
			$password = md5($this->input->post("password"));
			if ($this->verifyUser($user_name, $password)){
				$user_detail = $this->user_model->getUserDetail($user_name);
				$session_data = array(
					'user_id' => $user_detail['user_id'],
					'user_name'	=> $user_detail['user_name'],
					'display_name'	=> $user_detail['display_name'],
					'is_logged_in'	=> TRUE,
					'user_role' => $user_detail['user_role']
				);
			$this->session->set_userdata($session_data);			
			}
			else{
				$this->session->set_flashdata('error_msg', 'User and Password does not match!');	
			}
			redirect('dashboard');
		}
	}
	private function verifyUser($user_name, $password){
	  	$user_data = $this->user_model->checkUser($user_name, $password);
		return $user_data;
	}
	public function logOut(){
		$session_items = array('user_name', 'display_name', 'is_logged_in', 'user_role');
		$this->session->unset_userdata($session_items);
		redirect('dashboard');
	}
}
