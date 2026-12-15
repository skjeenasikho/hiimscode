<?php

/**
 * Author: Amirul Momenin
 * Desc:Package Model
 */
class HiimsPackage_model extends CI_Model
{
	protected $hiims_home_package = 'hiims_home_package';

    function __construct(){
        parent::__construct();
    }

    /** Get package by id
   *@param $id - primary key to get record
   *
     */
    function get_hiims_package($id){
        $result = $this->db->get_where('hiims_home_package',array('id'=>$id))->row_array();
    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }
    return $result;
    }


    /** Get limit package
  	 *@param $limit - limit of query , $start - start of db table index to get query
  	 *
       */
      function get_limit_package(){
  		$branchId=$this->session->userdata('login_branch');
  		$this->db->order_by('id', 'desc');
          $result = $this->db->get('hiims_home_package')->result_array();
  		$db_error = $this->db->error();
  		if (!empty($db_error['code'])){
  			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
  			exit;
  		}
  		return $result;
      }


      /** Get branch package
    *
      */
     function get_hiims_branch_package($branch_id){
     // $this->db->where('branch_id', $branch_id);
         $this->db->order_by('id', 'desc');
         $result = $this->db->get('hiims_home_package')->result_array();
         // echo $this->db->last_query();
     $db_error = $this->db->error();
     if (!empty($db_error['code'])){
       echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
       exit;
     }
     return $result;
     }


      /** function to add new package
     *@param $params - data set to add record
     *
       */
      function add_hiims_package($params){
          $this->db->insert('hiims_home_package',$params);
          $id = $this->db->insert_id();
      $db_error = $this->db->error();
      if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $id;
      }


      /** function to update package
     *@param $id - primary key to update record,$params - data set to add record
     *
       */
      function update_hiims_package($id,$params){
          $this->db->where('id',$id);
          $status = $this->db->update('hiims_home_package',$params);
      $db_error = $this->db->error();
      if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $status;
      }

}
