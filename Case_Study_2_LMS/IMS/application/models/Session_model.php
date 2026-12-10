<?php
class Session_model extends CI_Model{
	public function add($name,$start_date,$status){
		$data = array(
			'name'=> $name,
			'is_active'=>$status,
			'start_date'=>$start_date
		
			);
		$this->db->insert('sessions',$data);
	}
	public function show_list(){
		$query = $this->db->select('*')->from('sessions')->order_by('name','DESC')->get()->result_array();
		return $query;
	}
	public function del($id){
		$this->db->delete('sessions', array('id' => $id));
	}
	
		public function getRecordsById($id){
		$data = $this->db->select('*')->from('sessions')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function update_record($menu_id,$data){
		
		$this->db->where('id',$menu_id);
	    $this->db->update('sessions',$data);  
		}
		
}