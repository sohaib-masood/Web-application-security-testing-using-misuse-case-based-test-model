<?php 
class Account_model extends CI_Model{
	public function add($title,$description,$current_balance){
		$data = array(
				'title'=>$title,
				'description'=>$description,
				'current_balance'=>$current_balance,
				'is_active'=>true
				);
			$this->db->insert('accounts',$data);
			}
	public function getRecords($title){
		$result = $this->db->select('*')->from('accounts')->where('title', $title)->get()->result();
		if($result)
			return $result[0]->title;
		else
			return false;
			}
	public function del($id){
		$this->db->delete('accounts', array('id' => $id));
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('accounts')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function update_record($menu_id,$data){
		$this->db->where('id',$menu_id);
	    $this->db->update('accounts',$data); 
	    return $data; 
		}
	public function getAllRecords(){
		$query = $this->db->select('*')->from('accounts')->order_by('title','ASC')->get()->result_array();
		return $query;
	}
	public function check_data($title, $id){
		$this->db->select('*')->from('accounts');
		$this->db->where('title',$title);
		$this->db->where_not_in('id', $id);
		//$query = $this->db->get()->result();
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
}
?>