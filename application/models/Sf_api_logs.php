<?php 

/**
 * Author: Amirul Momenin
 * Desc:Package Model
 */
class Sf_api_logs extends CI_Model
{
	protected $sf_api_logs = 'sf_api_logs';
	//protected $patient_package = 'patient_package';
	
    function __construct(){
        parent::__construct();
    }


    function insert($params){
        $this->db->insert('sf_api_logs',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

}
?>