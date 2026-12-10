<?php
defined('BASEPATH') OR exit('No direct script access allowed');
	class Income_list_controller extends CI_Controller {
		public function __construct(){
			parent::__construct();
			$this->load->model('income_list_model');
		}
	public function index(){	
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data']= $this->income_list_model->show_list();
			$this->load->view('income_list',$data);	
	}
		else{
			redirect('dashboard');	
			
			}	
	}
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->income_list_model->del($id);
			redirect('Income_list_controller/index');
			}
		else{	
			redirect('dashboard');
		}	
	}
	public function selected($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->income_list_model->getRecordsById($id);
			$data['menu_id'] = $id;
			$this->load->view('update_income',$data);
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
			$all_data= $this->income_list_model->check_data($name, $menu_id);
			if($all_data){
					$this->session->set_flashdata('error_msg', ' Income Head already exists.');
					redirect('Income_list_controller/selected/'.$menu_id);
				}
				else{
					$data = array(
						'name' => $name,          
						'description' =>$description
					);
					$this->income_list_model->update_record($menu_id, $data);
					$this->session->set_flashdata('success_msg', ' Income Head Updated Successfully');
					redirect('Income_list_controller/selected/'.$menu_id);
				}			 	
			}
			else{	
				redirect('dashboard');
				}	
		}
			}
?>
	