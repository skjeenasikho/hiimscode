<?php 

function allCardType(){
   $card = callModel('Arogya_model', 'allCardType', false );
}

if(!function_exists('arogyaEarnSource')){
   function arogyaEarnSource($param){
      $CI =& get_instance();
      $branchRule = false;
      if(isset($param['source']) && in_array($param['source'], ['chandanLab']) ){
         $branchRule = true;
      }else{
         $branchList = jsonCache($file = APPPATH . 'logs/arogya_branch_rule.json' , function() use($CI){
            return $CI->db->get('arogya_branch_rule')->result();
         }, true);
         $branchFiltered = array_column($branchList, 'status', 'branch_id');
         $branchId = getBranch();
         if( isset($branchFiltered[$branchId]) ){
            return ($branchFiltered[$branchId] == '1' )?true: false;
         }
         if(_allSession('id') == 509 ){
            return true;
         }
      }
      return $branchRule;
   }
}

if(!function_exists('arogyaPointsRules')){
   function arogyaPointsRules($CI){
      $branchRule = jsonCache($file = APPPATH . 'logs/arogya_points_categories.json' , function() use($CI){
         return $CI->db->get('arogya_points_categories')->result_array();
      }, true);
      return array_column($branchRule, null, 'categories');
   }
}

if(!function_exists('arogyaPatientExist')){
   function arogyaPatientExist($CI, $param){
      $arogyaExist = $CI->db->select('registration.patient')
                        ->join('registration',  'arogya_card_assign.uhid = registration.uhid', 'inner')
                        ->join('arogya_health_card_number as ahcn', 'ahcn.card_number = arogya_card_assign.card', 'inner')
                        ->where(['arogya_card_assign.uhid' => $param['patient']['uhid'], 'arogya_card_assign.phone' => $param['patient']['contact_number'], 'arogya_card_assign.phone >' => 0 ])
                        ->where(['ahcn.type' => 'JS_Health_Card'])
                        ->where(['arogya_card_assign.status' => 1])
                        ->get('arogya_card_assign')->row();
      return $arogyaExist;
   }
}

if(!function_exists('arogyaReferrelExist')){
   function arogyaReferrelExist($CI, $param){
      $referral = $CI->db->select('patient_referral.*, patient_referral.referral_uhid as referral_uhid, registration.patient as patientName, 
                                       arogya_health_card_number.type as cardType, arogya_patient_points.coins, arogya_card_assign.card, ref_arogya_card_assign.card as refCard')
                           ->join('registration',  'registration.id = patient_referral.registration_id', 'inner')
                           ->join('arogya_card_assign',  'arogya_card_assign.uhid = registration.uhid', 'inner')
                           ->join('arogya_health_card_number',  'arogya_health_card_number.card_number = arogya_card_assign.card', 'inner')
                           ->join('arogya_patient_points',  'arogya_patient_points.uhid = registration.uhid AND 
                                                                  arogya_patient_points.contact_number = registration.contact_number', 'left')
                           ->join('arogya_card_assign as ref_arogya_card_assign',  'ref_arogya_card_assign.uhid = patient_referral.referral_uhid', 'left')
                           ->where(['registration_id' => $param['registration_id']])
                           ->where(['arogya_card_assign.phone >' => 0])
                           ->where_in('patient_referral.source', ['patient_referral', 'other'])
                           ->get('patient_referral')->row_array();
      return $referral;
   }
}

if(!function_exists('sendTextSms')){
   function sendTextSms($data){
      $CI =& get_instance();
      $CI->load->library('sendsmslib');
      // $datas = ["to" => 9888766819, "templateID" => 1707177942591726095, "message" => "नमस्कार, आपका Swadeshi Health Card सफलतापूर्वक बन गया है। Card नंबर: 548548548545 अपना Swadeshi HC अकाउंट देखें: https://jsl1.in/16/iMAlE फायदे और इस्तेमाल जानने के लिए Click करें: https://jsl1.in/16/iMAlE सहायता के लिए संपर्क करें: 9854587458 Jeena Sikho HiiMS"];
      $CI->sendsmslib->sendTextSms($data);
   }
}

if(!function_exists('sendWpSms')){
   function sendWpSms($data){
         extract($data);
         $CI =& get_instance();
         $CI->load->library('Wp_CampaginMessage');
         //$mobile = '7717375594';
         $param = ['campaignName' => $campaignName, 'destination' => trim($mobile), 'templateParams' =>  $wpParams];
         if(isset($media)){
            $param = $param + ["media" => $media ];
         }
         if(isset($buttons)){
            $param = $param + ["buttons" => $buttons ];
         }
         return Wp_CampaginMessage::sendMessage($param);
   }
}

if(!function_exists('contactUs')){
   function contactUs(){
         return 8019180791;
   }
}


if(!function_exists('arogyaPointTransaction')){
   function arogyaPointTransaction($param){
      
      $contactUs = contactUs();

      $CI =& get_instance();
      $CI->load->library('Wp_CampaginMessage');
      $branchRule = arogyaEarnSource($param);
      if($branchRule){

         $pointRules = arogyaPointsRules($CI);
         $patientCoins = (int)$param['order_price'];
         $refferBy = $param['slug_type']."_by";
         $refferTo = $param['slug_type']."_to";
         $reffer = arogyaReferrelExist($CI, $param);

         if($reffer && $reffer['registration_id'] ){
            $arogyaExist = arogyaPatientExist($CI, $param);
            
            $isReferralNHP = isset($reffer['refCard']) && $reffer['refCard'] && substr((string)$reffer['refCard'], 0, 4) == '2000';
            $isNHP = $refferByCoins = 0;
            if($isReferralNHP){
               $isNHP = 1;
            }
            if($pointRules[$refferBy]['referral_points_type'] == '%' ){
               if($isNHP){
                  $pointRules[$refferBy]['referral_points'] = ($pointRules[$refferBy]['referral_points'] + 5);
               }
               
               $refferByCoins = (int)($param['order_price'] * $pointRules[$refferBy]['referral_points']/100);
            }elseif($pointRules[$refferBy]['referral_points_type'] == 'init'){
               $refferByCoins = (int)$pointRules[$refferBy]['referral_points_type'];
            }

            // if(__superAdmin()){
            //    var_dump($isNHP);
            //    var_dump($refferByCoins);
            //    pre($pointRules[$refferBy]['referral_points']);
            //    die;
            // }

            if($refferByCoins > 0){

               $sqlResult = addOrUpdate($CI, ['coins' => $refferByCoins, 'patient' => ['uhid' => $reffer['referral_uhid'], 'contact_number' => $reffer['referral_mobile'] ] ]);
               $refferInsertId = $sqlResult['insert'];
               if($refferInsertId){
                  arogyaTransaction($CI, ['arogya_id' => $refferInsertId, 'branch_id' => getBranch(), 
                                       'uhid' => $reffer['referral_uhid'],
                                          'coins'    =>  $refferByCoins, 'slug_type' => $refferBy, 
                                          'entry' => 'credit', 'order_id' => $param['order_id'], 'created_at' => $param['created_at']??date('Y-m-d H:i:s') ]);
               }
   
               if( in_array($refferBy, ['product_by', 'service_by']) && $refferByCoins > 0 ){
                  $typePurchaceBy = ($refferBy == 'product_by' )?'Products': 'Services';
                  // $sendWpSms('refereepurchase', $reffer['referral_mobile'], [ $reffer['patientName']??"Sir/Ma'am", $typePurchaceBy, $refferByCoins, ($reffer['coins']??0 + $refferByCoins) ] );
                  // $sendWpSms('refereepurchasehindi', $reffer['referral_mobile'], [ $reffer['patientName']??"Sir/Ma'am", $typePurchaceBy, $refferByCoins, ($reffer['coins']??0 + $refferByCoins) ] );
               }

            }
            
            if($arogyaExist && $pointRules[$refferTo]['referre_points'] > 0 ){
               
               if($pointRules[$refferTo]['referre_points_type'] == '%' ){
                  $refferToCoins = (int)($param['order_price'] * $pointRules[$refferTo]['referre_points']/100);
               }elseif($pointRules[$refferTo]['referre_points_type'] == 'init'){
                  $refferToCoins = (int)$pointRules[$refferTo]['referre_points'];
               }
               
               if($refferToCoins > 0){
                  $sqlResult = addOrUpdate($CI, ['coins' => $refferToCoins, 'patient' => $param['patient'] ]);
                  if($sqlResult['insert'] && $refferToCoins > 0 ){
                     arogyaTransaction($CI, ['arogya_id' => $sqlResult['insert'], 'branch_id' => getBranch(), 
                                             'uhid' => $param['patient']['uhid'],
                                                'coins'    =>  $refferToCoins, 'slug_type' => $refferTo, 
                                                'entry' => 'credit', 'order_id' => $param['order_id'], 'created_at' => $param['created_at']??date('Y-m-d H:i:s') ]);
                  }
                  
                  if($refferTo == 'consultant_to' && $refferToCoins > 0 ){
                     // $response = $sendWpSms('registrationwelcomemessage', $param['patient']['contact_number'], [$refferToCoins??"0"]);
                     // $sendWpSms('registrationwelcomemessagehindi', $param['patient']['contact_number'], [$refferToCoins??"0"]);
                  }
               }

            }
         }else{

            if($pointRules[$refferTo]['loyalty_points'] > 0){
               
               $arogyaExist = arogyaPatientExist($CI, $param);

               if($arogyaExist){
                  if($pointRules[$refferTo]['loyalty_point_type'] == '%' ){
                     $refferToCoins = (int)($param['order_price'] * $pointRules[$refferTo]['loyalty_points']/100);
                  }elseif($pointRules[$refferTo]['loyalty_point_type'] == 'init'){
                     $refferToCoins = (int)$pointRules[$refferTo]['loyalty_points'];
                  }

                  if($refferToCoins){
                     $sqlResult = addOrUpdate($CI, ['coins' => $refferToCoins, 'patient' => $param['patient'] ]);
                     if($sqlResult['insert'] && $refferToCoins > 0 ){
                        arogyaTransaction($CI, ['arogya_id' => $sqlResult['insert'], 'branch_id' => getBranch(), 
                                                'uhid' => $param['patient']['uhid'],
                                                   'coins'    =>  $refferToCoins, 'slug_type' => $refferTo, 
                                                   'entry' => 'credit', 'order_id' => $param['order_id'], 'created_at' => $param['created_at']??date('Y-m-d H:i:s') ]);
                     }
      
                     if($refferTo == 'consultant_to' && $refferToCoins > 0 ){
                        // $response = $sendWpSms('registrationwelcomemessage', $param['patient']['contact_number'], [$refferToCoins??"0"]);
                        // $sendWpSms('registrationwelcomemessagehindi', $param['patient']['contact_number'], [$refferToCoins??"0"]);
                     }elseif( in_array($refferTo, ['product_to', 'service_to'] ) && $refferToCoins > 0 ){
                        $typePurchace = ($refferTo == 'product_to' )?'Product': 'Service';
                        if($refferTo == 'product_to'){
                           // $response = $sendWpSms('patientownpurchase', $param['patient']['contact_number'], [$param['order_price'], $refferToCoins, $sqlResult['coins'] ] );
                           // $sendWpSms('patientownpurchasehindi', $param['patient']['contact_number'], [$param['order_price'], $refferToCoins, $sqlResult['coins'] ] );
                        }
                     }
                  }
               }
            }
         }
      }
   }
}

if(!function_exists('addOrUpdate')){
   function addOrUpdate($CI, $param){
      $coins = (int)($param['coins']);
      $sql = "INSERT INTO arogya_patient_points (uhid, contact_number, coins) VALUES (?, ?, ?) 
               ON DUPLICATE KEY UPDATE coins = coins + VALUES(coins)";
      $CI->db->query($sql, [$param['patient']['uhid'], $param['patient']['contact_number'], $coins]);
      $row = $CI->db->select('coins, id')->from('arogya_patient_points')
               ->where(['uhid' => $param['patient']['uhid'], 'contact_number' => $param['patient']['contact_number'] ])
               ->get()
               ->row();
      return ['insert' => $row->id , 'coins' => $row->coins??0 ];
   }
}

if(!function_exists('arogyaTransaction')){
   function arogyaTransaction($CI, $param){
      $param['refference_table'] = 'orders';
      if( in_array($param['slug_type'], ['radiology_to'] ) ){
         $param['refference_table'] = 'diagnostic_service_orders';
      }

      $CI->db->insert('arogya_point_transaction', $param);
      return $CI->db->insert_id();
   }
}

function coins($param, $access = ""){
      $param = (array)$param;
      extract($param);
      $CI =& get_instance();
      $coins = $CI->db
               ->select('IFNULL(coins, 0) AS coins, arogya_card_assign.card')
               ->where(['arogya_card_assign.uhid' => $uhid, 'arogya_card_assign.phone' => $contact_number])
               ->join('arogya_patient_points', 'arogya_patient_points.uhid = arogya_card_assign.uhid AND arogya_patient_points.contact_number = arogya_card_assign.phone', 'left')
               ->get('arogya_card_assign')->row();
      $image = base_url('public/uploads/coin.png');
      $html = "<span style='float: right; display: flex; margin-right: 30px;'><img style='width: 25px' src='{$image}' /><div style='line-height: 25px; font-weight: bold;'>{$coins->coins}</div></span>";

      $array = ['html' => '', 'coins' => '', 'isArogyaActive' => false, 'card' => $coins->card ??'' ];
      if($coins){
         $array = ['html' => $html, 'coins' => $coins->coins, 'isArogyaActive' => true, 'card' => $coins->card ??'' ];
      }
      if($access && $coins ){
         return $array[$access];
      }
      return $array;
}

if(!function_exists('deductionArogyaPoint')){
   function deductionArogyaPoint($params){
      $CI = &get_instance();
      $params = decrypt($params);
      $params = explode('_', $params);
      $points = $CI->db->select('app.uhid, app.contact_number, apt.*')
                  ->join('arogya_point_transaction as apt', 'apt.arogya_id = app.id')
                  ->join('arogya_card_assign as aca', 'aca.uhid = app.uhid AND aca.phone = app.contact_number', 'inner')
                  ->where(['apt.uhid' => $params[1], 'app.contact_number' => trim($params[0]) ])
                  ->where(['is_expired !=' => 1])
                  ->where(['aca.status' => 1])
                  ->get('arogya_patient_points as app')->result_array();
      $deductionPoints = 0;
      $txnArray = ['credit' => 0, 'debit' => 0];
      if($points){
         foreach($points as $value){
            if($value['entry'] == 'credit'  ){
               if( !in_array($value['slug_type'], ['consultant_to', 'consultant_by', 'radiology_to', 'fibro_to']) && 
                  ( date('Y-m-d H:i:s', strtotime($value['created_at'])) >= date('Y-m-d H:i:s', strtotime('-2 days')) ) ){
                  $txnArray['credit'] += 0;
               }else{
                  $txnArray['credit'] += ($value['coins']);
               }
            }else{
               $txnArray['debit'] += $value['coins'];
            } 
         }
      }

      if($txnArray['credit'] > $txnArray['debit'] ){
         return (int)($txnArray['credit'] - $txnArray['debit']);
      }
      return 0;
   }
}

if(!function_exists('__checkArogyaExist')){
   function __checkArogyaExist($POST){
      if(isset($POST['arogyaToken']) && $POST['arogyaToken'] ){
         $deductionPoints = deductionArogyaPoint($POST['arogyaToken']['token']);
         if($POST['arogyaToken']['applyCoinDeduction'] > $deductionPoints){
            _setAlert('error_flash', 'Argya Coins not deduction in your account. Please contact your suport', 1);
         }
      }
   }
}

if(!function_exists('__arogyaCoinsTxn')){
   function __arogyaCoinsTxn($POST){
      $CI =& get_instance();
      
      $branchRule = arogyaEarnSource([]);

      if($branchRule){
         if(isset($POST['arogyaToken']) && $POST['arogyaToken'] ){
            $arogyaToken = decrypt($POST['arogyaToken']['token']);
            $CI->load->library('Wp_CampaginMessage');
            $registration = $CI->db->select('registration.id, registration.contact_number, arogya_health_card_number.type, arogya_card_benefit.benifit')
                                 ->join('arogya_card_assign', 'arogya_card_assign.uhid = registration.uhid', 'inner')
                                 ->join('arogya_health_card_number', 
                                          'arogya_health_card_number.card_number = arogya_card_assign.card AND arogya_card_assign.status = 1' , 
                                       'inner')
                                 ->join('arogya_card_benefit', 
                                          "arogya_card_benefit.type = arogya_health_card_number.type AND arogya_card_benefit.status = 'active'", 
                                       'inner')
                                 ->where(['registration.uhid' => $POST['patient_uhid'] ] )->get('registration')->row_array();
   
            if($registration){
               $arogyaPatientPoints = $CI->db->where(['uhid' => $POST['patient_uhid']])
                                             ->get('arogya_patient_points')->row();
      
               if(!$arogyaPatientPoints){
                  $CI->db->insert('arogya_patient_points', ['uhid' => $POST['patient_uhid'], 'contact_number' => $registration['contact_number'], 'coins' => 0  ]);
                  $arogyaPatientPoints = $CI->db->where(['uhid' => $POST['patient_uhid']])
                                             ->get('arogya_patient_points')->row();
               }
   
               if($registration['type'] !== 'JS_Health_Card'){
                  $insert = [
                     'arogya_id' => $arogyaPatientPoints->id,
                     'order_id'  => $POST['order_id'],
                     'uhid'      => $POST['patient_uhid'],
                     'phone'     => $registration['contact_number'],
                     'discount'  => ($POST['totalAmount'] *  $registration['benifit']/100),
                     'card_type' => $registration['type']
                  ];
                  $CI->db->insert('arogya_discount_transaction', $insert);
               }
   
               if($POST['arogyaToken']['applyCoinDeduction'] > 0){
                  $deductionDebitArray  = [
                     'arogya_id' => $arogyaPatientPoints->id,
                     'branch_id' => getBranch(),
                     'uhid'      => $POST['patient_uhid'],
                     'coins'     => $POST['arogyaToken']['applyCoinDeduction'],
                     'slug_type' => $POST['slug_type']."_to",
                     'entry'     => 'debit',
                     'order_id'  => $POST['order_id']
                  ];
                  $debitCoins = $arogyaPatientPoints->coins - $deductionDebitArray['coins'];
   
                  Wp_CampaginMessage::sendMessage([   
                     'campaignName' => 'redemptionofpoints', 
                     'destination' => trim($registration['contact_number']), 
                     'templateParams' =>  [$deductionDebitArray['coins'], $debitCoins ]  
                  ]);
   
                  Wp_CampaginMessage::sendMessage([   
                     'campaignName' => 'redemptionofpointshindi', 
                     'destination' => trim($registration['contact_number']), 
                     'templateParams' =>  [$deductionDebitArray['coins'], $debitCoins ]  
                  ]);
                  $CI->db->where('id', $arogyaPatientPoints->id)->update('arogya_patient_points', ['coins' => $debitCoins ]);
                  $CI->db->insert('arogya_point_transaction', $deductionDebitArray);
               }
   
               /* credit Coins */
               if($registration['type'] == 'JS_Health_Card'){
                  $cash = $POST['recieved_amount'];
                  if(isset($POST['totalAmount']) && $POST['totalAmount'] > 0 ){
                     $cash = $POST['totalAmount'];
                  }
                  $debitCreditArrays = [
                     'registration_id' => $registration['id'],
                     'order_price'     => $cash,
                     'slug_type'       => $POST['slug_type'],
                     'order_id'        => $POST['order_id'],
                     'patient'         => ['uhid' => $POST['patient_uhid'], 'contact_number' => $registration['contact_number'] ]
                  ];
                  arogyaPointTransaction($debitCreditArrays);
               }
      
            }
         }
      }
   }
}

if(!function_exists('jsPointDiscount')){
   function jsPointDiscount($POST, $totalWithGST, $patientDetails = []){
      if($patientDetails){
         $card = cardType(['uhid' => $patientDetails['uhid'], 'phone' => $patientDetails['contact_number'] ]);
         $patientType = isset($patientDetails['patient_panel'])? $patientDetails['patient_panel']: $patientDetails['patient_type'];

         $branchActive = arogyaEarnSource([]);
         if(!$card && (in_array($patientType, assignByPanel() )) && $branchActive ){
            _setAlert('error_flash', 'Please assign a Swadeshi Health Card first.', 1);
         }
      }

      if(isset($POST['arogyaToken']['applyCoinDeduction'])){
         if($patientDetails){
            $discountOnDigit = ($totalWithGST * $card['benifit']/100);
            $return = [
               'disAmount'  => $discountOnDigit,
               'disPercentage'  => $card['benifit'],
               'healthCardType' => $card['type']??false
            ];
         }
   
         $apply = $POST['arogyaToken']['applyCoinDeduction'] ?? 0;
         if ($apply > 0 && $totalWithGST > 0) {
            $apply = $discountOnDigit + $apply;
            $disPercentage = number_format(($apply * 100) / $totalWithGST, 4, '.', '');
            $return = [
               'disAmount'       => $apply,
               'disPercentage'  => $disPercentage,
               'healthCardType' => false
            ];
         }
         if(isset($return)){
            return $return;
         }
      }
      return false;

   }
}

if(!function_exists('mapArogyCardWithPatient')){
   function mapArogyCardWithPatient($param){
      extract($param);
      if(isset($card_number) && $card_number ){
         $CI =& get_instance();
         $card_number = trim($card_number);
         if (preg_match('/^[0-9]{12}$/', $card_number)) {
            
            $CI->db->insert('arogya_card_assign', [
               'card'       => $card_number,
               'uhid'       => $uhid,
               'phone'      => $phone,
               'patient_id' => $patient_id,
               'assign_by'  => _allSession('id'),
               'branch_id'  => getBranch()
            ]);
         }
      }
   }
}

if(!function_exists('arogyPointForInvoice')){
   function arogyPointForInvoice($invoice){
      $CI =& get_instance(); 
      $transactions = $CI->db
         ->select('arogya_point_transaction.entry, arogya_point_transaction.coins, arogya_point_transaction.created_at, order_id, arogya_card_assign.card')
         ->join('arogya_card_assign', 'arogya_card_assign.uhid = arogya_point_transaction.uhid AND arogya_card_assign.status = 1', 'inner')
         ->where('arogya_point_transaction.uhid', $invoice['uhid'])
         ->where('arogya_point_transaction.is_expired', 0)
         ->order_by('created_at', 'ASC')
         ->get('arogya_point_transaction')
         ->result_array();
   
      if(!isset($invoice['created'])){
         $invoice['created'] = $invoice['created_at'];
      }
      $invoice['created'] = date('Y-m-d h:i:s', strtotime($invoice['created']));
      $earnPoint = $afterBalance = $pointEarned = $beforeBalance = 0;
      foreach($transactions as $row){
         $row['created_at'] = date('Y-m-d h:i:s', strtotime($row['created_at']));
         if(strtotime($row['created_at']) < strtotime($invoice['created'])){
            if($row['entry'] === 'credit'){
               $beforeBalance += (int)$row['coins'];
            }
            if($row['entry'] === 'debit'){
               $beforeBalance -= (int)$row['coins'];
            }
         }
         if($row['order_id'] == $invoice['order_id']){
            if($row['entry'] === 'credit'){
               $pointEarned += $row['coins'];
               $afterBalance += (int)$row['coins'];
            }
            if($row['entry'] === 'debit'){
               $afterBalance -= (int)$row['coins'];
            }
         }
      }
   
      $afterBalance = $beforeBalance + $afterBalance;
   
      $return = [
         'initialBalance'  => max(0, $beforeBalance),
         'Redeemed'        => max(0, $invoice['arogya_points']??0),
         'pointEarned'     => max(0, $pointEarned),
         'closingBalance'  => max(0, $afterBalance)
      ];
   
      $card = $transactions[0]['card']??'N/A';
   
      if($transactions){
         echo "<table class='table-border' style='width: 100%; border: 1px solid red;'>
                     <tbody>
                        <tr>
                           <td align='center' colspan='2' style='padding:10px;background:#d0ebff;'>
                                 Swadeshi Health Card No.
                           </td>
                           <td align='center' colspan='2' style='padding:10px'>{$card}</td>
                        </tr>
                        <tr>
                           <td align='center' style='padding:10px;'>
                                 Initial Balance
                           </td>
                           <td align='center' style='padding:10px;'>
                                 Redeemed
                           </td>
                           <td align='center' style='padding:5px 0px;'>
                                 Point Earned
                           </td>
                           <td align='center' style='padding:5px 0px;'>
                                 Closing Balance
                           </td>
                        </tr>
                        <tr>
                           <td align='center' style='padding:10px'>{$return['initialBalance']}</td>
                           <td align='center' style='padding:10px'>{$return['Redeemed']}</td>
                           <td align='center' style='padding:10px;'>{$return['pointEarned']}</td>
                           <td align='center' style='padding:10px;'>{$return['closingBalance']}</td>
                        </tr>
                     </tbody>
               </table>";
      }
   
   }
}

if(!function_exists('chandanLabClientId')){
   function chandanLabClientId(){
      $CI =& get_instance(); 
      $row = $CI->db->select('client_id')->where(['branch_id' => getBranch(), 'status' => 1])
                  ->get('diagnostic_service_activation')->row();
      return $row;
   }
}

if(!function_exists('HealthCardImage')){
   function HealthCardImage($param){

      $CI =& get_instance();
      $data = $CI->db->select('card')->where(['uhid' => $param['uhid'], 'phone' => $param['contact_number'] ])
               ->get('arogya_card_assign')->row();
      if($data){
         $img = base_url('public/HealthCard.jpeg');
         echo "<div class='jsHealthCardSection' style='text-align: center; background: #f1f3fa; border: 1px solid #dee2e6; padding: 5px 0px;'>
                  <div class='healthCard position-relative' style='display: inline-block;'>
                        <img src='{$img}' style='height: 180px;'  />
                        <span style='position: absolute;left: 14px;bottom: 10px;font-size: 15px;font-weight: 600;letter-spacing: 4px;color: #252524;'>
                        {$data->card}</span>
               </div>
         </div>";
      }

      $details = $CI->db->select('patient_type')->where(['uhid' => $param['uhid'] ])
                        ->get('registration')->row_array();
      
      if(!$details['patient_type'] && (isset($param['patient_panel']) && $param['patient_panel']) ){
         $CI->db->where(['uhid' => $param['uhid'] ])->update('registration', ['patient_type' => $param['patient_panel'] ] );
      }

      if(!$param['patient_panel']){
         if(array_key_exists('patient_ipd_id', $param) && $param['patient_ipd_id'] == NULL){
            if(!$details['patient_type']){
               $details['patient_type'] = 'NORMAL';
               $CI->db->where(['uhid' => $param['uhid'] ])->update('registration', ['patient_type' => $details['patient_type'] ] );   
            }
            $CI->db->where(['id' => $param['id'] ])->update('appointment', ['patient_panel' => $details['patient_type'] ] );
            $param['patient_panel'] = $details['patient_type'];  
         }
         // if(isset($param['patient_opd_id']) && $param['patient_opd_id'] == NULL){
         
         // }
      }

      $param['patient_panel'] = (isset($param['patient_type']) && $param['patient_type'] )? $param['patient_type'] : $param['patient_panel'];
      $IsPanel = (isset($param['patient_panel']) && (in_array($param['patient_panel'], assignByPanel()) ) && !$data );
      if($IsPanel){
         include APPPATH . "views/arogya/assignCard.php";
      }
   }
}

if(!function_exists('healthCardInput')){
   function healthCardInput( $CI, $formType = 'registration', $patientDetails = [], $isLandScape = ""){

      $jsBranchActive = arogyaEarnSource([]);
      if(in_array(getBranch(), [0])){
         $jsBranchActive = true;
      }
      $readonly = $cardNo = "";
      if($patientDetails){
         $CI =& get_instance(); 
         $CI->load->model('Arogya_model');
         $card = $CI->Arogya_model->pateintActivatedCardSF($patientDetails);
         // $card = callModel('Arogya_model', 'pateintActivatedCard', ['uhid' => $patientDetails['uhid'], 'phone' => $patientDetails['contact_number'] ]);
         $cardNo = (isset($card->card))? $card->card:'';
      }
      $requiredMark = $jsBranchActive ? '*' : '';
      $inputAttr    = $jsBranchActive ? 'required' : 'readonly';
      $clause = assignByPanel();
      // if($patientDetails && !in_array($patientDetails['patient_type'], $clause )){
      //    $requiredMark = $inputAttr = '';
      //    $readonly = ' readonly ' ;
      // }
      if( ($patientDetails && !in_array($patientDetails['patient_type'], $clause )) || ($patientDetails && in_array($patientDetails['patient_type'], $clause ) && !$patientDetails['uhid'] && $cardNo ) ){
         $requiredMark = $inputAttr = '';
         $readonly = ' readonly ' ;
      }
      // $jsFunction = (!$cardNo)
      //    ? "name='jshealth_card_no' oninput='onlyNumber(this, 12); validateJsHealthCard(this)'"
      //    : ((isset($card) && $card->type == 'JS_Health_Card')
      //       ? "oninput='onlyNumber(this, 12); validateDiscountCard(this)'"
      //       : "");
      $jsFunction = (!$cardNo)
         ? "name='jshealth_card_no' oninput='onlyNumber(this, 12); validateJsHealthCard(this)'"
         : ((isset($card) && $card->type == 'JS_Health_Card' && $card->platform == 'hiims' )
            ? "oninput='onlyNumber(this, 12); validateDiscountCard(this)'"
            : ( (isset($card) && $card->type == 'JS_Health_Card' && $card->platform == 'sf' )? "name='jshealth_card_no' readonly ": ''  ) );
      $labelCol = ($formType == 'revisit')?'col-md-8': '';
      $inputCol = ($formType == 'revisit')?'col-md-10': '';
      $patientPhoneNumber = ($formType == 'revisit' && $patientDetails)?base64_encode($patientDetails['contact_number']): '';
      $patientPhoneNumber = ($patientPhoneNumber)? "data-ptoken={$patientPhoneNumber}": '';

      $platForm = (isset($card->platform) && $card->platform)?"platform='{$card->platform}'": '';

      echo "<label for='jshealth_card_no' class='control-label {$labelCol}'>
            <span class='jsHealthCardSpan'>Swadeshi Health Card</span>
            <span class='jsRequired text-danger'>{$requiredMark}</span>
            </label>";
      echo ($formType == 'revisit')? "<div class='{$inputCol}'>":'';
      $patientDetails['contact_number'] = $patientDetails['contact_number'] ?? '';
      if($isLandScape){
         $style = "";
         foreach($isLandScape as $key => $value){
                  $style .= "{$key}:{$value};";
         }

         echo "<div style='{$style}'>";
      }
      echo "<input  autocomplete='off' type='text' 
                  {$inputAttr}
                  value='{$cardNo}'
                  class='form-control {$patientDetails['contact_number']}'
                  id='jshealth_card_no'   
                  $patientPhoneNumber
                  $jsFunction
                  $readonly
                  $platForm
                  />";
      echo "<span class='error_input' id='jshealth_card_no_error' style='font-size: 11px;'></span>";

      if($isLandScape){
         echo "</div>";
      }

      if (!$jsBranchActive) {
         echo "<span class='text-danger jsHealthCardNotActive' style='font-size: 10px;'>
                  Health Card service is inactive for your branch. Contact support.
               </span>";
      }
      echo ($formType == 'revisit')? "</div>":'';
   }
}

if(!function_exists('healthCardRequired')){
   function healthCardRequired($POST){

      $jsBranchActive = arogyaEarnSource([]);
      
      $clause = assignByPanel();
      if( isset($POST['jshealth_card_no']) && in_array($POST['patient_type'], $clause) &&  empty($POST['jshealth_card_no']) && $jsBranchActive){
         _setAlert('error_flash', 'Swadeshi Health Card No is required.' , 1);
      }
   
      if( isset($POST['jshealth_card_no']) && in_array($POST['patient_type'], $clause) && !empty($POST['jshealth_card_no']) && $jsBranchActive ){
         $response = callModel('Arogya_model', 'checkHealthcardNumber', ['healthcard' => $POST['jshealth_card_no'] ]);
         if(!$response['success']){
           _setAlert('error_flash', $response['message'] , 1);
         }
   
         if( isset($POST['uhid']) && isset($POST['phone']) && $response['type'] != 'JS_Health_Card' && $jsBranchActive ){
            $response = callModel('Arogya_model', 'checkAndInactiveJSCard', ['uhid' => $POST['uhid'], 'phone' => $POST['phone'] ]);
         }
      }
   }
}

if(!function_exists('assignByPanel')){
   function assignByPanel(){
      return ['NORMAL'];
   }
}

if(!function_exists('cardType')){
   function cardType($detail){
      extract($detail);
      $CI = &get_instance();
      $return = $CI->db->select('ahcn.type, benifit')
                  ->join('arogya_health_card_number as ahcn', 'ahcn.card_number = aca.card')
                  ->join('arogya_card_benefit', 'arogya_card_benefit.type = ahcn.type')
                  ->where(['aca.uhid' => $uhid, 'aca.phone' => $phone, 'aca.status' => 1, 'arogya_card_benefit.status' => 'active' ])
                  ->get('arogya_card_assign as aca')
                  ->row_array(); 
      return $return;
   }
}

if(!function_exists('applyAndDiscountOnConsultant')){
   function applyAndDiscountOnConsultant($extract){
      extract($extract);
      $cardDiscount = cardType(['uhid' => $appointment['uhid'], 'phone' => $appointment['contact_number']]);
      if($cardDiscount['benifit'] > 0 && $cardDiscount['type'] !== 'JS_Health_Card' ){
         $paybale = ($appointment['doctor_fee'] - ($appointment['doctor_fee'] * $cardDiscount['benifit']/100));
         if(isset($calculation) && $calculation ){
            return $paybale;
         }
         $cardName = str_replace('_', ' ', $cardDiscount['type']); 
         $cardName = "Swadeshi Health";
         $html = '<br />';
         $html .= "{$cardName} Card Applied — <span class='text-danger'>{$cardDiscount['benifit']}%</span> Discount Added.";
         if($appointment['doctor_fee'] > 0){
            $html .= '<br />';
            $html .= 'Payable Amount: ₹'. $paybale;
            return $html;
         }
      }
      return false;
   }
}



if(!function_exists('showInvoiceDiscountPoints')){
   function showInvoiceDiscountPoints($extract){
      extract($extract);
      $labelClause = (isset($invoice['arogya_points']) && $invoice['arogya_points'] > 0 && $invoice['arogya_points'] ==  $invoice['discount'] );
      if($type == 'label'){   
         return ($labelClause)? 'Swadeshi Health Point': 'Disc.';
      }elseif($type == 'value'){
         return ($labelClause)? $invoice['arogya_points']: $invoice['discount'];
      }
   }
}

if(!function_exists('phoneChangeAccess')){
   function phoneChangeAccess(){
      return [509, 111, 2021];
   }
}

if(!function_exists('autoAddPoints')){
   function autoAddPoints(){
      if( in_array(_allSession('id'), [509]) ){
            $CI = &get_instance();
            if(segment(3)){
               $uhid = segment(3);
            }else{
               $startDate = date('Y-m-d 00:00:00');
               $endDate   = date('Y-m-d 23:59:59');
               if($_GET['date']){
                  $startDate = date('Y-m-d 00:00:00', strtotime($_GET['date']));
                  $endDate   = date('Y-m-d 23:59:59', strtotime($_GET['date']));
               }
            }
            $query = "SELECT orders.branch_id, registration.uhid,  registration.patient as patientName, orders.sell_type, orders.id, orders.order_price, orders.patient_type, aca.phone, branch.name as branchName, orders.created_at FROM arogya_card_assign as aca 
                        INNER JOIN orders ON orders.patient_uhid = aca.uhid AND orders.contact_no = aca.phone
                        INNER JOIN branch ON branch.id = orders.branch_id
                        INNER JOIN registration ON registration.uhid = aca.uhid AND registration.contact_number = aca.phone AND registration.patient_type = 'NORMAL'
                        where NOT EXISTS ( SELECT 1 FROM arogya_point_transaction WHERE arogya_point_transaction.order_id = orders.id )";

            if(isset($startDate)){
               $query .=   " AND (orders.created_at >= '{$startDate}' AND orders.created_at <= '{$endDate}')";
            } 
            $query .=   " AND orders.delivery_status = 'delivered'
                              AND aca.status = '1' AND orders.discount = 0 ";
      
            if(isset($uhid)){
               $query .= " AND registration.uhid = '{$uhid}'";
            }
            $orders = $CI->db->query($query)->result();
            if(!isset($uhid) && $orders ){
               return $orders;
            }
            if($orders){
               foreach($orders as $key => $value){
                  $coin = 0;
                  if($value->sell_type == 'service' && in_array($value->order_price, [300, 500]) ){
                     $type = 'consultant_to';
                     $coin = $value->order_price;
                  }else if($value->sell_type == 'product'){
                     $coin = ($value->order_price*10/100);
                     $type = 'product_to';
                  }
                  $data['patient'] = ['uhid' => $value->uhid, 'contact_number' => $value->phone];
                  $data['coins'] = $coin;
                  $id = addOrUpdate($CI, $data);
                  $trans = [
                     'arogya_id' => $id['insert'],
                     'branch_id' => $value->branch_id,
                     'uhid'      => $value->uhid,
                     'coins'     => $coin,
                     'slug_type' => $type,
                     'entry'     => 'credit',
                     'order_id'  => $value->id,
                     'refference_table' => 'orders',
                     'created_at'       => $value->created_at,
                     'remark'           => "Add By Support Team"
                  ];
                  $CI->db->insert('arogya_point_transaction', $trans);
               }
               $CI->session->set_flashdata('set_success', 'Points added successfully.');
               _goBack();
            }
         }
      }
}



