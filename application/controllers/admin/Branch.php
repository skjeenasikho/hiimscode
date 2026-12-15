<?php
 /**
 * Author: Amirul Momenin
 * Desc:Branch Controller
 *
 */
class Branch extends CI_Controller{
  public $validExtension;
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Registration_model');
		$this->load->model('Kansoft_api_model');
    $this->load->model('Warehouse_api_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		if ($userGroupID!=1 && $userGroupID != 5) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}
    $this->validExtension = ['image/png', 'image/jpg', 'image/jpeg'];
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of branch table's index to get query
	 *
	 */
    function index($start=0){
		$limit = 10;
        $data['branch'] = $this->Branch_model->get_limit_branch();
        $data['_view'] = 'admin/branch/index';
        $this->load->view('layouts/admin/body',$data);
    }

	 /**
     * Save branch
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
      if(!empty($_POST['show_to_agent'])) {
        $show_to_agent = "yes";
      } else {
        $show_to_agent = "no";
      }
		$params = array(
			'name' => html_escape($this->input->post('name')),
			'phone_number' => html_escape($this->input->post('phone_number')),
			'email_address' => html_escape($this->input->post('email_address')),
			'pan_no' => html_escape($this->input->post('pan_no')),
			'pin_code' => html_escape($this->input->post('pin_code')),
			'state' => html_escape($this->input->post('state')),
			'area_id' => html_escape($this->input->post('area_id')),
			'tehsil' => html_escape($this->input->post('tehsil')),
			'district' => html_escape($this->input->post('district')),
			'address' => html_escape($this->input->post('address')),
			'firm_name' => html_escape($this->input->post('firm_name')),
			'description' => html_escape($this->input->post('description')),
			'tin_no' => html_escape($this->input->post('tin_no')),
			'credit_limit' => html_escape($this->input->post('credit_limit')),
			'tat' => html_escape($this->input->post('tat')),
			'cst_no' => html_escape($this->input->post('cst_no')),
			'type' => html_escape($this->input->post('type')),
			'bank_name' => html_escape($this->input->post('bank_name')),
			'acc_no' => html_escape($this->input->post('acc_no')),
			'ifsc_code' => html_escape($this->input->post('ifsc_code')),
			'bank_branch_name' => html_escape($this->input->post('bank_branch_name')),
			'gst_number' => html_escape($this->input->post('gst_number')),
			'stock' => html_escape($this->input->post('stock')),
			'dp' => html_escape($this->input->post('dp')),
			'warehouse' => html_escape($this->input->post('warehouse')),
			'bypass_mapping' => html_escape($this->input->post('bypass_mapping')),
			'bypass_dr_scheme' => html_escape($this->input->post('bypass_dr_scheme')),
			'courier_application' => html_escape($this->input->post('courier_application')),
			'state_code' => html_escape($this->input->post('state_code')),
			'branch_code' => html_escape($this->input->post('branch_code')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'branch_user' => html_escape($this->input->post('branch_user')),
			'user_password' => html_escape($this->input->post('user_password')),
			'sms' => html_escape($this->input->post('sms')),
      'advanced_referral_amount' => html_escape($this->input->post('advanced_referral_amount')),
      'referral_amount_in_percent' => html_escape($this->input->post('referral_amount_in_percent')),
			'panel' => serialize($this->input->post('panel')),
			'branch_status' => html_escape($this->input->post('branch_status')),
      'show_to_agent' => $show_to_agent,
			'status' => html_escape($this->input->post('status')),
			'is_panel' => html_escape($this->input->post('is_panel')),
			'is_franchise' => html_escape($this->input->post('is_franchise')),
			'shuddhi_uuid' => html_escape($this->input->post('shuddhi_uuid')),
      'maplink' => html_escape($this->input->post('maplink')),
      'homeopathic_status' => (isset($_POST['homeopathic_status']) && $_POST['homeopathic_status'] == 'on' )?1:0,
      'homeopathic_doctor' => $_POST['homeopathic_doctor']??'',
      'homeopathic_license' => $_POST['homeopathic_license']??'',
      'wifi_status' => $_POST['wifi_status']??'deactive',
      'branch_name' => trim(html_escape($this->input->post('branch_name'))),
      'branch_code_new' => trim(html_escape($this->input->post('branch_code_new'))),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['branch'] = $this->Branch_model->get_branch($id);
            if(isset($_POST) && count($_POST) > 0){
                $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
				if($areaName){
				 $params['area']=$areaName;
				}

        if(!empty($_FILES['branch_logo']['name'])) {
              $_FILES['file']['name']      = time() . '-branch_logo-' . $_FILES['branch_logo']['name'];
              $_FILES['file']['type']      = $_FILES['branch_logo']['type'];
              $_FILES['file']['tmp_name']  = $_FILES['branch_logo']['tmp_name'];
              $_FILES['file']['error']     = $_FILES['branch_logo']['error'];
              $_FILES['file']['size']      = $_FILES['branch_logo']['size'];

              if (!in_array($_FILES['file']['type'], $this->validExtension)) {
                $this->session->set_flashdata('error', 'In Valid file type. Valid are JPG, JPEG, PNG');
                redirect('admin/branch/index');
              }

              $config['upload_path']       = "./public/uploads/images/branch_logo";
              $config['allowed_types']     = "jpg|jpeg|png";
              $config['max_size']          = 9979480;

              $this->load->library('upload', $config);

              if ($this->upload->do_upload('file')) {
                $upload_data   		      = $this->upload->data();
                $report_image			  = "uploads/images/branch_logo/" . $upload_data['file_name'];
                $params['branch_logo'] = $report_image;
              }
            }

            // Upload Branch logo 2
            if (!empty($_FILES['branch_logo_2']['name'])) {
              $_FILES['file']['name']      = time() . '-branch_logo_2-' . $_FILES['branch_logo_2']['name'];
              $_FILES['file']['type']      = $_FILES['branch_logo_2']['type'];
              $_FILES['file']['tmp_name']  = $_FILES['branch_logo_2']['tmp_name'];
              $_FILES['file']['error']     = $_FILES['branch_logo_2']['error'];
              $_FILES['file']['size']      = $_FILES['branch_logo_2']['size'];

              if (!in_array($_FILES['file']['type'], $this->validExtension)) {
                $this->session->set_flashdata('error', 'In Valid file type. Valid are JPG, JPEG, PNG');
                redirect('admin/branch/index');
              }

              $config['upload_path']       = "./public/uploads/images/branch_logo";
              $config['allowed_types']     = "jpg|jpeg|png";
              $config['max_size']          = 9979480;

              $this->load->library('upload', $config);

              if ($this->upload->do_upload('file')) {
                $upload_data   		      = $this->upload->data();
                $branch_logo_2			  = "uploads/images/branch_logo/" . $upload_data['file_name'];
                $params['branch_logo_2'] = $branch_logo_2;
              }
            }

                $this->Branch_model->update_branch($id,$params);
                $this->session->set_flashdata('success', 'Branch Updated Successfully');
                redirect('admin/branch/index');
            }else{
                $data['_view'] = 'admin/branch/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
				if($areaName){
				 $params['area']=$areaName;
				}

        if(!empty($_FILES['branch_logo']['name'])) {
          // echo $_FILES['file']['type']; die;
          $_FILES['file']['name']      = time() . '-branch_logo-' . $_FILES['branch_logo']['name'];
          $_FILES['file']['type']      = $_FILES['branch_logo']['type'];
          $_FILES['file']['tmp_name']  = $_FILES['branch_logo']['tmp_name'];
          $_FILES['file']['error']     = $_FILES['branch_logo']['error'];
          $_FILES['file']['size']      = $_FILES['branch_logo']['size'];

          if (!in_array($_FILES['file']['type'], $this->validExtension)) {
            $this->session->set_flashdata('error', 'In Valid file type. Valid are JPG, JPEG, PNG');
            redirect('admin/branch/save');
          }

          $config['upload_path']       = "./public/uploads/images/branch_logo";
          $config['allowed_types']     = "jpg|jpeg|png";
          $config['max_size']          = 9979480;

          $this->load->library('upload', $config);

          if ($this->upload->do_upload('file')) {
            $upload_data   		      = $this->upload->data();
            $report_image			  = "uploads/images/branch_logo/" . $upload_data['file_name'];
            $params['branch_logo'] = $report_image;
          }
        }

        // Add Branch Logo 2
        if (!empty($_FILES['branch_logo_2']['name'])) {
          // echo $_FILES['file']['type']; die;
          $_FILES['file']['name']      = time() . '-branch_logo_2-' . $_FILES['branch_logo_2']['name'];
          $_FILES['file']['type']      = $_FILES['branch_logo_2']['type'];
          $_FILES['file']['tmp_name']  = $_FILES['branch_logo_2']['tmp_name'];
          $_FILES['file']['error']     = $_FILES['branch_logo_2']['error'];
          $_FILES['file']['size']      = $_FILES['branch_logo_2']['size'];

          if (!in_array($_FILES['file']['type'], $this->validExtension)) {
            $this->session->set_flashdata('error', 'In Valid file type. Valid are JPG, JPEG, PNG');
            redirect('admin/branch/save');
          }

          $config['upload_path']       = "./public/uploads/images/branch_logo";
          $config['allowed_types']     = "jpg|jpeg|png";
          $config['max_size']          = 9979480;

          $this->load->library('upload', $config);

          if ($this->upload->do_upload('file')) {
            $upload_data   		      = $this->upload->data();
            $branch_logo_2			  = "uploads/images/branch_logo/" . $upload_data['file_name'];
            $params['branch_logo_2'] = $branch_logo_2;
          }
        }
                $branch_id = $this->Branch_model->add_branch($params);
                $this->session->set_flashdata('success', 'Branch added Successfully');
                redirect('admin/branch/index');
            }else{
			    $data['branch'] = $this->Branch_model->get_branch(0);
                $data['_view'] = 'admin/branch/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }

	/**
     * Details branch
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['branch'] = $this->Branch_model->get_branch($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/branch/details';
        $this->load->view('layouts/admin/body',$data);
	}

    /**
     * Deleting branch
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $branch = $this->Branch_model->get_branch($id);

        // check if the branch exists before trying to delete it
        if(isset($branch['id'])){
            $this->Branch_model->delete_branch($id);
            redirect('admin/branch/index');
        }
        else
            show_error('The branch you are trying to delete does not exist.');
    }


    /**
     * Export branch
	 * @param $export_type - CSV or PDF type
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){
		   // file name
		   $filename = 'branch_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   $this->db->order_by('id', 'desc');
		   $branchData = $this->Branch_model->get_all_branch();
		   // file creation
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Name","Address","Description");
		   fputcsv($file, $header);
		   foreach ($branchData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $branch = $this->db->get('branch')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/branch/print_template.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
	  }

	}

	 /**
	 * Index Page for this controller.
	 *@param $start - Starting of branch nwtork table's index to get query
	 *
	 */
    function network(){
        $data['branch'] = $this->Branch_model->get_network_list();
        $data['_view'] = 'admin/branch/network';
        $this->load->view('layouts/admin/body',$data);
    }
     function add_member(){
        $this->load->model('Add_member_permission_model');
        $data['permissions'] = $this->Add_member_permission_model->get_all();
        $data['_view'] = 'admin/branch/add_member';
        $this->load->view('layouts/admin/body',$data);
    }
    
    function add_member_detail($id){
        $this->load->model('Add_member_permission_model');
        $data['permissionid'] = $this->Add_member_permission_model->get_member_permission_byid($id); 
		    $data['id'] = $id;
        $data['_view'] = 'admin/branch/add_member_detail';
        $this->load->view('layouts/admin/body',$data);
	}
		 /**
     * Save and update branch ip network
	 *@param $id - primary key to update
	 *
     */
   function add_member_save($id=-1){
    $userID=$this->session->userdata('id');
    
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'contact_no' => trim(html_escape($this->input->post('contact_no'))),
			'permission_by' => $userID,
      'created_at' => date('Y-m-d H:i:s') // Set current timestamp
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
      $this->load->model('Add_member_permission_model');    
			$data['permissionid'] = $this->Add_member_permission_model->get_member_permission_byid($id);
      
            if(isset($_POST) && count($_POST) > 0){
                 $checkContactno = $this->Add_member_permission_model->get_permission_by_contact_no($params['contact_no']);
                  if($checkContactno>0){
                              $this->Add_member_permission_model->get_member_by_contact_no($id,$params);
                              redirect('admin/branch/add_member');
                      
                      }else{
                            $this->session->set_flashdata('error', 'Phone no already added! Please add another');
                            redirect('admin/branch/add_member');
                  }
            }else{
                $data['_view'] = 'admin/branch/add_member_form';
                $this->load->view('layouts/admin/body',$data);
            }
        }else{
			if(isset($_POST) && count($_POST) > 0){
                $this->load->model('Add_member_permission_model');
                $add_member_id = $this->Add_member_permission_model->add_member_permission($params);
                redirect('admin/branch/add_member');
				
            }else{

                $data['branch'] = $this->Branch_model->get_network_byid(0);
                $data['_view'] = 'admin/branch/add_member_form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }
		 /**
     * Save and update branch ip network
	 *@param $id - primary key to update
	 *
     */
   function network_save($id=-1){
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'networkips' => trim(html_escape($this->input->post('networkip'))),
			'status' => html_escape($this->input->post('status')),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['branchip'] = $this->Branch_model->get_network_byid($id);
            if(isset($_POST) && count($_POST) > 0){
                 $checkIps = $this->Branch_model->get_network_by_ipaddress($params['networkips']);
				if($checkIps>0){
				    if($data['branchip']['networkips']!=$params['networkips']){
                    $this->Branch_model->update_network($id,$params);
                    redirect('admin/branch/network');
				    }else{
                    $this->session->set_flashdata('error', 'IP Address already added! Please add another');
                    redirect('admin/branch/network');
				    }
			  	  }else{
                   $this->session->set_flashdata('error', 'IP Address already added! Please add another');
                   redirect('admin/branch/network');
				 }
            }else{
                $data['_view'] = 'admin/branch/network_form';
                $this->load->view('layouts/admin/body',$data);
            }
        }else{
			if(isset($_POST) && count($_POST) > 0){
                $checkIps = $this->Branch_model->get_network_by_ipaddress($params['networkips']);
				if($checkIps>0){
                 $this->session->set_flashdata('error', 'IP Address already added! Please add another');
                 redirect('admin/branch/network');
				}else{
				 $branch_id = $this->Branch_model->add_network($params);
                 redirect('admin/branch/network');
				}
            }else{
			    $data['branch'] = $this->Branch_model->get_network_byid(0);
                $data['_view'] = 'admin/branch/network_form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }

		/**
     * Details branch
	 * @param $id - primary key to get record
	 *
     */
	function network_detail($id){
        $data['branchip'] = $this->Branch_model->get_network_byid($id); print_r($data['branchip']);
		$data['id'] = $id;
        $data['_view'] = 'admin/branch/network_detail';
        $this->load->view('layouts/admin/body',$data);
	}

		/**
     *  branch stock/product update from kansoft api
	 * @param $id - primary key to get record
	 *
     */
	public function stock(){
		if(isset($_POST) && count($_POST) > 0){
		  $branchID=html_escape($this->input->post('branch_id'));
		  $updateType = html_escape($this->input->post('update_type'));
		  if($updateType=='stock'){
			$this->Branch_model->updateBranchCurrentStock($branchID);
			 $this->session->set_flashdata('success', 'Stock Updated successfully');
             redirect('admin/branch/stock');
		  }elseif($updateType=='product'){
			$this->Branch_model->updateBranchProduct($branchID);
            $this->session->set_flashdata('success', 'Medicine Updated successfully');
            redirect('admin/branch/stock');
		  }
		  elseif($updateType=='service'){
			$this->Branch_model->updateBranchService($branchID);
            $this->session->set_flashdata('success', 'Service Updated successfully');
            redirect('admin/branch/stock');
		  }
		}else{
	     $data['_view'] = 'admin/branch/stock_form';
         $this->load->view('layouts/admin/body',$data);
		}
	}

}
//End of Branch controller
