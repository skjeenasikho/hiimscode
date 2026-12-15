<?php 
function pre($data, $varDump = 0, $die= 0){

   if( $varDump ) var_dump($data);

   echo '<pre>';
   print_r($data);
   echo '</pre>';
   if( $die ) die;
}

function ucLetter($name){
   $name = explode(' ',$name);
   $badgeName = "";
   if( isset($name[0]) ){
      $badgeName .= ucfirst($name[0][0]);
   }
   if( isset($name[1]) && !empty($name[1]) ){
      $badgeName .= ucfirst($name[1][0]);
   }
   return $badgeName;
}


function crsfToken(){
   $ci = &get_instance();
   $customCsrfToken = bin2hex(random_bytes(32)); 
   $ci->session->set_userdata('customCsrfToken', $customCsrfToken);
   echo "<input type='hidden' name='customCsrfToken' value='{$customCsrfToken}'>";
}

function unsetCustomCsrf($POST){
   $ci = &get_instance();
   if($POST['customCsrfToken'] !== $ci->session->userdata('customCsrfToken') || !$POST['customCsrfToken']  ){
      _setAlert('error_flash', 'Invalid CSRF Token. Please refresh and try again.', 1);
  }
  $ci->session->unset_userdata('customCsrfToken');
}

function india_money_format($rs){
   return _nf($rs);
}

function dateTimeFormat($date){
   return date('d M Y',strtotime($date));
}

function getUnredMessage(){
   $ci = &get_instance();
   $ci->load->model('Messanger_model');
   return $ci->Messanger_model->countUnreadMessages();
}

function encrypt($plainText,$key = 'ABCD')
    {
        $key = hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }


function decrypt($encryptedText,$key = 'ABCD')
{
	$key = hextobin(md5($key));
	$initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
	$encryptedText = hextobin($encryptedText);
	$decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
	return $decryptedText;
}


function hextobin($hexString) 
 { 
	$length = strlen($hexString); 
	$binString="";  
   
   if ($length % 2 != 0 || !preg_match('/^[0-9a-fA-F]+$/', $hexString)) {
      return false;
  }
   
	$count=0; 
	while($count<$length) 
	{       
	    $subString =substr($hexString,$count,2);           
	    $packedString = pack("H*",$subString); 
	    if ($count==0)
	    {
			$binString=$packedString;
	    } 
	    
	    else 
	    {
			$binString.=$packedString;
	    } 
	    
	    $count+=2; 
	} 
        return $binString; 
  } 


  function bankNames(){
      return [
         "Allahabad Bank",
         "Andhra Bank",
         "AU Small Finance Bank",
         "Axis Bank",
         "Bank of Bahrain and Kuwait",
         "Bank of Baroda - Corporate Banking",
         "Bank of Baroda - Retail Banking",
         "Bank of India",
         "Bank of Maharashtra",
         "Canara Bank",
         "Central Bank of India",
         "City Union Bank",
         "Corporation Bank",
         "Deutsche Bank",
         "Development Credit Bank",
         "Dhanlaxmi Bank",
         "Federal Bank",
         "HDFC",
         "ICICI Bank",
         "IDBI Bank",
         "IDFC First bank",
         "Indian Bank",
         "Indian Overseas Bank",
         "IndusInd Bank",
         "ING Vysya Bank",
         "Jammu and Kashmir Bank",
         "Karnataka Bank Ltd",
         "Karur Vysya Bank",
         "Kotak Bank",
         "Laxmi Vilas Bank",
         "Oriental Bank of Commerce",
         "Punjab National Bank - Corporate Banking",
         "Punjab National Bank - Retail Banking",
         "Punjab & Sind Bank",
         "Shamrao Vitthal Co-operative Bank",
         "South Indian Bank",
         "State Bank of Bikaner & Jaipur",
         "State Bank of Hyderabad",
         "State Bank of India",
         "State Bank of Mysore",
         "State Bank of Patiala",
         "State Bank of Travancore",
         "Syndicate Bank",
         "Tamilnad Mercantile Bank Ltd.",
         "UCO Bank",
         "Union Bank of India",
         "United Bank of India",
         "Ujjivan Small Finance Bank",
         "Vijaya Bank",
         "Yes Bank Ltd",
         "RBL Bank"
      ];
  }
  
  function numberToWords($number) {
   $no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';

   return ucwords($result) . ucwords($points). " Only";
}

function getDiscount($totalPayable, $productTotalPrice ){
    if( $totalPayable > 0 && $productTotalPrice > $totalPayable ){
        return $productTotalPrice - $totalPayable;
    }
    return 0;
}

function changePwrm($walletPackage, $price, $discount = 0){
   $return = 0;
   if( isset($walletPackage) && !empty($walletPackage) && $price > 0 ){
      if( $discount ){
         $totalPrice = $price - $discount;
         if( $walletPackage->amount == $walletPackage->pwrm ){
            $walletDisc = ($walletPackage->totalamount *  $walletPackage->discount/100);
            $totalPrice = $totalPrice - $walletDisc;
            if($walletPackage->pwrm > $totalPrice ){
               return 1;
            }
         }else{
            $walletDisc = ($walletPackage->pwrm *  $walletPackage->discount/100);
            $totalPrice = $totalPrice - $walletDisc;
            if($walletPackage->pwrm > $totalPrice ){
               return 1;
            }
         }
      }else{
         $totalPrice = ($price - ($price * $walletPackage->discount)/100);
         if( $walletPackage->pwrm >= ($totalPrice - $discount) ){
            $return = 1;
         }
      }
   }
   return $return;
}

function walletCalculation($data){
   extract($data);
   $ci = &get_instance();
   $ci->load->model('Wallet_model');
   $getDiscountPercent = $ci->Wallet_model
                    ->isLimitExist($uhid, $selectedPackage); 
   $walletDiscount = 0;

   
   if( !empty($getDiscountPercent) && $disPercentage < 100 ){
      if($getDiscountPercent->remaning_amount < 
              ($totalWithGST - ($totalWithGST * $getDiscountPercent->discount/100))){
                  if( $getDiscountPercent->remaning_amount == $getDiscountPercent->amount ){
                    $walletDiscount = ($getDiscountPercent->totalamount * ($getDiscountPercent->discount / 100));
                  }else{
                    $walletDiscount = ($getDiscountPercent->remaning_amount * $getDiscountPercent->discount)/100;
                  }
      }else{
          $walletDiscount = ($totalWithGST * $getDiscountPercent->discount)/100;
      }
      
      $data =  ['disAmount' => $disAmount, 'disPercentage' => $disPercentage ];
      if( $walletDiscount > 0 ){
          $data['disAmount'] = $disAmount + $walletDiscount;
            
          if( $disAmount > 0 ){
              $totalDiscount = $disAmount + $walletDiscount;
              $result = bcmul($data['disAmount'], 100, 0); // Multiply 3000 and 100
              //$result = bcdiv($result, $totalWithGST, 15);
          }else{
              $totalDiscount = $walletDiscount;
          }  
          $data['disAmount'] = $totalDiscount;
          $data['disPercentage'] = ($data['disAmount'] * 100) / $totalWithGST;
      }
      
      if($data['disPercentage'] > 100 ){
          $data['disPercentage'] = 100;
          $data['disAmount'] = $totalWithGST;
          
      }
      

      return $data;
  }
  
  return false;
}

function discountCalculation($data, $medicinePrice, $disAmount){
   //$disAmount = 0;
   if(decrypt($data)){
      $data = json_decode(decrypt($data), true);
      $return['disAmount'] = array_sum(array_column($data, 'applyDiscount')) + $disAmount;
      $return['disPercentage'] = ($return['disAmount']) * 100 / $medicinePrice;
      return $return;
   }
   return false;
}

function __payByWallet($data){
   if( isset($data['walletHistory']) && decrypt($data['walletHistory'])){
      $walletHistroy = json_decode(decrypt($data['walletHistory']), true);
      $lastArrayKey = array_key_last($walletHistroy);
      $walletInvoice = [];
      $remainingAmount = [];
      foreach($walletHistroy as $key => $value){
         $walletInvoice[$key] = [
            "user_id" => _allSession("id"),
            "patient_wallet_id" => $value["walletId"],
            "patient_id" => $data["patient_uhid"],
            "order_id" => $data["order_id"],
            "invoice_id" => $data["invoice_id"],
            "before_discount_ammount" => $value['deductionInWallet'] + $value['applyDiscount'],
            "after_discount_amount" => $value['deductionInWallet'],
            'full_deduction' => 1,
            "outstandingMethod" => null,
            "outstandingAmount" => null

         ];
         if( $key == $lastArrayKey && $walletHistroy[$lastArrayKey]['outStanding'] > 0 ){
            $walletInvoice[$key]['full_deduction'] = 0;
            $walletInvoice[$key]['outstandingMethod'] = $data['payment_method'][0]??'';
            $walletInvoice[$key]['outstandingAmount'] = $walletHistroy[$lastArrayKey]['outStanding']??'';
         }
         if($value['pending'] > 0){
            $value['remaining'] = $value['actualWalletAmount'] - $value['deductionInWallet'];
         }
         $remainingAmount[$key] = ['id' => $value['walletId'],  'remaning_amount' => $value['remaining'] ];
         if( $value['remaining'] == 0 ){
            $remainingAmount[$key]['status'] = 0;
         }
      }

      $ci = &get_instance();
      $inserted = $ci->db->insert_batch('patient_wallet_invoices', $walletInvoice);
      $updated =  $ci->db->update_batch('patient_wallet', $remainingAmount, 'id');
      if(!$inserted || !$updated ){
         return false;
      }
   }
   return true;
}

function pendingAmountCheck($walletPackage, $orignalPrice, $getDiscount){
   if( $walletPackage->pending > 0 ){
      $installment = (($walletPackage->amount * 10/100) * 10/100);
      $finalPrice = ($orignalPrice - ($orignalPrice * $walletPackage->discount/100)) - $getDiscount;
      if( ($walletPackage->pwrm - $finalPrice) < $installment  ){
         return false;
      }
   }
   return true;
}

function pendingWalletCheck($walletPackage, $finalAmount, $outStanding){
   $selectedPackage = (isset($_GET['selectedPackage']) && $_GET['selectedPackage'] )?
                        explode('_', base64_decode($_GET['selectedPackage'])):[];
   $packages = $walletPackage;
   $pending = array_filter(array_column($packages, 'pending'));
   foreach($walletPackage as $value){
      if($selectedPackage){
         if(in_array($value->pwid, $selectedPackage)){
            $packages[] = $value;
            $pending[] = $value->pending; 
         }
      }
   }
   if($outStanding > 0 && $pending ){
      return $finalAmount;
   }
   return false;
}

function noteForInstallment($provide){
   echo "<p class='mr-4 text-danger'><span class='MyBlinkText'>Note:-  </span>You have insufficient balance in your wallet for this order. Kindly deposit the remaining balance or you can take the medicine upto Rs.{$provide} </p>";
}


function downloadReportExcel($data){
   $ci = &get_instance();
   $ci->load->library('excel');
   $objPHPExcel = new PHPExcel();
   $objPHPExcel->setActiveSheetIndex(0);

   $objPHPExcel->getActiveSheet()->setTitle($data['name']);

   $alpha = range('A', 'Z');
   $excelColumn = [];
   foreach($data['excelColumnName'] as $key => $value){
         $key = $alpha[$key % count($alpha)] . (int)($key / count($alpha) + 1);
         $excelColumn[$key] = $value;
         $objPHPExcel->getActiveSheet()->SetCellValue($key, $value);
         $objPHPExcel->getActiveSheet()->getStyle($key)->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' => ['rgb' => '89CFF0']));
   }

   $excelByColumnRow = array_combine($data['dataKeyName'], array_keys($excelColumn));
   $columnArray = [];
   $i = 2;
   foreach($data['excelData'] as $key => $value){
         foreach($excelByColumnRow as $childKey => $childValue){
            $columnKey   = substr($childValue,0,-1).$i; 
            $columnValue = isset($value[$childKey]) && !empty($value[$childKey]) ? 
                              (( $value[$childKey] == 'empty' )?'':
                              str_replace('\n','',$value[$childKey])) 
                           : '0';
            
            $columnArray[$key][$columnKey] = $columnValue;
            $objPHPExcel->getActiveSheet()->SetCellValue($columnKey, $columnValue); 
            //$objPHPExcel->getActiveSheet()->getColumnDimension(substr($columnKey, 0, -1))->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension(preg_replace('/\d+$/', '', $columnKey))->setWidth(20);
            if( isset($data['colorColumn']) ){
                  foreach($data['colorColumn'] as $colorKey => $colorValue){
                        if( $childKey == $colorKey ){
                           if( isset($colorValue) && isset($value[$childKey]) ){
                              $objPHPExcel->getActiveSheet()->getStyle($columnKey)->getFill()
                              ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
                              ->getStartColor()->setARGB($colorValue[$value[$childKey]]);
                           }
                        }
                  }
            }
         }
         $i++;
   }
   
   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
 

   $savePath  = FCPATH . 'public/uploads/report_queue/';
   $filename  = $data['fileName'].'_'.time() . '.xlsx';

   try {
      $objWriter->save($savePath . $filename); // Save Excel file
      $response['status'] = true;
      $response['message'] = 'Report generated successfully.';
      $response['filename'] = $filename; 
   } catch (Exception $e) {
      $response['status'] = false;
      $response['message'] = 'Error: ' . $e->getMessage();
   }

   return $response;
   exit();
   
}

function downloadExcel($data){
      $ci = &get_instance();
      $ci->load->library('excel');
      $objPHPExcel = new PHPExcel();
      $objPHPExcel->setActiveSheetIndex(0);

      $objPHPExcel->getActiveSheet()->setTitle($data['name']);

      $alpha = range('A', 'Z');
      $excelColumn = [];
      foreach($data['excelColumnName'] as $key => $value){
            $key = $alpha[$key % count($alpha)] . (int)($key / count($alpha) + 1);
            $excelColumn[$key] = $value;
            $objPHPExcel->getActiveSheet()->SetCellValue($key, $value);
            $objPHPExcel->getActiveSheet()->getStyle($key)->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' => ['rgb' => '89CFF0']));
      }

      $excelByColumnRow = array_combine($data['dataKeyName'], array_keys($excelColumn));
      $columnArray = [];
      $i = 2;
      foreach($data['excelData'] as $key => $value){
            foreach($excelByColumnRow as $childKey => $childValue){
               $columnKey   = substr($childValue,0,-1).$i; 
               $columnValue = isset($value[$childKey]) && !empty($value[$childKey]) ? 
                                 (( $value[$childKey] == 'empty' )?'':
                                 str_replace('\n','',$value[$childKey])) 
                              : '0';
               $columnArray[$key][$columnKey] = $columnValue;
               $objPHPExcel->getActiveSheet()->SetCellValue($columnKey, $columnValue); 
               //$objPHPExcel->getActiveSheet()->getColumnDimension(substr($columnKey, 0, -1))->setWidth(15);
               $objPHPExcel->getActiveSheet()->getColumnDimension(preg_replace('/\d+$/', '', $columnKey))->setWidth(20);
               if( isset($data['colorColumn']) ){
                     foreach($data['colorColumn'] as $colorKey => $colorValue){
                           if( $childKey == $colorKey ){
                              if( isset($colorValue) && isset($value[$childKey]) ){
                                 $objPHPExcel->getActiveSheet()->getStyle($columnKey)->getFill()
                                 ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
                                 ->getStartColor()->setARGB($colorValue[$value[$childKey]]);
                              }
                           }
                     }
               }
            }
            $i++;
      }
      
      if (ob_get_contents()) ob_end_clean();
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
      header('Content-Disposition: attachment; filename="'.$data['fileName'].'.xlsx"');
      $objWriter->save('php://output');
      exit();
      
}

function alertColors($value, $if = '#d4edda', $else = '#f8d7da'){
   return ($value->status == 1)?( (strtotime($value->expire) >= time())? $if: $else ): $else;
}

function tableSkalton($rows , $column){
    $column = $column + 1;
   $html = '<div class="datatableSkalton"><table class="tg table" id="skeleton">';
      for($i = 0; $i < $rows; $i++ ){
         $html .= "<tr>";
         for($j = 0; $j < $column; $j++ ){
            $html .= '<td class="tg-cly1">
                        <div class="line"></div>
                     </td>';
         }
         $html .= "<tr>";
      }
      $html .= '</table></div>';
      return $html;
}

function SkaltonTable($rows , $column){
   $column = $column + 1;
  $html = '<tbody class="tg table" id="skeleton">';
     for($i = 0; $i < $rows; $i++ ){
        $html .= "<tr>";
        for($j = 0; $j < $column; $j++ ){
           $html .= '<td class="tg-cly1">
                       <div class="line"></div>
                    </td>';
        }
        $html .= "<tr>";
     }
     $html .= '</tbody>';
     return $html;
}

function getPatientAuthorized($patient_id,$branch_id){
   $ci = &get_instance();
   $ci->load->model('Patient_model');
   return $ci->Patient_model->PatientAuthorized($patient_id,$branch_id);
}


function pushMutliArray($headers, $equalName, $equalValue, $addKey, $addValue ){
   $newHeaders = array_reduce($headers, function($carry, $header) use ($equalName, $equalValue, $addKey, $addValue) {
      $carry[] = $header;
      if ($header[$equalName] === $equalValue) {
          $carry[] = [$addKey => $addValue];
      }
      return $carry;
  }, []);

  return $newHeaders;

}

function _goBack(){
   redirect($_SERVER['HTTP_REFERER']);
}

function _allSession($session = ''){
   if( $session ){
      return get_instance()->session->userdata($session);
   }
   return get_instance()->session->userdata();
}

function _setAlert($type, $msg,  $redirectBack = 0 ){
   get_instance()->session->set_flashdata($type, $msg);
   if( $redirectBack ){
      redirect($_SERVER['HTTP_REFERER']);
   }
}

function _formValidation($setRule) {
    $CI = get_instance();
    if (!isset($CI->form_validation)) {
        $CI->load->library('form_validation');
    }

    if ($setRule) {
        foreach ($setRule as $setRuleValue) {
            $CI->form_validation->set_rules($setRuleValue[0], $setRuleValue[1], $setRuleValue[2]);  
        }
        return $CI->form_validation->run();
    }
    return false;
}


function getBranch(){
   $session = get_instance()->session->userdata();
   if( isset($session['login_branch']) && !empty($session['login_branch']) ){
      return $session['login_branch'];
   }elseif( isset($session['branch_id']) && !empty($session['branch_id']) ){
      return $session['branch_id'];
   }else{
      return 0;
   }
   
}

function isJson($string) {
   $decoded = json_decode($string, true);
   if (json_last_error() === JSON_ERROR_NONE) {
       return $decoded; 
   } 
   return false;
}

function kanSoftbranchId($branch_id){
   $branchId = get_instance()->db->select('branch_id')
                  ->where('branch_id', $branch_id)
                  ->get()->row();
   return $branchId->branch_id;
}

function htmlEscape($POST, $notClear = []){
      $data = [];
      if( $POST ){
         foreach($POST as $key => $value ){
            if( !in_array($key, $notClear) ){
               $data[$key] = html_escape($value);
            }
         }
      }

      return $data;

}

function _nf($number, $point = 2 ){
   return  number_format($number, $point, '.', '');
}

function _datejstophp($date, $type = 'date'){
   if(!$date){
      if( $type !== 'date' ){
         return date('H:i:s'); 
      }
      return date('Y-m-d');
   }
   $date = new DateTime($date, new DateTimeZone('UTC'));
   $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
   if( $type !== 'date' ){
      return $date->format('H:i:s'); 
   }
   return $date->format('Y-m-d H:i:s'); 
}
if( !function_exists('segment') ){
    function segment($segment = ''){
       return $segment?
                get_instance()->uri->segment($segment)
               : get_instance()->uri->segment_array();
    }

}

if( !function_exists('getOnlyPackages') ){
    function getOnlyPackages($uhId){
          $result =  get_instance()->db->select('pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.payment_method,pw.patient_id, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.status, pw.pending, registration.patient_type')
          ->where('patient_id',$uhId)
         //  ->where('status',1)
         //  ->where('expire >', date('Y-m-d'))
          ->where('pw.remaning_amount >', 0)
          ->join('patient_wallet_package as pwp','pwp.id = pw.package_id','inner')
          ->join('registration','registration.uhid = pw.patient_id','inner')
          ->order_by('pw.id','asc')
          ->get('patient_wallet as pw')->result();
          return $result;
    }
}


if( !function_exists('_error') ){
    function _error(){
       error_reporting(E_ALL);
       ini_set('display_errors', 1);
    }
}


if( !function_exists('checkWalletExist') ){
    function checkWalletExist($uhid) {
       return get_instance()->db
           ->where('patient_id', $uhid)
           ->where('expire >', date('Y-m-d'))
           ->where('status', 1)
           ->count_all_results('patient_wallet');
    }

}

if( !function_exists('orderDateChangePermission') ){
    function orderDateChangePermission(){
   $result = get_instance()->db->select('previous_entry_permission, permission_date')
         ->where('id', _allSession('id'))
         ->get('users')->row();
         if($result->previous_entry_permission == 'true'){
            return ["status" => true, "date" => ($result->permission_date)?date('d-m-Y', strtotime($result->permission_date)):date('d-m-Y') ];
         }else{
            return ["status" => false, "date" => null ];
         }
}

}

if( !function_exists('getOrderRazarpayReceipt') ){
    function getOrderRazarpayReceipt($order_id) {
       $CI = get_instance();
       $CI->load->database(); // Ensure database is loaded
    
       $result = $CI->db->select('razarpay_receipt')
           ->where('id', $order_id)
           ->get('orders')
           ->row();
    
       if ($result && !empty($result->razarpay_receipt)) {
           return base_url('public/uploads/razarpay_receipt/' . $result->razarpay_receipt);
       }
    
       return false;
    }
}


if( !function_exists('multipleJsonRecord') ){
    function multipleJsonRecord($jsonDecode, $isJson = false){
       $data = [];
       if($isJson){
          $jsonDecode = json_decode($jsonDecode);
       }
       if( $jsonDecode ){
           foreach($jsonDecode as $key => $value  ){
               if( is_array($value) ){
                   foreach($value as $childKey => $childValue){
                       if( $childValue ){
                           $data[$childKey][$key] =  $childValue;
                       }
                   }
               }
           }
           $data = array_filter($data);
       }
       return $data;
    }

}

if( !function_exists('backUrl') ){
    function backUrl(){ 
      $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'https';
      $url = urlencode(
         $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']
      );
       return $url;
    }
}

if( !function_exists('isCheckBoxChecked') ){
    function isCheckBoxChecked($key, $value){
       if( isset($value[$key]) &&  $value[$key] ){
           return 'checked';
       }
    }
}    
    

if( !function_exists('checkSfApiLogs') ){
    function checkSfApiLogs($data){
       $ci = &get_instance();
       $ci->load->model('Sf_api_logs');
       return $ci->Sf_api_logs->insert($data);
    
    }
}

if( !function_exists('initialFormProgress') ){
    function initialFormProgress($pending){
       $html = '<div class="initialFormProgress">
          <div class="card position-relative">';
                $bgProcess = $bg = '';
                if($pending->pending > 35){
                   $bg = 'bgDanger';
                   $bgProcess = 'bgDangerProcess';
                }elseif($pending->pending < 35 && $pending->pending > 15 ){
                   $bg = 'bgWaring';
                   $bgProcess = 'bgWaringProcess';
                }elseif($pending->pending < 15 && $pending->pending > -1 ){
                   $bg = 'bgSuccess';
                   $bgProcess = 'bgSuccessProcess';
                }
       $html .= '<div class="processBarContainer position-relative">';
                   $width = ($pending->pending * 2);
       $html .=     "<div class='processbar position-absolute {$bgProcess}' style='width:{$width}%'></div>
             </div>";
       $html .=  '<div class="card-body">
                <span class="position-absolute timeIcon"><i class="fa fa-times" ></i></span>
                <div class="card-title">';
      $html .=  "<p class='count {$bg}'>{$pending->pending}</p>";
      $html .=  '<h6 class="count-description">Initial Assessment Form - Pending</h6>
                </div>
                <div class="card-description">
                   <p>If you have 50 or more pending initial assessment forms, no patients will be assigned to you. Please complete the initial assessment forms promptly.</p>
                </div>
             </div>
          </div>
       </div>';
    
       echo $html;
    }
}


if( !function_exists('salesforcetokencheck') ){
    function salesforcetokencheck($client_id, $client_secret, $username, $password) {
       $query_params = http_build_query([
           'grant_type'    => 'password',
           'client_id'     => $client_id,
           'client_secret' => $client_secret,
           'username'      => $username,
           'password'      => $password
       ]);
  
       $url = "https://login.salesforce.com/services/oauth2/token?" . $query_params;
       $curl = curl_init();
    
       curl_setopt_array($curl, array(
           CURLOPT_URL => $url,
           CURLOPT_RETURNTRANSFER => true,
           CURLOPT_ENCODING => '',
           CURLOPT_MAXREDIRS => 10,
           CURLOPT_TIMEOUT => 0,
           CURLOPT_FOLLOWLOCATION => true,
           CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
           CURLOPT_CUSTOMREQUEST => 'POST',
           CURLOPT_HTTPHEADER => array(
               'Cookie: BrowserId=gyBb3xQ6EfCxGzUkOequSQ; CookieConsentPolicy=0:0; LSKey-c$CookieConsentPolicy=0:0'
           ),
       ));
       $response = curl_exec($curl);
    
      if (curl_errno($curl)) {
           echo 'Curl Error: ' . curl_error($curl);
       }
       curl_close($curl);
       return $response;
    }
}


if( !function_exists('SaleForceApiRequest') ){
    function SaleForceApiRequest($param, $token,$api_url, $method){  
       $curl = curl_init();
       curl_setopt_array($curl, array(
       CURLOPT_URL => $api_url,
       CURLOPT_RETURNTRANSFER => true,
       CURLOPT_ENCODING => '',
       CURLOPT_MAXREDIRS => 10,
       CURLOPT_TIMEOUT => 0,
       CURLOPT_FOLLOWLOCATION => true,
       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
       CURLOPT_CUSTOMREQUEST => $method,
       CURLOPT_POSTFIELDS => json_encode($param)
       ,
       CURLOPT_HTTPHEADER => array(
          'Content-Type: application/json',
          'Authorization: Bearer '.$token,
          'Cookie: BrowserId=gyBb3xQ6EfCxGzUkOequSQ; CookieConsentPolicy=0:1; LSKey-c$CookieConsentPolicy=0:1'
       ),
       ));
       $response = curl_exec($curl);
       $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
       curl_close($curl);
       return [
          'body' => $response,
          'http_code' => $httpCode
      ];
    
    }
}

if( !function_exists('customLogFile') ){
    function customLogFile($data, $path = "logs/custom-log-"){
        $log_data = is_string($data) ? $data : json_encode($data);
        $log_data = '[' . date('Y-m-d H:i:s') . '] ' . $log_data . "\n\n";
        $file_path = APPPATH . $path . date('Y-m-d') . '.txt';
        if ($file = @fopen($file_path, 'a')) {
            fwrite($file, $log_data);
            fclose($file);
        } else {
            log_message('error', 'Unable to write to custom log file.');
        }
    }
}    



if( !function_exists('_htmlSpecial') ){
      function _htmlSpecial($POST, $notClear = []){
         $data = [];
         if( $POST ){
            foreach($POST as $key => $value ){
                  $data[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
         }
         return $data;
      }
}


if( !function_exists('invoiceLastNo') ){
    function invoiceLastNo() {
       $CI = &get_instance();
       return $CI->db
                 ->select('patient_id, serial_no, payment_type, patient_type')
                 ->order_by('id', 'desc')->limit(1)->get('patient_invoices')
                 ->row();
    }
}

if( !function_exists('gift_voucher_clause') ){
   function gift_voucher_clause($voucherDetails, $productId) {
      return (isset($voucherDetails) && $voucherDetails['type'] == 'gift_voucher' && $productId == 771);
   }
}

if( !function_exists('voucher_types') ){
   function voucher_types($type) {
      if($type){
         $CI = &get_instance();
         $query = $CI->db->query("
            SELECT COLUMN_TYPE 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_NAME = 'voucher_services' 
               AND COLUMN_NAME = 'type' 
               AND TABLE_SCHEMA = '{$CI->db->database}'
         ");
         $row = $query->row();
         if ($row) {
            preg_match_all("/'([^']+)'/", $row->COLUMN_TYPE, $matches);
            return (in_array($type, $matches[1]))?true: false;
         }
      }
      return false;
   }
}

if( !function_exists('total_voucher') ){
   function total_voucher() {
      $CI = &get_instance();
      $query = $CI->db->query("
         SELECT COLUMN_TYPE 
         FROM INFORMATION_SCHEMA.COLUMNS 
         WHERE TABLE_NAME = 'voucher_services' 
            AND COLUMN_NAME = 'type' 
            AND TABLE_SCHEMA = '{$CI->db->database}'
      ");
      $row = $query->row();
      if ($row) {
         preg_match_all("/'([^']+)'/", $row->COLUMN_TYPE, $matches);
         return $matches[1];

      }
      return false;
   }
}



if( !function_exists('medicineVoucher') ){
   function medicineVoucher($data, $totalWithGST, $disAmount, $Medicine = []){
      if(decrypt($data)){
         $data = json_decode(decrypt($data), true);
         if(_allSession('voucherDetails')){
            if(_allSession('voucherDetails')['type'] !== $data['type'] ){
               _setAlert('error_flash', 'Voucher not matched. Please try again.');
            }
         }

         if($data['patient_id'] != $Medicine[0]['patient_id']??0 ){
            _setAlert('error_flash', 'Patient ID does not matched. Please contact your support.');
         }

         if($data['type'] == 'gift_voucher' ){
            $invalidItems = array_filter($Medicine, fn($item) => $item['product_id'] != 771);
            if ($invalidItems) {
               _setAlert('error_flash', 'Remove Another medicine and try again.', 1);
                  
            }
            $voucherDiscount = array_column($Medicine, 'price');
            $voucherDiscount = (float)reset($voucherDiscount) - 0.01;
            $return['disAmount'] =  $voucherDiscount;
            $return['disPercentage'] = ($return['disAmount']) * 100 / $totalWithGST;
         }elseif($data['type'] == 'medicine_discount' ){
            $return['disAmount'] =  ($totalWithGST * (float)rtrim($data['benefit'], '%'))/100;
            if($return['disAmount'] > 500){
               $return['disAmount'] = 500;
            }
            $return['disPercentage'] = ($return['disAmount']) * 100 / $totalWithGST;
         }elseif($data['type'] == 'panchkarma_therapy'){
            $invalidServices = array_filter($Medicine, fn($item) => $item['service_subcategory'] == 'CONSULTANCY');
            if($invalidServices){
               _setAlert('error_flash', 'This voucher appy only panchkarma therapies.Pleaase remove another services', 1);
            }
            $return['disAmount'] =  ltrim($data['benefit'], '₹');
            $return['disPercentage'] = ($return['disAmount']) * 100 / $totalWithGST;
         }elseif( $data['type'] == 'opd_consultation'){
            if(count($Medicine) == 1 && isset($Medicine[0]['prodcode']) && in_array($Medicine[0]['prodcode'], ['DC-12009-00']) ){
               $return['disAmount'] =  ltrim($data['benefit'], '₹');
               $return['disPercentage'] = ($return['disAmount']) * 100 / $totalWithGST;
            }else{
               _setAlert('error_flash', 'You have applied a Consultancy voucher. Please add only Consultancy services to proceed.', 1);
            }
            
         }

         return $return;
      }
      return false;
   }
}

if( !function_exists('__voucherUsage')){
   function __voucherUsage($data){
      $voucherDetails = null;
      if (!empty($data['voucherDetails'])) {
         $decrypted = decrypt($data['voucherDetails']);
         if ($decrypted) {
            $voucherDetails = json_decode($decrypted, true);
            $data = [
               'voucher_type' => $voucherDetails['type'],
               'voucher' => base64_decode($voucherDetails['v_code']),
               'benefit_message' => $voucherDetails['message'],
               'uhid' => $data['patient_uhid'],
               'patient_id' => $data['patient_id']??0,
               'invoice_id' => $data['invoice_id']??0,
               'order_id' => $data['order_id']??0 ,
               'branch_id' => getBranch(),
               'added_by' => _allSession('id')
            ];
            $CI = &get_instance();
            $CI->db->insert('voucher_service_usage', $data);

            $curl = curl_init(OTC_API_URL.'couponredmeed.php');
            curl_setopt_array($curl, [
               CURLOPT_RETURNTRANSFER => true,
               CURLOPT_POST => true,
               CURLOPT_POSTFIELDS => json_encode(["vouchercode" => base64_decode($voucherDetails['v_code']), 'columnName' => $voucherDetails['type'], 'columnValue' => 'Redeemed']),
               CURLOPT_HTTPHEADER => [
                  'Content-Type: application/json',
                  'Authorization: Bearer ' . OTC_AUTH_TOKEN
               ]
            ]);
            $response = curl_exec($curl);
            curl_close($curl);
            
            $redeemVoucher = $CI->db->where('voucher', $data['voucher'])->get('voucher_service_usage')->result_array();
            $redeemVoucher = array_column($redeemVoucher, 'voucher_type');
            $totalVoucher = total_voucher();
            $isRedeem = array_filter($totalVoucher, function($value) use($redeemVoucher){
                  return !in_array($value, $redeemVoucher)?$value:'';
            });
            if(!$isRedeem){
               $curl = curl_init(OTC_API_URL.'setdeactiveatecoupon.php');
               curl_setopt_array($curl, [
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_POST => true,
                  CURLOPT_POSTFIELDS => json_encode(["vouchercode" => base64_decode($voucherDetails['v_code'])]),
                  CURLOPT_HTTPHEADER => [
                     'Content-Type: application/json',
                     'Authorization: Bearer ' . OTC_AUTH_TOKEN
                  ]
               ]);
               $response = curl_exec($curl);
               curl_close($curl);
            }
            unset($_SESSION['voucherDetails']);
         }
      }
   }
}

if (!function_exists('secure_encode')) {
    function secure_encode($string, $key = 'my-secret-key') {
        $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext = openssl_encrypt($string, $cipher, $key, 0, $iv);
        $output = base64_encode($iv . $ciphertext);
        // Convert to base64url
        $urlSafe = rtrim(strtr($output, '+/', '-_'), '=');
        return $urlSafe;
    }
}

if( !function_exists('sendJson') ){
    function sendJson($data) {
         echo  htmlspecialchars(urlencode(json_encode($data)), ENT_QUOTES, 'UTF-8');
    }
}

if( !function_exists('decodeSendJson') ){
    function decodeSendJson($data) {
      return json_decode(urldecode(htmlspecialchars($data['id'],  ENT_QUOTES, 'UTF-8')));
    }
}

if( !function_exists('doctorNotesByPharma') ){
    function doctorNotesByPharma($data) {
      $CI = &get_instance();
      return $CI->db->select('doctor_medicine_notes.*, registration.patient as patientName')
               ->join('appointment as ap', 'ap.id = doctor_medicine_notes.patient_id')
               ->join('registration', 'registration.uhid = ap.uhid')
               ->where(['doctor_medicine_notes.status' => 0, 'doctor_medicine_notes.doctor_id' => $data['doctor_id'] ])
               ->order_by('id', 'desc')
               ->get('doctor_medicine_notes')->result();
    }
}

if( !function_exists('editDiscountApproveByPharma') ){
    function editDiscountApproveByPharma($data) {
      extract($data);
      if($PatientDiscount['approved_by'] == _allSession('id')){
         $details = htmlspecialchars(json_encode($PatientDiscount));
         $edit = " <i class='customPopup fa fa-pencil-square-o fa-lg cursor-pointer' data-url='admin/Discount_approval/discount_popup' data-id='{$details}'></i>";
		}
      echo "<span class='text-success'>{$discountText} {$edit}</span>";
    }
}

if (!function_exists('homeoPermission')) {
    function homeoPermission() {
         $CI = &get_instance();
         $details = $CI->db->select('homeopathic_status, homeopathic_doctor, homeopathic_license')
										->where(['id' => getBranch(), 'homeopathic_status' => 1 ])->get('branch')->row();        
         return $details;
    }
}

if(!function_exists('selectQuery')){
   function selectQuery($param){
      $ci = &get_instance();
      extract($param);
      if(!isset($select)){
         $select = "*";
      }
      if(!isset($table)){
         return false;
      }
      $result = $ci->db->select($select)->from($table);
      if(isset($where)){
         $result = $result->where($where);   
      }
      if(isset($order_by)){
         $result = $result->order_by(array_key_first($order_by), $order_by[array_key_first($order_by)]);   
      }
      $result = $result->get();
      if(isset($multiRows)){
         $result = $result->result();
      }else{
         $result = $result->row();
      }

      return $result;

   }
}

// if (!function_exists('__checkWalletExist')) {
//    function __checkWalletExist($data){
//       if( isset($data['walletHistory']) && decrypt($data['walletHistory'])){
//          $walletHistroy = json_decode(decrypt($data['walletHistory']), true);
//          $walletIds =   array_column($walletHistroy, 'walletId');
//          $ci = &get_instance();
//          $walletRemaningList = $ci->db->select('id, remaning_amount')
//                                  ->where_in('id', $walletIds)
//                                  ->where('status', 1)
//                                  ->get('patient_wallet')->result_array();
//          $walletRemaningFromServer = array_column($walletRemaningList, 'remaning_amount', 'id');
//          $walletRemaningFromUI = array_column($walletHistroy, null, 'walletId');
//          foreach($walletRemaningFromUI as $key => $value){
              
//             if(!isset($walletRemaningFromServer[$key])){
//                $deductionInWallet = true;
//                break;
//             }
//             if($walletRemaningFromServer[$key] != $walletRemaningFromUI[$key]['actualWalletAmount'] ){
//                $deductionInWallet = true;
//                break;
//             }

//             if(isset($walletRemaningFromServer[$key]) && $walletRemaningFromServer[$key] < $walletRemaningFromUI[$key]['deductionInWallet'] ){
//                $deductionInWallet = true;
//                break;
//             }
//          }

//          if($deductionInWallet){
//             _setAlert('error_flash', 'Patient wallet error. Please contact our support.', 1);
//          }
//       }
//    }
// }

if (!function_exists('__checkWalletExist')) {
   function __checkWalletExist($data){
      if( isset($data['walletHistory']) && decrypt($data['walletHistory'])){
         $walletHistroy = json_decode(decrypt($data['walletHistory']), true);
         $walletIds =   array_column($walletHistroy, 'walletId');

         $ci = &get_instance();

         $walletDetails = $ci->db->select('patient_wallet.id, patient_wallet.patient_id, patient_wallet.remaning_amount, patient_wallet_invoices.walletAmount as totalInvoice, depositAmount, refund_amount, patient_wallet.pending')
                        ->join("
                            (SELECT patient_wallet_id, 
                                COALESCE(
                                    SUM(
                                        CASE WHEN patient_wallet_invoices.transaction = 0 
                                            THEN (after_discount_amount)
                                            WHEN patient_wallet_invoices.transaction = 1
                                            THEN  -(after_discount_amount)
                                            END
                                    )
                                ) as walletAmount
                                FROM patient_wallet_invoices GROUP BY patient_wallet_id) as patient_wallet_invoices",
                                'patient_wallet_invoices.patient_wallet_id = patient_wallet.id','left')
                            ->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = patient_wallet.id', 'left')
                            ->join('(SELECT SUM(refund_amount) as refund_amount, patient_wallet_id FROM patient_wallet_refund   where status != 3 GROUP BY patient_wallet_id) as pwRefund', 'pwRefund.patient_wallet_id = patient_wallet.id', 'left')
                        ->where_in('patient_wallet.id', $walletIds)
                        ->get('patient_wallet')
                        ->result();
                        
         $walletServerDetails = array_column($walletDetails, null, 'id');
         $walletUIDetails = array_column($walletHistroy, null, 'walletId');

         foreach($walletIds as $value){
            $actualWalletAmount = ($walletServerDetails[$value]->depositAmount - $walletServerDetails[$value]->totalInvoice) -  $walletServerDetails[$value]->refund_amount??0;
            
            if($actualWalletAmount < 0 ){
               $deductionInWallet = true;
               break;
            }

            if( (int)$walletUIDetails[$value]['deductionInWallet'] > (int)($actualWalletAmount + 1)  ){
               $deductionInWallet = true;
               break;
            }
         }
         // if(_allSession('id') == 509){
         //    var_dump($deductionInWallet);
         //    die;
         // }
         if($deductionInWallet){
            _setAlert('error_flash', 'This patient wallet is outdated. Please contact our support team for assistance.', 1);
         }

      }
   }
}

if (!function_exists('__checkAndUpdateWallet')) {
   function __checkAndUpdateWallet($data, $updationType = "walletAmountUpdateByOrder"){
      if( isset($data) && $data){
         $walletIds =   array_column($data, 'pwid');
         $implode = implode(',', $walletIds);
         $ci = &get_instance();
         $walletDetails = $ci->db->select('patient_wallet.id, patient_wallet.patient_id, patient_wallet.remaning_amount, patient_wallet_invoices.walletAmount as totalInvoice, depositAmount, refund_amount, patient_wallet.pending, patient_wallet_refund.id as isRefund')
                        ->join("
                            (SELECT patient_wallet_id, 
                                COALESCE(
                                    SUM(
                                        CASE WHEN patient_wallet_invoices.transaction = 0 
                                            THEN (after_discount_amount)
                                            WHEN patient_wallet_invoices.transaction = 1
                                            THEN  -(after_discount_amount)
                                            END
                                    )
                                ) as walletAmount
                                FROM patient_wallet_invoices where patient_wallet_id IN({$implode}) GROUP BY patient_wallet_id) as patient_wallet_invoices",
                                'patient_wallet_invoices.patient_wallet_id = patient_wallet.id','left')
                            ->join("(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  where wallet_id IN({$implode})  GROUP BY wallet_id) as pwInstall", 'pwInstall.wallet_id = patient_wallet.id', 'left')
                            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = patient_wallet.id AND patient_wallet_refund.status != 3', 'left')
                           ->where('patient_wallet.created_at >', '2025-04-01')
                           //->where('patient_wallet.remaning_amount >', 0)
                        ->where_in('patient_wallet.id', $walletIds)
                        ->get('patient_wallet')
                        ->result_array();
         $walletDetails = array_column($walletDetails, null, 'id');
         if($walletDetails){
            $refreshWalletUpdate = 0;
            foreach($walletDetails as $value){
               if(!$value['isRefund']){
                  $remaningAcutal = 
                     ((float)$value['depositAmount'] 
                     - (float)(!empty($value['totalInvoice']) ? $value['totalInvoice'] : 0));
                     if( abs($remaningAcutal - $value['remaning_amount']) > 1 ){
                        customLogFile(['post_id' => $value['id'],'meta_key' => $updationType,
                                          'meta_value' => [
                                             'wallet_id' => $value['id'],
                                             'uhid' => $value['patient_id'],
                                             'preview_amount' => $value['remaning_amount'],
                                             'new_amount'     => $remaningAcutal
                                       ]], 'logs/walletAmountUpdated');
                        $ci->db->where('id', $value['id'])->update('patient_wallet', ['remaning_amount' => $remaningAcutal]);
                        $refreshWalletUpdate = 1;
                     }
                     if($refreshWalletUpdate){
                        echo '<script>
                              window.location.reload();
                           </script>';
                     }
               }
            }   
         }
      }
   }
}

if (!function_exists('__superAdmin')) {
   function __superAdmin(){
      if(_allsession('id') == 509){
         return 1;
      }
      return 0;
   }
}

if (!function_exists('_test')) {
   function _test(){
      if(_allsession('id') == 178){
         return 1;
      }
      return 0;
   }
}

if (!function_exists('__superAdminView')) {
   function __superAdminView(){
      if(_allsession('id') == 509){
         return 1;
      }
      return 0;
   }
}

if( !function_exists('dbError') ){
   function dbError(){
      $CI =& get_instance();
      $db_error = $CI->db->error();
      if (!empty($db_error['code'])){
         die('Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message']);
      }
   }

}

if( !function_exists('addBedExtendService') ){
   function addBedExtendService($patientDetails, $appointment_id){
      $CI =& get_instance();
      $bed_extend = selectQuery([
										'table' => 'bed_extend', 
										'where' => [
												'mobile_number' => $patientDetails['contact_number'],
												'patient_id'    => 0,
												'status'        => 0 
											] 
								]);

      if($bed_extend){
         $CI->db->where(['id' => $bed_extend->id])->update('bed_extend', ['patient_id' => $appointment_id ]);
         
         $serviceDetails = selectQuery([
                     'table' => 'services', 
                     'where' => [ 'id' => $bed_extend->service_id] 
         ]);
         $bedServices = [
            'patient_id'    => $appointment_id,
            'uhid'          => $bed_extend->uhid??$patientDetails['uhid'],
            'branch_id'     => $bed_extend->branch_id,
            'service_id'    => $bed_extend->service_id,
            'product_id'    => $serviceDetails->product_id,
            'service_name'  => $serviceDetails->name,
            'service_price' => $serviceDetails->price,
            'hsn_code'      => $serviceDetails->hsn_code,
            'service_category'    => $serviceDetails->category,
            'service_subcategory' => $serviceDetails->sub_category,
            'patient_type'        => 'opd',
            'room'                => $bed_extend->room_id,
            'status'              => 'completed',
            'added_by'            => _allSession('id'),
            'group_id'            => _allSession('group_id'),
         ];
         for($i=0; $i < $bed_extend->qty; $i++ ){
            $CI->db->insert('patient_services', $bedServices);
         }
      }
   }

}


function maskNumber($number, $digit = 6) {
    $len = strlen($number);
    if ($len <= $digit) {
        return str_repeat('*', $len);
    }
    return str_repeat('*', 6) . substr($number, 6);
}

function generateHealthCardNumber() {
    static $last = 0;
    $time = microtime(true);
    $now = (int)($time * 1000000);
    if ($now <= $last) {
        $now = $last + 1;
    }
    $last = $now;
    return substr($now, -12);
}

if(!function_exists('onOffSwitch')){
   function onOffSwitch($status = false){
      $checked = ($status)?'checked': '';
      echo "<div class='form-group'>
         <label>Status</label>
         <div class='onoffswitch'>
            <input type='checkbox' name='status' class='onoffswitch-checkbox' id='myonoffswitch' tabindex='0' {$checked} >
            <label class='onoffswitch-label' for='myonoffswitch'>
                  <span class='onoffswitch-inner'></span>
                  <span class='onoffswitch-switch'></span>
            </label>
         </div>
      </div>";
   }
}

if (!function_exists('removeTitles')) {
   function removeTitles($name) {
      $titles = ['Mr', 'Mrs', 'Ms', 'Master', 'Baby'];
      $pattern = '/\b(' . implode('|', $titles) . ')\b/i';
      return trim(preg_replace($pattern, '', $name));
   }
}


if (!function_exists('callModel')) {
    function callModel($modelName, $methodName, $params = []){
        $CI =& get_instance();
        if (!isset($CI->$modelName)) {
            $CI->load->model($modelName);
        }
        if (!method_exists($CI->$modelName, $methodName)) {
            return false;
        }
        return call_user_func_array(
            [$CI->$modelName, $methodName],
            (array) [$params]
        );
    }
}

if (!function_exists('returnObjError')) {
   function returnObjError($error){
      extract($error);
      customLogFile($return, $filePath);
      echo json_encode($return);
      exit;
   }
}

if(!function_exists('makePostmanCurl')){
   function makePostmanCurl($url, $postData, $response){
      $CI = &get_instance();
      $json = json_encode($postData, JSON_UNESCAPED_SLASHES);
      $curl  = "curl --location '{$url}' \\\n";
      $curl .= "--header 'Content-Type: application/json' \\\n";
      $curl .= "--data '" . $json . "'";
      customLogFile(['postmanCurl' => $curl, 'response' => $response ]);
   }
}

if(!function_exists('sendMail')){
    function sendMail($details){
      $CI = &get_instance();
      $CI->load->library('PHPMailerLoad');
      extract($details);

      if(defined('DEV')) {
         // testing
         $toMail = 'discount@mailinator.com';
      }

      $mail = $CI->phpmailerload->load();
      try {
         $body = $CI->load->view($body, $data, TRUE);
         $mail->isSMTP();     
         $mail->Host       = 'mail.jeenasikho.co.in';
         $mail->SMTPAuth   = true;
         $mail->AuthType = 'LOGIN'; 
         // $mail->Username   = 'hiims.reporting@jeenasikho.com';
         // $mail->Password   = 'Hiims@8888';          
         $mail->Username   = 'no-reply@shuddhi.com';
         $mail->Password   = 'India#6789';          
         $mail->SMTPSecure = 'tls';
         $mail->Port       = 587;   
         // $mail->SMTPDebug        = true;   
         $mail->SMTPOptions = array(
                  'ssl' => array(
                     'verify_peer' => false,
                     'verify_peer_name' => false,
                     'allow_self_signed' => true
                  )
            );
         $mail->setFrom($fromMail, $fromName);
         $mail->addAddress($toMail, $toName);
         if (!empty($details['ccMail'])) {
            $mail->addCC(
               $details['ccMail'],
               $details['ccName'] ?? ''
            );
         }
         $mail->isHTML(true);
         $mail->Subject = $subject;
         $mail->Body    = $body;
         $send = $mail->send();
         return $send;
      }catch (Exception $e) {
         customLogFile("{$toMail} {$mail->ErrorInfo}");
         echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
         //die;
      }
    }
}

if (!function_exists('strContains')) {
    function strContains($haystack, $needle){
        return $needle !== '' && strpos($haystack, $needle) !== false;
    }
}


if (!function_exists('jsonCache')) {
   function jsonCache($file, $callback, $isObject = false, $isUpdate = false, $expiry = 2592000){
      if ($isUpdate && file_exists($file)) {
         unlink($file);
      }
      if (is_file($file) && (time() - filemtime($file) < $expiry)) {
            $json = file_get_contents($file);
            if ($json !== false) {
               $data = json_decode($json, $isObject);
               if (json_last_error() === JSON_ERROR_NONE) {
                  return $data;
               }
            }
      }
      $data = $callback();
      $dir = dirname($file);
      if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
               throw new RuntimeException(
                  'Unable to create cache directory: ' . $dir
               );
            }
      }
      $json = json_encode($data);
      if ($json === false) {
            throw new RuntimeException(
               'JSON encode failed: ' . json_last_error_msg()
            );
      }
      $tmpFile = $file . '.tmp';
      if (file_put_contents($tmpFile, $json, LOCK_EX) === false) {
            throw new RuntimeException(
               'Unable to write cache file: ' . $tmpFile
            );
      }
      rename($tmpFile, $file);
      return $data;
   }
}

if(!function_exists('payment_details_html')){

   function payment_details_html(
      $payment_json = '',
      $method = '',
      $transaction = '',
      $amount = 0
   ){

      $paymentHtml = '';

      if(!empty($payment_json)){

         $payment = is_array($payment_json)
            ? $payment_json
            : json_decode($payment_json, true);

         if(!empty($payment)){

            $methods        = $payment['payment_method'] ?? [];
            $transactions   = $payment['transaction_id'] ?? [];
            $rrNumbers      = $payment['rrNumber'] ?? [];
            $otherMethods   = $payment['other_method'] ?? [];
            $amounts        = $payment['amount'] ?? [];

            $details = [];

            /*
               merge cash total
            */
            $cashTotal = 0;

            foreach($methods as $i => $m){

               if(empty($m)){
                  continue;
               }

               $txn        = trim($transactions[$i] ?? '');
               $rrn        = trim($rrNumbers[$i] ?? '');
               $other      = trim($otherMethods[$i] ?? '');
               $lineAmount = (float)($amounts[$i] ?? 0);

               /*
                  Merge Cash entries
               */
               if(
                  strtolower($m) == 'cash'
                  ||
                  strtolower($m) == 'offline'
               ){

                  $cashTotal += $lineAmount;
                  continue;
               }

               $line = '';

               /*
                  Other
               */
               if($m == 'Other'){

                  $line = '<strong>'.$m.'</strong>';

                  if($other){
                     $line .= ' - '.$other;
                  }

                  if($txn){
                     $line .= ' - '.$txn;
                  }
               }

               /*
                  Razorpay POS
               */
               elseif($m == 'razarpay_pos_mancine'){

                  $line = '<strong>Razorpay POS</strong>';

                  if($txn){
                     $line .= ' - '.$txn;
                  }

                  if($rrn){
                     $line .= ' - <strong>RRN:</strong> '.$rrn;
                  }
               }

               /*
                  ICICI POS
               */
               elseif($m == 'icici_pos_machine'){

                  $line = '<strong>ICICI POS</strong>';

                  if($txn){
                     $line .= ' - '.$txn;
                  }

                  if($rrn){
                     $line .= ' - <strong>RRN:</strong> '.$rrn;
                  }
               }

               /*
                  PayU
               */
               elseif($m == 'PayU'){

                  $line = '<strong>PayU</strong>';

                  if($txn){
                     $line .= ' - '.$txn;
                  }
               }

               /*
                  Others
               */
               else{

                  $line = '<strong>'.$m.'</strong>';

                  if($txn){
                     $line .= ' - '.$txn;
                  }
               }

               if($lineAmount > 0){
                  $line .= ' - <strong>₹'.$lineAmount.'</strong>';
               }

               $details[] = $line;
            }

            /*
               Add merged Cash once
            */
            if($cashTotal > 0){

               $details[] =
                  '<strong>Cash</strong> - <strong>₹'.$cashTotal.'</strong>';
            }

            if(!empty($details)){
               $paymentHtml = implode('<br>', $details);
            }
         }
      }

      /*
         fallback
      */
      if(empty($paymentHtml)){

         $fallback = [];

         if(!empty($method)){
            $fallback[] = '<strong>'.$method.'</strong>';
         }

         if(!empty($transaction)){
            $fallback[] = $transaction;
         }

         if(!empty($amount)){
            $fallback[] = '₹'.$amount;
         }

         $paymentHtml = !empty($fallback)
            ? implode(' - ', $fallback)
            : 'N/A';
      }

      return '
         <div class="payment-listing">
            '.$paymentHtml.'
         </div>
      ';
   }
}

if (!function_exists('is_franchise')) {
    function is_franchise($branch_id)
    {
        $CI = &get_instance();

        $get = $CI->db
            ->select('id')
            ->where('is_franchise', 'yes')
            ->where('id', $branch_id)
            ->get('branch')
            ->row_array();

        if (!empty($get)) {
            return false; // franchise
        }

        return true; // non-franchise
    }
}

if (!function_exists('is_clinic')) {
    function is_clinic($branch_id)
    {
        $CI = &get_instance();

        $get = $CI->db
            ->select('id')
            ->where('type', 'clinic')
            ->where('id', $branch_id)
            ->get('branch')
            ->row_array();

        if (empty($get)) {
            return false; // non-clinic
        }

        return true; // clinic
    }
}

if (!function_exists('is_franchise_or_clinic')) {
    function is_franchise_or_clinic($branch_id)
    {
        $branch_id = (int) $branch_id;

        if ($branch_id <= 0) {
            return false;
        }

        return !is_franchise($branch_id) || is_clinic($branch_id);
    }
}

if(!function_exists('parsePayment')) {
   function parsePayment($json, $def_mode = '', $def_method = '', $def_txn = '', $def_amount = '') {

      if(empty($json)) {
         // fallback old data
         return [
            'mode'            => $def_mode,
            'method'          => $def_method,
            'txn'             => $def_txn,
            'amount'          => $def_amount,
            'rrn'             => '',
            'rzp_mode'        => '',

            'rzp_amount'      => 0,
            'payu_amount'     => 0,
            'offline_cash'    => 0,
            'other_cash'    => 0,
         ];
      }

      $payment = json_decode($json, true);

      if (empty($payment)) {
         // fallback old data
         return [
            'mode'            => $def_mode,
            'method'          => $def_method,
            'txn'             => $def_txn,
            'amount'          => $def_amount,
            'rrn'             => '',
            'rzp_mode'        => '',

            'rzp_amount'      => 0,
            'payu_amount'     => 0,
            'offline_cash'    => 0,
            'other_cash'      => 0,
         ];
      }

      $head_keys = [
         'payment_method',
         'payment_mode',
         'transaction_id',
         'rrNumber',
         'other_method',
         'amount',
         'paymentCardBrand',
         'paymentCardType',
         'paymentMode'
      ];

      foreach($head_keys as $key){
         if(isset($payment[$key]) && is_string($payment[$key])) {
            $payment[$key] = [$payment[$key]];
         }
      }

      $modes        = [];
      $methods      = [];
      $transactions = [];
      $amounts      = [];
      $rrns         = [];
      $paymentModes = [];

      $rzp_amount = 0;
      $payuAmount = 0;
      $offlineAmount = 0;
      $other_amount = 0;
      $offlineFound  = false;

      foreach (($payment['payment_method'] ?? []) as $i => $method) {

         $method = trim($method);

         if ($method == '') {
            continue;
         }

         $mode   = trim($payment['payment_mode'][$i] ?? '');
         $txn    = trim($payment['transaction_id'][$i] ?? '');
         $rrn    = trim($payment['rrNumber'][$i] ?? '');
         $other  = trim($payment['other_method'][$i] ?? '');
         $amount = (float) ($payment['amount'][$i] ?? '');

         // rzp_modes
         $cardBrand = trim($payment['paymentCardBrand'][$i] ?? '');
         $cardType = trim($payment['paymentCardType'][$i] ?? '');
         $paymentModeRaw = strtoupper(trim($payment['paymentMode'][$i] ?? ''));

         /*
            MERGE OFFLINE
         */
         if ($mode == 'offline') {
            $offlineFound = true;
            $offlineAmount += (float)$amount;

            continue;
         }

         /*
            Method formatting + Amount Calculation
         */
         if ($method == 'razarpay_pos_mancine') {

            $rzp_amount += $amount;
            
            $method = 'Razorpay POS';
         } elseif ($method == 'Other' && $other) {

            $other_amount += $amount;

            $method .= ' - ' . $other;
         } elseif (strtolower($method) == 'payu') {
            $payuAmount += $amount;
         } elseif ($method == 'icici_pos_machine') {
            
            $method = 'ICICI POS';
         }

         /*
            Payment Mode formatting
         */
         if($paymentModeRaw != ''){
            if(strtoupper($paymentModeRaw) == 'CARD'){

               $cardParts = [];

               if($cardBrand != '' && strtoupper($cardBrand) != 'UNKNOWN') {
                  $cardParts[] = strtoupper($cardBrand);
               }

               if($cardType != '' && strtoupper($cardType) != 'UNKNOWN') {
                  $cardParts[] = strtoupper($cardType);
               }

               if(!empty($cardParts)){
                  $paymentModes[] = 'CARD (' . implode(' ', $cardParts) . ')';
               }else{
                  $paymentModes[] = 'CARD';
               }

            }else{
               $paymentModes[] = strtoupper($paymentModeRaw);
            }
         }

         if($mode != ''){
            $modes[] = $mode;
         }

         $methods[] = $method;

         if ($txn != '') {
            $transactions[] = $txn;
         }

         if ($rrn != '') {
            $rrns[] = $rrn;
         }

         if ($amount != '') {
            $amounts[] = $amount;
         }
      }

      /*
         ADD SINGLE OFFLINE ENTRY
      */
      if ($offlineFound) {

         $modes[]   = 'offline';
         $methods[] = 'Cash';
         $amounts[] = $offlineAmount;
      }

      if (!empty($modes)) {
         $paymentMode = implode(', ', $modes);
      }

      if (!empty($methods)) {
         $paymentMethod = implode(', ', $methods);
      }

      if (!empty($transactions)) {
         $transactionId = implode(', ', $transactions);
      }

      if (!empty($rrns)) {
         $rrNumber = implode(', ', $rrns);
      }

      if (!empty($amounts)) {
         $paymentAmount = implode(', ', $amounts);
      }

      // NEW FINAL OUTPUT
      if(!empty($paymentModes)){
         $paymentModeDisplay = implode(', ', $paymentModes);
      }
   
      return [
         'mode'         => $paymentMode ?? $def_mode,
         'method'       => $paymentMethod ?? $def_method,
         'txn'          => $transactionId ?? $def_txn,
         'amount'       => $paymentAmount ?? $def_amount,
         'rrn'          => $rrNumber ?? '',
         'rzp_mode'     => $paymentModeDisplay ?? '',
         'rzp_amount'   => $rzp_amount,
         'payu_amount'  => $payuAmount,
         'offline_cash' => $offlineAmount,
         'other_cash'   => $other_amount,
      ];

   }
}

if (!function_exists('get_payment_method')) {
   function get_payment_method($payment)
   {
      $method = $payment['payment_method'][0] ?? '';
      if(!empty($method) && (strtolower($method) == 'other')) {
         $method = $payment['other_method'][0] ?? 'UNKNOWN';
      }

      return $method;
   }
}

if (!function_exists('explain_query')) {
    function explain_query($db, $sql, $force = false, $analyze = false)
    { 
         if(__superAdmin() || $force ){
            echo "<div style='width:100%;'>
                     <pre style='width:100%; white-space:pre-wrap; word-break:break-word; overflow-wrap:break-word; background:#f8f9fa; border:1px solid #ddd; border-radius:5px;'>
                        {$sql}
                     </pre>
                  </div>";
            echo '<br />';
            if ($analyze) {
                  $query = "EXPLAIN ANALYZE " . $sql;
            } else {
                  $query = "EXPLAIN " . $sql;
            }
            
            $result = $db->query($query)->result_array();

            $start = microtime(true);

            $db->query($sql)->result_array();

            $end = microtime(true);

            if($result){
                  echo "<h5>Execution Query Time : " . round($end - $start, 2) . "</h5>";
                  echo "<table style='width:100%; border-collapse:collapse; font-family:Arial, sans-serif; font-size:11px; margin-bottom: 50px;'>";
                  echo "<thead><tr style='background:#0b6c4b; color:#ffffff;'>";
                  $head = array_keys($result[0]);
                  foreach($head as $value){
                     echo "<th style='padding:5px; text-align:left; border:1px solid #ddd;'>{$value}</th>";
                  }
                  echo "</tr></thead>";
                  echo "<tbody>";
                     foreach($result as $value){
                        $style = "style='padding:5px; border:1px solid #ddd; font-size: 11px;' ";
                        echo "<tr style='background:#ffffff;'>";
                        echo "<td {$style} >{$value['id']}</td>";
                        echo "<td {$style} >{$value['select_type']}</td>";
                        echo "<td {$style} >{$value['table']}</td>";
                        echo "<td {$style} >{$value['partitions']}</td>";
                        echo "<td {$style} >{$value['type']}</td>";
                        echo "<td {$style} >{$value['possible_keys']}</td>";
                        echo "<td {$style} >{$value['key']}</td>";
                        echo "<td {$style} >{$value['key_len']}</td>";
                        echo "<td {$style} >{$value['ref']}</td>";
                        echo "<td {$style} >{$value['rows']}</td>";
                        echo "<td {$style} >{$value['filtered']}</td>";
                        echo "<td {$style} >{$value['Extra']}</td>";
                        echo "</tr>";
                     }
                  echo "</tbody>";
                  echo "</table>";
            }
         }

         

    }
}

if (!function_exists('releaseAmountForTPA')) {
   function releaseAmountForTPA($uhid, $walletPackage){
      if($walletPackage){
         $patientType = end($walletPackage);
         if(!in_array($patientType->patient_type, ['NORMAL'])){
            $CI = &get_instance();
            $SQL = "
               SELECT pw.id, totalDeposit,  invoiceAmount, refund_amount,  release_amount FROM patient_wallet as pw 
               INNER JOIN (SELECT SUM(deposit) as totalDeposit, wallet_id FROM patient_wallet_installment 
                              where wallet_id IN(SELECT id FROM patient_wallet where patient_id = '{$uhid}') GROUP BY wallet_id ) as pwInstall
                           ON pwInstall.wallet_id = pw.id
      
               LEFT JOIN (SELECT COALESCE(
                              SUM(
                                  CASE 
                                      WHEN patient_wallet_invoices.transaction = 0 THEN (after_discount_amount) 
                                      WHEN patient_wallet_invoices.transaction = 1 THEN -(after_discount_amount) ELSE 0 END), 0) as invoiceAmount, patient_wallet_id FROM patient_wallet_invoices 
                              where patient_wallet_id IN(SELECT id FROM patient_wallet where patient_id = '{$uhid}') AND created_at > '2026-11-01' GROUP BY patient_wallet_id ) as pwi
                           ON pwi.patient_wallet_id = pw.id
      
               LEFT JOIN (SELECT SUM(refund_amount) as refund_amount, patient_wallet_id FROM patient_wallet_refund 
                              where patient_wallet_id IN(SELECT id FROM patient_wallet where patient_id = '{$uhid}') GROUP BY patient_wallet_id ) as pwr
                           ON pwr.patient_wallet_id = pw.id
      
               LEFT JOIN (SELECT SUM(release_amount) as release_amount, wallet_id FROM patient_wallet_panel 
                              where wallet_id IN(SELECT id FROM patient_wallet where patient_id = '{$uhid}') GROUP BY wallet_id ) as pwpanal
                           ON pwpanal.wallet_id = pw.id
               WHERE pw.patient_id = '{$uhid}';
            ";
      
            $return = $CI->db->query($SQL)->result();

            $remainingAmount = [];
            if($return){
               
               foreach($return as $key => $value){
                  $remaningAmount = $value->totalDeposit - $value->invoiceAmount - $value->refund_amount;
                  $releaseAmount  = $value->release_amount - ($value->invoiceAmount + $value->refund_amount );
                  if($remaningAmount >= $releaseAmount && $releaseAmount > 0){
                     $remainingAmount[$value->id] = $releaseAmount;
                  }
               }
            }

            $jeenasikho = [];
            if ($remainingAmount && $walletPackage) {
               foreach ($walletPackage as $value) {
                     if (isset($remainingAmount[$value->pwid])) {
                        $value->pwrm = $remainingAmount[$value->pwid];
                        $jeenasikho[] = $value;
                     }
               }
            }
            return $jeenasikho;
         }

      }
      return $walletPackage;
   }
}
if (!function_exists('createNotification')) {
   function createNotification($userId, $type, $title, $message, $referenceId = null, $referenceType = null){
        $CI =& get_instance();
        $notification = [
            'user_id'        => (int) $userId,
            'type'           => $type,
            'title'          => $title,
            'message'        => $message,
            'reference_id'   => $referenceId,
            'reference_type' => $referenceType,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        $CI->db->insert('discount_notifications', $notification);
        $notificationId = $CI->db->insert_id();
        if ($notificationId > 0) {
            $socketData = [
                'user_id'        => (int) $userId,
                'type'           => $type,
                'title'          => $title,
                'message'        => $message,
                'reference_id'   => $referenceId,
                'reference_type' => $referenceType,
            ];
            $ch = curl_init('http://127.0.0.1:3000/notification');
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($socketData),
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen(json_encode($socketData)),
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT        => 3,
            ]);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                log_message( 'error', 'Notification socket error: ' . curl_error($ch));
            } else {
                log_message('debug', 'Notification socket response: ' . $response);
            }
            curl_close($ch);
        }
        return $notificationId;
    }
}

if (!function_exists('jatayudoctors')) {

    function jatayudoctors()
    {
        static $doctorIds = NULL;

        if ($doctorIds !== NULL) {
            return $doctorIds;
        }

        $CI = &get_instance();

        $rows = $CI->db
            ->select('doctor_id')
            ->where('is_active', 1)
            ->get('doctor_jatayu_config')
            ->result_array();

        $doctorIds = array_map(
            'intval',
            array_column($rows, 'doctor_id')
        );

        return $doctorIds;
    }
}