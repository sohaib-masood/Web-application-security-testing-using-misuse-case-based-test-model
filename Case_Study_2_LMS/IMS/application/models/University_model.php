<?php
class University_model extends CI_Model{
	public function add($uni_name,$contact_name,$contact_telephone,$contact_email,$general_contact_name,$general_contact_telephone1,$general_contact_telephone2,$genral_email,$uni_address){
		//echo "in model";
		/*echo $uni_name."<br>";
		echo $contact_name."<br>";
		echo $contact_telephone."<br>";
		echo $contact_email."<br>";
		echo $genral_name."<br>";
		echo $genral_telephone1."<br>";
		echo $genral_telephone2."<br>";
		echo $genral_email."<br>";
		echo $address."<br>";*/
		$data = array(
			'uni_name'=>$uni_name,
			'contact_name'=>$contact_name,
			'contact_telephone'=>$contact_telephone,
			'contact_email'=>$contact_email,
			'general_contact_name'=>$general_contact_name,
			'general_contact_telephone1'=>$general_contact_telephone1,
			'general_contact_telephone2'=>$general_contact_telephone2,
			'general_email'=>$genral_email,
			'uni_address'=>$uni_address
			);
			/*echo $uni_address;
			die();*/
		$this->db->insert('university',$data);
	}
	public function getRecords(){
		$query = $this->db->select('*')->from('university')->order_by('uni_name','ASC')->get()->result_array();
		return $query;
	}
	public function del($id){
		$this->db->delete('university', array('id' => $id));
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('university')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function update_record($menu_id,$data)
	{
		$this->db->where('id',$menu_id);
	    $this->db->update('university',$data);  
	}
	public function getSingleRecord($uni_name){
		$result = $this->db->select('*')->from('university')->where('uni_name', $uni_name)->get()->result();
		if($result)
			return $result[0]->uni_name;
		else
			return false;
	}
	public function check_data($uni_name, $id){
		$this->db->select('*')->from('university');
		$this->db->where('uni_name',$uni_name);
		//$this->db->where('isactive','1');
		$this->db->where_not_in('id', $id);
		//$query = $this->db->get()->result();
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
	public function getUniName($id){
		$data = $this->db->select('*')->from('university')->where('uni_name', $id)->get()->result_array();
		return $data;
	}
	public function getTotalRowsCount(){
		return $this->db->count_all_results('university');
	}
	public function page_pagination($offset){
				$data = $this->db->select('*')->from('university')->limit(3,$offset)->get()->result_array();
				return $data;
		
	}
	public function getRecordsByPagination($per_page, $offset){
		$query = $this->db->select('*')->order_by('uni_name','ASC')->get('university',$per_page, $offset)->result_array();			
		return $query;
	}
}
?>