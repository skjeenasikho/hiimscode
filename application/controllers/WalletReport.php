<?php 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class WalletReport extends CI_Controller{ 

    public $incentiveAccess;

    function __construct(){
        parent::__construct();
        $this->load->helper(['url', 'form', 'comman_helper']);
		$this->load->library(['session']);
        $this->load->model(['Wallet_model', 'My_Model']);		
        $this->load->database();
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}
        $this->incentiveAccess =  [203, 111, 509];
    }

    function ledger_report(){
        try{
            ini_set('max_execution_time', 0);
            ini_set('memory_limit','2048M');
            $POST = $this->input->post();
            $data = $this->Wallet_model->patientLedgerReport($POST);
            if( !$data ){
                $this->session->set_userdata('branch_id', $_POST['branch_id']);
                $this->session->set_userdata('report', "Shuddhi_Sankalp_Ledger_Report");
                _setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
            }

            $result = [];
            foreach($data as $value){
                $result[$value['patient_id']][$value['pwId']][] = $value;
            }

            $excelData = [];
            foreach($result as $byWalletId){
                foreach($byWalletId as $key => $value){
                    $remainingBalances = array_column($value, 'before_current_order');
                    $uniqueRemainingBalances = array_unique($remainingBalances);
                    $balance = reset($uniqueRemainingBalances);
                    $amounts = array_column($value, 'amount');
                    $uniqueAmounts = array_unique($amounts);
                    $pendingAmounts = array_column($value, 'pending');
                    $uniquePendingAmounts = array_unique($pendingAmounts);
                    $amount = reset($uniqueAmounts) - reset($uniquePendingAmounts);
                    $balance = ($balance) ? $balance : $amount;

                    $sanklpType = array_unique(array_column($value, 'sanklp_type'));

                    if(isset($sanklpType[0]) && $sanklpType[0] == 'advance' ){
                        $uniqueAmounts = array_unique(array_column($value, 'depositAmount'));
                        $balance = reset($uniqueAmounts);
                    }

                    $i = 0;
                    foreach($value as $childValue){
                        $childValue['purchaseBranchName'] = "{$childValue['purchaseBranchName']} ({$childValue['addedBy']})";
                        $childValue = $childValue + ['opening_balance' => (( $balance > 0 )? $balance: 0), 'discount' => number_format($childValue['before_discount_ammount'] - ($childValue['after_discount_amount'] ), 0,'.','' ) ];

                        if( $childValue['transaction'] == 'Debit' ){
                            if($childValue['sanklp_type'] == 'advance'){
                                $balance -= number_format($childValue['after_discount_amount'], 1,'.','');
                            }else{
                                $balance -= number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1,'.','');
                            }
                        }else{
                            if($childValue['sanklp_type'] == 'advance'){
                                $balance += number_format($childValue['after_discount_amount'], 1,'.','');
                            }else{
                                $balance += number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1,'.','');
                            }
                        }
                        $unsetFieldArray = $childValue;
                        if( $i > 0 ){
                            $unsetFieldArray['amount'] = 'empty';
                            $unsetFieldArray['pending'] = 'empty';
                            $unsetFieldArray['payment_method'] = 'empty';
                            $unsetFieldArray['pwTransaction'] = 'empty';
                        }
                        $excelData[] = $unsetFieldArray + ['outstandingAmount' => $childValue['outstandingAmount']  ,'balance' => (round($balance) > 0 ? number_format($balance, 2,'.','') : 0 ) ];
                        $i++;      
                    }
                }
            }

            $excelColumnName = [  'PATIENT NAME', 'UHID', 'Purchase Package Branch', 'Purchase Medicine Branch', 'Package Amount', 'Pending Amount', 'Opening Balance', 'Order Price', 'Discount','Payable Amount',
                                  'Transaction Type', 'Extra Amount', 'Closing Balance', 'Sell Type', 'Payment Method', 'Transaction', 'KS id', 'Date'];
            $dataKeyName = [
                'patient', 'patient_id', 'purchaseBranchName', 'branchName', 'amount', 'pending', 'opening_balance', 'before_discount_ammount', 'discount', 
                'after_discount_amount','transaction', 'outstandingAmount', 'balance', 'sell_type','payment_method', 'pwTransaction', 'response_id', 'created_at' ];



            downloadExcel([
                'name' => 'Ledger Report',
                'excelColumnName' => $excelColumnName,
                'dataKeyName' => $dataKeyName,
                'fileName' => 'ledger_report',
                'excelData' => $excelData
            ]);

        }catch(Exception $e){
            _setAlert('error', $e->getMessage(), 1);
        }
    }

    function patient_wallet_report(){
        $POST = $this->input->post();
        $name = 'Shuddhi_Sankalp_Report';
        if(in_array('advance', $POST['reportName'])){
            $name = 'Jeena_Sikho_Wallet';
        }
		$result = $this->Wallet_model->getPatientPackageReport($POST);
        if( empty($result) ){
			$this->session->set_userdata('branch_id', $POST['branch_id']);
            $this->session->set_userdata('report', $name);
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
		}

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$excelColumnName = [  
            'Patient Name', 'Patient UHID', 'Branch', 'Branch User', 'Doctor', 'Doctor Id', 'Package Type', 
            'Total Amount', 'Paid Amount', 'Remaining Amount', 'Pending', 'Discount %', 'DW Remaining', 'DW Deposit', 'Payment Method',
            'Join Date', 'Expire', 'Status', 'Total Revist', 'Order Date', 'Order Id', 'Ks.Id',
            'Is Refund', 'Refund Status', 'Refund Reason', 'Refund Amount', 'Remarks', 'AQ'
        ];

        $contactAccess = [88, 275, 695];
        $includeContact = in_array(_allSession()['id'], $contactAccess);

        if ($includeContact) {
            $branchIndex = array_search('Branch', $excelColumnName);
            if ($branchIndex !== false) {
                array_splice($excelColumnName, $branchIndex, 0, ['Contact No.']);
            }
        }

        $excelData = [];
        foreach ($result as $key => $value) {
            $remaningDw = $value->depositAmountByDate - ($value->orderAmount ? $value->orderAmount : 0);
            $row = [
                $value->patient_name,
                $value->patient_id,
                $value->bName,
                $value->branch_user,
                $value->dName,
                $value->emp_id,
                $value->type,
                number_format($value->totalamount, 2),
                isset($value->depositAmount) ? $value->depositAmount : $value->amount,
                $value->pwrm,
                $value->pending,
                $value->discount . '%',
                ($remaningDW > 0)?$remaningDW: 0,
                $value->depositAmountByDate,
                $value->payment_method,
                date('d-m-Y H:i A', strtotime($value->pwcreated_at)),
                date('d-m-Y', strtotime($value->expire)),
                ($value->status ? 'Active' : 'Inactive'),
                $value->isReVisit,
                ($value->orderDate ? date('d-m-Y', strtotime($value->orderDate)) : 'empty'),
                $value->orderId,
                $value->ksId,
                $value->is_refund,
                $value->refundStatus,
                ($value->reason ? $value->reason : ''),
                $value->refund_amount,
                ($value->pwremark ? $value->pwremark : 'N/A'),
                $value->depositAmountByDate - ($value->orderAmount ? $value->orderAmount : 0)
            ];

            if ($includeContact) {
                $contactNumber = $value->contact_number ? $value->contact_number : 'N/A';
                array_splice($row, 2, 0, [$contactNumber]);
            }

            $excelData[] = $row;
        }
        $filename = $name . '_' . time() . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        $output = fopen('php://output', 'w');
        fputcsv($output, $excelColumnName);
        foreach ($excelData as $row) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit;


    }

    function madhumehMuktBharatReport(){
        $POST = $this->input->post();
        $result = $this->Wallet_model->getPatientMudhumehReport($POST);
        if( empty($result) ){
            $this->session->set_userdata('branch_id', $POST['branch_id']);
            $this->session->set_userdata('report', "Madhumeh_Mukt_Bharat_Program_Report");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }

        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');

        $excelColumnName = [  'Patient Name', 'Patient UHID', 'Branch', 'Branch User', 'Doctor', 'Doctor id', 'Package Type', 
                                'Total Amount', 'Amount Paid ', 'CGM Service',
                                // 'Wallet Amount', 
                                'Remaining Amount', 'Pending', 'Discount %', 'Payment Method', 'Join Date', 'Expire', 'Status', 'Total Revist','Order Date', 'Order Id', 'Ks.Id','Is Refund', 'Refund Status', 'Refund Reason','Refund Amount' ];

        $contactAccess = [88, 275, 695];
        if( in_array(_allSession()['id'], $contactAccess) ){
            array_splice($excelColumnName, array_search('Branch', $excelColumnName), 0, 'Contact No.');
        }

        $excelData = [];
        foreach( $result as $key => $value ){

            $excelData[] = [
                'patient_name' => $value->patient_name, 'patient_id' => $value->patient_id, 
                'branch_name' => $value->bName, 'branch_user' => $value->branch_user, 'doctor_name' => $value->dName, 'doctor_id' => $value->emp_id,
                'package_type' => $value->type, 'totalamount' => number_format($value->totalamount,2), 
                'paid_amount' => ($value->amount - $value->pending), 
                'cgm_service' => 9000, 
                // 'wallet_amount' => $actualAmount,  
                'actual_amount' => $value->pwrm,'pending' => $value->pending,
                'discount' => $value->discount."%", 
                'payment_method' => $value->payment_method, 'join_date' => date('d M Y H:i A', strtotime($value->pwcreated_at)), 'expire' => date('d M Y', strtotime($value->expire)), 
                'status' => ($value->status)?'Active':'Inactive', 
                'total_revisit' => $value->isReVisit,
                'orderDate' => ($value->orderDate)?date('d M Y', strtotime($value->orderDate)):'empty',
                'orderId' => $value->orderId,
                'ksId' => $value->ksId, 
                'is_refund' => $value->is_refund,
                'refund_status' => $value->refundStatus,
                'refund_reason' => ($value->reason)?$value->reason:'',
                'refund_amount' => $value->refund_amount,
            ];

            $contactAccess = [88, 275, 695];
            if( in_array(_allSession()['id'], $contactAccess) ){                
                $contactNumber = ($value->contact_number)?$value->contact_number:'N/A';
                $excelData[$key] = array_merge(array_slice($excelData[$key], 0, 2),['contact_number' => $contactNumber],array_slice($excelData[$key], 2));
            }
        }

        $dataKeyName = array_keys(reset($excelData));


        downloadExcel([
            'name' => 'Madhumeh Mukt Bharat Report',
            'excelColumnName' => $excelColumnName,
            'dataKeyName' => $dataKeyName,
            'fileName' => 'Madhumeh Mukt Bharat Report',
            'excelData' => $excelData,
            'colorColumn' => ['status' => ['Active' => 'd4edda', 'Inactive' => 'f8d7da']]
        ]);

    }

    function ipd_package_patient_wallet_report(){
        $export_type = html_escape($this->input->post('export_type'));

       $result = $this->Wallet_model->getIPDPatientPackageReport($_POST);
       if( empty($result) ){
           $this->session->set_userdata('branch_id', $_POST['branch_id']);
           $this->session->set_userdata('report', "report_30");
           _setAlert('error', 'Error! No Record Found! Try with different date', 1);
       }


       ini_set('max_execution_time', 0);
       ini_set('memory_limit','2048M');

       if($export_type== 'EXCEL'){   
           $this->load->library('excel'); 
           $objPHPExcel = new PHPExcel();
           $objPHPExcel->setActiveSheetIndex(0);

           $excelColumnName = [ 'Patient Name', 'Patient UHID', 'Package Type', 'Amount', 'Discount %', 'Remaning Amount', 'Pending Amount', 'Order Id', 'Tracking Id', 'Payment Method', 'Expire', 'Contact No', 'Branch','Doctor', 'Status', 'Created Date' ];

            $excelData = [];
            foreach( $result as $key => $value ){
                $excelData[] =  [
                    'patient_name' => $value->patient_name,
                    'patient_id'   => $value->patient_id,
                    'type' => $value->type." Months",
                    'amount' => number_format($value->amount,2),
                    'discount' => $value->discount."%",
                    'remaning_amount' => number_format($value->pwrm,2),
                    'pending' => $value->pending,
                    'order_id' => ($value->order_id)?$value->order_id:'N/A',
                    'tracking_id' => ($value->tracking_id)?$value->tracking_id:'N/A',
                    'payment_method' => $value->payment_method,
                    'expire' => date('d M Y', strtotime($value->expire)),
                    'contact_number' => $value->contact_number,
                    'bName' => $value->bName,
                    'dName' => $value->dName,
                    'status' => ($value->status)?'Active':'Inactive',
                    'created_at' => date('d M Y', strtotime($value->pwcreated_at))
                ];
            }

            $dataKeyName = array_keys(reset($excelData));


            downloadExcel([
                'name' => 'IPD Shudhi Sanklp Report',
                'excelColumnName' => $excelColumnName,
                'dataKeyName' => $dataKeyName,
                'fileName' => 'IPD_Shudhi_Sanklp_Report',
                'excelData' => $excelData,
                'colorColumn' => ['status' => ['Active' => 'd4edda', 'Inactive' => 'f8d7da']]
            ]);


       }
   }

   function doctorsIncentives(){
        $POST = htmlEscape($_POST);
        
        $result = $this->Wallet_model->doctorsIncentives($POST);

        if( empty($result) ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "Shuddhi_Sankalp_Doctors_Incentives");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }
        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');
        
        $startDate = date('Y-m-d', strtotime($POST['start_date']));
        $endDate = date('Y-m-d',strtotime($POST['end_date']));
        if( $POST['date_range'] == 'today' ){
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        }elseif($POST['date_range'] == 'yesterday'){
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
        }
        $inlineData = $filter = [];
        foreach( $result as $key => $value ) {
            if( $value->pending > 0 || !empty($value->refundId)   ){
                continue;
            }
            // if( $value->sankalpType == 'mmb' ){
            //     $value->pwpId = 'mmb';
            //     $value->type = 'Madhumeh Mukt Bharat Program';
            // }
            if(!isset($filter[$value->doctorId][$value->pwpId])){
                $filter[$value->doctorId][$value->pwpId] = [
                            'name' => $value->name,
                            'branch' => $value->branchName,
                            'employee_id' => $value->emp_id,
                            'staff_name' => $value->staff_name,
                            'staff_code' => $value->staff_code,
                            'package_name' => $value->type,
                            'total_package' => 1,
                            'complete' => $value->pending > 0 ? 0 : 1,
                            'incentives' => $value->pending > 0 ? 0 : $value->incentive,
                            'filter' => "{$startDate} To {$endDate}",
                            'sanklp_type' => $value->sankalpType
                ];
            }else{
                $filter[$value->doctorId][$value->pwpId]['total_package']++;
                $filter[$value->doctorId][$value->pwpId]['complete'] += $value->pending <= 0 ? 1 : 0;
                $filter[$value->doctorId][$value->pwpId]['package_name'] = $value->type;
                $filter[$value->doctorId][$value->pwpId]['incentives'] += $value->pending <= 0 ? $value->incentive : 0;
                $filter[$value->doctorId][$value->pwpId]['sanklp_type'] = $value->sankalpType;
                
            }
        }

        foreach ($filter as &$subArray) {
            ksort($subArray, SORT_NUMERIC);
        }
        unset($subArray);

        $doctorPart = 50;
        $oprationPart = 50;
        foreach($filter as $key => $value){
            foreach($value as $childKey => $childValue){
                $packageName = str_replace([' '], ['_'], trim($childValue['package_name']));
                if( !isset($inlineData[$key]) ){
                    $inlineData[$key] = [
                        'Branch' => $childValue['branch'],
                        'Doctor' => $childValue['name'],
                        'Dr_Imp_ID' => $childValue['employee_id'],
                        'Dr_Incentives_Payout' => ($childValue['incentives'] * $doctorPart)/100,
                        'Shuddhi_Sankalp_1_(3_Months)' => ($packageName == 'Shuddhi_Sankalp_1_(3_Months)' )? $childValue['total_package']: 0,
                        'Shuddhi_Sankalp_2_(6_Months)' => ($packageName == 'Shuddhi_Sankalp_2_(6_Months)' )? $childValue['total_package']: 0,
                        'Shuddhi_Sankalp_3_(9_Months)' => ($packageName == 'Shuddhi_Sankalp_3_(9_Months)' )? $childValue['total_package']: 0,
                        //'Madhumeh_Mukt_Bharat_Program' => ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['total_package']: 0,
                        'Shuddhi_Sankalp_1_(3_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_1_(3_Months)' )? $childValue['incentives']: 0,
                        'Shuddhi_Sankalp_2_(6_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_2_(6_Months)' )? $childValue['incentives']: 0,
                        'Shuddhi_Sankalp_3_(9_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_3_(9_Months)' )? $childValue['incentives']: 0,
                        //'Madhumeh_Mukt_Bharat_Program_Incentive' => ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['incentives']: 0,
                        'Total_Incentives_Value' => $childValue['incentives'],
                        "Doctors_Part_({$doctorPart}%)" => ($childValue['incentives'] * $doctorPart)/100,
                        "Operations_Part_({$oprationPart}%)" => ($childValue['incentives'] * $oprationPart)/100,

                    ];
                }else{

                    $inlineData[$key]['Dr_Incentives_Payout'] += ($childValue['incentives'] * $doctorPart)/100;
                    
                    $inlineData[$key]['Shuddhi_Sankalp_1_(3_Months)'] += ($packageName == 'Shuddhi_Sankalp_1_(3_Months)' )? $childValue['total_package']: 0;
                    $inlineData[$key]['Shuddhi_Sankalp_2_(6_Months)'] += ($packageName == 'Shuddhi_Sankalp_2_(6_Months)' )? $childValue['total_package']: 0;
                    $inlineData[$key]['Shuddhi_Sankalp_3_(9_Months)'] += ($packageName == 'Shuddhi_Sankalp_3_(9_Months)' )? $childValue['total_package']: 0;
                    //$inlineData[$key]['Madhumeh_Mukt_Bharat_Program'] += ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['total_package']: 0;

                    $inlineData[$key]['Shuddhi_Sankalp_1_(3_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_1_(3_Months)' )? $childValue['incentives']: 0;
                    $inlineData[$key]['Shuddhi_Sankalp_2_(6_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_2_(6_Months)' )? $childValue['incentives']: 0;
                    $inlineData[$key]['Shuddhi_Sankalp_3_(9_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_3_(9_Months)' )? $childValue['incentives']: 0;
                    // $inlineData[$key]['Madhumeh_Mukt_Bharat_Program_Incentive'] += ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['incentives']: 0;
                    $inlineData[$key]['Total_Incentives_Value'] += $childValue['incentives'];
                    $inlineData[$key]["Doctors_Part_({$doctorPart}%)"] += ($childValue['incentives'] * $doctorPart)/100;
                    $inlineData[$key]["Operations_Part_($oprationPart%)"] += ($childValue['incentives'] * $oprationPart)/100;
                    
                }
            }
        }

        $excelColumnName = array_map(function($value){
            return str_replace('_', ' ', $value);
        }, array_keys(end($inlineData)));

        $inlineData = array_values($inlineData);


        $dataKeyName = array_keys(reset($inlineData));
        downloadExcel([
            'name' => "Shudhi Sanklp Dr. Incentives",
            'excelColumnName' => $excelColumnName,
            'dataKeyName' => $dataKeyName,
            'fileName' => 'Shudhi Sanklp Dr. Incentives',
            'excelData' => $inlineData
        ]);
   }

   function closing(){
        $POST = htmlEscape($_POST);
        $result = $this->Wallet_model->closing($POST);
        if( empty($result) ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "Shuddhi_Sankalp_closing");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }
        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');

        $startDate = date('Y-m-d', strtotime($POST['start_date']));
        $endDate = date('Y-m-d',strtotime($POST['end_date']));
        if( $POST['date_range'] == 'today' ){
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        }elseif($POST['date_range'] == 'yesterday'){
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
        }

        $excelColumnName = [ 'Patient Name', 'UHID', 'Contact Number', 'Branch Name', 'Doctor', 'Doctor Id','Staff Name', 'Staff Code', 'Package', 'Package Amount', 'Closing Balance', 'Package Start', 'Package End', 'Remark', 'Date'];

        $excelData = [];
        foreach($result as $key => $value){
            $excelData[] = [
                'patient_name' => $value->patient,
                'uhid' => $value->patient_id,
                'contact_number' => $value->contact_number,
                'branch' => ucfirst($value->branch_name),
                'doctor' => $value->dname,
                'doctor_id' => $value->emp_id,
                'staff_name' => $value->staff_name,
                'staff_code' => $value->staff_code,
                'package' => $value->type,
                'amount' => $value->amount,
                'remaning' => $value->remaning_amount,
                'start' => date('Y-m-d', strtotime($value->start_date)),
                'end' => date('Y-m-d', strtotime($value->end_date?$value->end_date:$value->start_date)),
                'remark' => $value->remark,
                'filter' => "{$startDate} To {$endDate}"
                
            ];  
        }

        $dataKeyName = array_keys(reset($excelData));
        downloadExcel([
            'name' => "Packages Closed",
            'excelColumnName' => $excelColumnName,
            'dataKeyName' => $dataKeyName,
            'fileName' => 'Packages Closed',
            'excelData' => $excelData
        ]);
    }

    function IPDdoctorsIncentives(){
        $POST = htmlEscape($_POST);
        $result = $this->Wallet_model->IPDdoctorsIncentives($POST);
        if( empty($result) ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "Shuddhi_Sankalp_IPD_Doctors_Incentives");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }
        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');
        
        $startDate = date('Y-m-d', strtotime($POST['start_date']));
        $endDate = date('Y-m-d',strtotime($POST['end_date']));
        if( $POST['date_range'] == 'today' ){
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        }elseif($POST['date_range'] == 'yesterday'){
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
        }

        $excelColumnName = [ 'Name', 'Branch', 'Employee Code', 'Staff Name', 'Staff Code', 'Package', 'Total Package', 'Complete', 'Pending', 'Incentive', 'Date'];
        $excelData = $filter = [];
        foreach( $result as $key => $value ) {
            if(!isset($filter[$value->doctorId][$value->pwpId])){
                $filter[$value->doctorId][$value->pwpId] = [
                            'name' => $value->name,
                            'branch' => $value->branchName,
                            'employee_id' => $value->emp_id,
                            'staff_name' => $value->staff_name,
                            'staff_code' => $value->staff_code,
                            'package_name' => $value->type,
                            'total_package' => 1,
                            'complete' => $value->pending > 0 ? 0 : 1,
                            'pending' => $value->pending > 0 ? 1 : 0,
                            'incentives' => $value->pending > 0 ? 0 : $value->incentive,
                            'filter' => "{$startDate} To {$endDate}"
                ];
            }else{
                $filter[$value->doctorId][$value->pwpId]['total_package']++;
                $filter[$value->doctorId][$value->pwpId]['complete'] += $value->pending <= 0 ? 1 : 0;
                $filter[$value->doctorId][$value->pwpId]['pending'] += $value->pending > 0 ? 1 : 0;
                $filter[$value->doctorId][$value->pwpId]['package_name'] = $value->type;
                $filter[$value->doctorId][$value->pwpId]['incentives'] += $value->pending <= 0 ? $value->incentive : 0;
            }
        }
        $excelData = [];
        foreach($filter as $key => $value){
            foreach($value as $childKey => $childValue){
                    $excelData[] = $childValue;
            }
        }
        $dataKeyName = array_keys(reset($excelData));
        downloadExcel([
            'name' => "SS IPD Dr. Incentives",
            'excelColumnName' => $excelColumnName,
            'dataKeyName' => $dataKeyName,
            'fileName' => 'SS IPD Dr. Incentives',
            'excelData' => $excelData
        ]);
    }

    function wallet_payment_deposit($POST = [], $count = false){
        if(empty($POST)){
            $POST = htmlEscape($_POST);
        }else{
            $POST = htmlEscape($POST);
        }
        $result = $this->Wallet_model->wallet_payment_deposit($POST, $count);
        if( empty($result) ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "Wallet_Payment_Deposit");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }
        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');

        $excelColumnName = [ 'Patient Name', 'UHID', 'Branch', 'Package', 'Deposit', 'Payment Method', 'Transaction', 'Remark', 'Date'];

        $excelData = [];
        foreach($result as $key => $value){
            $excelData[] = [
                'patient_name' => $value->patientName,
                'uhid' => $value->uhid,
                'branch' => ucfirst($value->branchName),
                'package' => $value->pwpName,
                'amount' => $value->deposit,
                'payment' => $value->payment_method,
                'transaction' => $value->transaction,
                'remark' => $value->remark,
                'date' => date('Y-m-d h:i', strtotime($value->created_at))
            ];  
        }

        $dataKeyName = array_keys(reset($excelData));
        $httpRefer = parse_url($_SERVER['HTTP_REFERER']);
        $httpRefer = array_values(array_filter(explode('/', $httpRefer['path'])));

        if(isset($httpRefer[1]) && $httpRefer[1] == 'report' ){
            downloadExcel([
                'name' => "Wallet Payment Deposit",
                'excelColumnName' => $excelColumnName,
                'dataKeyName' => $dataKeyName,
                'fileName' => 'Wallet_Payment_Deposit',
                'excelData' => $excelData
            ]);
        }else{
            $report = downloadReportExcel([
				'name' => "Wallet Payment Deposit",
                'excelColumnName' => $excelColumnName,
                'dataKeyName' => $dataKeyName,
                'fileName' => 'Wallet_Payment_Deposit',
                'excelData' => $excelData
			]);
            return $report;
        }

    }

    function walletAdvanceReport(){
        $POST = htmlEscape($_POST);
        $POST['role_id'] = _allSession('group_id');
        $data = $this->Wallet_model->wallet_advance_report($POST);
        if( empty($data) ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "Wallet_Payment_Deposit");
            _setAlert('error', 'Error! No Record Found! Try with different date', 1);
        }
        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');

        $savePath = FCPATH . 'public/uploads/report_queue/';
        if (!is_dir($savePath)) {
            mkdir($savePath, 0755, true);
        }

        $filename = 'wallet_advance_report_' . time() . '.csv';
        $fullPath = $savePath . $filename;
        $output = fopen($fullPath, 'w');
        if ($output === false) {
            return [
                'status' => false,
                'message' => 'Unable to open file for writing.'
            ];
        } 
        
        $headings = [ '#Wallet Id', 'Patient Name', 'Branch', 'UHID', 'Package', 'Deposit', 'Remaning Amount', 'Total Deposit', 'Total Order', 'Deposit Date', 'Wallet Created', 'Refund Status', 'Refund Wallet Amount', 'Refund Date'];
        fputcsv($output, $headings);
        $result = [];
        if($data){
            foreach($data as $key => $value){
               $result[$value['walletId']][] = $value;
            }
        }
        $excelData = [];
        $key = 0;
         foreach($result as $parentKey => $parent){
            $count = count($parent);
            foreach($parent as $childkey => $value){
                $excelData[$key] = $value;
                if($childkey == ($count - 1)){
                    $excelData[$key]['remaning_amount'] = $value['remaning_amount']; 
                    $excelData[$key]['totalDeposit'] = ($value['totalDeposit']? $value['totalDeposit']: $value['packageAmount']); 
                    $excelData[$key]['totalOrder'] = number_format($value['totalOrder'], 2, '.', '');
                }else{     
                    $excelData[$key]['remaning_amount'] = ''; 
                    $excelData[$key]['totalDeposit'] = ''; 
                    $excelData[$key]['totalOrder'] = '';
                }
                $excelData[$key]['DepositDate'] = date('d-m-Y', strtotime($value['DepositDate']));
                $excelData[$key]['walletCreated'] = date('d-m-Y', strtotime($value['walletCreated']));
                $excelData[$key]['Refund_Status'] = 
                    ($value['refundStatus'] === null || $value['refundStatus'] === '') ? 'N/A' :
                    (($value['refundStatus'] == 0) ? 'Processing' :
                    (($value['refundStatus'] == 1) ? 'Approved' : 'Refund'));
                $excelData[$key]['realAmountRefund'] = $value['Refund_Wallet_Amount'];
                if($value['Refund_Wallet_Amount'] < 0 ){
                    $excelData[$key]['Refund_Wallet_Amount'] = 'N/A';
                    if($excelData[$key]['totalDeposit'] > 0){
                        $excelData[$key]['Refund_Wallet_Amount'] = $excelData[$key]['totalDeposit'] - $excelData[$key]['totalOrder'];
                    }
                }
                unset($excelData[$key]['realAmountRefund'], $excelData[$key]['packageAmount'], $excelData[$key]['refundStatus']);
                fputcsv($output, [
                            $excelData[$key]['walletId'], 
                            $excelData[$key]['patient'], 
                            $excelData[$key]['branchName'], 
                            $excelData[$key]['uhid'], 
                            $excelData[$key]['packageName'], 
                            $excelData[$key]['Deposit'], 
                            $excelData[$key]['remaning_amount'], 
                            $excelData[$key]['totalDeposit'], 
                            $excelData[$key]['totalOrder'], 
                            $excelData[$key]['DepositDate'], 
                            $excelData[$key]['walletCreated'], 
                            $excelData[$key]['Refund_Status'] ,
                            $excelData[$key]['Refund_Wallet_Amount'], 
                            $excelData[$key]['Refund_Amount_Date']
                        ]
                );
                $key++;
            }
        }
        fclose($output);
        pre([
				'status' => true,
				'message' => 'Wallet Advance Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			]);
    }

}
