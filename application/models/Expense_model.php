<?php

/**
 * Author: Sandeep kumar
 * Desc:Expense Model
 */
class Expense_model extends CI_Model
{
	protected $expense = 'expense';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get expense by id
	 *@param $id - primary key to get record
	 *
     */
    function get_expense($id){
        $result = $this->db->get_where('expense',array('id'=>$id))->row_array();
		$result['file'] = $this->db->select('is_aws, file_name')->order_by('id', 'DESC')->get_where('expense_documents', ['expense_id' => $result['id']])->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all expense
	 *
     */
    function get_all_expense(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('expense')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit expense
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_expense_list($branchId, $request, $count = false)
	{
		$this->db->from('expense e');
		$this->db->select([
			'e.id',
			'e.added_by added_by_id',
			'e.title',
			'e.category',
			'e.amount',
			'e.bill_date',
			'e.remark',
			'b.name branch_name',
			'u.name added_by',
		]);
		$this->db->join('branch b', 'b.id = e.branch_id', 'LEFT');
		$this->db->join('users u', 'u.id = e.added_by', 'LEFT');

		if($branchId > 0){
		  	$this->db->where('e.branch_id', $branchId);
		}

		if (!empty($request['date'])) { // date

            $dates = explode(' - ', $request['date']);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(e.bill_date) >=', $fromDate);
                $this->db->where('DATE(e.bill_date) <=', $toDate);
            }
        }

		if (!empty($request['search_text'])) { // search

            $search = trim($request['search_text']);

            $this->db->group_start();
            $this->db->like('e.title', $search);
            $this->db->or_like('e.category', $search);
            if ($branchId <= 0) {
                $this->db->or_like('b.name', $search);
            }
            $this->db->group_end();
        }

        if ($count) {
            return $this->db->count_all_results();
        }

		$this->db->order_by('e.id', 'desc');

		if (isset($request['length']) && $request['length'] != -1) {
            $this->db->limit($request['length'], $request['start']);
        }

        return $this->db->get()->result_array();
    }
	
    /** Count expense rows
	 *
     */
	function get_count_expense(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
       $result = $this->db->from("expense")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new expense
	 *@param $params - data set to add record
	 *
     */
    function add_expense($params){
        $this->db->insert('expense',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	public function add_expense_batch(array $expenses)
	{
		return $this->db->insert_batch('expense', $expenses);
	}

	public function add_expense_document(array $expenses)
	{
		return $this->db->insert('expense_documents', $expenses);
	}
	
    /** function to update expense
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_expense($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('expense',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete expense
	 *@param $id - primary key to delete record
	 *
     */
    function delete_expense($id){
        $status = $this->db->delete('expense',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
}
