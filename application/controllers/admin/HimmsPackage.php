<?php

 /**
 * Author: Harjinder Singh
 * Desc:HimmsPackage Controller
 *
 */
class HimmsPackage extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Package_model');
    $this->load->model('HiimsPackage_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,8);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}
    }


    /**
   * Index Page for this controller.
   *@param $start - Starting of package table's index to get query
   *
   */
    function index(){
        $data['package'] = $this->HiimsPackage_model->get_limit_package();
        // print_r($data); die;
        $data['_view'] = 'admin/hiims_package/index';
        $this->load->view('layouts/admin/body',$data);
    }


    /**
       * Details package
     * @param $id - primary key to get record
     *
       */
    function details($id){
          $data['package'] = $this->HiimsPackage_model->get_hiims_package($id);
      $data['id'] = $id;
          $data['_view'] = 'admin/hiims_package/details';
          $this->load->view('layouts/admin/body',$data);
    }


    /**
      * Save hiims package
    *@param $id - primary key to update
    *
      */
     function save($id=-1){
     $params = array(
       'package' => html_escape($this->input->post('package')),
       'price' => html_escape($this->input->post('price')),
       'day' => html_escape($this->input->post('day')),
       'remark' => html_escape($this->input->post('remark')),
      );

     $data['id'] = $id;
     //update
         if(isset($id) && $id>0){
       $data['package'] = $this->HiimsPackage_model->get_hiims_package($id);
             if(isset($_POST) && count($_POST) > 0){
                 $this->HiimsPackage_model->update_hiims_package($id,$params);
                 redirect('admin/HimmsPackage/index');
             }else{
                 $data['_view'] = 'admin/hiims_package/form';
                 $this->load->view('layouts/admin/body',$data);
             }
         } //save
     else{
       if(isset($_POST) && count($_POST) > 0){
                 $company_id = $this->HiimsPackage_model->add_hiims_package($params);
                 redirect('admin/HimmsPackage/index');
             }else{
           $data['package'] = $this->HiimsPackage_model->get_hiims_package(0);
                 $data['_view'] = 'admin/hiims_package/form';
                 $this->load->view('layouts/admin/body',$data);
             }
     }

     }


  }
