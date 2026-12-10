<?php 
class Campus_model extends CI_Model {
	public function getAllCampuses(){
		return $this->db->select('*')->from('campus')->get()->result();
	}
}