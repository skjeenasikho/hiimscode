<?php

/**
 * Developer: Sandeep Kumar
 * Desc:consultancy_fees Model
 */
class Consultancy_fees_model extends CI_Model
{
	protected $consultancy_fees = 'consultancy_fees';	
	
    function __construct(){
        parent::__construct();
    }
	
	 /** Get consultancy_fees 
	 *@param $id - primary key to get record
	 *
     */
    function get_consultancy_fees(){
		$this->db->order_by('id', 'desc');
     	$result = $this->db->get('consultancy_fees')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	 /** Get consultancy_fees 
	 *@param $id - primary key to get record
	 *
     */
    function store_consultancy_fees($params){
	
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('consultancy_fees')->result_array();
		if($result){
		 $this->db->update('consultancy_fees',$params);
		}else{
			$this->db->insert('consultancy_fees',$params);

		}
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

}
