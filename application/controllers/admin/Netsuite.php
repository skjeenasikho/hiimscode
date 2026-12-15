<?php

class Netsuite extends CI_Controller{ 

    protected $slave;

    function __construct(){
        parent::__construct();
        $this->load->model(['Branch_model']);
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->helper(array('cookie', 'url', 'datatable_helper'));
		$this->load->database();
        $this->load->model("My_Model");
        $this->slave = $this->load->database('slave', true);
		if(!$this->session->userdata('validated') ){
			redirect('admin/login/index');
		}
    }

    function index(){
		$data['allBranch'] = $this->Branch_model->get_all_branch();
        $slug = $this->getAllSlug();
        $data['slug'] = array_map(function($value){
            return ['name' => $value->slug, 'id' => $value->slug];
        },$slug);
		$data['_view'] = 'admin/netsuite/index';
        $this->load->view('layouts/admin/body',$data);
    }

    function historyLogs(){
        $GET = $_GET;
        $result = $this->listOfHistoryLogs(_allSession(), $GET);
        $data = [];
        if($result){
            foreach($result as $key => $value){
                // $requestBody  = json_decode($value->request, true);
                // $responseBody = json_decode($value->response, true);
                $baseUrl = base_url('/');
                $action = "";
                if($value->status !== 'SUCCESS'){
                    $action .= "<a class='action-icon retrySync' href='{$baseUrl}admin/netsuite/retrySync?slug={$value->slug}&id={$value->id}&script={$value->script}'><i class='fa fa-cloud-upload' aria-hidden='true'></i></a>";
                }
                $data[] = [
                    ($_GET['start'] + 1 + $key),
                    $value->branchName,
                    $value->primary_id,
                    $value->uhid,
                    $value->script,
                    $value->slug,
                    $value->status,
                    $value->created_at,
                    // $this->createUnOrderList($requestBody),
                    // $this->creat
                    "<div class='jsonContainer'>
                        <a class='text-info' href='javascript:;'><span class='jsonBeautify'>Beautify</span></a>
                        <div class='unbeauty'>{$value->request}</div>
                        <div class='beautifyCode'></div>
                    </div>" ,
                    "<div class='jsonContainer'>
                        <a class='text-info' href='javascript:;'><span class='jsonBeautify'>Beautify</span></a>
                        <div class='unbeauty'>{$value->response}</div>
                        <div class='beautifyCode'></div>
                    </div>",
                    $value->sync,
                    $action
                ];
            }
        }
        $totalRecord = $this->getTotalHistoryLogs(_allSession(), $_GET);

        $json_data = [
			"draw"            => intval( $GET['draw'] ),
			"recordsTotal"    => $totalRecord??0,
			"recordsFiltered" => $totalRecord??0,
			"data"            => $data
		];
		echo json_encode($json_data);
    }

    // public function createUnOrderLists($json){
    //     $ul = "<table class='table'>";
    //         foreach($json as $key => $value){
    //             $label = is_numeric($key) ? '' : $key;
    //             if(is_array($value)){
    //                 $ul .= "<th>{$label}</th>";
    //                 $ul .= $this->createUnOrderList($value);
    //                 $ul .= "</th>";
    //             }else{
    //                 $ul .= "<li>{$label} : {$value}</li>";
    //             }
    //         }

    //         $ul .= "</table>";
    //         return $ul;
    // }

    // public function createUnOrderList($data){
    //     if(!$data || !is_array($data)){
    //         return '';
    //     }
    //     $html = "<table class='table'>";
    //     foreach($data as $key => $value){
    //         if(is_numeric($key)){
    //             $html .= "<tr><td colspan='2'>";
    //             $html .= $this->createUnOrderList($value);
    //             $html .= "</td></tr>";
    //             continue;
    //         }
    //         $html .= "<tr>";
    //         $html .= "<td style='font-weight:bold; width:30%'>";
    //         $html .= $key;
    //         $html .= "</td>";
    //         $html .= "<td>";
    //         if(is_array($value)){
    //             $html .= $this->createUnOrderList($value);
    //         }else{
    //             $html .= $value;
    //         }
    //         $html .= "</td>";
    //         $html .= "</tr>";
    //     }
    //     $html .= "</table>";
    //     return $html;
    // }

    function getHistoryLogs($session, $GET, $count = 0){
        $this->slave->select('netsuite_api_logs.*, branch.name as branchName');
        $this->slave->join('branch', "branch.id = JSON_UNQUOTE(JSON_EXTRACT(netsuite_api_logs.request, '$.location_id'))", "left");
        $this->slave->from('netsuite_api_logs');
        if( !empty($GET['columns'][7]['search']['value'] ) ){
            $explodeDate = explode('__',$GET['columns'][7]['search']['value']);
            $startDate   = $explodeDate[0];
            $endDate     = $explodeDate[1];
            $this->slave->where('netsuite_api_logs.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
                            ->where('netsuite_api_logs.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
        }else{
            $this->slave->where('netsuite_api_logs.created_at >=', date('Y-m-d 00:00:00', strtotime('-1 days')))
                            ->where('netsuite_api_logs.created_at <=', date('Y-m-d 23:59:59'));
        }

        
        if(isset($GET['columns'][1]['search']['value']) && $GET['columns'][1]['search']['value'] ){
            $this->slave->where("branch.id", $GET['columns'][1]['search']['value']);
        }
        if(isset($GET['columns'][3]['search']['value']) && $GET['columns'][3]['search']['value'] ){
            $this->slave->where("netsuite_api_logs.uhid LIKE", "{$GET['columns'][3]['search']['value']}%");
        }
        if(isset($GET['columns'][5]['search']['value']) && $GET['columns'][5]['search']['value'] ){
            $this->slave->where("netsuite_api_logs.slug", "{$GET['columns'][5]['search']['value']}");
        }
        
        if(isset($GET['columns'][6]['search']['value']) && $GET['columns'][6]['search']['value'] ){
            $this->slave->where("netsuite_api_logs.status", "{$GET['columns'][6]['search']['value']}");
        }

        

    }

    function getTotalHistoryLogs($session, $GET){
        $this->getHistoryLogs($session, $GET, 1);
        return $this->slave->count_all_results();
    }

    function listOfHistoryLogs($session, $GET){
        $this->getHistoryLogs($session, $GET);
        $return = $this->slave->order_by('netsuite_api_logs.created_at', 'DESC')
                    ->limit($GET['length'], $GET['start'])->get()->result();
        return $return;
    }

    function getAllSlug(){
        $return = $this->db->select('slug')
                    ->from('netsuite_api_logs')
                    ->group_by('slug')
                    ->get()->result();
        return $return;
    }

    function retrySync(){
        $GET = $_GET;
        $this->load->library('NetsuiteService');
        $netsuiteReq = $this->db->select('request, id')->where(['id' => $GET['id'],  'status !=' => 'SUCCESS' ])
        ->get('netsuite_api_logs')->row();
        $response = $this->netsuiteservice->callNetSuiteApi($GET['script'], 1, json_decode($netsuiteReq->request, true) );
        $update   = [
            'response' => json_encode($response),
            'status'  => $response['response']['status']??'NULL'
        ];
        $this->db->where('id', $netsuiteReq->id)->update('netsuite_api_logs', $update);
        if($response['response']['status'] == 'SUCCESS'){
            _setAlert('success_flash', 'The payload has been successfully pushed.', 1);
        }else{
            _setAlert('error_flash', $response['response']['message']??'Something wrong. Please try again', 1);
        }
    }

    function retrySyncBySlug(){
        $POST = $_POST;
        $this->load->library('form_validation');
        $config = [
                [ 'field' => 'syncgroup', 'label' => 'Sync Group', 'rules' => 'required' ]
        ];
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE){
            _setAlert('error_flash', validation_errors(), 1);
        }
        
        $this->load->library('NetsuiteService');
        $netsuiteReq = $this->db->select('request, id, script, created_at')
                        ->where(['status !=' => 'SUCCESS', 'slug' => $POST['syncgroup'] ])
                        ->where('created_at >=', date('Y-m-d 00:00:00', strtotime($POST['retryDate'])) )
                        ->where('created_at <=', date('Y-m-d 23:59:59', strtotime($POST['retryDate'])) )
                        ->where('retry', 0 )
                        ->limit($POST['limit'])
        ->get('netsuite_api_logs')->result();
        if($netsuiteReq){

            foreach($netsuiteReq as $childKey => $childValue){
                $response = $this->netsuiteservice->callNetSuiteApi($childValue->script, 1, json_decode($childValue->request, true) );
                $updates[]   = [
                    'id'       => $childValue->id,
                    'response' => json_encode($response),
                    'status'   => $response['response']['status']??'NULL',
                    'retry'    => 1
                ];
            }   
            if(!empty($updates)) {
                $this->db->update_batch('netsuite_api_logs', $updates, 'id');
            }
        }
        _setAlert('success_flash', 'Data sync successfully upload.', 1);
    }
}