<?php 
class Program_detail_model extends CI_Model{
	public function GetProgramLevelName(){
		$query= $this->db->select('*')->from('program_level')->get()->result_array();
		return $query;
	}
	public function GetProgramType(){
		$query= $this->db->select('*')->from('program_type')->get()->result_array();
		return $query;
	}
	public function GetPaymentPeriod(){
		$query= $this->db->select('*')->from('payment_period')->get()->result_array();
		return $query;
	}
	public function feeDue(){
		$query= $this->db->select('*')->from('fee_due_after')->order_by('id', 'asc')->get()->result_array();
		return $query;
	}
	public function GetProgramId(){
		$query= $this->db->select('*')->from('program_detail')->get()->result_array();
		return $query;
	}
	public function add($program_name,$program_level,$affiliative_body,$program_type){
		$data=array(
		'program_name'=>$program_name,
		'program_level'=>$program_level,
		'affiliative_body'=>$affiliative_body,
		'program_type'=>$program_type,
		'is_active'=>true
		);
		$this->db->insert('program_detail',$data);
	}
	public function updateProgramById($program_id, $program_name,$program_level,$affiliative_body,$program_type){
		$data=array(
			'program_name'=>$program_name,
			'program_level'=>$program_level,
			'affiliative_body'=>$affiliative_body,
			'program_type'=>$program_type,
			'is_active'=>true
		);
		//var_dump($data);die();
		$this->db->where('id', $program_id);
		$this->db->update('program_detail',$data);
	}
	public function add_heads($income_head_id,$program_type_components_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id){
		$data = array(
			'program_id'=>$program_id,
			'program_type_components_id'=>$program_type_components_id,
			'income_head_id'=>$income_head_id,
			'payment_period_id'=>$payment_period_in_month,
			'amount_period'=>$amount_per_period,
			'fee_due_after_id'=>$fee_due_after_months,
			'is_active'=>true
		);
		
		$this->db->insert('program_fee_structure',$data);
	}
	public function GetAllData(){
		$query= $this->db->select('*')->from('program_fee_structure')->get()->result_array();
		return $query;
	}
	public function getActivePrograms(){
		return $this->db->select('p.id as program_id, p.program_name as program_name, p.is_active as program_status, u.uni_name as university_name, pl.program_level_name as program_level, pt.program_type_name as program_type')->from('program_detail as p')->join('university as u', 'p.affiliative_body = u.id', 'inner')->join('program_level as pl', 'p.program_level = pl.id', 'inner')->join('program_type as pt', 'p.program_type = pt.id', 'inner')->order_by('u.uni_name')->get()->result();
	}
	public function changeProgramStatus($program_id, $status_to){
		//echo $this->db->last_query(); die();
		$data = array(
			'is_active' => $status_to
		);
		$this->db->where('id',$program_id);
	    $this->db->update('program_detail',$data); 		
	}
	public function getAllSessionsByAllPrograms(){
		$this->db->select('ss.name as sessions_name, ss.id as sessions_id, p.id as program_id');
		$this->db->from('program_detail as p');
		$this->db->join('program_sessions as ps', 'ps.program_id = p.id', 'inner');
		$this->db->join('sessions as ss', 'ps.session_id = ss.id', 'inner');
		$this->db->join('university as u', 'p.affiliative_body = u.id', 'inner');
		$this->db->order_by('u.uni_name');
		$this->db->order_by('p.id');
		$this->db->order_by('ss.id');
		return $this->db->get()->result();
	}
	public function getHead(){             
		$query= $this->db->select('*')->from('program_fee_structure')->get()->result_array();
		return $query;
	}
	public function getSingleProgram($id){
		$this->db->select('*')->from('program_detail');
		$this->db->where('id',$id);
		return $this->db->get()->result();
		
	}
	public function getProgramByParameters($parameters){
		return $this->db->select('p.id as program_id, p.program_name as program_name, p.is_active as program_status, u.uni_name as university_name, pl.program_level_name as program_level, pt.program_type_name as program_type')->from('program_detail as p')->join('university as u', 'p.affiliative_body = u.id', 'inner')->join('program_level as pl', 'p.program_level = pl.id', 'inner')->join('program_type as pt', 'p.program_type = pt.id', 'inner')->where($parameters)->order_by('u.uni_name')->get()->result();
	}
	public function getLevelsByUniversity($university_id){
		return $query = $this->db->select('pl.id, pl.program_level_name')->from('program_detail as pd')->join('program_level as pl', 'pd.program_level = pl.id', 'inner')->where('pd.affiliative_body', $university_id)->group_by('pl.id')->order_by('pl.id', 'asc')->get()->result();
	}
	public function getProgramByUniversityAndLevel($university_id, $level_id){
		return $this->db->select('id, program_name')->from('program_detail')->where('affiliative_body', $university_id)->where('program_level', $level_id)->get()->result();
	}
	public function getOfferedInSessions($program_id){
		return $this->db->select('s.id, s.name')->from('program_sessions as ps')->join('sessions as s', 'ps.session_id = s.id', 'inner')->where('ps.program_id', $program_id)->where('ps.is_active', '1')->order_by('s.id', 'ASC')->get()->result();
	}
	public function getSessionsByProgramIds($program_ids){
		if(sizeof($program_ids) == 0)
			return NULL;
		$this->db->select('ss.name as sessions_name, ss.id as sessions_id, p.id as program_id');
		$this->db->from('program_detail as p');
		$this->db->join('program_sessions as ps', 'ps.program_id = p.id', 'inner');
		$this->db->join('sessions as ss', 'ps.session_id = ss.id', 'inner');
		$this->db->join('university as u', 'p.affiliative_body = u.id', 'inner');
		$this->db->where_in('p.id', $program_ids);
		$this->db->order_by('u.uni_name');
		$this->db->order_by('p.id');
		$this->db->order_by('ss.id');
		return $this->db->get()->result();
	}
	public function deleteProgramById($program_id){
		$this->db->where('id', $program_id);
		$this->db->delete('program_detail');
		$this->db->where('program_id', $program_id);
		$this->db->delete('program_fee_structure');
		$this->db->where('program_id', $program_id);
		$this->db->delete('program_sessions');
	}
	public function getProgramById($program_id){
		return $this->db->select('p.id as program_id, p.program_name as program_name, p.is_active as program_status, u.uni_name as university_name, u.id as university_id, pl.program_level_name as program_level, pl.id as program_level_id, pt.program_type_name as program_type, pt.id as program_type_id')->from('program_detail as p')->join('university as u', 'p.affiliative_body = u.id', 'inner')->join('program_level as pl', 'p.program_level = pl.id', 'inner')->join('program_type as pt', 'p.program_type = pt.id', 'inner')->where('p.id', $program_id)->order_by('u.uni_name')->get()->result();
	}
	public function getProgramFeeStructureById($program_id){
		return $this->db->select('*')->from('program_fee_structure')->where('program_id', $program_id)->order_by('id', 'ASC')->get()->result();
	}
	public function deleteProgramHeadsByProgramId($program_id){
		$this->db->where('program_id', $program_id);
		$this->db->delete('program_fee_structure');
	}
	public function getProgramFeeStructureByProgramId($program_id){
		return $this->db->select('*')->from('program_fee_structure')->where('program_id', $program_id)->order_by('id', 'asc')->get()->result();
	}
	public function getProgramSessions($id){
		return $this->db->select('*')->from('program_sessions')->where('program_id', $id)->get()->result();
	}
	public function getAllSessions(){
		$data=$this->db->select('*')->from('sessions')->where('is_active', 1)->get()->result_array();
		return $data;		
	}
	public function defineProgramSession($program_id, $session_id){
		$data = array(
			'program_id' => $program_id, 
			'session_id' => $session_id,
			'is_active' => '1'
		);
		$this->db->insert('program_sessions', $data);
	}
	public function sessionDefinedForProgram($program_id, $session_id){
		$result = $this->db->select('count(id) as count_row')->from('program_sessions')->where('program_id', $program_id)->where('session_id', $session_id)->get()->result();
		return $result[0]->count_row;
	}
	public function deleteProgramSession($program_id, $session_id){
		$data = array(
			'program_id' => $program_id,
			'session_id' => $session_id
		);
		$this->db->where($data);
	
		$this->db->delete('program_sessions', $data);
	}
	public function getProgramTypeComponents($program_id){
		return $this->db->select('ptc.id as program_type_component_id, ptc.program_type_part_name')->from('program_detail as pd')->join('program_type as pt', 'pd.program_type = pt.id', 'inner')->join('program_type_components as ptc', 'pt.id = ptc.program_type_id', 'inner')->where('pd.id', $program_id)->get()->result();
	}
	
		public function getAmount($id){
		return $this->db->select('*')->from('program_fee_structure')->where('program_id', $id)->order_by('id', 'ASC')->get()->result();
	}
	public function update_heads($income_head_id,$program_type_components_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id){
		$data = array(
			'program_id'=>$program_id,
			'program_type_components_id'=>$program_type_components_id,
			'income_head_id'=>$income_head_id,
			'payment_period_id'=>$payment_period_in_month,
			'amount_period'=>$amount_per_period,
			'fee_due_after_id'=>$fee_due_after_months,
			'is_active'=>true
		);
		
		$this->db->insert('program_fee_structure',$data);
	}	
	public function getProgramFirstPart($program){
		$query = $this->db->select('id')->where('program_type_id', $program)->order_by('internal_sort_order', 'ASC')->get('program_type_components',1)->result_array();
		return $query;
		
	}
		
}
?>
