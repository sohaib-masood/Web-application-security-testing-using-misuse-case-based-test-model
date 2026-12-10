<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Payment_heads extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('payment_heads_model');
	}
	public function index(){
	}
	public function addIncomeHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->load->view('payment_heads_components/add_income_head');
		}
		else{	
			redirect('dashboard');
		}
	}
	public function createIncomeHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->load->library('form_validation');
			$this->form_validation->set_rules('name', ' Income Head', 'callback_duplicateIncomeHeadNameCheck');
			if ($this->form_validation->run() == FALSE) {
				$this->load->view('payment_heads_components/add_income_head');
			}
			else{
				$name = $this->input->post('name');
				$description= $this->input->post('description');
				$data =$this->payment_heads_model->getSingleIncomeHeadRecord($name);
				array(
						'name'	=> $data['name']									
				);
				if($data['name']==$name){
					$this->session->set_flashdata('error_msg', 'Income head name already exist');
				}
				else{
					$this->payment_heads_model->addIncomeHead($name,$description);
					$this->session->set_flashdata('success_msg', 'Income head added successfully.');
				}
				redirect('payment_heads/listIncomeHeads');
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function duplicateIncomeHeadNameCheck($name){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data = $this->payment_heads_model->getSingleIncomeHeadRecord($name);
			if($data){
				$this->form_validation->set_message('duplicateIncomeHeadNameCheck', 'Income Head  '. $name . ' already exists');
				return false;
			}  
			return true;      
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function listIncomeHeads(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data']= $this->payment_heads_model->getAllIncomeHeads();
			//$this->session->set_flashdata('success_msg', 'Income Head Added Successfully');
			$this->load->view('payment_heads_components/income_heads_list',$data);	
		}
		else{
			redirect('dashboard');	
		}	
	}
	public function deleteIncomeHead($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->payment_heads_model->deleteIncomeHead($id);
			$this->session->set_flashdata('success_msg', 'Income Head deleted successfully.');
			redirect('payment_heads/listIncomeHeads');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function editIncomeHead($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->payment_heads_model->getIncomeHeadById($id);
			$data['menu_id'] = $id;
			$this->load->view('payment_heads_components/update_income_head',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function updateIncomeHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$name = $this->input->post('name');
			$description = $this->input->post('description');
			$menu_id = $this->input->post('menu_id');
			$all_data= $this->payment_heads_model->checkIncomeHeadData($name, $menu_id);
			if($all_data){
				$this->session->set_flashdata('error_msg', ' Income Head already exists.');
				redirect('payment_heads/editIncomeHead/'.$menu_id);
			}
			else{
				$data = array(
					'name' => $name,          
					'description' =>$description
				);
				$this->payment_heads_model->updateIncomeHeadById($menu_id, $data);
				$this->session->set_flashdata('success_msg', ' Income Head updated successfully');
				redirect('payment_heads/listIncomeHeads');
			}			 	
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function addExpenseHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		 	$this->load->view('payment_heads_components/add_expense_head');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function createExpenseHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$this->load->library('form_validation');
			$this->form_validation->set_rules('name', ' Expense Head', 'callback_duplicateExpenseHeadNameCheck');
			if ($this->form_validation->run() == FALSE) {
				$this->load->view('payment_heads_components/add_expense_head');
			}
			else{
		 		$name = $this->input->post('name');
		 		$description= $this->input->post('description');
		 		$data =$this->payment_heads_model->getSingleExpenseHeadRecord($name);
				array(
					'name'	=> $data['name']
					
				);
				if($data['name']==$name){
					$this->session->set_flashdata('error_msg', 'Expense Head Name already exist');
				}
				else{
					$this->payment_heads_model->addExpenseHead($name,$description);
					$this->session->set_flashdata('success_msg', 'Expense Head added successfully');
				}
				redirect('payment_heads/listExpenseHeads');
			}
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function duplicateExpenseHeadNameCheck($name){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data = $this->payment_heads_model->getSingleExpenseHeadRecord($name);
			if($data){
				$this->form_validation->set_message('duplicateExpenseHeadNameCheck', 'Expense Head  '. $name . ' already exists');
				return false;
			}  
			return true;      
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function listExpenseHeads(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->payment_heads_model->getAllExpenseHeads();
			$this->load->view('payment_heads_components/expense_heads_list',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function deleteExpenseHead($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->payment_heads_model->deleteExpenseHead($id);
			$this->session->set_flashdata('success_msg', 'Expense Head deleted successfully.');
			redirect('payment_heads/listExpenseHeads');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function editExpenseHead($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->payment_heads_model->getExpenseHeadById($id);			
			$data['menu_id'] = $id;
			$this->load->view('payment_heads_components/update_expense_head',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function updateExpenseHead(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$name = $this->input->post('name');
			$description = $this->input->post('description');
			$menu_id = $this->input->post('menu_id');
			$all_data= $this->payment_heads_model->checkExpenseHeadData($name, $menu_id);
			if($all_data){
				$this->session->set_flashdata('error_msg', ' Expense Head already exists.');
				redirect('payment_heads/editExpenseHead/'.$menu_id);
			}						
			else{
				$data = array(
					'name' => $name,          
					'description' =>$description
				);
				$this->payment_heads_model->updateExpenseHeadById($menu_id, $data);
				$this->session->set_flashdata('success_msg', 'Expense Head Updated Successfully');
				redirect('payment_heads/listExpenseHeads/'.$menu_id);
			}			 	
		}
		else{	
			redirect('dashboard');
		}	
	}
}
?>