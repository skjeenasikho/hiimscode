<?php
 /**
 * Author:
 * Desc:SMS Controller
 *
 */
class Notifications extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Notifications_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Notifications table's index to get query
	 *
	 */
	function index(){
		$data['notifications'] = $this->Notifications_model->get_all_notifications();
		$data['_view'] = 'admin/notifications/index';
		$this->load->view('layouts/admin/body',$data);
    }


	/**
     * Save Notifications
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
		$role_ids = $this->input->post('role_id');
		$params = array(
				'title' => html_escape($this->input->post('title')),
        		'role_id' => html_escape(implode(',', (array) $role_ids)),
    			'message' => html_escape($this->input->post('message')),
				'start_date' => html_escape($this->input->post('start_date')),
				'end_date' => html_escape($this->input->post('end_date')),
				'status' => html_escape($this->input->post('status')),
			);

		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['notifications'] = $this->Notifications_model->get_notifications($id);
            if(isset($_POST) && count($_POST) > 0){
				$params['status'] = html_escape($this->input->post('status'));
                $this->Notifications_model->update_notifications($id,$params);
                redirect('admin/notifications/index');
            }else{
                $data['_view'] = 'admin/notifications/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                $notifications_id = $this->Notifications_model->add_notifications($params);
                redirect('admin/notifications/index');
            }else{
			    $data['notifications'] = $this->Notifications_model->get_notifications(0);
                $data['_view'] = 'admin/notifications/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }
/**
     * Details notifications
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['notifications'] = $this->Sms_model->get_sms($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/notifications/details';
        $this->load->view('layouts/admin/body',$data);
	}

}
?>
