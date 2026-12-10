<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Expenses extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('expenses_model');
		$this->load->library('pagination');
		
	}
	public function index(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$config['base_url'] = basic_url('expenses/index');
			$config['total_rows'] = $this->expenses_model->getTotalRowsCount();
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
			$data['expenses'] = $this->expenses_model->getRecordsByPagination($config['per_page'], $this->uri->segment(3));
			$this->pagination->initialize($config);
			 $data['result']= $this->expenses_model->getData();
			
			$this->load->view('list_expenses',$data);		
		}
		else{
			redirect('dashboard');
		}
	}
	
	public function addExpenses(){
		$data['result_data']= $this->expenses_model->getData();
		$this->load->view('add_expenses',$data);
	}
	public function create(){
		 if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$user_id= $this->session->userdata('user_id');
			$count =$this->input->post('count');
			for($i=0;$i<=$count;$i++){
				if($i < 1){
					$expense_date = $this->input->post('expense_date');
					$expense_head_id = $this->input->post('expense_head_id');
					$comment = $this->input->post('comment');
					$amount = $this->input->post('amount');
		
			$this->expenses_model->add($expense_date,$expense_head_id,$comment,$amount,$count,$user_id);
				}
		else{
			$expense_date = $this->input->post('expense_date'.$i);
			$expense_head_id = $this->input->post('expense_head_id'.$i);
			$comment = $this->input->post('comment'.$i);
			$amount = $this->input->post('amount'.$i);
		$this->expenses_model->add($expense_date,$expense_head_id,$comment,$amount,$count,$user_id);
		}
			
			}
		 $this->session->set_flashdata('success_msg', 'Expenses Added Successfully');
		redirect('expenses/addExpenses',$data);
		 }
		else{
			redirect('dashboard');
		}
	}
	public function delete($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$this->expenses_model->del($id);
			redirect('expenses');
		}
		else{	
			redirect('dashboard');
			}	
	}
	public function selected($id){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$data['result_data'] = $this->expenses_model->getRecordsById($id);
			$data['menu_id'] = $id;
			$this->load->view('update_expenses',$data);
		}
		else{	
			redirect('dashboard');
		}	
		}
		public function update(){
			if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
				
			$expense_date = $this->input->post('expense_date');
			$expense_head_id = $this->input->post('expense_head_id');
			$comment = $this->input->post('comment');
			$amount = $this->input->post('amount');
			$menu_id = $this->input->post('menu_id');
			
			$data = array(
				'expense_date'=>$expense_date,
				'expense_head_id'=>$expense_head_id,
				'comment'=>$comment,
				'amount'=>$amount
		);
			$this->expenses_model->update_record($menu_id, $data);
			 $this->session->set_flashdata('success_msg', 'Expenses Updated Successfully');
			redirect('expenses');
				}			 	
			
			else{	
				redirect('dashboard');
				}	
	}
	public function multi_delete($id_list = ""){
		if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE){
			$id_list = $this->input->post('id_list');
			$id_list = substr($id_list, 0, strlen($id_list)-1);
			$id_list = explode('_', $id_list);
			foreach($id_list as $single_list){
				$this->expenses_model->multi_del($single_list);
			}
		}
		else
			redirect('dashboard');
     }
	 public function filter(){
		$expense_head_id = $this->input->post('expense_head_id');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');
		$data['expenses']=$this->expenses_model->getFilterData($expense_head_id,$start_date,$end_date);
		/*var_dump($data);
		die();*/
		$data['result']= $this->expenses_model->getData();
		$this->load->view('list_expenses',$data);
		
	 }
	 
}