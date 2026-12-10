<?php 
class Payment_heads_model extends CI_Model {
	public function __construct(){
		// Call the CI_Model constructor
		parent::__construct();
	}
	public function getSingleIncomeHeadRecord($name){
		$result = $this->db->select('*')->from('income_heads')->where('name', $name)->get()->result();
		if($result)
			return $result[0]->name;
		else
			return false;
	}
	public function addIncomeHead($name,$description){
		$data = array(
			'name'=> $name,
			'description'=>$description,
			'is_active'=>true
			);
		$this->db->insert('income_heads',$data);
	}
	public function getAllIncomeHeads(){
		$query = $this->db->select('*')->from('income_heads')->order_by('name','ASC')->get()->result_array();
		return $query;
	}
	public function deleteIncomeHead($id){
		$this->db->delete('income_heads', array('id' => $id));
	}
	public function getIncomeHeadById($id){
		$data = $this->db->select('*')->from('income_heads')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function checkIncomeHeadData($name, $id){
		$this->db->select('*')->from('income_heads');
		$this->db->where('name',$name);
		//$this->db->where('isactive','1');
		$this->db->where_not_in('id', $id);
		//$query = $this->db->get()->result();
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
	public function updateIncomeHeadById($menu_id,$data){
		$this->db->where('id',$menu_id);
		$this->db->update('income_heads',$data);  
	}
	public function getSingleExpenseHeadRecord($name){
		$result = $this->db->select('*')->from('expense_heads')->where('name', $name)->get()->result();
		if($result)
			return $result[0]->name;
		else
			return false;
	}
	public function addExpenseHead($name,$description){
		$data = array(
				'name'=> $name,
				'description'=>$description,
				'is_active'=>true
			);
		$this->db->insert('expense_heads',$data);
	}
	public function getAllExpenseHeads(){
		$query = $this->db->select('*')->from('expense_heads')->order_by('name','ASC')->get()->result_array();
		return $query;
	}
	public function deleteExpenseHead($id){
		$this->db->delete('expense_heads', array('id' => $id));
	}
	public function getExpenseHeadById($id){
		$data = $this->db->select('*')->from('expense_heads')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function checkExpenseHeadData($name, $id){
		$this->db->select('*')->from('expense_heads');
		$this->db->where('name',$name);
		$this->db->where_not_in('id', $id);
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
	public function updateExpenseHeadById($menu_id,$data){
		$this->db->where('id',$menu_id);
		$this->db->update('expense_heads',$data);  
	}
}