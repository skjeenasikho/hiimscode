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
         strong{
         font-weight: 600;
         }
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
      <!--*************************************************
         *********cghs page no 1******************
         ****************************************************-->
      <div class="main-content">
         <div class="top_header" style="padding:-20px; margin:0px; border-bottom: 2px solid black;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <!--  -->
               <?php
                  if(!empty($patientcghs['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$patientcghs['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="public\uploads\Shuddhi-gram-LOGO.png" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare.jpeg" >
               <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;"><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?></p>
               <br>
            </div>
         </div>
         <div style="margin-top: 5px; background: #000; width:35%; margin-left:auto; margin-right:auto; border-radius:10px;">
            <h3 style="text-align: center;  color:#fff; line-height:1px; margin-bottom:6px; font-size:15px;">CONFIDENTIAL INFORMATION</h3>
         </div>
         <p style="font-size:13px; line-height:25px; ">
            Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            C/o / D/o / S/o:&nbsp;<b><?php echo $patientcghs['parent_name']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b><br>
            DOB_______________________
            Sex:&nbsp;<b><?php echo $patientcghs['gender']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Occupation:&nbsp;<b><?php echo $patientcghs['occupation']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Religion:&nbsp;<b><?php echo $patientcghs['religion']; ?></b><br>
            Blood Group:&nbsp;<b><?php echo $patientcghs['blood_group']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            DOM_________________________________
            Address:&nbsp;<b><?php echo $patientcghs['patient_address']; ?></b><br>
            City:&nbsp;<b><?php echo $patientcghs['patient_city']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            State:&nbsp;<b><?php echo $patientcghs['patient_state']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Pin Code:&nbsp;<b><?php echo $patientcghs['patient_pincode']; ?></b><br>
            Telephone:&nbsp;<b><?php //echo $patientcghs['contact_number']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            E-mail ID:&nbsp;<b><?php echo $patientcghs['email_address']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Marital Status:&nbsp;<b><?php echo $patientcghs['marital_status']; ?></b><br>
            Diet Pattern:<b><?php echo $patientcghs['diet_type']; ?></b> Addiction Habit:<?php
               $addicinfo=unserialize($patientcghs['addiction']);
                         foreach($addicinfo as $addicinfo1){
                         }
                         echo $addicinfo1;
                         ?>
         <h4 style="text-align: center; background-color:black; color:white; font: size:18px; padding:5px;"> INITIAL ASSESSMENT</h4>
         <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            OPD No.:&nbsp;<b><?php echo $patientcghs['opd_id']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Doctor:&nbsp;<b><?php echo $patientcghs['name']; ?></b>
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
               <td style="height: 25px;"><b><?php echo date("d-m-Y", strtotime($patientcghs['updated_at']));  ?></b></td>
               <td><b><?php echo $patientcghs['blood_pressure']; ?></b></td>
               <td><b><?php echo $patientcghs['pulse']; ?></b></td>
               <td><b><?php echo $patientcghs['spo2']; ?></b></td>
               <td><b><?php echo $patientcghs['sugar_level']; ?></b></td>
               <td><b><?php echo $patientcghs['weight']; ?></b></td>
               <td><b><?php echo $patientcghs['remark']; ?></b></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td style="height: 25px;"></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
         </table>
         <?php 
            //pre($patientInitialAssessment);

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

            function countTotalVisit($patientInitialAssessment){
                if( $patientInitialAssessment ){
                  $extraTr = "<tr>";
                  for($i = 0; $i <= count($patientInitialAssessment); $i++){
                    $extraTr .= "<td style='height: 20px;'></td>";
                  }
                  $extraTr .= "</tr>";
                  echo $extraTr;
                }
                
            }

         ?>
         <table style="width:100%; margin-top:5px;" >
            <?php 
              if( $table = headPart($patientInitialAssessment, 'tongue', 'Tongue(जीभ)') ){
                  $thead = '<tr>';
                  $thead .= "<td style=' color: white; background: black; width: 20%;' >Tongue(जीभ)</td>";
                  foreach($table['Tongue(जीभ)'] as $key => $value ){
                    $thead .= "<td style=' color: white; background: black;'>{$value}</td>";
                  }
                  echo $thead .= '</tr>';
                  $tbody = '<tr>';
                  $tbody .= "<td style='height: 30px' ></td>";
                  foreach($table['tbody'] as $key => $value ){
                    $tbody .= "<td>{$value}".count($patientInitialAssessment)."</td>";

                  }
                  echo $tbody .= '</tr>';
              }
              //countTotalVisit($patientInitialAssessment);

              if( $table = headPart($patientInitialAssessment, 'naadi', 'Naadi(नाडी)') ){
                  $thead = '<tr>';
                  $thead .= "<td style=' color: white; background: black; width: 20%;' >Naadi(नाडी)</td>";
                  //pre($table['Naadi(नाडी)']);
                  foreach($table['Naadi(नाडी)'] as $key => $value ){
                    $thead .= "<td style=' color: white; background: black;'>{$value}</td>";

                  }
                  echo $thead .= '</tr>';
                  
                  foreach($table['tbody'] as $key => $value ){
                    $key = ucfirst($key);
                    $tbody = '<tr>';
                    $tbody .= "<td style='height: 30px' >{$key}</td>";
                    foreach($value as $tdKey => $tdValue){
                        $tbody .= "<td>{$tdValue}</td>";
                    }
                    echo $tbody .= '</tr>';

                  }
                         
              } 
              countTotalVisit($patientInitialAssessment);
              
              if( $table = headPart($patientInitialAssessment, 'eye', 'Eyes(आँखें)') ){
                  $thead = '<tr>';
                  $thead .= "<td style=' color: white; background: black; width: 20%;' >Eyes(आँखें)</td>";
                  foreach($table['Eyes(आँखें)'] as $key => $value ){
                    $thead .= "<td style=' color: white; background: black;'>{$value}</td>";
                  }
                  echo $thead .= '</tr>';
                  $tbody = '<tr>';
                  $tbody .= "<td style='height: 30px' ></td>";
                  foreach($table['tbody'] as $key => $value ){
                    $tbody .= "<td>{$value}</td>";

                  }
                  echo $tbody .= '</tr>';
              }
              countTotalVisit($patientInitialAssessment);

              if( $table = headPart($patientInitialAssessment, 'nail', 'Nail(नाखून)') ){
                  $thead = '<tr>';
                  $thead .= "<td style=' color: white; background: black; width: 20%;' >Nail(नाखून)</td>";
                  foreach($table['Nail(नाखून)'] as $key => $value ){
                    $thead .= "<td style=' color: white; background: black;'>{$value}</td>";
                  }
                  echo $thead .= '</tr>';
                  $tbody = '<tr>';
                  $tbody .= "<td style='height: 30px' ></td>";
                  foreach($table['tbody'] as $key => $value ){
                    $tbody .= "<td>{$value}</td>";

                  }
                  echo $tbody .= '</tr>';
              }

              
              ?>
         </table>
         </p>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 2******************
            ****************************************************-->
         <div style="background: #000; width:90%; margin-left:auto; margin-right:auto; border-radius:10px; ">
            <h3 style="text-align: center;  color:#fff; font-size:30px; margin-bottom: 2px;">PATIENT'S FULL HISTORY</h3>
         </div>
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <p style="font-size:15px;">-सबसे पहले किस बीमारी से शुरूआत हुई थी? पहले कब कब बीमार पढ़ें थे! <br>
            - का बीमारी कौन से साल में हुई थी और उस समय कया उपचार किया गया? कौन से हॉस्पिटल सै उपचार हुआ था. <br>
            - कितनी फैमीकल वाली गोलियां अभी खा रहें हो? गोलियाँ के नाम और छितने साल से!<br>
            - आज तक कौन-कौन सी जादें करा चुके हो और कया Diagnose हुआ था? <br>
            - अतीत में कोई ऐसा घटना घटी हो जिसका जिंदगी पर वा हेल्थ पर गहरा असर पड़ा हो? <br><br>
            <?php 
              $patientFullHistory = array_column($patientInitialAssessment, 'patient_full_history');
              if( $patientFullHistory ){
                  $ul = "<div style='width: 100%'>";
                  foreach($patientFullHistory as $key => $value){
                    $visit = $key + 1;
                    $ul .= "<div style='border: 1px solid black; margin: 10px; padding: 10px;'>";
                    $ul .= "<h4>{$visit} Visit</h4>";
                    $ul .= "<div>{$value}</div>";
                    $ul .= "</div>";
                  }
                  echo $ul .= "</div>";
              }
            ?>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 3******************
            ****************************************************-->
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <p style="line-height:25px;">Family History :<b>Father Name:<?php echo $patientcghs['guardian_name']; ?>,PH.:<?php echo $patientcghs['guardian_mobile']; ?>/Mother Name:<?php echo $patientcghs['guardian_name2']; ?>,PH.:<?php echo $patientcghs['guardian_mobile2']; ?>/Spouse Name:<?php echo $patientcghs['spouse_name']; ?>,PH.:<?php echo $patientcghs['spouse_mobile']; ?></b><br>
            Surgery / Procedure History: 

            <?php 
                $sergicalProcidureHistory = array_column($patientInitialAssessment, 'surgical_procidure_history');
                if( $sergicalProcidureHistory ){
                  $ul = "<div style='width: 100%'>";
                  foreach($sergicalProcidureHistory as $key => $value){
                    $value = implode(', ',json_decode($value));
                    $visit = $key + 1;
                    $ul .= "<div style='display: flex;'><label>{$visit} Visit : </label><label><b>$value</b></label></div>";
                  }
                  echo $ul .= "</div>";
                }
            ?>

            
            <p>धरण/कोडी:</p> <?php
                $dharn = array_column($patientInitialAssessment, 'dharn');
                if( $dharn ){
                  $ul = "<div style='width: 100%'>";
                  foreach($dharn as $key => $value){
                    $visit = $key + 1;
                    $ul .= "<div style='display: flex;'><label>{$visit} Visit : </label><label><b>$value</b></label></div>";
                  }
                  echo $ul .= "</div>";
                } 
            ?>
            <br />

            
           
         <table>
            <tr>
               <td style='width: 10%;' >Visit</td>
               <td style='width: 25%; text-align:center; font-weight: bold;'>Symptoms</td>
               <td style='width: 25%; text-align:center; font-weight: bold;'>Duration</td>
               <td style='width: 20%; text-align:center; font-weight: bold;'>Improvement Scoring </td>
               <td style='width: 20%; text-align:center; font-weight: bold;'>Initial Score </td>
            </tr>

            <?php 
                  $chiefComplaint = array_column($patientInitialAssessment, 'chief_complaint');
                  if( $chiefComplaint ){
                     foreach($chiefComplaint as $key => $value){
                        $value = json_decode($value);
                        if( $value ){
                           $tr = "<tr>";
                           $visit = $key+1;
                           $tr .= "<td>{$visit}</td>";
                           foreach($value as $childKey => $childValue ){
                              $childValue = implode('<br /> ----- <br />', $childValue);
                              $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                           }
                           echo $tr .= "</tr>";
                        }

                     }
                  }    
            ?>
         </table>
         <h4 style="padding-bottom:-15px;">HISTORY OF PAST ILLNESS:</h4>
         <table style="width:100%;">
            <tr>
               <td style="width:10%;" >Visit</td>
               <td style="width:25%; height: 25px; text-align:center; font-weight: bold;">Disease</td>
               <td style="width:25%; text-align: center; font-weight: bold;">Duration </td>
               <td style="width:40%; text-align: center; font-weight: bold;">Treatment / Pathy / Indication उपचार / पैथी / संकेत</td>
            </tr>
            <?php 
                  $historyOfIllness = array_column($patientInitialAssessment, 'history_of_illness');
                  if( $historyOfIllness ){
                     foreach($historyOfIllness as $key => $value){
                        $value = json_decode($value);
                        if( $value ){
                           $tr = "<tr>";
                           $visit = $key+1;
                           $tr .= "<td>{$visit}</td>";
                           foreach($value as $childKey => $childValue ){
                              $childValue = implode('<br /> ----- <br />', $childValue);
                              $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                           }
                           echo $tr .= "</tr>";
                        }

                     }
                  }    
            ?>
         </table>
         <p>Gynaec/Obs History:</p>
         <?php 
                $gynaecHistory = array_column($patientInitialAssessment, 'gynaec_history');
                if( $gynaecHistory ){
                  $ul = "<div style='width: 100%'>";
                  foreach($gynaecHistory as $key => $value){
                    $value = implode(', ',json_decode($value));
                    $visit = $key + 1;
                    $ul .= "<div style='display: flex;'><label>{$visit} Visit : </label><label><b>$value</b></label></div>";
                  }
                  echo $ul .= "</div>";
                }
            ?>
         <div class="MainDiv" style="margin-top: 20px; ">
            <div style="float: left; width: 80%;">
               <u style="font-size:12px;"><b>GASTROENTEROLOGY/ DIGESTION/EXCREATORY SYSTEM</b></u>
               <br/>
               <table  style="border: none;">
               <?php 
                  $gastroenterology = array_column($patientInitialAssessment, 'gastroenterology');
                  if( $gastroenterology ){
                     foreach($gastroenterology as $key => $value ){
                        $value  = json_decode($value);
                        if($value){
                           $visit = $key + 1;
                           $tr = "<tr style='border: none; height: 20px'>";
                           $tr .= "<td style='border: none;'><b>{$visit} Visit</b></td>";
                           $tr .= "</tr>";
                           $tr .= "<tr style='border: none;'>";
                           foreach( $value as $childKey => $childValue ){
                              
                              $childValue = '&#x2713;';
                              $childKey = ucwords(str_replace('_', " ", $childKey));
                              $tr .= "<td style='border: none;'>{$childKey} <span style='font-size:15px;'>$childValue</span></td>";
                              

                           }
                           $tr .= '</tr>';
                           echo $tr .= '</tr>';
                        }
                     }

                  }
               ?>
               </table>
               <br/>
               <u style="font-size:12px;"><b>Pulmonary System/cardiac System</b></u><br>
               <br/>
               <table style="border: none;">
               <?php 
                  $pulmonarySystem = array_column($patientInitialAssessment, 'pulmonary_system');
                  if( $pulmonarySystem ){
                     foreach($pulmonarySystem as $key => $value ){
                        $value  = json_decode($value);
                        if($value){
                           $visit = $key + 1;
                           $tr = "<tr style='border: none; height: 20px'>";
                           $tr .= "<td style='border: none;'><b>{$visit} Visit</b></td>";
                           $tr .= "</tr>";
                           $tr .= "<tr style='border: none;'>";
                           foreach( $value as $childKey => $childValue ){
                              
                              $childValue = '&#x2713;';
                              $childKey = ucwords(str_replace('_', " ", $childKey));
                              $tr .= "<td style='border: none;'>{$childKey} <span style='font-size:15px;'>$childValue</span></td>";
                              

                           }
                           $tr .= '</tr>';
                           echo $tr .= '</tr>';
                        }
                     }

                  }
               ?>
               </table>
               <br/>
               <u style="font-size:12px;"><b>Dermatological Examination</b></u>
               <br/>
               <table style="border: none;">
               <?php 
                  $dermatological = array_column($patientInitialAssessment, 'dermatological');
                  if( $dermatological ){
                     foreach($dermatological as $key => $value ){
                        $value  = json_decode($value);
                        if($value){
                           $visit = $key + 1;
                           $tr = "<tr style='border: none; height: 20px'>";
                           $tr .= "<td style='border: none;'><b>{$visit} Visit</b></td>";
                           $tr .= "</tr>";
                           $tr .= "<tr style='border: none;'>";
                           foreach( $value as $childKey => $childValue ){
                              
                              $childValue = '&#x2713;';
                              $childKey = ucwords(str_replace('_', " ", $childKey));
                              $tr .= "<td style='border: none;'>{$childKey} <span style='font-size:15px;'>$childValue</span></td>";
                              

                           }
                           $tr .= '</tr>';
                           echo $tr .= '</tr>';
                        }
                     }

                  }
               ?>
               </table>
               <br/>
               
               <u style="font-size:12px;"><b>Nervous System Examination</b></u>
               <br/>
               <table style="border: none;">
               <?php 
                  $nervousSystem = array_column($patientInitialAssessment, 'nervous_system');
                  if( $nervousSystem ){
                     foreach($nervousSystem as $key => $value ){
                        $value  = json_decode($value);
                        if($value){
                           $visit = $key + 1;
                           $tr = "<tr style='border: none; height: 20px'>";
                           $tr .= "<td style='border: none;'><b>{$visit} Visit</b></td>";
                           $tr .= "</tr>";
                           $tr .= "<tr style='border: none;'>";
                           foreach( $value as $childKey => $childValue ){
                              
                              $childValue = '&#x2713;';
                              $childKey = ucwords(str_replace('_', " ", $childKey));
                              $tr .= "<td style='border: none;'>{$childKey} <span style='font-size:15px;'>$childValue</span></td>";
                              

                           }
                           $tr .= '</tr>';
                           echo $tr .= '</tr>';
                        }
                     }

                  }
               ?>
               </table>
               <br/>


               
            </div>
         </div>
         <h4 style="padding-top: -15px; padding-bottom:-15px;">INVESTIGATION (Blood / Urine Culture)</h4>
         <table style="width:100%;">
            <tr>
               <th style="width: 10%; height: 20px;">Visit</th>
               <th style="width: 45%; height: 20px;">Investigation</th>
               <th style="width: 45%; height: 20px;">Visit </th>
            </tr>
            <?php 
               $investigation = array_column($patientInitialAssessment, 'investigation');
               if( $investigation ){
                  foreach($investigation as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $childValue = implode('<br /> ----- <br />', $childValue);
                           $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
         ?>
         </table>
         <br>
         <table style="width: 100%;">
            <tr>
               <th style="width:10%">Visit</th>
               <th style="width:30%">RADIOLOGY</th>
               <th>FINDINGS</th>
            </tr>
            <?php 
               $ragiologyFinding = array_column($patientInitialAssessment, 'ragiology_finding');
               if( $ragiologyFinding ){
                  foreach($ragiologyFinding as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $childValue = implode('<br /> ----- <br />', array_filter($childValue));
                           $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
         ?>
         </table>
         <br>
         <table style="width: 100%;">
            <tr>
               <th style="width:10%">Visit</th>
               <th style="width:30%">Provisional Diagnosis</th>
               <th>Final Diagnosis</th>
               <th>Line of Treatment</th>
            </tr>
            <?php 
               $diagnisis = array_column($patientInitialAssessment, 'diagnisis');
               if( $diagnisis ){
                  foreach($diagnisis as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
         ?>
         </table>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 4******************
            ****************************************************-->
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <u>Functional Evaluation:</u>
         <div class="MainDiv">
            <div style="float: left; width: 45%;">
               <h4><u>Balance disorders</u> </h4>
               <table style="width:100%; font-size: 12px;">
                  <tr>
                     <th >Visit</th>
                     <th style="width:40%">Sitting</th>
                     <th>Standing</th>
                  </tr>
                  <?php 
                     $balanceDisorders = array_column($patientInitialAssessment, 'balance_disorders');
                     if( $balanceDisorders ){
                        foreach($balanceDisorders as $key => $value){
                           $value = json_decode($value);
                           if( $value ){
                              $tr = "<tr>";
                              $visit = $key+1;
                              $tr .= "<td>{$visit}</td>";
                              foreach($value as $childKey => $childValue ){
                                 $childValue = ucwords(str_replace("_", " ", $childValue));
                                 $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";

                              }
                              echo $tr .= "</tr>";
                           }

                        }
                     }    
                  ?>
                  
               </table>
               <br><br>
               
            </div>
            <div class="form-group background-design" width="100%">
               
               <div class="row">
                  <div class="col-md-8">
                     <div class="form-group">
                        <label for="pain_scale" class="col-md-8 control-label"><b>Pain Scale:</b></label>
                        <table width="100%">
                            <tbody>
                              <tr>
                                 <td>Visit</td>
                                 <td>0 (No Pain)</td>
                                 <td>1-3 (Mild)</td>
                                 <td>4-6 (Moderate Severe)</td>
                                 <td>7-9 (Very Severe)</td>
                                 <td>10 (Worst Possible)</td>
                              </tr>
                              <?php 
                                 $painScale = array_column($patientInitialAssessment, 'pain_scale');
                                 foreach($painScale as $key => $value ){
                                    $value = json_decode($value);
                                    $visit = $key + 1;
                                    $tr = '<tr>';
                                    $tr .= "<td>{$visit}</td>";
                                    $tr .= (!empty($value->no_pain))?"<td><center><b>&#x2713;</b></center></td>":'<td><center><b>&#xd7;</b></center></td>';
                                    $tr .= (!empty($value->mild))?"<td><center><b>&#x2713;</b></center></td>":'<td><center><b>&#xd7;</b></center></td>';
                                    $tr .= (!empty($value->moderate) || !empty($value->severe) )?"<td><center><b>&#x2713;</b><center></td>":'<td></center><b>&#xd7;</b></center></td>';
                                    $tr .= (!empty($value->very_sever))?"<td><center><b>&#x2713;</b></center></td>":'<td><center><b>&#xd7;</b></center></td>';
                                    $tr .= (!empty($value->worst_posible))?"<td><center><b>&#x2713;</b></center></td>":'<td><center><b>&#xd7;</b></center></td>'; 
                                    echo $tr .= '</tr>';
                                 }
                                 
                              ?>
                            </tbody>                           
                        </table>
                     </div>
                  </div>
               </div>
            </div>
            <div style="width: 100%; display: flex;">
               <table style="width: 100%; border: none;">
                  <tr>
                     <td style="width: 60%; border: none;">
                           <h4 style="text-align:center;"><u>Coordination</u></h4>
                           <table >
                              <tbody>
                                 <tr>
                                    <td>Visit</td>
                                    <td colspan="2" >UPPER LIMBS</td>
                                    <td colspan="2">LOWER LIMBS</td>
                                 </tr>
                                 <tr>
                                    <td></td>
                                    <td>Left</td>
                                    <td>Right</td>
                                    <td>Left</td>
                                    <td>Right</td>
                                    <td>Comments</td>
                                 </tr>
                                 <?php 
                                 $balanceDisorders = array_column($patientInitialAssessment, 'coordinatien'); 
                                 if($balanceDisorders){
                                    foreach($balanceDisorders as $key => $value){
                                       $visit = $key + 1; 
                                       $value = json_decode($value);?>
                                       <tr>
                                          <td><?= $visit ?></td>
                                          <td><?= ucwords(str_replace("_", " ",$value->left_upper_limbs)) ?></td>
                                          <td><?= ucwords(str_replace("_", " ",$value->right_upper_limbs)) ?></td>
                                          <td><?= ucwords(str_replace("_", " ",$value->left_lower_limbs)) ?></td>
                                          <td><?= ucwords(str_replace("_", " ",$value->right_lower_limbs)) ?></td>
                                          <td><?= ucwords(str_replace("_", " ",$value->comment)) ?></td>
                                       </tr>
                                    
                                 <?php   } 
                                 }
                                 ?>
                              </tbody>
                           </table>
                     </td>
                     <td style="width: 40%; border: none;">
                        <img height="300px" src="<?= base_url('public/uploads/assesment.jpg') ?>">
                     </td>
                  </tr>
               </table> 
            </div>
         </div>
         <div style="page-break-before: always;"></div>
         <table style="width:100%;">
            <tr>
               <td style="text-align:center; background-color: #444544; color: white;"colspan="5">PANCHKARMA TREATMENT PLAN</td>
            </tr>
            <tr>
               <td style="text-align:center; background-color: #444544; color: white;" colspan="5">POORVA KARMA</td>
            </tr>
            <tr>
               <td style="width:5%;">Visit</td>
               <td style="width:30%;" >Days Medicine/Treatment </td>
               <td style="width:20%;">Benefits, Risk </td>
               <td style="width:30%;">Next follow up advice</td>
               <td style="width:15%;">Next follow up date</td>
            </tr>
            <?php 
               $pooravKarma = array_column($patientInitialAssessment, 'poorav_karma');
               if( $pooravKarma ){
                  foreach($pooravKarma as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
            <tr>
               <td style="text-align:center; background-color: #444544; color: white;" colspan="5">PRADHAN KARMA</td>
            </tr>
            <tr>
               <td style="width:5%;  text-align:center;">Visit</td>
               <td style="width:30%; text-align:center;" >Days Medicine/Treatment </td>
               <td style="width:20%; text-align:center;">Benefits, Risk </td>
               <td style="width:30%; text-align:center;">Next follow up advice</td>
               <td style="width:15%; text-align:center;">Next follow up date</td>
            </tr>
            <?php 
               $pooravKarma = array_column($patientInitialAssessment, 'poorav_karma');
               if( $pooravKarma ){
                  foreach($pooravKarma as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
            <tr>
               <td style="text-align:center; background-color: #444544; color: white;" colspan="5">PASCHAT KARMA</td>
            </tr>
            <tr>
               <td style="width:5%;  text-align:center;">Visit</td>
               <td style="text-align:center;" colspan="2" >Days Medicine/Treatment </td>
               <td style="text-align:center;" colspan="2">Benefits, Risk </td>
            </tr>
            <?php 
               $paschatKarma = array_column($patientInitialAssessment, 'paschat_karma');
               if( $paschatKarma ){
                  foreach($paschatKarma as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                           $tr .= "<td style='height: 30px; text-align:center;' colspan='2'>{$childValue}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
             <tr>
               <td style="text-align:center; background-color: #444544; color: white;" colspan="5">PANCH KARMA</td>
            </tr>
            <tr>
               <td style="width:5%;  text-align:center;">Visit</td>
               <td style=" text-align:center;">Therapy</td>
               <td style="text-align:center;"  >Duration </td>
               <td style="text-align:center;" >Daily/Alternate/No of days </td>
               <td style="text-align:center;" >Therapist</td>
            </tr>
            <?php 
               $panchKarma = array_column($patientInitialAssessment, 'panchkarma');
               if( $panchKarma ){
                  foreach($panchKarma as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        unset($value->ids);
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $childKey => $childValue ){
                              $childValue = implode('<br /> ----- <br />', array_filter($childValue));
                              $tr .= "<td style='height: 30px; text-align:center;'>{$childValue}</td>";
                           
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
         </table>
         <h5 style="padding-top: -15px;"></h5>
         <!--*************************************************
            *********cghs page no 5******************
            ****************************************************-->
         <h2 style="text-align:center;">TREATMENT:</h2>
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <table style="width:100%;">
            <tr>
               <td style="width:5%; text-align:center;">Visit</td>
               <td style="width:30%; text-align:center;" >Medicine </td>
               <td style="width:10%; text-align:center;">QTY </td>
               <td style="width:30%; text-align:center;">Dosage</td>
               <td style="width:15%; text-align:center;">Frequency</td>
               <td style="width:25%; text-align:center;">Days</td>
            </tr>
            <?php 
               $treatment = array_column($patientInitialAssessment, 'treatment');
               if( $treatment ){
                  foreach($treatment as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        unset($value->ids);
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $keyChild => $valueChild){    
                           $valueChild = implode(' <br /> ----- <br />', $valueChild);
                           $tr .= "<td style='height: 30px; text-align:center;'>{$valueChild}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
         </table>
         <br>
         <h2 style="text-align:center;">Diagnosis:</h2>
         <table style="width:100%;">
            <tr>
               <td style="width: 5%; text-align:center;">Visit</td>
               <td style="text-align:center;">Diagnosis</td>
               <td style="text-align:center;" >Sub Diagnosis</td>
            </tr>
            <?php 
               $diagnosis = array_column($patientInitialAssessment, 'diagnosis');
               if( $diagnosis ){
                  foreach($diagnosis as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        unset($value->ids_parent);
                        unset($value->ids_child);
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $keyChild => $valueChild){    
                           $valueChild = implode(' <br /> ----- <br />', $valueChild);
                           $tr .= "<td style='height: 30px; text-align:center;'>{$valueChild}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
         </table>
         <br>
         <h5 style="padding-top: -15px;"></h5>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 6******************
            ****************************************************-->
         <h2 style="text-align:center;">DIET HISTORY</h2>
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Gender: <b><?php echo $patientcghs['gender']; ?></b></p>
         <table style="width:100%;">
            <tr>
               <td style="width:5%;">Visit</td>
               <td style="text-align:center;">Date </td>
               <td style="text-align:center;" >Diet Detail </td>
            </tr>
            <?php 
               $dietHistory = array_column($patientInitialAssessment, 'diet_history');
               if( $dietHistory ){
                  foreach($dietHistory as $key => $value){
                     $value = json_decode($value);
                     if( $value ){
                        $tr = "<tr>";
                        $visit = $key+1;
                        $tr .= "<td style='text-align:center;'>{$visit}</td>";
                        foreach($value as $keyChild => $valueChild){
                           $valueChild = implode('<br /> ----- <br />', $valueChild);
                           $tr .= "<td style='height: 30px; text-align:center;'>{$valueChild}</td>";
                        }
                        echo $tr .= "</tr>";
                     }

                  }
               }    
            ?>
         </table>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 7******************
            ****************************************************-->
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($patientcghs['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$patientcghs['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="public\uploads\Shuddhi-gram-LOGO.png" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare.jpeg" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?></p>
            </div>
         </div>
         <h2 style="text-align: center; margin-bottom:-10px; ">Nutritional Assessment Form</h2>
         <h4 style="font-weight: bold; margin-top: -35px;">I. Identifying Information </h4>
         <div style="padding:-20px 0px -10px 20px;">
            <p>Full Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Date :________________________</p>
            <p>UHID NO: <b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
               Age: <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
               Sex: <b><?php echo $patientcghs['gender']; ?></b>
            </p>
         </div>
         <!--  Hindu Muslim <input type="checkbox">&nbsp;&nbsp;
            Christian  <input type="checkbox">&nbsp;&nbsp;&nbsp;
            Sikh  <input type="checkbox">&nbsp;&nbsp;&nbsp;
            Jain  <input type="checkbox">&nbsp;&nbsp;&nbsp;
            Tribe  <input type="checkbox">&nbsp;&nbsp;&nbsp;
            Other: -<input type="checkbox"></p> -->
         <p>Referring Clinician:<b><?php echo $patientcghs['referring_clinician']; ?></b></p>
         <p>Reason(s) For Visit:<b><?php echo $patientcghs['reason']; ?></b></p>
         <h4>II. Medical History (please give full details)</h4>
         <div class="outerDiv" style="padding-top:-25px;">
            <div class="leftdiv" style="width: 100%; float: left; padding-left:20px;">
               <?php
                  $medicalHistory = headPart($patientInitialAssessment, 'medical_history', 'medical_history');
                  $medicalHistoryArray = [];
                  if( $medicalHistory ){
                     foreach($medicalHistory['tbody'] as $key => $value){
                           $medicalHistoryArray[$key] = implode(', ',$value);
                     }
                  }
               ?>
                <ul>
                  <li>Diabetes : <?= $medicalHistoryArray['diabetes'] ?></li>
                  <li>HTN : <?= $medicalHistoryArray['htn'] ?></li>
                  <li>CAD : <?= $medicalHistoryArray['cad'] ?></li>
                  <li>THYROID : <?= $medicalHistoryArray['thyroid'] ?></li>
                  <li>MENTRUAL : <?= $medicalHistoryArray['MENTRUAL'] ?></li>
                </ul>
            </div>
         </div>
         <?php
            $aboutPatient = headPart($patientInitialAssessment, 'about_patient', 'about_patient');
            $aboutPatientArray = [];
            if( $aboutPatient ){
               foreach($aboutPatient['tbody'] as $key => $value){
                     $aboutPatientArray[$key] = implode(', ',$value);
               }
            }
         ?>
         <p style="line-height: 18px; padding-top:-10px; margin-bottom: -2px;">Are you allergic to any food or drink? <br/>
            <b><?= $aboutPatientArray['allergic'] ?></b><br />
            Do you take any vitamins, minerals and/or food supplements? <br />
            <b><?= $aboutPatientArray['vitamins'] ?></b><br />
            Have you had any major injuries, hospitalizations, or operations? <br />
            <b><?= $aboutPatientArray['injuries'] ?></b><br />
            Do you have any chronic illnesses? <br />
            <b><?= $aboutPatientArray['chronic_illnesses'] ?></b><br />
            Do you take any medications on a regular basis? <b><?php echo $patientcghs['medications']; ?></b><br />
            <b><?= $aboutPatientArray['medications'] ?></b><br />
            <b>Please explain about</b>
         </p>
         <ul style="list-style-type:circle; font-size: 12px; margin-top: -10px;">
            <li>Appetite : <b><?= $aboutPatientArray['appetite'] ?></b></li>
            <li>Food habits : <b><?= $aboutPatientArray['food_habits'] ?></b></li>
            <li>Daily working hours : <b><?= $aboutPatientArray['daily_working_hours'] ?></b></li>
            <li>Exercise : <b><?= $aboutPatientArray['exercise'] ?></b></li>
            <li>Job profile : <b><?= $aboutPatientArray['job_profile'] ?></b></li>
            <li>Height : <b><?= $aboutPatientArray['height'] ?></b></li>
            <li>Weight : <b><?= $aboutPatientArray['weight']; ?></b></li>
         </ul>
         <p style="line-height: 18px; padding-top:-10px;"> Have you ever been diagnosed or do you suffer from anxiety?<br>
            <b><?= $aboutPatientArray['anxiety']; ?></b><br>
            Have you ever been diagnosed or do you suffer from depression? <br />
            <b><?= $aboutPatientArray['depression']; ?></b><br>
            Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating?<br />
            <b><?= $aboutPatientArray['binge_eating']; ?></b><br>
         </p>
         <div class="outerDiv">
            <div class="leftDiv" style=" width: 50%; float: left;">
               <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Doctor Signature</p>
            </div>
            <div class="rightDiv" style="width: 50%; float: right;">
               <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Patient Signature</p>
            </div>
         </div>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 8******************
            ****************************************************-->
         <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <h5 style="text-align:center;">PATIENT CONSENT FORM FOR CASE REPORTS<br>(मामले की रिपोर्ट के लिए रोगी सहमति फॉर्म)</h5>
         <p style="line-height:23px;">For a paticnt's consent to publication of information about them in a journal<br>
            एक पत्रिका में उनके बारे में जानकारी के प्रकाशन के लिए एक रोगी की सहमति के लिए<br>
            Name of person described in article/लेख में वर्णित व्यक्ति का नाम_______________________<br>
            Subject matter of photograph or article/तस्वीर या लेख का विषय________________________<br>
            Title ofarticle/लेख का शीर्षक______________________________<br>
            Medical practitioner or corresponding author/चिकित्सा व्यवसायी या संबंधित लेखक____________________<br>
            I___________________________[insert full name] give my consent for this<br>
            information about MYSELF OR MY CHILD OR WARDMY RELATIVE (insert full<br>
            name]:________________________________ relating to the subject matter above ("the Informat ion") to<br>
            appear in a journal article, or to be used for the purpose of research.
         </p>
         <h4 style="text-align:center; padding-top:-20px; padding-bottom:-20px;">Or (या)</h4>
         <p style="15px;">मैं____________________[पूरा नाम डालें] इसके लिए मेरी सहमति दें<br>
            मेरे या मेरे बच्चे या वार्ड के रिश्तेदार के बारे में जानकारी (पूरा डालें<br>
            नाम]:______________________________ उपरोक्त विषय वस्तु से संबंधित ("सूचना आयन")<br>
            एक जर्नल लेख में दिखाई देते हैं, या अनुसंधान के उद्देश्य के लिए उपयोग किए जाते हैं।
         </p>
         <p>I understand the following/मैं निम्नलिखित समझता हूँ</p>
         <p style="line-height:20px;">1. The Information will be published without my name/child's name/relatives name attached and every attempt will be made to ensure anonymity. I understand, however, that complete anonymity cannot be guaranteed. It is possible that somebody somewhere perhaps, for example, somebYdy who looked after me my child/relative, ifI was in hospital, or a relative - may identify me.<br>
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
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 9******************
            ****************************************************-->
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($patientcghs['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$patientcghs['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="public\uploads\Shuddhi-gram-LOGO.png" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?></p>
            </div>
         </div>
         <div style="border-top: 1px solid #000;">
         </div>
         <h3 style="text-align: center; padding:-10px 0px;">COVID-19 MANDATORY SELF DECLARATION</h3>
         <p style="font-size:14px; line-height:25px;">Name: <b><?php echo $patientcghs['patient']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
            Age: <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
            Gender: <b><?php echo $patientcghs['gender']; ?></b><br>
            Address: <b><?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b><br>
            Contact Number: <b><?php //echo $patientcghs['contact_number']; ?></b>
         </p>
         <p style="font-size:12px; padding-top:-5px;"> Due to the ongoing and rapidly changing situation with the novel-corona virus (COVID-19), we are requiring all visitors to the Shuddhi Ayurveda Panchkarma Hospital ( A unit of Jeena Sikho Lifecare Ltd), Hospital to fill-out the self-declaration form below </p>
         <h4 style="padding:-10px 0px;" >Do you have any of the following flu-like symptoms ?</h4>
         <?php 
            $covidSelfDeclaration = headPart($patientInitialAssessment, 'covid_self_declaration', 'covid_self_declaration');
            $covidSelfDeclarationArray = [];
            if( $covidSelfDeclaration ){
               foreach($covidSelfDeclaration['tbody'] as $key => $value){
                  $covidSelfDeclarationArray[$key] = implode(', ',$value);
               }
            }
         ?>
         <table style="width:70%; font-size: 12px; line-height:15px; color:#35353a; ">
            <tr >
               <td>Fever(बुखार)</td>
               <td ><b><?= $covidSelfDeclarationArray['fever'] ?></b></td>
            </tr>
            <tr>
               <td>Dry Cough(सूखी खाँसी)</td>
               <td ><b><?= $covidSelfDeclarationArray['cough'] ?></b></td>
            </tr>
            <tr>
               <td>Sore Throat(गला खराब होना)</td>
               <td ><b><?= $covidSelfDeclarationArray['throat'] ?></b></td>
            </tr>
            <tr>
               <td>Diarrhea(दस्त)</td>
               <td ><b><?= $covidSelfDeclarationArray['diarrhea'] ?></b></td>
            </tr>
            <tr>
               <td>Breathlessness(सांस फूलना)</td>
               <td ><b><?= $covidSelfDeclarationArray['breathlessness'] ?></b></td>
            </tr>
            <tr>
               <td>Asthma(दमा)</td>
               <td ><b><?= $covidSelfDeclarationArray['astha'] ?></b></td>
            </tr>
            <tr>
               <td>Other : Please specify(अन्य (कृपया निर्दिष्ट करें)</td>
               <td ><b><?= $covidSelfDeclarationArray['other'] ?></b></td>
            </tr>
         </table>
         <?php 
         $dietHistoryDeclaration = headPart($patientInitialAssessment, 'diet_history_declaration', 'diet_history_declaration');
            $dietHistoryDeclarationArray = [];
            if( $dietHistoryDeclaration ){
               foreach($dietHistoryDeclaration['tbody'] as $key => $value){
                  $tr = "<ul>";
                  foreach( $value as $childKey => $childValue ){
                     $tr .= "<li>{$childValue}</li>";
                  }
                  $tr .= "</ul>";
                  $dietHistoryDeclarationArray[$key] = $tr;
               }
            }
         ?>
         <p>• History of travel In the recent one month nationally and internationally?<br>
            <?= $dietHistoryDeclarationArray['internationally']; ?>
         </p>
         <p>• Any contact history with a person who had returned from foreign country? If yes, please specify.<br>
         <?= $dietHistoryDeclarationArray['contact_history']; ?>
         </p>
         <p>•  Purpose of your visit: For consultation,Patient attendant/other reason?<br>
         <?= $dietHistoryDeclarationArray['visit_perpose']; ?>
         </p>
         <p>• Have you come in contact with the covid-19 positive patient in last one month?<br>
         <?= $dietHistoryDeclarationArray['positive_patient']; ?>
         </p>
         <p> • Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify.<br>
         <?= $dietHistoryDeclarationArray['crowded_market']; ?>
         </p>
         <p>• Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify.<br>
         <?= $dietHistoryDeclarationArray['immunity']; ?>
         </p>
         <p>• Kindly share your status of Aarogya Setu app? Red/Orange/Green.
            Ihereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.<br>
            <?= $dietHistoryDeclarationArray['aarogya_setu']; ?>
         </p>
         <p >I hereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.
            "If I am an asymptomatic carrier or an undiagnosed patient with covid-19, Iknow it may endanger doctors and Hospital staff. It is my responsibility to take appropriate precaution and to follow the protocols prescribed by them. Ialso know that"
            I may get an infection from the clinic or form a doctor and Iwill take every precaution to prevent this from happening but
            Iwill not at all hold Doctors and clinic staff accountable if such infection occurs to me or my accompanying persons.
         </p>
         <div class="row">
            <h5 style="text-align: right;">Patient Signature</h5>
         </div>
         <div style="page-break-before: always;"></div>
         <!--*************************************************
            *********cghs page no 10******************
            ****************************************************-->
         <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
            <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
               <?php
                  if(!empty($patientcghs['branch_logo'])) {
                  ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$patientcghs['branch_logo']; ?>" alt="logo">
               <?php
                  } else { ?>
               <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="public\uploads\Shuddhi-gram-LOGO.png" alt="logo">
               <?php
                  }
                  ?>
            </div>
            <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
               <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
               <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
            </div>
         </div>
         <div style="border-top:1px solid #000;">
         </div>
         <h3 style="text-align:center;">FEEDBACK FORM </h3>
         <p>Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['opd_uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
         <h4 style="padding:10px 0px -10px 0px;">Dear Sir/Madam,प्रिय महोदय/ महोदया</h4>
         <p style="font-size:15px;"> We want to know your opinion. We would appreciate if you would spare us a moment of your valuable time in providing: us your feedback regarding various aspects of medical care and hospitality that were extended to your stay here with us.</p>
         <p style="font-size:15px;">
            हम आपकी राय जानना चाहते हैं हम आप की सराहना करेंगे अगर आप हमें अपने मूल्यवान समय का एकक्षण देंगे जो हमें आपकी चिकित्सा, देखभाल और आतिथ्य के विभिन्न पहलुओं के बारे में आप की प्रतिक्रिया प्रदान करने में मदद करता है।
            जो हमारे यहाँ इलाज के दौरान अनुभव किया।
         </p>
         <?php 
         $feedbackForm = headPart($patientInitialAssessment, 'feedback_form', 'feedback_form');
            $feedbackFormArray = [];
            if( $feedbackForm ){
               foreach($feedbackForm['tbody'] as $key => $value){
                     $feedbackFormArray[$key] = implode(', ',$value);
               }
            }
         ?>
         <table style="width:100%; font-size:13px; line-height: 20px; ">
            <tr>
               <th >S.No</th>
               <th>Services/सेवाएं</th>
               <th>Good/अचछा,yes/हाँ<br>Not Good/अच्छा नहीं,No/नहीं</th>
            </tr>
            <tr>
               <td style="text-align: center;">1.</td>
               <td>Do you found,Time period spent on your assessment is sufficient or not?<br>आपकी जांच के लिए डॉक्टर के द्वारा दिया गया समय पर्याप्त है या नहीं ?</td>
               <td><b><?php echo $feedbackFormArray['time_period']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">2.</td>
               <td>Explained about diagnosis and treatment?<br>निदान और उपचार के बारे में समझाया ?</td>
               <td><b><?php echo $feedbackFormArray['diagnosis_treatment']; ?></b></td>
            <tr>
               <td style="text-align: center;">3.</td>
               <td>How is work experience of staff?<br>कर्मचारियों का कार्य अनुभव कैसा हैं ?</td>
               <td><b><?php echo $feedbackFormArray['experience']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">4.</td>
               <td>During your problem did employee or staff respond you on time or not?<br>जब आप अपनी समस्या बताते हैं, तो कर्मचारी ठीक से सुनते हैं ?</td>
               <td><b><?php echo $feedbackFormArray['problem']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">5.</td>
               <td>Did staff treat you with dignity and respect?<br>क्या कर्मचारी आप से गरिमा और सम्मान के साथ व्यवहार करते हैं ?</td>
               <td><b><?php echo $feedbackFormArray['respect']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">6.</td>
               <td>How would you feel during treatment?<br>ईलाज के दौरान आपने कैसा अनुभव किया ?
               </td>
               <td><b><?php echo $feedbackFormArray['feel_during']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">7.</td>
               <td>Did you have confidence and trust in the staff?<br>क्या आप कर्मचारी के कार्य क्षमता से संतुष्ट हैं ?</td>
               <td><b><?php echo $feedbackFormArray['confidence']; ?></b></td>
            </tr>
            <tr>
               <td style="text-align: center;">8.</td>
               <td>What one thing would you change about the department?<br>इस विभाग में कोई एक भी ऐसी चीज जिस में आप सुधार चाहते हैं ?</td>
               <td><b><?php echo $feedbackFormArray['change_dep']; ?></b></td>
            </tr>
            <tr>
               <td colspan="2" style="outline: none; border:none;">
                  <b>Your comments / आपके सुझाव</b>
               </td>
            </tr>
         </table>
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
      </div>
   </body>
</html>
<script>
   $(document).ready(function(){
   setTimeout(function{
   /* your code goes here , what action you want to do code it here .*/
   },3000/* time in milliseconds */);
   });
</script>