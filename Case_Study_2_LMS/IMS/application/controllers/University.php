<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class University extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('university_model');
	}
	public function index(){	
  		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$config['base_url'] = basic_url('university/index');
			$config['total_rows'] = $this->university_model->getTotalRowsCount();
			$config['per_page'] = PER_PAGE_ITEMS;
			$config['num_links'] = 10;
			$config['uri_segment'] = 5;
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
			$data['result_data'] = $this->university_model->getRecordsByPagination($config['per_page'], $this->uri->segment(3));
			$this->pagination->initialize($config);
			$this->load->view('university_list',$data);		
		}
		else{
			redirect('dashboard');
		}
	}
	public function addUniversity(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){

			$this->load->view('add_university');	
	}
	else{
		redirect('dashboard');	
			
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){

			$this->load->library('form_validation');
			$this->form_validation->set_rules('uni_name', 'University Name', 'callback_duplicate_university_check');
			if ($this->form_validation->run() == FALSE) {
				$this->load->view('add_university');
				}
			else{
				$uni_name = $this->input->post('uni_name');
				$contact_name = $this->input->post('contact_name');
				$contact_telephone = $this->input->post('contact_telephone');
				$contact_email = $this->input->post('contact_email');
				$general_contact_name = $this->input->post('general_contact_name');
				$general_contact_telephone1 = $this->input->post('general_contact_telephone1');
				$general_contact_telephone2 = $this->input->post('general_contact_telephone2');
				$general_email = $this->input->post('general_email');
				$uni_address = $this->input->post('uni_address');
				$data =$this->university_model->getSingleRecord($uni_name);
				array(
						'uni_name'	=> $data['uni_name']
						
					);
			if($data['uni_name']==$uni_name){
				$this->session->set_flashdata('error_msg', 'University Name already exist');
				$this->load->view('add_university');
			}
			
			else{
				$this->university_model->add($uni_name,$contact_name,$contact_telephone,$contact_email,$general_contact_name,$general_contact_telephone1,$general_contact_telephone2,$general_email,$uni_address);
				$this->session->set_flashdata('success_msg', 'New University Added Successfully');
				redirect('university/addUniversity');
		}
			}
			
		}
		else{	
			redirect('dashboard');
		}	
		
	}
	public function duplicate_university_check($university_name){
	  	if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){

		$data = $this->university_model->getSingleRecord($university_name);
		if($data){
			$this->form_validation->set_message('duplicate_university_check', 'University name '. $university_name . ' already exists');
			return false;
		}  
		return true; 
		}
		else{	
			redirect('dashboard');
		}	
	}
	/*public function university_list(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$data['result_data'] = $this->university_model->getRecords();
			$this->load->view('university_list',$data);
		}
		else{	
			redirect('dashboard');
		}	
	}*/
	public function delete($id){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->university_model->del($id);
			redirect('university');
		}
		else{	
			redirect('dashboard');
		}	
	}
	public function selected($id){
		  if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){

			$data['result_data'] = $this->university_model->getRecordsById($id);
			$data['menu_id'] = $id;
			$this->load->view('update_university',$data);
			}
		else{	
			redirect('dashboard');
		}	
		}
		public function update(){
			 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$uni_name = $this->input->post('uni_name');
				$contact_name = $this->input->post('contact_name');
				$contact_telephone = $this->input->post('contact_telephone');
				$contact_email = $this->input->post('contact_email');
				$general_contact_name  = $this->input->post('general_contact_name');
				$general_contact_telephone1 = $this->input->post('general_contact_telephone1');
				$general_contact_telephone2 = $this->input->post('general_contact_telephone2');
				$general_email = $this->input->post('general_email');
				$uni_address = $this->input->post('uni_address');
				$menu_id = $this->input->post('menu_id');
				$all_data= $this->university_model->check_data($uni_name, $menu_id);
				if($all_data){
					$this->session->set_flashdata('error_msg', 'University Name already exists.');
					redirect('university/selected/'.$menu_id);
				}
							
				else{
					$data = array(
						'uni_name' => $uni_name,          
						'contact_name' =>$contact_name,
						'contact_telephone'=>$contact_telephone,
						'contact_email'=>$contact_email,
						'general_contact_name'=>$general_contact_name,
						'general_contact_telephone1'=>$general_contact_telephone1,
						'general_contact_telephone2'=>$general_contact_telephone2,
						'general_email'=>$general_email,
						'uni_address'=>$uni_address
						);
					$this->university_model->update_record($menu_id, $data);
					$this->session->set_flashdata('success_msg', 'University Name Updated Successfully');
					redirect('university/selected/'.$menu_id);
				}			 	
			}
			else{	
				redirect('dashboard');
				}	
		}
	}
?>