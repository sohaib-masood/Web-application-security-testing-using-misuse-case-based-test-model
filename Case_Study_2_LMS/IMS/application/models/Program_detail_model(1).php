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
	public function add_heads($income_head_id,$payment_period_in_month,$amount_per_period,$fee_due_after_months,$count,$program_id){
		$data = array(
		'program_id'=>$program_id,
		'income_head_id'=>$income_head_id,
		'payment_period_in_month'=>$payment_period_in_month,
		'amount_period'=>$amount_per_period,
		'fee_due_after'=>$fee_due_after_months,
		'is_active'=>true
		);
		$this->db->insert('program_fee_structure',$data);
	}
	public function GetAllData(){
		
		$query= $this->db->select('*')->from('program_fee_structure')->get()->result_array();
		return $query;
	}
	public function getHead(){             
		$query= $this->db->select('*')->from('program_detail')->get()->result_array();
		return $query;
	}
	
}
?>
