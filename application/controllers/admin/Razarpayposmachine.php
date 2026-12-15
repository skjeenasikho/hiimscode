<?php

 /**
 * Author: Amirul Momenin
 * Desc:Users Controller
 *
 */
class Razarpayposmachine extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Razarpay_pos_machine_model');
        $this->load->model('Branch_model');
        $this->load->model('Doctor_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		/*$group=array(1,2,17);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}*/	
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of users table's index to get query
	 *
	 */
    public function index(){
		
        $data['machines']   = $this->Razarpay_pos_machine_model->get_all_pos_machine();
        $data['count']      = $this->Razarpay_pos_machine_model->count_all_pos_machine();	
        $data['_view']      = 'admin/razarpay_pos_machine/index';
        $this->load->view('layouts/admin/body',$data);
    }
    
    public function create(){
		
        $data['_view'] = 'admin/razarpay_pos_machine/create';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * store Paytm pos machine
	 *@param $id - primary key to update
	 *
     */
    public function store()
    {   
    	if(isset($_POST) && count($_POST) > 0){
            $this->load->library('form_validation');
        
            $this->form_validation->set_rules('branch_id', 'Branch ID', 'required|integer|callback_check_branch_exists');
            $this->form_validation->set_rules('group_id', 'Group ID', 'required|integer|callback_check_group_exists');
            $this->form_validation->set_rules('razarpayUsername', 'Razarpay Username', 'required|callback_check_razarpay_username_exists');
            $this->form_validation->set_rules('razarpayPassword', 'Razarpay Password', 'required');
            $this->form_validation->set_rules('razarpayTid', 'Razarpay Tid', 'required|callback_check_razarpay_tid_exists');
            $this->form_validation->set_rules('razarpayDeviceId', 'Razarpay Device Id', 'required|callback_check_razarpay_deviceid_exists');
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
    
            if ($this->form_validation->run() == FALSE) {
                $data['_view'] = 'admin/razarpay_pos_machine/create';
                $data['validation_errors'] = validation_errors();
                $this->load->view('layouts/admin/body', $data); 
            } else {
                
                $razarpayUsername      = $this->input->post('razarpayUsername');
                $razarpayUsername      = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayUsername,'hiims_username_2024#');
                $razarpayTid           = $this->input->post('razarpayTid');
                $razarpayTid           = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayTid,'hiims_tid_2025@');
                $razarpayPassword      = $this->input->post('razarpayPassword');
                $razarpayPassword      = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayPassword,'hiims_password_2025#');
                $razarpayDeviceId      = $this->input->post('razarpayDeviceId');
                $razarpayDeviceId      = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayDeviceId,'hiims_deviceId_2025#');
                $params = array(
                    'branch_id'     => $this->security->xss_clean($this->input->post('branch_id')),
                    'group_id'      => $this->security->xss_clean($this->input->post('group_id')),
                    'username'      => $this->security->xss_clean($razarpayUsername),
                    'password'      => $this->security->xss_clean($razarpayPassword),
                    'razarpayTid'   => $this->security->xss_clean($razarpayTid),
                    'deviceId'      => $this->security->xss_clean($razarpayDeviceId),
                    'status'        => $this->security->xss_clean($this->input->post('status')),
                );
        
                $result = $this->Razarpay_pos_machine_model->save($params);


                if ($result) {
                    $users =  $this->input->post('user_select');
                    if(count($users) > 0){
                        $this->Razarpay_pos_machine_model->machione_user_save($result,$users);
                    }
                    $this->session->set_flashdata('success', 'POS machine added successfully.');
                    redirect('admin/razarpayposmachine/index');
                } else {
                    $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                    redirect('admin/razarpayposmachine/index');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'Do not use this function directly. It is a POST-only function');
            redirect('admin/razarpayposmachine/index');
        }
    }

    
    public function check_branch_exists($branch_id){
        $this->load->model('Branch_model');
        $branch = $this->Branch_model->get_branch_by_id($branch_id);
        if (!$branch) {
            $this->form_validation->set_message('check_branch_exists', 'The selected Branch ID is invalid.');
            return FALSE;
        }

        return TRUE;
    }
    
    public function check_group_exists($group_id) {
        $this->load->model('Groups_model');
        $group = $this->Groups_model->get_group_by_id($group_id);
        if (!$group) {
            $this->form_validation->set_message('check_group_exists', 'The selected Group ID is invalid.');
            return FALSE;
        }
        return TRUE;
    }
    
    public function check_razarpay_username_exists($razarpayUsername) {
        $this->load->model('Razarpay_pos_machine_model');
        $existingRazarpayUsername = $this->Razarpay_pos_machine_model->get_by_razarpay_username($razarpayUsername);
        if ($existingRazarpayUsername) {
            $this->form_validation->set_message('check_razarpay_username_exists', 'The Razarpay Username is already taken.');
            return FALSE;
        }
        return TRUE;
    }
    
    public function check_razarpay_tid_exists($razarpayMid) {
        $this->load->model('Razarpay_pos_machine_model');
        $existingRazarpayTid = $this->Razarpay_pos_machine_model->get_by_razarpay_tid($razarpayMid);
        if ($existingRazarpayTid) {
            $this->form_validation->set_message('check_razarpay_tid_exists', 'The Razarpay Tid is already taken.');
            return FALSE;
        }
        return TRUE;
    }
    public function check_razarpay_deviceid_exists($razarpayDeviceId) {
        $this->load->model('Razarpay_pos_machine_model');
        $existingRazarpayDeviceId = $this->Razarpay_pos_machine_model->get_by_razarpay_deviceid($razarpayDeviceId);
        if ($existingRazarpayDeviceId) {
            $this->form_validation->set_message('check_razarpay_deviceid_exists', 'The Razarpay Device Id is already taken.');
            return FALSE;
        }
        return TRUE;
    }
    
    public function edit($id){
		$data['machine'] = $this->Razarpay_pos_machine_model->get_mechine($id);
        $data['_view'] = 'admin/razarpay_pos_machine/edit';
        $this->load->view('layouts/admin/body',$data);
    }
    
    public function update($id){
        
        if (isset($_POST) && count($_POST) > 0) {
            $this->load->library('form_validation');
            
            $current_record = $this->Razarpay_pos_machine_model->get_mechine($id);
    
            $this->form_validation->set_rules('branch_id', 'Branch ID', 'required|integer|callback_check_branch_exists');
            $this->form_validation->set_rules('group_id', 'Group ID', 'required|integer|callback_check_group_exists');
            $this->form_validation->set_rules('razarpayPassword', 'Razarpay Password', 'required');
            $this->form_validation->set_rules('razarpayUsername', 'Razarpay Username', [
                'required',
                [
                    'check_razarpay_username_unique',
                    function ($razarpayUsername) use ($id, $current_record) {
                        if ($current_record['razarpayUsername'] === $razarpayUsername) {
                            return true; 
                        }
                        return !$this->Razarpay_pos_machine_model->razarpayUserNameExists($razarpayUsername);
                    }
                ]
            ], [
                'check_razarpay_username_unique' => 'The Razarpay Username already exists for another record.'
            ]);
    
            $this->form_validation->set_rules('razarpayTid', 'Razarpay Tid', [
                'required',
                [
                    'check_razarpay_tid_unique',
                    function ($razarpayTid) use ($id, $current_record) {
                        if ($current_record['razarpayTid'] === $razarpayTid) {
                            return true; 
                        }
                        return !$this->Razarpay_pos_machine_model->razarpayTidExists($razarpayTid);
                    }
                ]
            ], [
                'check_razarpay_tid_unique' => 'The Razarpay TID already exists for another record.'
            ]);


            $this->form_validation->set_rules('razarpayDeviceId', 'Razarpay Device Id', [
                'required',
                [
                    'check_razarpay_deviceId_unique',
                    function ($razarpayDeviceId) use ($id, $current_record) {
                        if ($current_record['razarpayDeviceId'] === $razarpayDeviceId) {
                            return true; 
                        }
                        return !$this->Razarpay_pos_machine_model->razarpayDeviceIdExists($razarpayDeviceId);
                    }
                ]
            ], [
                'check_razarpay_deviceId_unique' => 'The Razarpay Device Id already exists for another record.'
            ]);
    
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
    
            if ($this->form_validation->run() == FALSE) {
                $data['_view'] = 'admin/razarpay_pos_machine/edit';
                $data['validation_errors'] = validation_errors();
                $this->load->view('layouts/admin/body', $data);
            } else {
                $razarpayUsername   = $this->input->post('razarpayUsername');
                $razarpayPassword   = $this->input->post('razarpayPassword');
                $razarpayTid        = $this->input->post('razarpayTid');
                $razarpayDeviceId   = $this->input->post('razarpayDeviceId');

                $razarpayUsername   = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayUsername,'hiims_username_2024#');
                $razarpayTid        = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayTid,'hiims_tid_2025@');
                $razarpayPassword   = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayPassword,'hiims_password_2025#');
                $razarpayDeviceId   = $this->Razarpay_pos_machine_model->stringEncrypt($razarpayDeviceId,'hiims_deviceId_2025#');
                
                $params = array(
                    'branch_id'     => $this->security->xss_clean($this->input->post('branch_id')),
                    'group_id'      => $this->security->xss_clean($this->input->post('group_id')),
                    'username'      => $this->security->xss_clean($razarpayUsername),
                    'password'      => $this->security->xss_clean($razarpayPassword),
                    'razarpayTid'   => $this->security->xss_clean($razarpayTid),
                    'deviceId'      => $this->security->xss_clean($razarpayDeviceId),
                    'status'        => $this->security->xss_clean($this->input->post('status')),
                );

           
    
                $result = $this->Razarpay_pos_machine_model->update($params, $id);
                if ($result) {
                    $users =  $this->input->post('user_select');
                    if(count($users) > 0){
                        $this->Razarpay_pos_machine_model->machione_user_save($id,$users);
                    }
                    $this->session->set_flashdata('success', 'POS machine updated successfully.');
                    redirect('admin/razarpayposmachine/index');
                } else {
                    $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                    redirect('admin/razarpayposmachine/index');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Do not use this function directly. It is a POST-only function');
            redirect('admin/razarpayposmachine/index');
        }
    }

    public function history_logs() {
     
        $data['doctorList'] = [];

		if( $session['login_branch'] == 0 ){
			$data['allBranch'] = $this->Branch_model->get_all_branch();	 
		} 
    
       
         
        $data['_view']      = 'admin/razarpay_pos_machine/log_history';
        $this->load->view('layouts/admin/body',$data);
    }


    public function datatable(){
        
        
        $session = $this->session->userdata(); 
        $data = $this->Razarpay_pos_machine_model->listing_history_logs($session, $_GET);
        
        
        $details = [];
        if($data){
            foreach ($data as $key => $value) {
                $view =  site_url("admin/razarpayposmachine/view_logs/{$value->id}");
                $action = "<a href='{$view}' target='_blank' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";

             $details[] = [
                ($_GET['start'] + 1 + $key),
                $value->bname,
                $value->patient,
                $value->patient_uhid,
              
                $value->amount,
                $value->txnId,
                $value->name,
                $value->gname,
                $value->payment_type,
                $value->payment_status,
                $value->created_at,
                $action

             ];

            }
        }
         
        $total = $this->Razarpay_pos_machine_model->count_logs($session, $_GET);
        
        $json_data = [
			"draw"            => intval( $_GET['draw'] ),
			 "recordsTotal"    => $total,
			"recordsFiltered" => $total,
			"data"            => $details,
			 
		];
		echo json_encode($json_data);    
              
       
    }


    public function view_logs($id){
        
        $data['details'] = $this->Razarpay_pos_machine_model->payload_view($id);
           
     
        $data['_view']      = 'admin/razarpay_pos_machine/view_logs_history';
        $this->load->view('layouts/admin/body',$data);

    }

	
   
}
