<?php 
class Student_biodata_model extends CI_Model {
	public function __construct()
	{
			// Call the CI_Model constructor
			parent::__construct();
	}
	public function addStudent($data_array){
		$this->db->insert('student_biodata', $data_array);
	}
	public function getStudentByRollNumber($roll_number){
		$result = $this->db->select('*')->from('student_biodata')->where('college_roll_number', $roll_number)->get()->result();
		return $result;
	}
	public function updateStudentByRollNumber($roll_number, $data){
		$this->db->where("college_roll_number", $roll_number);
		$this->db->update("student_biodata", $data);		
	}
}