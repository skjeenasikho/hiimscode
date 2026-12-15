<?php

/**
 * Developer: Harjinder Singh
 * Desc:AgentDialerAccess Model
 */
class AgentDialerAccess_model extends CI_Model
{
	protected $agent_dialer_access = 'agent_dialer_access';

	function __construct()
	{
		parent::__construct();
	}

  function get_all_agents() {
    $this->db->select('users.*,agent_dialer_access.user_id, agent_dialer_access.server_local_ip_address, agent_dialer_access.server_ip_address, agent_dialer_access.server_username');
		$this->db->join('agent_dialer_access', 'agent_dialer_access.user_id=users.id', 'left');
    $this->db->where('group_id', 10);
    $this->db->where('status', 'active');
		$result = $this->db->get('users')->result_array();
    // echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
  }


  /** Get users by id
 *@param $id - primary key to get record
 *
   */
  function get_users($id){
    $this->db->select('users.*,agent_dialer_access.user_id, agent_dialer_access.server_local_ip_address, agent_dialer_access.server_ip_address, agent_dialer_access.server_username');
    $this->db->join('agent_dialer_access', 'agent_dialer_access.user_id=users.id', 'left');
    $this->db->where('users.id',$id);
    $result = $this->db->get('users')->row_array();
    //$result = $this->db->get_where('users',array('id'=>$id))->row_array();
    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }
    return $result;
  }

  function get_agent_access($id) {
    $this->db->select('agent_dialer_access.*');
    $this->db->where('agent_dialer_access.user_id',$id);
    $result = $this->db->get('agent_dialer_access')->row_array();
    // echo $this->db->last_query();
    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }
    return $result;
  }


  public function add_dialer_access($params) {
		$this->db->insert('agent_dialer_access', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
  }


	public function update_dialer_access($dialerAccessId, $params) {
		$this->db->where('id', $dialerAccessId);
		$status = $this->db->update('agent_dialer_access', $params);
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

}
