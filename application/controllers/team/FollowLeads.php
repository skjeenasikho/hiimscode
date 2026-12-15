<?php 
 error_reporting(E_ALL);
ini_set('display_errors', 1); 
class FollowLeads extends CI_Controller{
    
    private $dailerToken;
	private $dailerUserName;
	private $dailerLocationId;

    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->helper(['cookie', 'url', 'comman_helper']); 
		$this->load->database();  
        $this->load->model(['Patient_model', 'Doctor_model', 'Registration_model', 'Prebooking_model', 'My_Model', 'Branch_model']);
        //$this->load->model(['My_model']);
        if(!$this->session->userdata('validated')){
            redirect('team/login/index');
        }  

        $this->dailerToken      = "NmAD3VEkOg3VYdRrh1ZSHdJMZvouOXJRlRtWd0rYpFOGnEZ3R6";
		$this->dailerUserName   = "iframetest";
		$this->dailerLocationId = "c57413f1-3864-4fac-ad80-5109c5a415fe";
    }

    function index(){
        //$this->dialerLogin();
        $branchDetails = My_model::findWhere('branch', ['branch_status' => 'active', 'is_dialer' => 1], true, '*', ['name', 'asc']);;
        $branches = [];
        if($branchDetails){
            foreach($branchDetails as $value){
                $branches[$value->type][] = ['id' => $value->id, 'name' => $value->name, 'type' => $value->type, 'branch_user' => $value->branch_user ];
            }
        }
        $data['branch'] = $branches;
        $data['country'] = $this->Registration_model->get_all_country();
        $data['state'] = $this->Registration_model->get_all_india_states();
        $data['callHistroy'] = My_model::findWhere('dialer_history', ['created_at >=' => date('Y-m-d 00:00:00'), 'created_at <=' => date('Y-m-d 23:59:59'), 'from_call' => _allSession()['id'], 'event' => 'call_completed' ], true, '*', ['created_at', 'desc'] );
        $this->load->view('team/dailer/FollowLeads', $data);
    
    }

    function callListIcon(){
        $filePath = APPPATH . 'views/team/dailer/phone-call.png';
        header('Content-Type: image/png');
        readfile($filePath);
    }

    function telephoneIcon(){
        $filePath = APPPATH . 'views/team/dailer/telephone.png';
        header('Content-Type: image/png');
        readfile($filePath);
    }


    function registrationDatatable(){
        $session = $this->session->userdata();
		$list = $this->Patient_model->registrationListing($session, $_GET);
        $data = [];
        if($list){
            foreach($list as $key => $value){
                $mobile = base64_encode($value->contact_number);
                $data[] = [
                    ($_GET['start'] + $key + 1),
                    $value->patient,
                    "<span class='kanSoftOrderByNumber text-primary' data-id='{$mobile}'> XXXXX".substr($value->contact_number, 5, 12). "</span>",
                    $value->diagnosis,
                    $value->lead_type,
                    (date('d M Y', strtotime($value->himms_booking_followup_date)) . " " . date('h:i A', strtotime($value->himms_booking_followup_time)) )

                ];
            }
        }

		$totalRecord = $this->Patient_model->registrationCountRecord($session, $_GET);
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
		];
		echo json_encode($json_data);
    }

    function preBookDatatable(){
        $session = $this->session->userdata();
        $preBook = $this->Prebooking_model->preBookListing($session, $_GET);

        $data = [];
        if( $preBook ){
            foreach ($preBook as $key => $value) {
                $mobile = base64_encode($value->contact_number);
                $data[] = [
                    ($_GET['start'] + 1 + $key),
                    $value->patient,
                    "<span class='kanSoftOrderByNumber text-primary' data-id='{$mobile}'> XXXXX".substr($value->contact_number, 5, 12). "</span>",
                    $value->branchName??'N/A',
                    $value->doctor_name??'N/A',
                    $value->gender,
                    date("d-m-Y h:i A", strtotime($value->created_at))

                ];
            }
        }
        
        $totalRecord = $this->Prebooking_model->preBookCountRecord($session, $_GET);
        
        $json_data = [
            "draw"            => intval( $_GET['draw'] ),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data
        ];
        echo json_encode($json_data);
    }

    function storeEventResponse(){
        header('Access-Control-Allow-Method: POST');
        header('Content-type: application/json; charst=UTF-8');
        $POST = json_decode(file_get_contents("php://input"));
        $insert = [
            'event'     => $POST->event??'',
            'direction' => $POST->direction??'',
            'from_call' => _allSession()['id']??'',
            'to_call'   => $POST->phone_number??$POST->callfrom??'',
            'response'  => json_encode($POST)
        ];

        My_model::add('dialer_history', $insert);
    }

    function submitAgentDisposition(){
        $data = json_decode(file_get_contents("php://input"), true);
        $POST = htmlEscape($data);
        if(method_exists($this, $POST['function'])){
            call_user_func_array([$this, $POST['function'] ], [$POST]);
        }
    }

    function  preBooking($POST){  
        try{
            if( isset($POST['area']) ){
                $areaName = $this->Registration_model->get_area_name_by_id($POST['area']);
                if($areaName){
                    $POST['area']=$areaName;
                }
            }
            $POST['added_by'] = _allSession()['id'];
            $POST['patient'] = "{$POST['prefix']} {$POST['patient']}";
            $POST['age'] = $POST['patient_age'];
            unset($POST['function'], $POST['prefix'], $POST['patient_age']);
            $inserted = My_model::add('pre_booking', $POST);
            $this->sendBranchAddress($POST);
            if($inserted){
                echo json_encode(['status' => 200, 'message' => 'Pre Booking save successfully.' ]);
            }else{
                echo json_encode(['status' => 500, 'message' => 'Something went wrong. Please try after some time.' ]);
            }
        }catch(Exception $e){
            echo json_encode(['status' => 500, 'message' => $e->getMessage() ]);
        }
        
    }	
    function submitFollowUp($POST){
        try{
            $POST['patient'] = "{$POST['prefix']} {$POST['patient']}";
            unset($POST['function'], $POST['appointment_date'], $POST['prefix']);
            $POST['added_by'] = _allSession()['id'];
            $insert= My_model::add('followup_status', $POST);
            $this->sendBranchAddress($POST);
            if($insert){
                echo json_encode(['status' => 200, 'message' => 'Follow Up save successfully.' ]);
            }else{
                echo json_encode(['status' => 500, 'message' => 'Something went wrong. Please try after some time.' ]);
            }
        }catch(Exception $e){
            echo json_encode(['status' => 500, 'message' => $e->getMessage() ]);
        }

    }

    function followStatusDatatable(){
        $session = $this->session->userdata();
		$list = $this->Patient_model->followStatusListing($session, $_GET);

        $data = [];
        if($list){
            foreach($list as $key => $value){
                $mobile = base64_encode($value->contact_number);
                $data[] = [
                    ($_GET['start'] + $key + 1),
                    $value->patient. "asdasdasd",
                    "<span class='kanSoftOrderByNumber text-primary' data-id='{$mobile}'> XXXXX".substr($value->contact_number, 5, 12). "</span>",
                    $value->remark,  
                    $value->disposition_level_2,
                    $value->appointment_time,
                    date('d M Y h:i A', strtotime($value->created_at))

                ];
            }
        }

		$totalRecord = $this->Patient_model->followStatusCountRecord($session, $_GET);
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
		];
		echo json_encode($json_data);
    }

    function login(){
        $this->dialerLogin();
        _goBack();
        
    }

    function dialerLogin(){
        $user = My_model::fetchOne('users', ['id' => _allSession()['id'], 'dialer_username' ] );
		$ch = curl_init("https://jeenasikho.smartpingcc.io/cc/api/v1/agent/login");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Cookie: agent_domainHost=ayurveda.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=c59bd9c666649babb51b9a73f27566815f39be392fbfb93e; agent_domainHost=jeenasikho.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=bd4be325a7d9ee38cbb2be5174c55c618482ae0fc2d4511f; openpbx_cc_session=NDRKBQiGcIx5hVfYXAvsPuI1c8a7BbTB8gUzFL9P',
		]);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
			'token' => $this->dailerToken,
			'location_id' => $this->dailerLocationId,
			'username' => $user->dialer_username??''
		]));

		$response = curl_exec($ch);
		$this->session->set_userdata('dailerLogin', $response);
		curl_close($ch);
	}
	
	function branchAddress(){
        $POST = $this->input->post();
        $branchDetails = My_model::findWhere('branch', ['id' => $POST['id']], false, '*');
        echo json_encode($branchDetails);
    }
    
        function sendBranchAddress($data){
            $branchDetails = My_model::findWhere('branch', ['id' => $data['branch_id']], false, '*');
            $post = [
    	        'unicode' => true,
    	        'dltContentId' => 1007060900068366583,
    	        'from' => 'SHUDHI',
    	        'to' => $data['contact_number'],
    	        'text' => "नमस्कार {$data['patient']}, आपके द्वारा पूछा गया Shuddhi Clinic का पता: {$branchDetails->address}, District-{$branchDetails->district}, State-{$branchDetails->state}. MAP: ".$branchDetails->maplink ." Call 7989455612. Team Shuddhi"
    	    ];
    	    $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://api.smartping.ai/fe/api/v1/send?username=jenamtrpg.trans&password=6t23r&dltPrincipalEntityId=1001523970180458628',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS => http_build_query($post),
              CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded'
              ),
            ));
            
            $response = curl_exec($curl);
            curl_close($curl);
    }
    
    // function branchGoogle(){
        
    //     $branch = $this->db->select('id, name, pin_code')->where('is_dialer', 1)->get('branch')->result_array();
    //     $clinic = $this->db->select('pincode, maplink')->where('status', 'active')->get('clinics')->result();
    //     $arrayBranch = $arrayClin = [];
    //     if($clinic){
    //         foreach($clinic as $key => $value){
    //             $arrayClin[$value->pincode] = $value;
    //         }
    //     }

    //     if($branch){
    //         foreach($branch as $key => $value){        
    //             $arrayBranch[] = ['id' => $value['id'], 'mapLink' => $arrayClin[$value['pin_code']]->maplink, 'pin_code' => $value['pin_code'] ];
    //         }
    //     }

    //     foreach($arrayBranch as $key => $value){
    //         $this->db->where(['id' => $value['id'] ])->update('branch', ['maplink' => $value['mapLink'] ]);
    //     }

    // }

}