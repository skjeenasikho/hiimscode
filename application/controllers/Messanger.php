<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 * @property Session $session
 * @property Messanger_model $Messanger_model
 */


class Messanger extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper(['form','comman_helper','cookie', 'url']);
			 $this->load->library('session');
			 $this->load->model('Messanger_model');
			 $this->load->database(); 
			 if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
			 } 
			
		} 
	/**
	 * Index Page for this controller.
	 *
	 */
	public function index(){ 
		$list = $this->Messanger_model->get_users();
		$data = [
			'_view' => 'messanger',
			'list'  => $list
		];
		$this->load->view('layouts/admin/body',$data);
	}

	public function chatUsersList(){
		$search = "";
		if(!empty($this->input->get('search'))){
			$search = $this->input->get('search');
		}
		$list = $this->Messanger_model->get_users($search);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($list));
	}

	public function saveConnectionId(){
		$this->Messanger_model
						->createOrUpdateUserConnections($this->input->get('id'));
		
	}

	public function saveMessages(){
		//$conId = $this->Messanger_model->selectedUserConnectionId($this->input->get('receiver_id'));
		$conId = 0;
		$this->db->where('receiver_id',$this->input->get('sender_id'))
			->where('sender_id',$this->input->get('receiver_id'))
			->update('messages',['unread' => 1]);
		$data = [
			'sender_id' => $this->input->get('sender_id'),
			'receiver_id' => $this->input->get('receiver_id'),
			'text' => $this->input->get('text'),
		];
		$this->db->insert('messages',$data);
		echo json_encode(['connection_id' => $conId ]);
	}

	public function showAllMsgByUser(){
		
		$data = $this->Messanger_model
			->getMessagesWithSenderReceiverNames($this->session->userdata('id'),$this->input->get('receiver_id'));
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}	
}
