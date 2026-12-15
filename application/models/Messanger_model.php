<?php

/**
 * Author: Sandeep Kumar
 * Desc: Messanger Model
 */
class Messanger_model extends CI_Model
{

    protected $userId;
    protected $branchId;
    protected $sessionData;
    
    function __construct(){
        $this->sessionData = $this->session->userdata();
        $this->userId = $this->sessionData['id'];
        $this->branchId = $this->sessionData['login_branch'];
        parent::__construct();
    }

    /** Get users by id
	 *@param $id - primary key to get record
	 *
     */

    function checkBranchAdmin(){
        $checkAndGet =  $this->db->select('branch_ids')
                        ->where('user_id',$this->userId)
                        ->get('user_branch_access')->row_array();

        if( isset($checkAndGet['branch_ids']) && !empty($checkAndGet['branch_ids']) ){
            $ids = explode(',', $checkAndGet['branch_ids']);
            return [ 'column' => 'branch_id', 'id' => $ids ];
        }else{
            $checkAndGet =  $this->db->select('user_id')
                            ->where("FIND_IN_SET('{$this->userId}', branch_ids) > 0")
                            ->get('user_branch_access')->result_array();
            $ids = [];
            if( $checkAndGet ){
                foreach($checkAndGet as $key => $value ){
                    $ids[] = $value['user_id'];    
                }
            }
            return [ 'column' => 'id', 'id' => $ids];
        }
        
    }

    function get_users( $search = '' ){

        $user_id = $this->userId;
        $checkIds = "";
        $accessAllUsers = [1];
        if( !in_array($this->userId, $accessAllUsers)){
            $checkIds = $this->checkBranchAdmin();
        }

        $this->db->select("users.id, users.name, users.email, messages.text , MAX(messages.created_at) AS max_created_at, SUM(CASE WHEN messages.unread = 0 and messages.receiver_id = {$user_id} and messages.sender_id != {$user_id} THEN 1 ELSE 0 END) AS unread_count");
        $this->db->from('users');
        $this->db->join('messages', "(users.id = messages.receiver_id OR users.id = messages.sender_id) AND (sender_id = {$user_id} OR receiver_id = {$user_id})", 'left');
        $this->db->where('users.id !=', $user_id);

        if( isset($checkIds['id']) && !empty($checkIds['id']) ){
            $this->db->group_start();
            $this->db->where("users.branch_id",$this->userId);
            $this->db->or_where_in("users.{$checkIds['column']}",$checkIds['id']);
            $this->db->or_where_in("users.id",$checkIds['id']);
            $this->db->group_end();
            
        }elseif( $this->branchId > 0 ){
            $this->db->group_start();
            $this->db->where("users.branch_id",$this->branchId);
            $this->db->or_where("users.id",$this->branchId);
            $this->db->group_end();
        }

        if( !empty($search) ){
            $this->db->group_start();
            $this->db->where('users.name LIKE', "{$search}%");
            $this->db->or_where('users.email LIKE', "{$search}%");
            $this->db->group_end();
        }

        $this->db->group_by('users.id, users.name');
        $this->db->order_by('messages.text', 'desc');
        $this->db->order_by('max_created_at', 'desc');
        $query = $this->db->get();
        $result = $query->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function checkExistConnection(){
        $user_id = $this->session->userdata('id');
        $numRows = $this->db->where('user_id',$user_id)->get('chat_connections');
        return $numRows->num_rows();
    }

    function createOrUpdateUserConnections($connection_id){
        $user_id = $this->session->userdata('id');
        $data = [
            'connection_id' => $connection_id
        ];
        if($this->checkExistConnection()){
            $this->db->where('user_id',$user_id)
                ->update('chat_connections',$data);
            return true;
        }
        $data = $data + [
            'user_id' => $user_id 
        ];
        $this->db->insert('chat_connections',$data);
        return true;
    }

    function selectedUserConnectionId($receiver){
        $data = $this->db->select('connection_id')
            ->where('user_id',$receiver)->get('chat_connections')->row_array();
        if( $data ){
            return $data['connection_id'];
        }
        return "";
    }

    function getMessagesWithSenderReceiverNames($senderId,$receiver){
       
        $this->db->where('receiver_id',$senderId)
                 ->where('sender_id',$receiver)
                 ->update('messages',['unread' => 1]);
        return $this->db->select('users.name as senderName, receiver.name as receiverName, messages.*')
        ->group_start()
            ->where('receiver_id', $senderId)
            ->where('sender_id', $receiver)
        ->group_end()
        ->or_group_start()
            ->where('receiver_id',$receiver)
            ->where('sender_id', $senderId)
        ->group_end()
        ->join('users','users.id = messages.sender_id','left')
        ->join('users as receiver','receiver.id = messages.receiver_id','left')
        ->order_by('messages.created_at','asc')
        ->get('messages')->result_array();
    }

    function countUnreadMessages(){
        $query =  $this->db->select("id")
            ->where('receiver_id',$this->session->userdata('id'))
            ->where('unread', 0 )
            ->get('messages')->num_rows();

        /* echo $this->db->last_query();
        die; */

        if( $query > 0 ){
            return $query;
        }
        return '';
    }
    
}
