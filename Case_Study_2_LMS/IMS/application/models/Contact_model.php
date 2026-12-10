<?php
class Contact_model extends CI_Model{
	public function add($name,$company_name,$email,$phone,$address,$city,$state,$zip_code,$country,$image){
		$data = array(
			'name'=>$name,
			'company_name'=>$company_name,
			'email'=>$email,
			'phone'=>$phone,
			'address'=>$address,
			'city'=>$city,
			'state'=>$state,
			'zip_code'=>$zip_code,
			'country'=>$country,
			'image'=>$image
			);
		$this->db->insert('contacts',$data);
	}
	public function getSingleRecord($email){
		$result = $this->db->select('*')->from('contacts')->where('email', $email)->get()->result();
		if($result)
			return $result[0]->email;
		else
			return false;
	}
	public function getRecords(){
		$query = $this->db->select('*')->from('contacts')->order_by('name','ASC')->get()->result_array();
		return $query;
	}
	
	public function del($id){
		$query = $this->db->select('*')->from('contacts')->where('id', $id)->get()->result_array();
		if( $query ){
			 	if(file_exists(CONTACT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY.$query[0]['image']))
				unlink(CONTACT_IMAGE_UPLOAD_PATH_FILE_DIRECTORY_WITH_FORWARD_SLASH.$query[0]['image']);
				$this->db->delete('contacts', array('id' => $id));	
				return true;		
		}
		return false;
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('contacts')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function getTotalRowsCount(){
		return $this->db->count_all_results('contacts');
	}
	public function page_pagination($offset){
				$data = $this->db->select('*')->from('contacts')->limit(3,$offset)->get()->result_array();
				return $data;
		
	}
	public function getRecordsByPagination($per_page, $offset){
		$query = $this->db->select('*')->order_by('date_last_updated','desc')->get('contacts',$per_page, $offset)->result_array();
		return $query;
	}
	function update_record($menu_id,$data){
		$this->db->where('id',$menu_id);
	 	 $this->db->update('contacts',$data);  
		 }
	public function check_data($email, $id){
		$this->db->select('*')->from('contacts');
		$this->db->where('email',$email);
		$this->db->where_not_in('id', $id);
		//$query = $this->db->get()->result();
		$query = $this->db->get();
		if($query->num_rows() > 0)
			return $query->result();		
		return false;
	}
	public function getImage($id){
		
				$result = $this->db->select('image')->from('contacts')->where('id', $id)->get()->result();
				return $result[0]->image;
	}
}
?>