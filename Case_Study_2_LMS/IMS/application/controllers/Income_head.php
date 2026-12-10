<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Income_head extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('income_model');
	}
	public function index(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){		
			$this->load->view('income_head');
		}
		else{	
			redirect('dashboard');
		}	
	}
	 public function expense(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){	
			 $this->load->view('expense_head');
		 }
		 	else{	
				redirect('dashboard');
				}	
		 }
	 public function create_income_head(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$this->load->library('form_validation');
				$this->form_validation->set_rules('name', ' Income Head', 'callback_duplicate_Headname_check');
				if ($this->form_validation->run() == FALSE) {
					$this->load->view('income_head');
					}
				else{
					$name = $this->input->post('name');
					$description= $this->input->post('description');
					$data =$this->income_model->getSingleRecord($name);
					array(
							'name'	=> $data['name']
									
								);
				if($data['name']==$name){
					$this->session->set_flashdata('error_msg', 'Income Head Name already exist');
							}
				else{
					$this->income_model->add($name,$description);
					$this->session->set_flashdata('success_msg', 'Income Head Added Successfully');
					}
				redirect('income_head');
				}
				}
			 else{	
				redirect('dashboard');
				}	
				}
	  public function create_expense_head(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->load->library('form_validation');
			$this->form_validation->set_rules('name', ' Expense Head', 'callback_duplicate_name_check');
			if ($this->form_validation->run() == FALSE) {
				$this->load->view('expense_head');
				}
			else{
		 		 $name = $this->input->post('name');
				 $description= $this->input->post('description');
				 $data =$this->income_model->SingleRecord($name);
				array(
					'name'	=> $data['name']
					
				);
			if($data['name']==$name){
				$this->session->set_flashdata('error_msg', 'Expense Head Name already exist');
				}
				else{
					$this->income_model->add_expense_head($name,$description);
					$this->session->set_flashdata('success_msg', 'Expense Head Added Successfully');
				}
			redirect('income_head/expense');
		  }
			  }
			  else{	
				redirect('dashboard');
				}	
				}
	public function duplicate_name_check($name){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data = $this->income_model->SingleRecord($name);
			if($data){
				$this->form_validation->set_message('duplicate_name_check', 'Expense Head  '. $name . ' already exists');
				return false;
		}  
		return true;      
	}
	 else{	
				redirect('dashboard');
				}	
		}
public function duplicate_Headname_check($name){
	if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		$data = $this->income_model->getSingleRecord($name);
		if($data){
			$this->form_validation->set_message('duplicate_Headname_check', 'Income Head  '. $name . ' already exists');
			return false;
		}  
		return true;      
	}
	else{	
				redirect('dashboard');
				}	
	}
	public function expense_list(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->income_model->getRecords();
			$this->load->view('expense_list',$data);
			}
		else{	
			redirect('dashboard');
		}	
	}
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->income_model->del($id);
			redirect('income_head/expense_list');
		}
		else{	
			redirect('dashboard');
		}	
			}
	public function selected($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->income_model->getRecordsById($id);
				/*var_dump($data);
				die();*/
				$data['menu_id'] = $id;
				$this->load->view('update_expense',$data);
				}
				else{	
					redirect('dashboard');
				}	
		}
	public function update(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$name = $this->input->post('name');
			$description = $this->input->post('description');
			$menu_id = $this->input->post('menu_id');
			$all_data= $this->income_model->check_data($name, $menu_id);
			if($all_data){
					$this->session->set_flashdata('error_msg', ' Expense Head already exists.');
					redirect('income_head/selected/'.$menu_id);
				}
							
				else{
					$data = array(
						'name' => $name,          
						'description' =>$description
					);
					$this->income_model->update_record($menu_id, $data);
					$this->session->set_flashdata('success_msg', 'Expense Head Updated Successfully');
					redirect('income_head/selected/'.$menu_id);
				}			 	
			}
			else{	
				redirect('dashboard');
				}	
	}
	 }
?>