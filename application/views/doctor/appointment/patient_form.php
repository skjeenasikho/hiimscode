<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Patient CGHS</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.min.css" integrity="sha512-FEQLazq9ecqLN5T6wWq26hCZf7kPqUbFC9vsHNbXMJtSZZWAcbJspT+/NEAQkBfFReZ8r9QlA9JHaAuo28MTJA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <style>
         table,th, td {
         border: 1px solid black;
         border-collapse: collapse;
         }
         /* strong{
         font-weight: 600;
         } */
         p{
         color:#35353a!important;
         font-size:12px;
         }
         .square {
         height: 40px;
         width: 40px;
         border:1px solid #000;
         }
         .patient_full_history{

         }
      </style>
   </head>
   <body>
      <!--*******cghs page no 1***********************-->
      <div class="main-content">
      <?php 
         $visitDate = array_column($patientInitialAssessment, 'created_at');
         // error_reporting(E_ALL);
         // ini_set('display_error',1);
         
         function headPart($patientInitialAssessment, $columnName,$trName){
           $columnDetail = array_column($patientInitialAssessment, $columnName);
           if( $columnDetail ){
             $table = [];
             foreach($columnDetail as $key => $value){
                 $explodeData = json_decode($value);
                 $visit = $key + 1;
                 if($explodeData == null && json_last_error() != JSON_ERROR_NONE) {
                     $explodeData = $value;
                     $table[$trName][$key] = "{$visit} Visit";
                     $table['tbody'][$key] = $value;
                 }else{
                   if( $explodeData ){
                     $table[$trName][] = "{$visit} Visit";
                     foreach($explodeData as $explodeKey => $explodeValue){    
                       $table['tbody'][$explodeKey][] = $explodeValue;
                     }
                   }
                 }
                 
             }
           }

           return $table;
         }

         function tableHtml($patientInitialAssessment, $columnName,$trName){
            $details  = array_column($patientInitialAssessment, $columnName);
            $visitDate  = array_column($patientInitialAssessment, 'created_at');
            $data = [];
            if($details){
               $i = 0;
               foreach($details as $key => $value){
                  if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                     $value = (json_decode($value) && json_last_error() == JSON_ERROR_NONE  )?json_decode($value, true):[];
                     $arrayKey = array_keys($value);
                     $data['head'] = array_merge(['Visit'], $arrayKey);
                     foreach($value as $childKey => $childValue){
                        $data['body'][$i]['Visit'] = date('d-m-Y', strtotime($visitDate[$i]));
                        $data['body'][$i][$childKey] = (is_array($childValue) && $childValue )?
                                                            implode(' , ', array_map(function ($value) {
                                                               if( !empty($value) ){
                                                                  return $value;
                                                               }
                                                               return "N/A";   
                                                         }, $childValue)):
                                                         (($childValue)?$childValue:'N/A');
                     }
                  }else if(is_string($value)){
                        $data['head'] = ['Visit', 'Detail'];
                        if(empty($value)){
                           $value = 'N/A';
                        }
                        $data['body'][$key] = [date('d-m-Y', strtotime($visitDate[$i])), $value];   
                  }
                  $i++;
               }
            }
            return createTableHtml($data, $trName);
         }

         function createTableHtml($data, $trName){
            $html = "";
            if( $data ){
               $html = "<div style='margin-top:10px;'>";
               $html .= "<div style='color: white; background: black; padding: .5px'>";
               $html .= "<h4 style='margin: 10px;'>{$trName}</h4>";
               $html .= "</div>";
               $html .= "<table style='width:100%;'>";
               $html .= "<tbody>";
               $html .= "<tr>";
               foreach($data['head'] as $key => $value){
                  if( is_numeric($value) ){
                     $value = "Detail";
                  }
                  $value = ucwords(str_replace('_', ' ', $value));
                  $html .= "<th>{$value}</th>";
               }
               $html .= "</tr>";
               foreach($data['body'] as $key ){
                  $html .= "<tr>";
                  foreach($key as $keyOfKey =>  $value){
                     $colspan = '';
                     $height = '100%'; 
                     if( $keyOfKey == 'ValueRemark' ){
                        $colspan = (count($data['head']) - 1);
                        $height = '40px';
                     }
                     
                     $value = ucfirst(str_replace('_',' ', $value));
                     $html .= "<td colspan='{$colspan}' style='text-align:center; height: {$height}'>{$value}</td>";
                  }
                  $html .= "</tr>";
               }
               $html .= "</tr>";
               $html .= "</table>";
               $html .= "</div>";
            }
            return $html;
         }

         function checkBoxTableHtml($patientInitialAssessment, $columnName, $thead, $trName){
            $details  = array_column($patientInitialAssessment, $columnName);
            $visitDate  = array_column($patientInitialAssessment, 'created_at');
            $data = [];
               if($details){
                  $data['head'] = array_merge(['Visit'], $thead);
                  foreach($details as $key => $value){
                     if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                        $data['body'][$key]['Visit'] = date('d-m-Y', strtotime($visitDate[$key]));

                        $value = json_decode($value, true);
                        if( isset($value['remarks']) ){
                           $data['body']['remark'.$key]['Remarks'] = 'Remarks';
                           $data['body']['remark'.$key]['ValueRemark'] = $value['remarks'];
                        }
                        foreach($thead as $thValue){
                           $thValue = str_replace(' ','_',$thValue);
                           if( isset($value[$thValue]) ){
                              $data['body'][$key][$thValue] = "&#x2713;";
                           }else{
                              $data['body'][$key][$thValue] = "&#x2715;";
                           }
                        }
                        
                     }else{
                        $data['body'][$key]['Visit'] = date('d-m-Y', strtotime($visitDate[$key]));
                        foreach($thead as $thValue){
                           $thValue = strtolower(str_replace(' ','_',$thValue));
                           $data['body'][$key][$thValue] = "&#x2715;";
                        }

                     }
                  }
               }
               return createTableHtml($data, $trName);
         }
      ?>

      <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
         <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
            <?php if(!empty($details['branch_logo'])) { ?>
                     <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
            <?php } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?= base_url('public\uploads\Shuddhi-gram-LOGO.png') ?>" alt="logo">
            <?php
            }
            ?>
         </div>
         <div class="rightDiv" style="width: 70%; float: left; padding-left: 15px">
            <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare.jpeg') ?>" >
            <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['address']; ?>, <?php echo $details['district']; ?>
            <br>PH.<?php echo $details['phone_number']; ?></p>
         </div>
      </div>
      <div style="padding:-20px 0px -10px 20px;">
         <p>Full Name: <b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
         <p>UHID NO: <b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Age: <b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Sex: <b><?php echo $details['gender']; ?></b>
         </p>
      </div>
         
      <h2 style="text-align:center;">Nutritional Assessment Form</h2>
      <?= tableHtml($patientInitialAssessment, 'diet_history', "Diet History (आहार इतिहास)"); ?>
         
      <h4>Medical History (please give full details)</h4>
      <?= tableHtml($patientInitialAssessment, 'medical_history', ""); ?>

      <?php 

         $titleByKey = [
            'allergic' => 'Are you allergic to any food or drink? <br /> (क्या आपको किसी भोजन या पेय से एलर्जी है)? ',
            'vitamins' => 'Do you take any vitamins, minerals and/or food supplements? <br /> 
                           (क्या आप कोई विटामिन, खनिज और/या भोजन अनुपूरक लेते हैं)?',
            'injuries' => 'Have you had any major injuries, hospitalizations, or operations? <br /> 
                              (क्या आपको कोई बड़ी चोट लगी है, अस्पताल में भर्ती होना पड़ा है या ऑपरेशन हुआ है)?',
            'chronic_illnesses' => ' Do you have any chronic illnesses? 
                                       <br /> (क्या आपको कोई पुरानी बीमारी है)?',
            'medications' => 'Do you take any medications on a regular basis? 
                                 <br /> (क्या आप नियमित रूप से कोई दवा लेते हैं)?',
            'anxiety' => 'Are you suffering from anxiety or have you ever been diagnosed? 
                              <br /> (क्या आपको कभी इसका निदान हुआ है या आप चिंता से पीड़ित हैं)?',
            'depression' => 'Are you suffering from depression or have you ever been diagnosed? <br /> 
                                 (क्या आपको कभी इसका निदान हुआ है या आप अवसाद से पीड़ित हैं)?',
            'binge_eating' => 'Are you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating or have you ever been diagnosed?
                                  <br /> (क्या आपको कभी निदान हुआ है या आप खाने के विकार से पीड़ित हैं, जैसे एनोरेक्सिया, बुलिमिया, या अत्यधिक खाना)?',
            'appetite' => 'Appetite (भूख)', 
            'food_habits' => 'Food habits (भोजन की आदतें)',
            'daily_working_hours' => 'Daily working hours (दैनिक कार्य के घंटे)', 
            'exercise' => 'Exercise', 
            'job_profile' => 'Job Profile', 
            'height' => 'Height', 
            'weight' => 'Weight', 
         ];

         $aboutPatient = array_column($patientInitialAssessment, 'about_patient');
         $aboutAccordingHtml = [];
         if( array_filter($aboutPatient) ){
            foreach($aboutPatient as $key => $value){
               if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                     $value = json_decode($value);
                     $i = 0;
                     foreach($value as $newKey => $newValue){
                        $aboutAccordingHtml[strtotime($visitDate[$key])]['time'] = ['Visit', (isset($visitDate[$key])? date('d-m-Y', strtotime($visitDate[$key])): 'N/A' ), 'Remarks'];
                        
                        if( is_array($newValue) ){
                           $title = [$titleByKey[$newKey]??'N/A'];
                           $aboutAccordingHtml[strtotime($visitDate[$key])]['data'][$i] = array_merge($title, $newValue);
                        }else{
                           $title = $titleByKey[$newKey]??'N/A';
                           if( is_object($newValue) ){
                              $aboutAccordingHtml[strtotime($visitDate[$key])]['data'][$i] = [$title, http_build_query($newValue,'',', ')];
                           }else{
                              $aboutAccordingHtml[strtotime($visitDate[$key])]['data'][$i] = [$title, $newValue];
                           }

                        }

                        $i++;
                     }
               }
            }
         } 


         if( $aboutAccordingHtml ){
             
            $html = "<div style='margin-top: 10px;'>";
            $html .= "<div style='color: white; background: black; padding: 0.5px'>";
            $html .= "<h4 style='margin: 10px;'>About Details</h4>";
            $html .= "</div>";
            $html .= "<table style='width:100%; text-align: center;'>";
            $html .= "<tbody>";
            foreach($aboutAccordingHtml as $key => $value){
               foreach($value as $detailKey => $detailValue){
                  
                     $html .= '<tr>';
                  
                  foreach ($detailValue as $timeKey => $timeValue) {
                     $colspan = '0';
                     
                     if( is_array($timeValue) ){
                        $html .= '<tr>';
                        foreach ($timeValue as $dataKey => $dataValue) {
                           if( $dataKey == 1 ){
                              $totalRows = count($timeValue);
                              if( $totalRows == 2 ){
                                 $colspan = '2';
                              }
                           }
                           $html .= "<td colspan='{$colspan}'>{$dataValue}</td>";
                        }
                        $html .= '</tr>';
                     }else{
                        $html .= "<td style='background: #848484; color: white;'>{$timeValue}</td>";
                     }
                  }
                  
                     $html .= '</tr>';
                  
               }
            }

            $html .= "<tbody>";
            $html .= "</table>";
            $html .= "</div>";
            echo $html;
         }
            
         ?>

         <div style="page-break-before: always;"></div>

         <div class="top_header" style="padding:-20px; margin:0px; border-bottom: 2px solid black;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php if(!empty($details['branch_logo'])) { ?>
                        <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
               <?php } else { ?>
                        <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?= base_url('public\uploads\Shuddhi-gram-LOGO.png') ?>" alt="logo">
               <?php } ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare.jpeg') ?>" >
               <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;">
                  <?php echo $details['address']; ?>, <?php echo $details['district']; ?>,<br>PH.<?php echo $details['phone_number']; ?>
               </p>
               <br>
            </div>
         </div>
         <div style="margin-top: 5px; background: #000; width:35%; margin-left:auto; margin-right:auto; border-radius:10px;">
            <h3 style="text-align: center;  color:#fff; line-height:1px; margin-bottom:6px; font-size:15px;">CONFIDENTIAL INFORMATION</h3>
         </div>
         <p style="font-size:13px; line-height:25px; ">
            Name:&nbsp;<b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            C/o / D/o / S/o:&nbsp;<b><?php echo $details['parent_name']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Age:&nbsp;<b><?php echo $details['age']; ?></b><br>
            Sex:&nbsp;<b><?php echo $details['gender']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Occupation:&nbsp;<b><?php echo $details['occupation']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Religion:&nbsp;<b><?php echo $details['religion']; ?></b><br>
            Blood Group:&nbsp;<b><?php echo $details['blood_group']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Address:&nbsp;<b><?php echo $details['patient_address']; ?></b><br>
            City:&nbsp;<b><?php echo $details['patient_city']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            State:&nbsp;<b><?php echo $details['patient_state']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Pin Code:&nbsp;<b><?php echo $details['patient_pincode']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            
            Marital Status:&nbsp;<b><?php echo $details['marital_status']; ?></b><br>
         </p>
            
         <h4 style="text-align: center; background-color:black; color:white; font: size:18px; padding:5px;"> INITIAL ASSESSMENT FORM</h4>
         <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">
            UHID No.:&nbsp;<b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            OPD No.:&nbsp;<b><?php echo $details['opd_id']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Doctor:&nbsp;<b><?php echo $details['name']; ?></b>
         </p>
         <table style="width:100%; font-size:15px; color:#35353a!important;">
            <tr>
               <th style="line-height:20px; color:#333; padding:5px;" >DATE</th>
               <th>B.P</th>
               <th>PULSE</th>
               <th>SPO2.</th>
               <th>SUGAR</th>
               <th>WEIGHT</th>
               <th>REMARKS</th>
            </tr>
            <tr>
               <td style="height: 25px;"><b><?php echo date("d-m-Y", strtotime($details['updated_at']));  ?></b></td>
               <td><b><?php echo $details['blood_pressure']; ?></b></td>
               <td><b><?php echo $details['pulse']; ?></b></td>
               <td><b><?php echo $details['spo2']; ?></b></td>
               <td><b><?php echo $details['sugar_level']; ?></b></td>
               <td><b><?php echo $details['weight']; ?></b></td>
               <td><b><?php echo $details['remark']; ?></b></td>
            </tr>
         </table>
         <?php
            foreach([ 'tongue'=> 'Tongue(जीभ)', 'naadi' => 'PULSE(नाडी)',
                        'eye'  => 'Eyes(आँखें)', 'nail' => 'Nail(नाखून)',
                     ] as $key => $value){
                  echo tableHtml($patientInitialAssessment, $key, $value);
            }
         ?>

         <div style="page-break-before: always;"></div>

         <div style='margin-top:10px; width: 100%;'>
            <div style='color: white; background: black; padding: 0.5px'>
               <h4 style='margin: 10px;'>Samanya Pariksha</h4>
            </div>
            <table style="width: 100%; border: none;">
               <tbody>
                  <tr>
                     <td style="border: none; height: 50px;" >1. Awastha</td>
                     <td style="border: none; height: 50px;" >2. Dosha</td>
                     <td style="border: none; height: 50px;" >3. Dushya</td>
                  </tr>
                  <tr>
                     <td style="border: none; height: 50px;">4. Rog Marg</td>
                     <td style="border: none; height: 50px;">5. Sadhiya/Asadhiya</td>
                  </tr>
               </tbody>
            </table>
            <div style="border: 1px solid #000;">
               <div style='color: white; background: black;'>
                  <h4 style='margin: 10px;' class='p-0'>Dashvidh Pariksha</h4>
               </div>
               <ol>
                     <li>Prakriti (Physical constitution)</li>
                     <li>Vikruti (Parthological Condition)</li>
                     <li>Sara (excellence of tissues)</li>
                     <li>Samhanana (body compactness)</li>
                     <li>Pramana (measurements of body parts)</li>
                     <li>Satmya (homologation)</li>
                     <li>Sattva (mental constitution)</li>
                     <li>Aharashakti (capacity to ingest food and capacity to digest and assimilate the food)</li>
                     <li>Vyayamashakti (capacity to exercise)</li>
                     <li>Vaya (age)</li>
               </ol>
            </div>
         </div>

         <div style="page-break-before: always;"></div>

         <div style="background: #000; width:90%; margin-left:auto; margin-right:auto; border-radius:10px; ">
            <h3 style="text-align: center;  color:#fff; font-size:30px; margin-bottom: 2px;">PATIENT'S FULL HISTORY</h3>
         </div>
         <p style="border-bottom:1px solid black;">
            Name:&nbsp;<b>
            <?php 
            echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;
            <b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;
            <b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: 
            <b><?php echo $details['gender']; ?></b>
         </p>

         <?php 
            foreach([   'patient_full_history'   => "Chief Complaints (मुख्य शिकायतें)",
                        'history_of_illness'    =>  "History of Present illness (वर्तमान बीमारी का इतिहास)",
                        'past_medical_history' =>  "Past Medical History (पिछला मेडिकल इतिहास)",
                        'surgical_procidure_history' => "Surgeries",
                        'allergies_procidure_history' => "Allergies",
                        'medication_history' => "Medication History (दवा का इतिहास)",
                        'previous_hospitalisation' => "Previous Hospitalisation (पिछला अस्पताल में भर्ती)",
                     ] as $key => $value){
                     echo tableHtml($patientInitialAssessment, $key, $value);
            }
         ?>
         
         <div style="page-break-before: always;"></div>

         <p style="border-bottom:1px solid black;">
            Name:&nbsp;
            <b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;
            <b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;
            <b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: 
            <b><?php echo $details['gender']; ?></b>
         </p>
         <br>
         <?php 
            foreach([  'dharn' =>  "धरण/कोडी",
                        'gynaec_history' => 'Gynaec/OBS History(स्त्री रोग/ओबीएस इतिहास)'
                     ] as $key => $value){
                     echo tableHtml($patientInitialAssessment, $key, $value);
            }

            /* garbhSanskar */

            $garbhSanskar = array_column($patientInitialAssessment,'garbh_sanskar');

            if( $garbhSanskar ){
            $html = "<div style='margin-top: 10px;'>";
            $html .= "<div style='color: white; background: black; padding: 0.5px'>";
            $html .= "<h4 style='margin: 10px;'>Garbh Sanskar History (गर्भ संस्कार इतिहास)</h4>";
            $html .= "</div>";
            $html .= "<table style='text-align: center; width: 100%;'>";
               foreach($garbhSanskar as $key => $value){
                     $vDate = date("d-m-Y", strtotime($visitDate[$key]));
                     $html .= "<tr><td colspan='2' style='background: #848484; color: white;'>Visit</td><td colspan='2' style='background: #848484; color: white;'  >{$vDate}</td></tr>";
                     $value = json_decode($value, true);
                     $arrayFilter = array_filter($value);
                     $garbhSanskarChunk = array_chunk($value, 2, true);
                     if( $garbhSanskarChunk && $arrayFilter ){
                        foreach($garbhSanskarChunk as $childKey => $childValue){
                           $html .= "<tr>";
                           foreach($childValue as $childKey2 => $childValue2){
                              $childKey2 = str_replace(['_','bracketStart','bracketClose'],[" ","(",")"], $childKey2);
                              $childValue2 = ($childValue2 == "") ?"": $childValue2;
                              if($childValue2 ){
                                 $html .= "<td>{$childKey2}</td>";
                                 $html .= "<td>{$childValue2}</td>";
                              }

                           }
                           $html .= "</tr>";
                        }
                     }else{
                        $html .= "<tr>";
                        $html .= "<td colspan='4'>N/A</td>";
                        $html .= "</tr>";
                     }
               }
            }
            $html .= "</table>";
            $html .= "</div>";

            // if( count($isAllNa) > 0){
            // }
            echo $html;

            /* garbhSanskar */

            $checkBoxThead = [
               "Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)" => [
                  'gastroenterology' => ['Hyperacidity', 'Heart burn', 'Ulcer', 'GERD', 'Gastritis', 'IBS', 'Loss of apptite', 'Pain Abdomen Area', 'Nausea', 'Vomiting', 'Bloating', 'Swollen Belly', 'Indigestion', 'Constipation', 'Loose Stool']
               ],
               "Pulmonary System(फुफ्फुसीय प्रणाली)" =>[ 
                  'pulmonary_system' => ['Shortness of breath', 'Fever', 'Cough', 'Chest Pain Dull', 'Fatigue', 'Asthma', 'Pleural Effusion', 'Crackles', 'Wheeze', 'Rhonchi']
               ],
               "Cardiac System (हृदय प्रणाली)" =>[ 
                  'cardiac_system' => ['Murmurs, Gallops, Arrhythmias, Friction Rub Sounds', 'Chest Pain & Discomfort', 'Upper Back Pain & Neck Pain or Stiffness', 'Dizziness', 'Sweating', 'Cyanosis', 'Palpitations' , 'Trouble Breathing' , 'Weakness']
               ],
               "Dermatological Examination (त्वचाविज्ञान परीक्षण)" =>[ 
                  'dermatological' => ['Color of skin', 'Itching', 'Discharge', 'Leision' ,'Dry' ,'Rashes','Scales' ,'Peeling Skin']
               ],
               "Nervous System Examination (तंत्रिका तंत्र परीक्षा)" =>[ 
                  'nervous_system' => ['Reflexes', 'CN Anomaly', 'Any Hemiparesis', 'Motor Functions' ,'Anxiety' ,'Depression','Headache' ,'Sensory Dysfunction' ,'Conciousness']
               ],
               "Urinary System  (मूत्र प्रणाली)" =>[ 
                  'urinary_system' => ['UTI', 'Burning In Urine', 'Incontinence', 'Urine Output Low Or Nill' ,'Blood in Urine' ,'Lower Abdomen Pain Radiating to back','Edema' ,'Puffy Eyes' ,'Nausea' ,'Anaemia' ,'Forthy Urine']
               ],

            ];

            foreach($checkBoxThead as $key => $value){
               foreach($value as $childKey => $childValue){
                  echo checkBoxTableHtml($patientInitialAssessment, $childKey, $childValue, $key);
               }
            }
            
         ?>
         
         
         <div style="page-break-before: always;"></div>
         
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($details['branch_logo'])) {
                  ?>
                  <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
                  <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="public\uploads\Shuddhi-gram-LOGO.png" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['address']; ?>, <?php echo $details['district']; ?>, <?php echo $details['state']; ?>-<?php echo $details['pin_code']; ?><br>PH.<?php echo $details['phone_number']; ?></p>
            </div>
         </div>

         <?php 
            $investigationRequired  = array_column($patientInitialAssessment, 'investigation_required'); 
            if( $investigationRequired ){
               $html = "<div style='margin-top:10px;'>";
               $html .= "<div style='color: white; background: black; padding: .5px'>";
               $html .= "<h4 style='margin: 10px;'>Investigation Test</h4>";
               $html .= "</div>";
               foreach($investigationRequired as $key => $value){
                  $visit = date('d-m-Y', strtotime($visitDate[$key]));
                  $html .= "<div style='clear:both;'></div>";
                  $html .= "<div style='width:100%'>";
                  $html .= "<h3 style='margin: 10px;'>{$visit}</h3>";
                    if(json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                        $value = json_decode($value, true);
                        foreach(array_chunk($value, 3, true) as $chunkKey => $chunkValue){
                           $width = (100/3);
                           $html .= "<div style='width:{$width}%;float:left;'>";
                                 $html .= "<ul>";
                                 foreach($chunkValue as $ulKey => $ulValue){
                                    $ulKey = str_replace('_',' ',$ulKey);
                                    $html .= "<li>{$ulKey}";
                                       $html .= "<ul>";
                                       foreach($ulValue as $liChild => $liValue){
                                          if(is_array($liValue)){
                                             $liChild = str_replace('_',' ',$liChild);
                                             $html .= "<li>{$liChild}";
                                             $html .= "<ul>";
                                             if( isset($liValue['child']) && $liValue['child'] ){
                                                foreach($liValue['child'] as $lastKey => $lastValue){
                                                   $html .= "<li>{$lastValue}</li>";      
                                                }
                                             }
                                             $html .= "</ul>";
                                             $html .= "</li>";
                                             
                                          }else{
                                             $html .= "<li>{$liValue}</li>";
                                          }
                                       }
                                       $html .= "</ul>";
                                    $html .= "</li>";
                                 }
                                 $html .= "</ul>";
                           $html .= "</div>";
                        }
                    }
                  $html .= "</div>";
               }
               
               $html .= "</div>";
               echo $html;
            }
         ?>
            
         <div class="outerDiv">
            <div class="leftDiv" style=" width: 50%; float: left;">
               <p style="width:70%; font-size: 20px; margin-left: 20px; font-weight:bold; l vertical-align: text-top; height:50px;">Remarks</p>
            </div>
            <div class="rightDiv" style="width: 50%; float: right;">
               <p style="width:70%; border: 1px solid #333; padding:10px; float: right; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Doctor's Signature and Stamp</p>
            </div>
         </div>

         <div style="page-break-before: always;"></div>

         <p style="border-bottom:1px solid black;">
            Name:&nbsp;
            <b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;
            <b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;
            <b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: 
            <b><?php echo $details['gender']; ?></b>
         </p>

         <?php 
            foreach([ 'balance_disorders' =>  "Balance Disorders (संतुलन विकार)", 
                       'coordinatien' =>  "Coordination (समन्वय)"
                     ] as $key => $value){
                        echo tableHtml($patientInitialAssessment, $key, $value);
            }

            $checkBoxThead = [
               "Pain Scale" => [
                  "pain_scale" => ['no_pain', 'mild', 'moderate_severe', 'very_severe', 'worst_possible']
               ]
            ];

            foreach($checkBoxThead as $key => $value){
               foreach($value as $childKey => $childValue){
                  echo checkBoxTableHtml($patientInitialAssessment, $childKey, $childValue, $key);
               }
            }
            
            foreach([ 'diagnisis' =>  "Provisional Diagnosis/Final Diagnosis/Line of Treatment",
                       
                     ] as $key => $value){
                        echo tableHtml($patientInitialAssessment, $key, $value);
            }   
         ?>
            
         <div style="page-break-before: always;"></div>
             
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
                <?php
                   if(!empty($details['branch_logo'])) {
                   ?>
                <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
                <?php
                   } else { ?>
                <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?= base_url('public\uploads\Shuddhi-gram-LOGO.png') ?>" alt="logo">
                <?php
                   }
                   ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
                <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare_black.jpeg') ?>" >
                <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['address']; ?>, <?php echo $details['district']; ?>, <?php echo $details['state']; ?>-<?php echo $details['pin_code']; ?><br>PH.<?php echo $details['phone_number']; ?></p>
            </div>
         </div>
            
         <?php
            foreach([  'treatment' =>  "Treatment", 'poorav_karma' =>  "Poorva Karma (पूर्वा कर्म)", 'pradhan_karma' =>  "Pradhan Karma (प्रधान कर्म)",
                        'paschat_karma' =>  "Paschat Karma (पाश्चात् कर्म)", 'other_therapies' => "Other Therapies (अन्य उपचार)"
                        ] as $key => $value){
                        echo tableHtml($patientInitialAssessment, $key, $value);
            }
         ?>

         <div class="outerDiv">
            <div class="leftDiv" style=" width: 50%; float: left;">
               <p style="width:70%; float: left; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Doctor Signature</p>
            </div>
            <div class="rightDiv" style="width: 50%; float: right;">
               <p style="width:70%; border: 1px solid #333; float: right; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Patient Signature</p>
            </div>
         </div>

         <div style="page-break-before: always;"></div>         
            
         <p style="border-bottom:1px solid black;">
            Name:&nbsp;<b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;
            <b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;
            <b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: 
            <b><?php echo $details['gender']; ?></b>
         </p>
         <h5 style="text-align:center;">PATIENT CONSENT FORM FOR CASE REPORTS<br>(मामले की रिपोर्ट के लिए रोगी सहमति फॉर्म)</h5>
         <p style="line-height:23px;">For a patient's consent to publication of information about them in a journal<br>
            एक पत्रिका में उनके बारे में जानकारी के प्रकाशन के लिए एक रोगी की सहमति के लिए<br>
            Name of person described in article/लेख में वर्णित व्यक्ति का नाम_______________________<br>
            Subject matter of photograph or article/तस्वीर या लेख का विषय________________________<br>
            Title of article/लेख का शीर्षक______________________________<br>
            Medical practitioner or corresponding author/चिकित्सा व्यवसायी या संबंधित लेखक____________________<br>
            I___________________________[insert full name] give my consent for this information about MYSELF OR MY CHILD OR WARD MY RELATIVE [insert full name]:________________________________ relating to the subject matter above ("the Information") to appear in a journal article, or to be used for the purpose of research.
         </p>
         <h4 style="text-align:center; padding-top:-20px; padding-bottom:-20px;">Or (या)</h4>
         <p style="15px;">मैं____________________[पूरा नाम डालें] इसके लिए मेरी सहमति देता हूँ<br>
            मेरे या मेरे बच्चे या वार्ड के रिश्तेदार के बारे में जानकारी (पूरा डालें<br>
            नाम]:______________________________ उपरोक्त विषय वस्तु से संबंधित ("सूचना आयन")<br>
            एक जर्नल लेख में दिखाई देते हैं, या अनुसंधान के उद्देश्य के लिए उपयोग किए जाते हैं।
         </p>
         <p>I understand the following/मैं निम्नलिखित समझता हूँ</p>
         <p style="line-height:20px;">1. The Information will be published without my name/child's name/relatives name attached and every attempt will be made to ensure anonymity. I understand, however, that complete anonymity cannot be guaranteed. It is possible that somebody somewhere perhaps, for example, somebody who looked after me my child/relative, if I was in hospital, or a relative - may identify me.<br>
            2. The Information may be published in a jourmal which is read worldwide or an online journal. Journals are aimed mainly at health care professionals but may be seen by many non-doctors, including journalists.<br>
            3. The Information may be placed on a website.<br>
            4. I can withdraw my consent at any tme before online publication, but once the Information has been
            committed to publication it will not be possible to withdraw the consent.
         </p>
         <h4 style="text-align:center; padding-top:-20px; padding-bottom:-20px;">Or (या)</h4>
         <p style="line-height:20px; font-size: 15px;">सूचना मेरे नाम/बच्चे के नाम/रिश्तेदारों के नाम संलग्न किए बिना और प्रत्येक के बिना प्रकाशित की जाएगी
            गुमनामी सुनिश्चित करने का प्रयास किया जाएगा। हालाँकि, मैं समझता हूँ कि पूर्ण गुमनामी नहीं हो सकती
            गारंटी दी जाए। यह संभव है कि शायद कहीं कोई, उदाहरण के लिए, कोई व्यक्ति जिसने देखा हो
            मेरे बाद मेरा बच्चा/रिश्तेदार, अगर मैं अस्पताल में था, या कोई रिश्तेदार - मेरी पहचान कर सकता है।<br>
            2. सूचना को एक ऐसे जर्नल में प्रकाशित किया जा सकता है जिसे दुनिया भर में पढ़ा जाता है या एक ऑनलाइन जर्नल में। पत्रिकाओं मुख्य रूप से स्वास्थ्य देखभाल पेशेवरों के उद्देश्य से हैं, लेकिन कई गैर-डॉक्टरों द्वारा देखे जा सकते हैं, जिनमें शामिल हैं<br>
            3. सूचना को वेबसाइट पर डाला जा सकता है।<br>
            4. मैं ऑनलाइन प्रकाशन से पहले किसी भी समय अपनी सहमति वापस ले सकता हूं, लेकिन एक बार सूचना प्राप्त हो जाने के बाद प्रकाशन के लिए प्रतिबद्ध है तो सहमति वापस लेना संभव नहीं होगा।
         </p>
         <p style="font-size:15px; line-height: 20px;">Patient Signature/रोगी के हस्ताक्षर_______________________Date/तारीख______________________<br>
            Signature of requesting medical practitioner/health care worker/अनुरोध करने वाले चिकित्सक/स्वास्थ्य देखभाल कार्यकर्ता/के हस्ताक्षर<br>
            Medical Practitioner Signature/चिकित्सा व्यवसायी के हस्ताक्षर:____________Date/तारीख________________
         </p> 
         <div class="outerDiv">
            <div class="leftDiv" style=" width: 60%; float: left;">
               <p>Date:....................................... </p>
               <p>Signature(Hospital Authority)</p>
            </div>
            <div class="rightDiv" style="width: 35%; float: right;">
               <p>Signature(Patient/Guardian)</p>
               <p>Signature (MD/MS) </p>
            </div>
         </div>
         
         <div style="page-break-before: always;"></div>

         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($details['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?= base_url('public\uploads\Shuddhi-gram-LOGO.png') ?>" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare_black.jpeg') ?>" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['address']; ?>, <?php echo $details['district']; ?>, <?php echo $details['state']; ?>-<?php echo $details['pin_code']; ?><br>PH.<?php echo $details['phone_number']; ?>
            </div>
         </div>
         <div style="border-top:1px solid #000;"></div>

         <h3 style="text-align:center;">FEEDBACK FORM </h3>
         <p>Name:&nbsp;<b><?php echo $details['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $details['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $details['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $details['gender']; ?></b></p>
         <h4 style="padding:10px 0px -10px 0px;">Dear Sir/Madam,प्रिय महोदय/ महोदया</h4>
         <p style="font-size:15px;"> We want to know your opinion. We would appreciate if you would spare us a moment of your valuable time in providing: us your feedback regarding various aspects of medical care and hospitality that were extended to your stay here with us.</p>
         <p style="font-size:15px;">
            हम आपकी राय जानना चाहते हैं हम आप की सराहना करेंगे अगर आप हमें अपने मूल्यवान समय का एकक्षण देंगे जो हमें आपकी चिकित्सा, देखभाल और आतिथ्य के विभिन्न पहलुओं के बारे में आप की प्रतिक्रिया प्रदान करने में मदद करता है।
            जो हमारे यहाँ इलाज के दौरान अनुभव किया।
         </p>
         <?php 

            $feedBackTitle = [
                  'time_period' => 'Do you found,Time period spent on your assessment is sufficient or not?<br>आपकी जांच के लिए डॉक्टर के द्वारा दिया गया समय पर्याप्त है या नहीं ?',
                  'diagnosis_treatment' => 'Explained about diagnosis and treatment?<br>निदान और उपचार के बारे में समझाया ?',
                  'experience' => 'How is work experience of staff?<br>कर्मचारियों का कार्य अनुभव कैसा हैं ?',
                  'problem' => 'During your problem did employee or staff respond you on time or not?<br>जब आप अपनी समस्या बताते हैं, तो कर्मचारी ठीक से सुनते हैं ?',
                  'respect' => 'Did staff treat you with dignity and respect?<br>क्या कर्मचारी आप से गरिमा और सम्मान के साथ व्यवहार करते हैं ?',
                  'feel_during' => 'How would you feel during treatment?<br>ईलाज के दौरान आपने कैसा अनुभव किया ?',
                  'confidence' => 'Did you have confidence and trust in the staff?<br>क्या आप कर्मचारी के कार्य क्षमता से संतुष्ट हैं ?',
                  'change_dep' => 'What one thing would you change about the department?<br>इस विभाग में कोई एक भी ऐसी चीज जिस में आप सुधार चाहते हैं ?'
            ];
            
            $feedbackFormDetails = array_column($patientInitialAssessment, 'feedback_form');
            $feedbackFormHtml = [];
            if( array_filter($feedbackFormDetails) ){
               foreach($feedbackFormDetails as $key => $value){
                  if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                        $value = json_decode($value);
                        $i = 0;
                        foreach($value as $newKey => $newValue){
                           $feedbackFormHtml[strtotime($visitDate[$key])]['time'] = ['Visit', (isset($visitDate[$key])? date('d-m-Y', strtotime($visitDate[$key])): 'N/A' )];
                              $title = $feedBackTitle[$newKey]??'N/A';
                              if( empty($newValue) ){
                                 $newValue = 'N/A';
                              }
                              $feedbackFormHtml[strtotime($visitDate[$key])]['data'][$i] = [$title, $newValue];

            
                           $i++;
                        }
                  }
               }
            }

            if( $feedbackFormHtml ){
               $html = "<div style='margin-top: 10px;'>";
               // $html .= "<div style='color: white; background: black; padding: 0.5px'>";
               // $html .= "<h4 style='margin: 10px;'>About Details</h4>";
               // $html .= "</div>";
               $html .= "<table style='width:100%; text-align: center;'>";
               $html .= "<tbody>";
               foreach($feedbackFormHtml as $key => $value){
                  foreach($value as $detailKey => $detailValue){
                     $html .= '<tr>';
                     foreach ($detailValue as $timeKey => $timeValue) {
                        if( is_array($timeValue) ){
                           $html .= '<tr>';
                           foreach ($timeValue as $dataKey => $dataValue) {
                              $html .= "<td>{$dataValue}</td>";
                           }
                           $html .= '</tr>';
                        }else{
                           $html .= "<td style='background: #848484; color: white;'>{$timeValue}</td>";
                        }
                     }
                     $html .= '</tr>';
                  }
               }

               $html .= "<tbody>";
               $html .= "</table>";
               $html .= "</div>";
               echo $html;
            }
         ?>
         <br>
         <div class="outerDiv">
            <div class="leftDiv" style=" width: 60%; float: left;">
               <p>Date:....................................... </p>
               <p>Signature(Hospital Authority)</p>
            </div>
            <div class="rightDiv" style="width: 35%; float: right;">
               <p>Signature(Patient/Guardian)</p>
               <p>Signature (MD/MS) </p>
            </div>
         </div>
         

         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 9******************
            ****************************************************-->
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($details['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?= base_url('public\uploads\Shuddhi-gram-LOGO.png') ?>" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare_black.jpeg') ?>" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['address']; ?>, <?php echo $details['district']; ?>, <?php echo $details['state']; ?>-<?php echo $details['pin_code']; ?><br>PH.<?php echo $details['phone_number']; ?></p>
            </div>
         </div>
         <div style="border-top: 1px solid #000;">
         </div>
         <h3 style="text-align: center; padding:-10px 0px;">COVID-19 MANDATORY SELF DECLARATION</h3>
         <p style="font-size:14px; line-height:25px;">Name: <b><?php echo $details['patient']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
            Age: <b><?php echo $details['age']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
            Gender: <b><?php echo $details['gender']; ?></b><br>
            Address: <b><?php echo $details['patient_address']; ?>,<?php echo $details['patient_state']; ?>,<?php echo $details['patient_city']; ?>-<?php echo $details['patient_pincode']; ?></b><br>
            Contact Number: <b><?php //echo $details['contact_number']; ?></b>
         </p>
         <p style="font-size:12px; padding-top:-5px;"> Due to the ongoing and rapidly changing situation with the novel-corona virus (COVID-19), we are requiring all visitors to the Shuddhi Ayurveda Panchkarma Hospital ( A unit of Jeena Sikho Lifecare Ltd), Hospital to fill-out the self-declaration form below </p>
         <h4 style="padding:-10px 0px;" >Do you have any of the following flu-like symptoms ?</h4>
         <?php 


            $covidTitle = [
               'fever' => 'Fever(बुखार)',
               'cough' => 'Dry Cough(सूखी खाँसी)',
               'throat' => 'Sore Throat(गला खराब होना)',
               'diarrhea' => 'Diarrhea(दस्त)',
               'breathlessness' => 'Breathlessness(सांस फूलना)',
               'astha' => 'Asthma(दमा)',
               'other' => 'Remarks',
            ];

            $covidDetails = array_column($patientInitialAssessment, 'covid_self_declaration');
            $covidHtml = [];
            if( array_filter($covidDetails) ){
               foreach($covidDetails as $key => $value){
                  if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                        $value = json_decode($value);
                        $i = 0;
                        foreach($value as $newKey => $newValue){
                           $covidHtml[strtotime($visitDate[$key])]['time'] = ['Visit', (isset($visitDate[$key])? date('d-m-Y', strtotime($visitDate[$key])): 'N/A' )];
                              $title = $covidTitle[$newKey]??'N/A';
                              if( empty($newValue) ){
                                 $newValue = 'N/A';
                              }
                              $covidHtml[strtotime($visitDate[$key])]['data'][$i] = [$title, $newValue];

            
                           $i++;
                        }
                  }
               }
            }

            if( $covidHtml ){
               $html = "<div style='margin-top: 10px;'>";
               // $html .= "<div style='color: white; background: black; padding: 0.5px'>";
               // $html .= "<h4 style='margin: 10px;'>About Details</h4>";
               // $html .= "</div>";
               $html .= "<table style='width:100%; text-align: center;'>";
               $html .= "<tbody>";
               foreach($covidHtml as $key => $value){
                  foreach($value as $detailKey => $detailValue){
                     $html .= '<tr>';
                     foreach ($detailValue as $timeKey => $timeValue) {
                        if( is_array($timeValue) ){
                           $html .= '<tr>';
                           foreach ($timeValue as $dataKey => $dataValue) {
                              $html .= "<td>{$dataValue}</td>";
                           }
                           $html .= '</tr>';
                        }else{
                           $html .= "<td style='background: #848484; color: white;'>{$timeValue}</td>";
                        }
                     }
                     $html .= '</tr>';
                     
                  }
               }

               $html .= "<tbody>";
               $html .= "</table>";
               $html .= "</div>";
               echo $html;
            }

         ?>
         <?php 


            $dietTitle = [
               'internationally' => 'History of travel In the recent one month nationally and internationally?<br>',
               'contact_history' => 'Any contact history with a person who had returned from foreign country? If yes, please specify.<br>',
               'visit_perpose' => ' Purpose of your visit: For consultation,Patient attendant/other reason?<br>',
               'positive_patient' => 'Have you come in contact with the covid-19 positive patient in last one month?<br>',
               'crowded_market' => ' Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify.<br>',
               'immunity' => 'Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify.<br>',
               'aarogya_setu' => 'Kindly share your status of Aarogya Setu app? Red/Orange/Green.
                           Ihereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.',
            ];

            $dietDetails = array_column($patientInitialAssessment, 'diet_history_declaration');
            $dietHtml = [];
            if( array_filter($dietDetails) ){
               foreach($dietDetails as $key => $value){
                  if( json_decode($value) && json_last_error() == JSON_ERROR_NONE ){
                        $value = json_decode($value);
                        $i = 0;
                        foreach($value as $newKey => $newValue){
                           $dietHtml[strtotime($visitDate[$key])]['time'] = ['Visit', (isset($visitDate[$key])? date('d-m-Y', strtotime($visitDate[$key])): 'N/A' )];
                              $title = $dietTitle[$newKey]??'N/A';
                              if( empty($newValue) ){
                                 $newValue = 'N/A';
                              }
                              $dietHtml[strtotime($visitDate[$key])]['data'][$i] = [$title, $newValue];

            
                           $i++;
                        }
                  }
               }
            }

            if( $dietHtml ){
               $html = "<div style='margin-top: 10px;'>";
               $html .= "<div style='color: white; background: black; padding: 0.5px'>";
               $html .= "<h4 style='margin: 10px;'>COVID 19 Travel History</h4>";
               $html .= "</div>";
               $html .= "<table style='width:100%; text-align: center;'>";
               $html .= "<tbody>";
               foreach($dietHtml as $key => $value){
                  foreach($value as $detailKey => $detailValue){
                     $html .= '<tr>';
                     foreach ($detailValue as $timeKey => $timeValue) {
                        if( is_array($timeValue) ){
                           $html .= '<tr>';
                           foreach ($timeValue as $dataKey => $dataValue) {
                              $html .= "<td>{$dataValue}</td>";
                           }
                           $html .= '</tr>';
                        }else{
                           $html .= "<td style='background: #848484; color: white;'>{$timeValue}</td>";
                        }
                     }
                     $html .= '</tr>';
                     
                  }
               }

               $html .= "<tbody>";
               $html .= "</table>";
               $html .= "</div>";
               echo $html;
            }

         ?>
         <p >I hereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.
            "If I am an asymptomatic carrier or an undiagnosed patient with covid-19, Iknow it may endanger doctors and Hospital staff. It is my responsibility to take appropriate precaution and to follow the protocols prescribed by them. Ialso know that"
            I may get an infection from the clinic or form a doctor and Iwill take every precaution to prevent this from happening but
            Iwill not at all hold Doctors and clinic staff accountable if such infection occurs to me or my accompanying persons.
         </p>
         <div class="row">
            <h5 style="text-align: right;">Patient Signature</h5>
         </div>
         
         <div style="page-break-before: always;"></div>
         <div style='margin-top:10px;'>
            <div style='color: white; background: black; padding: .5px'>
               <h4 style='margin: 10px;'>Amount Sheet</h4>
            </div>
            <table style="width: 100%; text-align: center;">
               <tbody>
                  <tr>
                     <td style='height: 50px; text-transform: uppercase;'>Date</td>
                     <td style='height: 50px; text-transform: uppercase;'>Amount</td>
                     <td style='height: 50px; text-transform: uppercase;'> Discount (%age)</td>
                     <td style='height: 50px; text-transform: uppercase;'>REC Payment</td>
                     <td style='height: 50px; text-transform: uppercase;'>Payment Mode</td>
                  </tr>
                  <?php 
                     for($i = 0;$i < 10;$i++){
                        echo "<tr>";
                        for($j = 0;$j < 5;$j++){
                           echo "<td style='height: 50px;'></td>";
                        }

                        echo "</tr>";
                     }
                  ?> 
               </tbody>
            </table>
         </div>


      </div>
   </body>
</html>