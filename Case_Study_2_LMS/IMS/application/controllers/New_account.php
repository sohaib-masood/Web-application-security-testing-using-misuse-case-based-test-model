<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class New_account extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('account_model');
	}
	public function index(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		$this->load->view('new_account');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		$this->load->library('form_validation');
		$this->form_validation->set_rules('title', ' Account Name', 'callback_duplicate_name_check');
			if ($this->form_validation->run() == FALSE) {
				$this->load->view('new_account');
					
			}
		else{
			$title = $this->input->post('title');
			$description = $this->input->post('description');
			$current_balance = $this->input->post('current_balance');
			$data =$this->account_model->getRecords($title);
			array(
					'title'	=> $data['title']
						
					);
			if($data['title']==$title){
				$this->session->set_flashdata('error_msg', 'Account already exist');
			}
			
				else{
					$this->account_model->add($title,$description,$current_balance);
					$this->session->set_flashdata('success_msg', 'Congratulation!! Account Created Successfully');
				}
			redirect('new_account' );
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function duplicate_name_check($title){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){	
		$data = $this->account_model->getRecords($title);
		if($data){
			$this->form_validation->set_message('duplicate_name_check', 'Account Name  '. $title . ' already exists');
			return false;
		}  
		return true;      
	}
	else{	
			redirect('dashboard');
		}	
	}
	public function account_list(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->account_model->getAllRecords();
			$this->load->view('account_list',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function account_balance(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->account_model->getAllRecords();
			$this->load->view('account_balance',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->account_model->del($id);
			redirect('new_account/account_list');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function selected($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->account_model->getRecordsById($id);
			$data['menu_id'] = $id;
			$this->load->view('update_account',$data);
		}
		else{	
			redirect('dashboard');
		}	
		}
		public function update(){
			if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$title = $this->input->post('title');
				$description = $this->input->post('description');
				$menu_id = $this->input->post('menu_id');
				$all_data= $this->account_model->check_data($title, $menu_id);
				if($all_data){
					$this->session->set_flashdata('error_msg', 'Account already exists.');
					redirect('new_account/selected/'.$menu_id);
				}
							
				else{
					$data = array(
						'title' => $title,          
						'description' =>$description
					
					);
					$this->account_model->update_record($menu_id, $data);
					$this->session->set_flashdata('success_msg', 'Account Updated Successfully');
					redirect('new_account/selected/'.$menu_id);
				}			 	
			}
			else{	
				redirect('dashboard');
			}	
	}
	}
?>