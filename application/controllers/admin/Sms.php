<?php
 /**
 * Author:
 * Desc:SMS Controller
 *
 */
class Sms extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Sms_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of SMS table's index to get query
	 *
	 */
	function index(){

        $data['sms'] = $this->Sms_model->get_all_sms();
        $data['_view'] = 'admin/sms/index';
        $this->load->view('layouts/admin/body',$data);
    }


	/**
     * Save department
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
		$params = array(
				'sms_title' => html_escape($this->input->post('sms_title')),
        'branch_id' => html_escape($this->input->post('branch_id')),
				'header' => html_escape($this->input->post('header')),
				'template_name' => html_escape($this->input->post('template_name')),
				'template_id' => html_escape($this->input->post('template_id')),
				'content' => html_escape($this->input->post('content')),
				'sms_type' => html_escape($this->input->post('sms_type')),

			);

		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['sms'] = $this->Sms_model->get_sms($id);
            if(isset($_POST) && count($_POST) > 0){
				$params['status'] = html_escape($this->input->post('status'));
                $this->Sms_model->update_sms($id,$params);
                redirect('admin/sms/index');
            }else{
                $data['_view'] = 'admin/sms/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                $sms_id = $this->Sms_model->add_sms($params);
                redirect('admin/sms/index');
            }else{
			    $data['sms'] = $this->Sms_model->get_sms(0);
                $data['_view'] = 'admin/sms/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }
/**
     * Details sms
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['sms'] = $this->Sms_model->get_sms($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/sms/details';
        $this->load->view('layouts/admin/body',$data);
	}

}
?>
