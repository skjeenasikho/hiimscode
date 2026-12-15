<?php

 /**
 * Author: 
 * Desc:Panel Controller
 *
 */
class Panel extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Panel_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
		$userGroupID=$this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin
		$group=array(1,2);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
          }
                 }
		     /**
	 * Index Page for this controller.
	 *@param $start - Starting of Panel table's index to get query
	 *
	 */
    function index(){
		
        $data['panel'] = $this->Panel_model->get_all_panel();		
        $data['_view'] = 'admin/panel/index';
        $this->load->view('layouts/admin/body',$data);
    }

	 /**
     * Save panel
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   			
		$params = array(
				'name' => html_escape($this->input->post('name')),
				'status' => html_escape($this->input->post('status')),
			);
		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['panel'] = $this->Panel_model->get_panel($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Panel_model->update_panel($id,$params);
                redirect('admin/panel/index');
            }else{
                $data['_view'] = 'admin/panel/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else
		{
			if(isset($_POST) && count($_POST) > 0){   
                $panel_id = $this->Panel_model->add_panel($params);
                redirect('admin/panel/index');
            }else{  
			    $data['panel'] = $this->Panel_model->get_panel(0);
                $data['_view'] = 'admin/panel/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
    /**
     * Details panel
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['panel'] = $this->Panel_model->get_panel($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/panel/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
}
		
		