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
          <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;"><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?></p><br>
     </div>
     </div>
      <div style="margin-top: 5px; background: #000; width:35%; margin-left:auto; margin-right:auto; border-radius:10px;">
   <h3 style="text-align: center;  color:#fff; line-height:1px; margin-bottom:6px; font-size:15px;">CONFIDENTIAL INFORMATION</h3>
   </div><p style="font-size:13px; line-height:25px; ">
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
   Telephone:&nbsp;<b><?php echo $patientcghs['contact_number']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   E-mail ID:&nbsp;<b><?php echo $patientcghs['email_address']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   Marital Status:&nbsp;<b><?php echo $patientcghs['marital_status']; ?></b><br>
   Diet Pattern:<b><?php echo $patientcghs['diet_type']; ?></b> Addiction Habit:<?php
   $addicinfo=unserialize($patientcghs['addiction']);
             foreach($addicinfo as $addicinfo1){
             }
             echo $addicinfo1;
             ?>

        <h4 style="text-align: center; background-color:black; color:white; font: size:18px; padding:5px;"> INITIAL ASSESSMENT</h4>
        <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          OPD No.:&nbsp;<b><?php echo $patientcghs['id']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Doctor:&nbsp;<b><?php echo $patientcghs['name']; ?></b></p>

        <table style="width:100%; font-size:15px; color:#35353a!important;">
          <tr><th style="line-height:20px; color:#333; padding:5px;" >DATE</th><th>B.P</th><th>PULSE</th><th>SPO2.</th><th>SUGAR</th><th>WEIGHT</th><th>REMARKS</th></tr>
          <tr><td style="height: 25px;"><b><?php echo date("d-m-Y", strtotime($patientcghs['updated_at']));  ?></b></td><td><b><?php echo $patientcghs['blood_pressure']; ?></b></td><td><b><?php echo $patientcghs['pulse']; ?></b></td><td><b><?php echo $patientcghs['spo2']; ?></b></td><td><b><?php echo $patientcghs['sugar_level']; ?></b></td><td><b><?php echo $patientcghs['weight']; ?></b></td><td><b><?php echo $patientcghs['remark']; ?></b></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>

  <?php $Tongueinfo=unserialize($patientcghs['Tongue']);
             foreach($Tongueinfo as $drinfo){
             }
             $vatainfo=unserialize($patientcghs['vata']);
             foreach($vatainfo as $drinfoV){
             }
             $pittainfo=unserialize($patientcghs['pitta']);
             foreach($pittainfo as $drinfoP){
             }
             $kaphainfo=unserialize($patientcghs['kapha']);
             foreach($kaphainfo as $drinfoK){
             }
              $Eyesinfo=unserialize($patientcghs['Eyes']);
             foreach($Eyesinfo as $drinfo1){
             }
              $Nailinfo=unserialize($patientcghs['Nail']);
             foreach($Nailinfo as $drinfo2){
             }?>


   <table style="width:100%; margin-top:5px;" >
      <tr><th>Month</th><th>1st Month</th><th>2nd Month</th><th>3rd Month</th><th>4th Month</th><th>5th Month</th><th>6th Month</th></tr>
      <tr><td bgcolor="black" style=" color: white;" >Tongue (जीभ)</td><td>1st Month</td><td>2nd Month</td><td>3rd Month</td><td>4th Month</td><td>5th Month</td><td>6th Month</td></tr>

      <tr><td style="height:50px;"></td><td><b><?php echo $drinfo['value1']; ?></b></td><td><b><?php echo $drinfo['value2']; ?></b></td><td><b><?php echo $drinfo['value3']; ?></b></td><td><b><?php echo $drinfo['value4']; ?></b></td><td><b><?php echo $drinfo['value5']; ?></b></td><td><b><?php echo $drinfo['value6']; ?></b></td></tr>
      <tr><td bgcolor="black" style=" color: white;" >Naadi(नाडी)</td><td>1st Month</td><td>2nd Month</td><td>3rd Month</td><td>4th Month</td><td>5th Month</td><td>6th Month</td></tr>
      <tr><td>Vata</td><td><b><?php echo $drinfoV['value1']; ?></b></td><td><b><?php echo $drinfoV['value2']; ?></b></td><td><b><?php echo $drinfoV['value3']; ?></b></td><td><b><?php echo $drinfoV['value4']; ?></b></td><td><b><?php echo $drinfoV['value5']; ?></b></td><td><b><?php echo $drinfoV['value6']; ?></b></td></tr>
      <tr><td>Pitta</td><td><b><?php echo $drinfoP['value1']; ?></b></td><td><b><?php echo $drinfoP['value2']; ?></b></td><td><b><?php echo $drinfoP['value3']; ?></b></td><td><b><?php echo $drinfoP['value4']; ?></b></td><td><b><?php echo $drinfoP['value5']; ?></b></td><td><b><?php echo $drinfoP['value6']; ?></b></td></tr>
      <tr><td>Kapha</td><td><b><?php echo $drinfoK['value1']; ?></b></td><td><b><?php echo $drinfoK['value2']; ?></b></td><td><b><?php echo $drinfoK['value3']; ?></b></td><td><b><?php echo $drinfoK['value4']; ?></b></td><td><b><?php echo $drinfoK['value5']; ?></b></td><td><b><?php echo $drinfoK['value6']; ?></b></td></tr>
      <tr><td bgcolor="black" style=" color: white;" >Eyes(आँखें)</td><td>1st Month</td><td>2nd Month</td><td>3rd Month</td><td>4th Month</td><td>5th Month</td><td>6th Month</td></tr>
     <tr><td style="height:20px;"></td><td><b><?php echo $drinfo1['value1']; ?></b></td><td><b><?php echo $drinfo1['value2']; ?></b></td><td><b><?php echo $drinfo1['value3']; ?></b></td><td><b><?php echo $drinfo1['value4']; ?></b></td><td><b><?php echo $drinfo1['value5']; ?></b></td><td><b><?php echo $drinfo1['value6']; ?></b></td></tr>
     <tr><td style="height:20px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
     <tr><td bgcolor="black" style=" color: white;" >Nail(नाखून)</td><td>1st Month</td><td>2nd Month</td><td>3rd Month</td><td>4th Month</td><td>5th Month</td><td>6th Month</td></tr>
     <tr><td style="height:20px;"></td><td><b><?php echo $drinfo2['value1']; ?></b></td><td><b><?php echo $drinfo2['value2']; ?></b></td><td><b><?php echo $drinfo2['value3']; ?></b></td><td><b><?php echo $drinfo2['value4']; ?></b></td><td><b><?php echo $drinfo2['value5']; ?></b></td><td><b><?php echo $drinfo2['value6']; ?></b></td></tr>
     <tr><td style="height:20px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
   </table>
 </p>
 <div style="page-break-before: always;"></div>

                           <!--*************************************************
                              *********cghs page no 2******************
                            ****************************************************-->



   <div style="background: #000; width:90%; margin-left:auto; margin-right:auto; border-radius:10px; ">
   <h3 style="text-align: center;  color:#fff; font-size:30px; margin-bottom: 2px;">PATIENT'S FULL HISTORY</h3>
</div>
<p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
<p style="font-size:15px;">-सबसे पहले किस बीमारी से शुरूआत हुई थी? पहले कब कब बीमार पढ़ें थे! <br>

- का बीमारी कौन से साल में हुई थी और उस समय कया उपचार किया गया? कौन से हॉस्पिटल सै उपचार हुआ था. <br>

- कितनी फैमीकल वाली गोलियां अभी खा रहें हो? गोलियाँ के नाम और छितने साल से!<br>

- आज तक कौन-कौन सी जादें करा चुके हो और कया Diagnose हुआ था? <br>

- अतीत में कोई ऐसा घटना घटी हो जिसका जिंदगी पर वा हेल्थ पर गहरा असर पड़ा हो? <br><br>
<b><?php echo $patientcghs['patient_full_history']; ?></b>
<div style="page-break-before: always;"></div>
                     <!--*************************************************
                        *********cghs page no 3******************
                    ****************************************************-->
<p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
<p style="line-height:25px;">Family History :<b>Father Name:<?php echo $patientcghs['guardian_name']; ?>,PH.:<?php echo $patientcghs['guardian_mobile']; ?>/Mother Name:<?php echo $patientcghs['guardian_name2']; ?>,PH.:<?php echo $patientcghs['guardian_mobile2']; ?>/Spouse Name:<?php echo $patientcghs['spouse_name']; ?>,PH.:<?php echo $patientcghs['spouse_mobile']; ?></b><br>
Surgery / Procedure History:<b><?php echo $patientcghs['sergical_procidure_history']; ?></b></p>
 धरण/कोडी:<b><?php echo $patientcghs['dharn']; ?></b>

<!-- <input type="checkbox" value="yes">>Yes  &nbsp;&nbsp;&nbsp;&nbsp; -->
<!-- <input type="checkbox" value="no">No
<h4 style="padding-bottom:-15px;">CHIEF COMPLAINTS:</h4> -->
  <?php
              $chiefinfo=unserialize($patientcghs['chief_complaint']);
             foreach($chiefinfo as $drinfoC){
             }?>
<table style="width:100%;">
  <tr><td style="width:50%; height: 30px; text-align:center;">Symptoms</td><td style="text-align: center;">Improvement Scoring </td></tr>
  <tr><td style="width:50%; height: 30px; text-align:center;"><b><?php echo $drinfoC['value1']; ?></b></td><td style="text-align: center;"><b><?php echo $drinfoC['value2']; ?></b></td></tr>
  <tr><td style="width:50%; height: 30px; text-align:center;"></td><td style="text-align: center;"></td></tr>
  <tr><td style="width:50%; height: 30px; text-align:center;"></td><td style="text-align: center;"></td></tr>
  <tr><td style="width:50%; height: 30px; text-align:center;"></td><td style="text-align: center;"></td></tr>
  <tr><td style="width:50%; height: 30px; text-align:center;"></td><td style="text-align: center;"></td></tr>
</table>
<h4 style="padding-bottom:-15px;">HISTORY OF PAST ILLNESS:</h4>
 <?php
              $hisinfo=unserialize($patientcghs['history_of_illness']);
             foreach($hisinfo as $drinfoHH){
             }?>
<table style="width:100%;">
  <tr><td style="width:25%; height: 25px; text-align:center;">Disease</td><td style="text-align: center; width:25%; ">Duration </td><td style="text-align: center; width:50%; ">Treatment / Pathy / Indication उपचार / पैथी / संकेत</td></tr>
  <tr><td style="height: 30px; "><b><?php echo $drinfoHH['value1']; ?></b></td><td><b><?php echo $drinfoHH['value2']; ?></b></td><td><b><?php echo $drinfoHH['value3']; ?></b></td></tr>
  <tr><td style="height: 30px; "></td><td></td><td></td></tr>
  <tr><td style="height: 30px; "></td><td></td><td></td></tr>
</table>
<h4>Gynaec/Obs History: <b><?php echo $patientcghs['gyanae_history']; ?></b></h4>
<div class="MainDiv" style="margin-top: 5px; ">
<div style="float: left; width: 80%;"><u style="font-size:12px;"><b>GASTROENTEROLOGY/ DIGESTION/EXCREATORY SYSTEM</b></u><br>
  <p style="font-size:12px; padding-top:-12px;">
  <?php
              $gastinfo=unserialize($patientcghs['gastroenterology']);
             foreach($gastinfo as $gastinfo1){
             ?>

  <b><?php echo $gastinfo1 . ','; ?></b><?php } ?>
  <!-- <input type="checkbox" name="gastroenterology[]" value="Hyperacidity">Hyperacidity&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Heart burn&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Ulcer&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox"> Urine Frequency&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Vaginal&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Prostate -->
  </p>

 <u style="font-size:12px;"><b>Pulmonary System/cardiac System</b></u><br>
  <p style="font-size:12px; padding-top:-12px;">
  <?php
              $pulminfo=unserialize($patientcghs['pulmonary_system']);
             foreach($pulminfo as $pulminfo1){
             ?>

  <b><?php echo $pulminfo1 .','; ?></b><?php } ?>
  <!-- <input type="checkbox">Sob &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Cough&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Chest Pain&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox"> Palpitation&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Murmur &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Others  -->
</p>

  <u style="font-size:12px;"><b>Dermatological Examination</b></u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<u style="font-size:12px;"><b>Musculoskeletal System</b></u><br>
  <p style="font-size:12px; padding-top:-12px;">
  <?php
              $derminfo=unserialize($patientcghs['dermatological']);
             foreach($derminfo as $derminfo1){
             ?>

  <!-- <input type="checkbox">Color of skin&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">tching&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Discharge&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Leision&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Anomaly Detected -->
<b><?php echo $derminfo1 . ','; ?></b><?php } ?>
</p>
 <u style="font-size:12px;"><b>Nervous System Examination</b></u><br>
 <p style="font-size:12px; padding-top:-12px;">
  <?php
              $nervinfo=unserialize($patientcghs['nervous_system']);
             foreach($nervinfo as $nervinfo1){
             ?>
 <b><?php echo $nervinfo1 . ','; ?></b><?php } ?>
  <!-- <input type="checkbox">DReflexes&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">DCN Anomaly&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Any Hemipares&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox">Motor Functions&nbsp;&nbsp;&nbsp;&nbsp; -->
</p>
</div>

</div>
<h4 style="padding-top: -15px; padding-bottom:-15px;">INVESTIGATION (Blood / Urine Culture)</h4>

<table style="width:100%;">
  <tr><th style="font-size:10px;">Date</th><th style="font-size:10px;">Investigation</th><th style="font-size:10px;">1st Visit </th><th style="font-size:10px;">2nd Visit
</th><th style="font-size:10px;">3rd Visit </th><th style="font-size:10px;">4th Visit </th><th style="font-size:10px;">5th Visit </th></tr>
<?php
              $invinfo=unserialize($patientcghs['Investigation']);
             foreach($invinfo as $drinfoIN){
             ?>
<tr><td style="height:20px;"><b><?php echo $drinfoIN['value1']; ?></b></td><td><b><?php echo $drinfoIN['value2']; ?></b></td><td><b><?php echo $drinfoIN['value3']; ?></b></td><td><b><?php echo $drinfoIN['value4']; ?></b></td><td></td><td><b><?php echo $drinfoIN['value5']; ?></b></td><td><b><?php echo $drinfoIN['value6']; ?></b></td></tr>
<?php } ?>
</table><br>

<table style="width: 100%;">
  <tr><th style="width:30%">RADIOLOGY</th><th>FINDINGS</th></tr>
  <?php
              $radinfo=unserialize($patientcghs['ragiology_finding']);
             foreach($radinfo as $drinfoRA){
             ?>
  <tr><td style="height:20pxs"><b><?php echo $drinfoRA['value1']; ?></b></td><td><b><?php echo $drinfoRA['value2']; ?></b></td></tr><?php } ?>
</table>
<p>Provisional Diagnosis: <b><?php echo $patientcghs['provisional_diagnisis']; ?></b><br><br><br>
Final Diagnosis: <b><?php echo $patientcghs['final_diagnisis']; ?></b><br><br><br>
Line of Treatment: <b><?php echo $patientcghs['line_treatment']; ?></b></p>
  <div style="page-break-before: always;"></div>
                            <!--*************************************************
                                  *********cghs page no 4******************
                          ****************************************************-->
<p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
<u>Functional Evaluation:</u>
<div class="MainDiv">
<div style="float: left; width: 45%;">
<h4><u>Balance disorders</u> </h4>
<table style="width:100%; font-size: 12px;">
    <tr>
    <th style="width:40%">Sitting</th>
   <td><b><?php echo $patientcghs['balance_sititing']; ?></b></td></tr>
    <!-- <td>Normal</td></tr>
    <tr><td>Good</td></tr>
    <tr><td>Poor</td></tr> -->
    <!-- <tr><td>Not possible</td></tr> -->
    <tr><th>Standing</th>
      <!-- <td>Normal</td> </tr> -->
    <!-- <tr> -->
      <td><b><?php echo $patientcghs['balance_standing']; ?></b></td></tr>
  <!--   <tr><td>Good</td></tr>
    <tr><td>Poor</td></tr>
    <tr><td>Not possible</td></tr> -->
</table>
<br><br>
 <div class="form-group background-design">
      <div class="row">
      <div class="col-md-8">
       <div class="form-group">
           <label for="pain_scale" class="col-md-8 control-label"><b>Pain Scale:</b></label>
           <?php
         $painscaleinfo=unserialize($patientcghs['pain_scale']);
         // print_r($painscaleinfo);
              ?>
        <div class="form_checkbox">
        0 = No Pain <input type="checkbox" style="font-family:helvetica" name="pain_scale[]" value="no_pain" <?php if(in_array("no_pain", $painscaleinfo)){ echo "checked=\"checked\""; } ?>><br>
         1-3 = Mild <input type="checkbox" name="pain_scale[]" value="mild" <?php if(in_array("mild", $painscaleinfo)){ echo " checked=\"checked\""; } ?>><br>
       4-6 = Moderate<input type="checkbox" name="pain_scale[]" value="moderate" <?php if(in_array("moderate", $painscaleinfo)){ echo " checked=\"checked\""; } ?>>
         Severe <input type="checkbox" name="pain_scale[]" value="severe" <?php if(in_array("severe", $painscaleinfo)){ echo " checked=\"checked\""; } ?>><br>
        7-9 = Very Sever <input type="checkbox" name="pain_scale[]" value="very_sever" <?php if(in_array("very_sever", $painscaleinfo)){ echo " checked=\"checked\""; } ?>><br>
        10 = Worst Posible <input type="checkbox" name="pain_scale[]" value="worst_posible" <?php if(in_array("worst_posible", $painscaleinfo)){ echo " checked=\"checked\""; } ?>>
      </div>
          </div>
      </div>
    <!--   <div class="col-md-4">
            <label for="chief_complaint" class="col-md-8 control-label">EXTRA DETAILS</label> <input type="text" name="">
          </div>  -->
         </div>
       </div>
  </div>

  <div style="float: left; width: 55%; margin-left:10px;">
    <h4 style="text-align:center;"><u>Coordinatien</u></h4>
    <table style="width:100%; font-size: 12px;">
    <tr><th style="height:50px; width: 40%;">UPPER LIMBS</th><td colspan="2" style="width:20%; text-align:center;">Good</td><td colspan="2" style="width:20%; text-align:center;">Poor</td><td colspan="2" style="width:20%; text-align:center;">Not<br>possible</td></tr>
    <tr><td></td><td style="text-align:center">L</td><td style="text-align:center">R</td><td style="text-align:center">L</td><td style="text-align:center">R</td><td style="text-align:center">L</td><td style="text-align:center">R</td></tr>
    <tr><th style="height:50px; width: 40%;">LOWER LIMBS </th><td colspan="2" style="width:20%; text-align:center;">Good</td><td colspan="2" style="width:20%; text-align:center;">Poor</td><td colspan="2" style="width:20%; text-align:center;">Not<br>possible</td></tr>
    <tr><td></td><td style="text-align:center">L</td><td style="text-align:center">R</td><td style="text-align:center">L</td><td style="text-align:center">R</td><td style="text-align:center">L</td><td style="text-align:center">R</td></tr>
    <tr><th style="height:50px; width: 40%;">Comments:</th><td colspan="6"><b><?php echo $patientcghs['Goordinatien_comment']; ?></b></td></tr>
    </table>
   <img  style="height:725px;width:500px; margin-top:8px;" src="public\uploads\assesment.jpg" >
  </div>
 </div><br>
 <?php
              $pooravinfo=unserialize($patientcghs['poorav_karma']);
             foreach($pooravinfo as $drinfoPO){
             }
             $pradhaninfo=unserialize($patientcghs['pradhan_karma']);
             foreach($pradhaninfo as $drinfoPR){
             }
             $paschatinfo=unserialize($patientcghs['paschat_karma']);
             foreach($paschatinfo as $drinfoPA){
             }?>
<table style="width:100%;">
    <tr><td style="text-align:center; background-color: #444544; color: white;"colspan="2">PANCHKARMA TREATMENT PLAN</td></tr>
    <tr><td style="text-align:center; background-color: #444544; color: white;" colspan="2">POORVA KARMA</td></tr>
    <tr><td style="width:30%;" >Days Medicine/<br>Treatment </td><td><b><?php echo $drinfoPO['value1']; ?></b></td></tr>
    <tr><td style="width:30%;">Benefits,<br>Risk </td><td><b><?php echo $drinfoPO['value2']; ?></b></td> </tr>
    <tr><td style="width:30%;">Next follow up advice</td><td><b><?php echo $drinfoPO['value3']; ?></b></td> </tr>
    <tr><td style="width:30%;">Next follow up date</td><td><b><?php echo $drinfoPO['value4']; ?></b></td> </tr>
    <tr><td style="text-align:center; background-color: #444544; color: white;" colspan="2">PRADHAN KARMA</td></tr>
    <tr><td style="width:30%;" >Days Medicine/<br>Treatment </td><td><b><?php echo $drinfoPR['value1']; ?></b></td></tr>
    <tr><td style="width:30%;">Benefits,<br>Risk </td><td><b><?php echo $drinfoPR['value2']; ?></b></td> </tr>
    <tr><td style="width:30%;">Next follow up advice</td><td><b><?php echo $drinfoPR['value3']; ?></b></td> </tr>
    <tr><td style="width:30%;">Next follow up date</td><td><b><?php echo $drinfoPR['value4']; ?></b></td> </tr>
    <tr><td style="text-align:center; background-color: #444544; color: white;" colspan="2">PASCHAT KARMA</td></tr>
    <tr><td style="width:30%;" >Days Medicine/<br>Treatment </td><td><b><?php echo $drinfoPA['value1']; ?></b></td></tr>
    <tr><td style="width:30%;">Benefits,<br>Risk </td><td><b><?php echo $drinfoPA['value2']; ?></b></td> </tr>
</table>
<h5 style="padding-top: -15px;"></h5>

               <!--*************************************************
                      *********cghs page no 5******************
                ****************************************************-->
<h2 style="text-align:center;">TREATMENT:</h2>
<p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
<?php
$treatinfo1 = unserialize($patientcghs['treatment']);
// print_r($patientcghs['treatment']);
foreach($treatinfo1 as $treatinfo11){

?>
<table style="width:100%;">
Date:-
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"><b><?php echo $treatinfo11['value2']; ?></b></td><td><b><?php echo $treatinfo11['value1']; ?></b></td><td><b><?php echo $treatinfo11['value3']; ?></b></td></tr>
  </table><br>
<?php } ?>


  <h5 style="padding-top: -15px;"></h5>
   <div style="page-break-before: always;"></div>

                 <!--*************************************************
                      *********cghs page no 6******************
                ****************************************************-->
<h2 style="text-align:center;">DIET HISTORY</h2>
<p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Gender: <b><?php echo $patientcghs['gender']; ?></b></p>
<table style="width:100%;">
  <?php
$diethisinfo = unserialize($patientcghs['diet_history']);
// print_r($patientcghs['diet_history']);
foreach($diethisinfo as $diethisinfo1){
?>
  <tr><td rowspan="3" style="width:15%; text-align: center;">DATE</td></tr>
  <tr><td style="height:45px;"><b><?php echo $diethisinfo1['value1']; ?></b></td></tr><tr><td style="height:45px;"><b><?php echo $diethisinfo1['value2']; ?></b></td></tr>
  <tr><td style="height:35px;"></td><td>Today (TitlI Now)</td></tr>
  <?php } ?>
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
      <div style="padding:-20px 0px -10px 20px;"><p>Full Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Date :________________________</p>
     <p>UHID NO: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Age: <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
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
       <div class="leftdiv" style="width: 15%; float: left; padding-left:20px;">
         <p> • Diabetes <br>
          • HTN<br>
          • CAD <br>
          • THYROID <br>
          • MENTRUAL</p>
       </div>
       <div class="rightdiv" style=" width: 65%; float: right;">
         <?php
              $diabetinfo=unserialize($patientcghs['diabetes1text']);
               foreach($diabetinfo as $diabetinfo1) {
                // print_r($diabetinfo);
               }
                        ?>
          <p>HBA1C <b><u><?php echo $diabetinfo1['value1']; ?></u></b> SINCE <b><u><?php echo $diabetinfo1['value2']; ?></u></b> MEDICATION <br>
             <?php
              $htninfo=unserialize($patientcghs['htntext']);
               foreach($htninfo as $htninfo1) {
                // print_r($htninfo1);
               }
                        ?>
          LAST RECORDED VALUE <b><u><?php echo $htninfo1['value1']; ?></u></b> SINCE <b><u><?php echo $htninfo1['value2']; ?></u></b> MEDICATION<br>
           <?php
              $cadinfo=unserialize($patientcghs['cadtext']);
               foreach($cadinfo as $cadinfo1) {
                // print_r($diabetinfo);
               }
                        ?>
          STENT/BYPASS/MEDICINE <b><u><?php echo $cadinfo1['value1']; ?></u></b> SINCE <b><u><?php echo $cadinfo1['value2']; ?></u></b> MEDICATION<br>
           <?php
              $thyrinfo=unserialize($patientcghs['thyroidtext']);
               foreach($thyrinfo as $thyrinfo1) {
                // print_r($diabetinfo);
               }
                        ?>
          REPORTS <b><u><?php echo $thyrinfo1['value1']; ?></u></b>SINCE <b><u><?php echo $thyrinfo1['value2']; ?></u></b>MEDICATION<br>
           <?php
              $mentrinfo=unserialize($patientcghs['mentrualtext']);
               foreach($mentrinfo as $mentrinfo1) {
                // print_r($diabetinfo);
               }
                        ?>
          MENSTRUALCYCLE <b><u><?php echo $mentrinfo1['value1']; ?></u></b> SINCE <b><u><?php echo $mentrinfo1['value2']; ?></u></b> MEDICATION</p>
       </div>
       <div class="middlediv" style="width: 15%; float: right;">
          <p><b><?php echo $patientcghs['1diabetes']; ?></b><br><b><?php echo $patientcghs['htn']; ?></b><br><b><?php echo $patientcghs['cad']; ?></b><br><b><?php echo $patientcghs['thyroid']; ?></b><br> HISTORY </p>
       </div>
    </div>
    <p style="line-height: 18px; padding-top:-10px; margin-bottom: -2px;">Are you allergic to any food or drink? <b><?php echo $patientcghs['allergic']; ?></b><br><b><?php echo $patientcghs['allergictext']; ?></b><br>
    Do you take any vitamins, minerals and/or food supplements?  <b><?php echo $patientcghs['vitamins']; ?></b><br>
    <b><?php echo $patientcghs['vitaminstext']; ?></b><br>
    Have you had any major injuries, hospitalizations, or operations? <b><?php echo $patientcghs['injuries']; ?></b><br>
   <b><?php echo $patientcghs['injuriestext']; ?></b><br>
    Do you have any chronic illnesses? <b><?php echo $patientcghs['chronic_illnesses']; ?></b><br>
    <b><?php echo $patientcghs['chronic_illnessestext']; ?></b><br>
    Do you take any medications on a regular basis? <b><?php echo $patientcghs['medications']; ?></b><br>
    <b><?php echo $patientcghs['medicationstext']; ?></b><br>
    <b>Please explain about</b></p>
      <ul style="list-style-type:circle; font-size: 12px; margin-top: -10px;">
      <li>Appetite:<b><?php echo $patientcghs['appetite']; ?></b></li>
      <li>Food habits:<b><?php echo $patientcghs['food_habits']; ?></b></li>
      <li>Daily working hours:<b><?php echo $patientcghs['daily_working_hours']; ?></b></li>
      <li>Exercise:<b><?php echo $patientcghs['exercise']; ?></b></li>
      <li>Job profile:<b><?php echo $patientcghs['job_profile']; ?></b></li>
      <li>Height:<b><?php echo $patientcghs['height']; ?></b></li>
      <li>Weight:<b><?php echo $patientcghs['weight']; ?></b></li>
      </ul>
    <p style="line-height: 18px; padding-top:-10px;"> Have you ever been diagnosed or do you suffer from anxiety?<b><?php echo $patientcghs['anxiety']; ?></b><br>
     <b><?php echo $patientcghs['anxietytext']; ?></b><br>
    Have you ever been diagnosed or do you suffer from depression? <b><?php echo $patientcghs['depression']; ?></b><br>
     <b><?php echo $patientcghs['depressiontext']; ?></b><br>
     Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating?<b><?php echo $patientcghs['binge_eating']; ?></b><br>
    <b><?php echo $patientcghs['binge_eatingtext']; ?></b><br><br></p>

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
 <p style="border-bottom:1px solid black;">Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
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
appear in a journal article, or to be used for the purpose of research.</p>
    <h4 style="text-align:center; padding-top:-20px; padding-bottom:-20px;">Or (या)</h4>
    <p style="15px;">मैं____________________[पूरा नाम डालें] इसके लिए मेरी सहमति दें<br>
मेरे या मेरे बच्चे या वार्ड के रिश्तेदार के बारे में जानकारी (पूरा डालें<br>
नाम]:______________________________ उपरोक्त विषय वस्तु से संबंधित ("सूचना आयन")<br>
एक जर्नल लेख में दिखाई देते हैं, या अनुसंधान के उद्देश्य के लिए उपयोग किए जाते हैं।</p>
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
4. मैं ऑनलाइन प्रकाशन से पहले किसी भी समय अपनी सहमति वापस ले सकता हूं, लेकिन एक बार सूचना प्राप्त हो जाने के बाद प्रकाशन के लिए प्रतिबद्ध है तो सहमति वापस लेना संभव नहीं होगा।</p>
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

  Contact Number: <b><?php echo $patientcghs['contact_number']; ?></b></p>

    <p style="font-size:12px; padding-top:-5px;"> Due to the ongoing and rapidly changing situation with the novel-corona virus (COVID-19), we are requiring all visitors to the Shuddhi Ayurveda Panchkarma Hospital ( A unit of Jeena Sikho Lifecare Ltd), Hospital to fill-out the self-declaration form below </p>
     <h4 style="padding:-10px 0px;" >Do you have any of the following flu-like symptoms ?</h4>
    <table style="width:70%; font-size: 12px; line-height:15px; color:#35353a; ">
       <tr >
          <td>Fever(बुखार)</td>
          <td style="width:50px;"><b><?php echo $patientcghs['fever']; ?></b></td>
       </tr>
       <tr>
          <td>Dry Cough(सूखी खाँसी)</td>
          <td><b><?php echo $patientcghs['cough']; ?></b></td>
       </tr>
       <tr>
          <td>Sore Throat(गला खराब होना)</td>
          <td><b><?php echo $patientcghs['throat']; ?></b></td>
       </tr>
       <tr>
          <td>Diarrhea(दस्त)</td>
          <td><b><?php echo $patientcghs['diarrhea']; ?></b></td>
       </tr>
       <tr>
          <td>Breathlessness(सांस फूलना)</td>
          <td><b><?php echo $patientcghs['breathlessness']; ?></b></td>
       </tr>
       <tr>
          <td>Asthma(दमा)</td>
          <td><b><?php echo $patientcghs['astha']; ?></b></td>
       </tr>
       <tr>
          <td>Other : Please specify(अन्य (कृपया निर्दिष्ट करें)</td>
          <td><b><?php echo $patientcghs['other']; ?></b></td>
       </tr>
    </table>

    <p>• History of travel In the recent one month nationally and internationally?<br>
    <b><?php echo $patientcghs['travel']; ?></b>
    </p>
    <p>• Any contact history with a person who had returned from foreign country? If yes, please specify.<br>
    <b><?php echo $patientcghs['contact_history']; ?></b></p>
    <p>•  Purpose of your visit: For consultation,Patient attendant/other reason?<br>
   <b><?php echo $patientcghs['visit_perpose']; ?></b></p>
    <p>• Have you come in contact with the covid-19 positive patient in last one month?<br>
  <b><?php echo $patientcghs['positive_patient']; ?></b></p>
   <p> • Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify.<br>
  <b><?php echo $patientcghs['crowded_market']; ?></b></p>
    <p>• Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify.<br>
   <b><?php echo $patientcghs['immunity']; ?></b></p>
    <p>• Kindly share your status of Aarogya Setu app? Red/Orange/Green.
    Ihereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.<br>
  <b> <?php echo $patientcghs['aarogya_setu']; ?></b></p>
    <p >I hereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.
    "If I am an asymptomatic carrier or an undiagnosed patient with covid-19, Iknow it may endanger doctors and Hospital staff. It is my responsibility to take appropriate precaution and to follow the protocols prescribed by them. Ialso know that"
    I may get an infection from the clinic or form a doctor and Iwill take every precaution to prevent this from happening but
    Iwill not at all hold Doctors and clinic staff accountable if such infection occurs to me or my accompanying persons.</p>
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
   <p>Name:&nbsp;<b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
     <h4 style="padding:10px 0px -10px 0px;">Dear Sir/Madam,प्रिय महोदय/ महोदया</h4>
     <p style="font-size:15px;"> We want to know your opinion. We would appreciate if you would spare us a moment of your valuable time in providing: us your feedback regarding various aspects of medical care and hospitality that were extended to your stay here with us.</p>
     <p style="font-size:15px;">
     हम आपकी राय जानना चाहते हैं हम आप की सराहना करेंगे अगर आप हमें अपने मूल्यवान समय का एकक्षण देंगे जो हमें आपकी चिकित्सा, देखभाल और आतिथ्य के विभिन्न पहलुओं के बारे में आप की प्रतिक्रिया प्रदान करने में मदद करता है।
    जो हमारे यहाँ इलाज के दौरान अनुभव किया।</p>
    <table style="width:100%; font-size:13px; line-height: 20px; ">
       <tr>
       <th >S.No</th>
       <th>Services/सेवाएं</th>
       <th>Good/अचछा,yes/हाँ<br>Not Good/अच्छा नहीं,No/नहीं</th>
       </tr>
       <tr>
       <td style="text-align: center;">1.</td>
       <td>Do you found,Time period spent on your assessment is sufficient or not?<br>आपकी जांच के लिए डॉक्टर के द्वारा दिया गया समय पर्याप्त है या नहीं ?</td>
       <td><b><?php echo $patientcghs['time_period']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">2.</td>
       <td>Explained about diagnosis and treatment?<br>निदान और उपचार के बारे में समझाया ?</td>
       <td><b><?php echo $patientcghs['diagnosis_treatment']; ?></b></td>
       <tr>
       <td style="text-align: center;">3.</td>
       <td>How is work experience of staff?<br>कर्मचारियों का कार्य अनुभव कैसा हैं ?</td>
       <td><b><?php echo $patientcghs['experience']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">4.</td>
       <td>During your problem did employee or staff respond you on time or not?<br>जब आप अपनी समस्या बताते हैं, तो कर्मचारी ठीक से सुनते हैं ?</td>
       <td><b><?php echo $patientcghs['problem']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">5.</td>
       <td>Did staff treat you with dignity and respect?<br>क्या कर्मचारी आप से गरिमा और सम्मान के साथ व्यवहार करते हैं ?</td>
       <td><b><?php echo $patientcghs['respect']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">6.</td>
       <td>How would you feel during treatment?<br>ईलाज के दौरान आपने कैसा अनुभव किया ?
       </td>
       <td><b><?php echo $patientcghs['feel_during']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">7.</td>
       <td>Did you have confidence and trust in the staff?<br>क्या आप कर्मचारी के कार्य क्षमता से संतुष्ट हैं ?</td>
       <td><b><?php echo $patientcghs['confidence']; ?></b></td>
       </tr>
       <tr>
       <td style="text-align: center;">8.</td>
       <td>What one thing would you change about the department?<br>इस विभाग में कोई एक भी ऐसी चीज जिस में आप सुधार चाहते हैं ?</td>
       <td><b><?php echo $patientcghs['change_dep']; ?></b></td>
       </tr>
       <tr>
       <td colspan="2" style="outline: none; border:none;">
       <b>Your comments / आपके सुझाव</b></td>
       </tr>
    </table><br>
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
