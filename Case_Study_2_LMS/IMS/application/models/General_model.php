<?php
class General_model extends CI_Model{
	public function getAdmissionStatus(){
		return $this->db->select('*')->from('admission_status')->get()->result();
	}
}
?>