<?php 
class Income_list_model extends CI_Model{
	public function show_list(){
		$query = $this->db->select('*')->from('income_heads')->order_by('name','ASC')->get()->result_array();
		return $query;
	}
	public function del($id){
		$this->db->delete('income_heads', array('id' => $id));
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('income_heads')->where('id', $id)->get()->result_array();
		return $data;
	}
	function update_record($menu_id,$data)
	{
		$this->db->where('id',$menu_id);
	    $this->db->update('income_heads',$data);  
		}
	public function getSingleRecord($name){
		$result = $this->db->select('*')->from('income_heads')->where('name', $name)->get()->result();
		return array(
			'name' => $result[0]->name
				
			);
	}
	public function check_data($name, $id){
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
}
?>