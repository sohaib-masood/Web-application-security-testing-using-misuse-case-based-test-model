<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('contact_model');
	}
	public function index(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$config['base_url'] = basic_url('contact/index');
			$config['total_rows'] = $this->contact_model->getTotalRowsCount();
			$config['per_page'] = PER_PAGE_ITEMS;
			$config['num_links'] = 10;
			$config['uri_segment'] = 3;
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
			$data['result_data'] = $this->contact_model->getRecordsByPagination($config['per_page'], $this->uri->segment(3));
			$this->pagination->initialize($config);
			$this->load->view('contact_list',$data);		
		}
		else{
			redirect('dashboard');
		}
	}
	public function addContact(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		 	$data['country_name']= $this->contact_model->getRecords();	
			$this->load->view('add_contact',$data);
		 }
		 else{	
			redirect('dashboard');
		}	
	}
	public function create(){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name', 'Contact Name', 'callback_duplicate_name_check');
		if ($this->form_validation->run() == FALSE) {
					
					$this->load->view('add_contact');
			}
		//echo "in controller";
			else{
					$name = $this->input->post('name');
					$company_name = $this->input->post('company_name');
					$email = $this->input->post('email');
					$phone = $this->input->post('phone');
					$address = $this->input->post('address');
					$city = $this->input->post('city');
					$state = $this->input->post('state');
					$zip_code = $this->input->post('zip_code');
					$country = $this->input->post('country');
					$image = $this->input->post('image');
					$data =$this->contact_model->getSingleRecord($email);
					array(
								'email'	=> $data['email']
								
							);
			if($data['email']==$email){
				$this->session->set_flashdata('error_msg', 'Contact Email already exist');
			
		}
			else{
				if( ($uploaded_file_name = $this->do_upload($_FILES) ) != ""){
					$this->contact_model->add($name,$company_name,$email,$phone,$address,$city,$state,$zip_code,$country,$uploaded_file_name);
					$this->session->set_flashdata('success_msg', 'New Contact Added Successfully');
		}
			
		else{
			redirect('contact/add?msg=Image not uploaded. Please upload image according to guidelines. !');
		}
			}
			
		redirect('contact/addContact');
			}
		}
		else{
			redirect('dashboard');
			}
		}
	public function do_upload($files){
		$allowedExts = array("gif", "jpeg", "JPG", "jpg", "png");
		$temp = explode(".", $files["image"]["name"]);
		$extension = end($temp);
		if((($files["image"]["type"] == "image/gif")
		|| ($files["image"]["type"] == "image/jpeg")
		|| ($files["image"]["type"] == "image/jpg")
		|| ($files["image"]["type"] == "image/pjpeg")
		|| ($files["image"]["type"] == "image/x-png")
		|| ($files["image"]["type"] == "image/png"))
		&& ($files["image"]["size"] < UPLOAD_IMAGE_FILE_SIZE)
		&& in_array($extension, $allowedExts)){
			if ($files["image"]["error"] > 0){
				return "";
			}
		  	else{				
				$location = CONTACT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY;
				if (file_exists($location . $files["image"]["name"])){
					$files["image"]["name"] = makeNewValidFileName($location, $files["image"]["name"]);
					move_uploaded_file($files["image"]["tmp_name"],
			  		$location . $files["image"]["name"]);	
					return $files["image"]["name"];
			 	}
				else{
			  		move_uploaded_file($files["image"]["tmp_name"],$location . $files["image"]["name"]);	
					return $files["image"]["name"];		  
			  	}
			}
		}
		else{
			return "";
		}		
	}
		public function duplicate_name_check($name){
			if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$data = $this->contact_model->getSingleRecord($name);
			if($data){
				$this->form_validation->set_message('duplicate_name_check', 'Contact name '. $name . ' already exists');
				return false;
		}  
		return true;      
	}
	else{	
			redirect('dashboard');
			}
		}
	
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$this->contact_model->del($id);
			redirect('contact');
		}
		else{	
			redirect('dashboard');
			}	
	}
	public function selected($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
			$data['result_data'] = $this->contact_model->getRecordsById($id);
			$data['menu_id'] = $id;
			$this->load->view('update_contact',$data);
		}
		else{	
			redirect('dashboard');
		}	
		}
		public function update(){
			if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){
				$name = $this->input->post('name');
				$company_name = $this->input->post('company_name');
				$email = $this->input->post('email');
				$phone = $this->input->post('phone');
				$address  = $this->input->post('address');
				$city = $this->input->post('city');
				$state = $this->input->post('state');
				$zip_code = $this->input->post('zip_code');
				$country = $this->input->post('country');
				$menu_id = $this->input->post('menu_id');
				$image_name = "";
				$all_data= $this->contact_model->check_data($email, $menu_id);
				if($all_data){
					$this->session->set_flashdata('error_msg', 'Contact Email already exists.');
					redirect('contact/selected/'.$menu_id);
				}
							
				else{
					if(!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
					}
					else{
			 			if( ($uploaded_file_name = $this->do_upload($_FILES) ) != ""){
							$image_name = $uploaded_file_name;
							unlink(CONTACT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY_WITH_FORWARD_SLASH . $this->contact_model->getImage($menu_id));
				}	
					
				else{
					redirect('slider/selected/'. $menu_id . '?msg=Image not uploaded. Please upload image according to guidelines. !');
				}			
					}
					
					if($image_name == ""){
					$data = array(
						'name' => $name,          
						'company_name' =>$company_name,
						'email'=>$email,
						'phone'=>$phone,
						'address'=>$address,
						'city'=>$city,
						'state'=>$state,
						'zip_code'=>$zip_code,
						'country'=>$country,
						
						//'image'=>$image_name
						);
					}
			   else{
				$data = array(
						'name' => $name,          
						'company_name' =>$company_name,
						'email'=>$email,
						'phone'=>$phone,
						'address'=>$address,
						'city'=>$city,
						'state'=>$state,
						'zip_code'=>$zip_code,
						'country'=>$country,
						'image'=>$image_name
						);
			}
			
				$this->contact_model->update_record($menu_id, $data);
				$this->session->set_flashdata('success_msg', 'Contact Name Updated Successfully');
				redirect('contact/selected/'.$menu_id);
				}	
			}
			
			else{	
				redirect('dashboard');
				}	
		}
		
		
	}
?>