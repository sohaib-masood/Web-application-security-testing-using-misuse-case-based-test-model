<?php 
class Test_model extends CI_Model{
	
	public function getProgramById($program_id){
		return $this->db->select('p.id as program_id, p.program_name as program_name, p.is_active as program_status, u.uni_name as university_name, u.id as university_id, pl.program_level_name as program_level, pl.id as program_level_id, pt.program_type_name as program_type, pt.id as program_type_id')->from('program_detail as p')->join('university as u', 'p.affiliative_body = u.id', 'inner')->join('program_level as pl', 'p.program_level = pl.id', 'inner')->join('program_type as pt', 'p.program_type = pt.id', 'inner')->where('p.id', $program_id)->order_by('u.uni_name')->get()->result();
	}
	public function getAllSessions(){
		$data=$this->db->select('*')->from('sessions')->where('is_active', 1)->get()->result_array();
		return $data;		
	}
	public function getProgramSessions($id){
		return $this->db->select('*')->from('program_sessions')->where('program_id', $id)->get()->result();
	}
	
	public function sessionDefinedForProgram($program_id, $session_id){
		$result = $this->db->select('count(id) as count_row')->from('program_sessions')->where('program_id', $program_id)->where('session_id', $session_id)->get()->result();
		return $result[0]->count_row;
	}
	public function defineProgramSession($program_id, $session_id){
		$data = array(
			'program_id' => $program_id, 
			'session_id' => $session_id,
			'is_active' => '1'
		);
		$this->db->insert('program_sessions', $data);
	}
	
	}
?>