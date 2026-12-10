<?php
class Income_model extends CI_Model{
	public function add($name,$description){
		$data = array(
			'name'=> $name,
			'description'=>$description,
			'is_active'=>true
			);
		$this->db->insert('income_heads',$data);
	}
	public function add_expense_head($name,$description){
		$data = array(
			'name'=> $name,
			'description'=>$description,
			'is_active'=>true
			);
		$this->db->insert('expense_heads',$data);
	}
	public function getSingleRecord($name){
		$result = $this->db->select('*')->from('income_heads')->where('name', $name)->get()->result();
		if($result)
			return $result[0]->name;
		else
			return false;
	}
	public function SingleRecord($name){
		$result = $this->db->select('*')->from('expense_heads')->where('name', $name)->get()->result();
		if($result)
			return $result[0]->name;
		else
			return false;
	}
	public function getRecords(){
		$query = $this->db->select('*')->from('income_heads')->order_by('name','ASC')->get()->result_array();
		return $query;
	}
	public function del($id){
		$this->db->delete('expense_heads', array('id' => $id));
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('expense_heads')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function check_data($name, $id){
		$this->db->select('*')->from('expense_heads');
		$this->db->where('name',$name);
		//$this->db->where('isactive','1');
		$this->db->where_not_in('id', $id);
		//$query = $this->db->get()->result();
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
	public function update_record($menu_id,$data){
		$this->db->where('id',$menu_id);
	    $this->db->update('expense_heads',$data);  
		}
		function highest_id(){
			$data = $this->db->select_max('id', 'id')->from('income_heads')->get()->result();
			return $data;
		}
}

?>