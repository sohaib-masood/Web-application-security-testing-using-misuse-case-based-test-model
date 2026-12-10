<?php 
class Expenses_model extends CI_Model{
	public function add($expense_date,$expense_head_id,$comment,$amount,$count,$user_id){
		$data = array(
		'expense_date'=>$expense_date,
		'expense_head_id'=>$expense_head_id,
		'comment'=>$comment,
		'amount'=>$amount,
		'added_by_user_id'=>$user_id
		);
		//var_dump($data);die();
		$this->db->insert('expenses',$data);
	}
	public function getData(){
		$query=$this->db->select('*')->from('expense_heads')->get()->result_array();
		return $query;
		
	}
	public function getExpenses(){
		$query=$this->db->select('*')->from('expenses')->get()->result_array();
		return $query;
		
	}
	public function getTotalRowsCount(){
		return $this->db->count_all_results('expenses');
	}
	public function page_pagination($offset){
				$data = $this->db->select('*')->from('expenses')->limit(3,$offset)->get()->result_array();
				return $data;
		
	}
	public function getRecordsByPagination($per_page, $offset){
		$query = $this->db->select('*')->order_by('expense_date','desc')->get('expenses',$per_page, $offset)->result_array();
		return $query;
		
	}
	public function del($id){
		$this->db->delete('expenses', array('id' => $id));
	}
	public function getRecordsById($id){
		$data = $this->db->select('*')->from('expenses')->where('id', $id)->get()->result_array();
		return $data;
	}
	public function update_record($menu_id,$data){
		
		$this->db->where('id',$menu_id);
	    $this->db->update('expenses',$data);  
		}
		public function multi_del($single_list){ 
		$query = 'delete from expenses where id = ' . $single_list;
		$this->db->query($query);		
	}
	
	
	public function getFilterData($expense_head_id,$start_date,$end_date){
		if($expense_head_id !="" && $start_date==""){
		$data = $this->db->select('*')->from('expenses')->where('expense_head_id', $expense_head_id)->get()->result_array();
		return $data;
		}
		if($expense_head_id !="" && $start_date!=""){
			$query = $this->db->query("select * from expenses WHERE expense_date BETWEEN '$start_date' AND '$end_date'");
    		return $query->result_array();
			
			
			}
	}
	
	
	
}
?>