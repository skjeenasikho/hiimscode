<!DOCTYPE html>
<html lang="en">
  <head>
      <title>OPD Form</title>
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
                   <?php
$branchId=$this->session->userdata('login_branch');
// print_r($getCurrentBranch); echo "<br>"; die;
    ?>
<div class="main-content">
<div class="row" style="padding-top:-50px;"> 
     <table class="logo-table" style="border:none;" border="none">
       <tr style="border:none">
         <td style="border:none">
            <img style="max-width: 150px; margin-left:20px; " src="<?= base_url('public\uploads\shuddhi_logo.png') ?>" alt="logo">
          </td>
         <td style="border:none">
            <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare.jpeg') ?>" >
          </td>
          <?php
          if(!empty($getCurrentBranch['branch_logo'])) { ?>
             <td style="border:none">
               <img style="max-width: 120px; height; 100px; margin-left:20px;" src="<?= base_url() ?>public\<?php echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
             </td>
         <?php
          } ?>
       </tr>
     </table>
     </div>
 </div>
            <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>,  <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?>, PH.<?php echo $patientcghs['phone_number']; ?>
       
       <div style="border-top:1px solid #333;">
       </div>
        <h4>UHID NO. : <?php echo $patientcghs['uhid']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DOCTOR NAME : <?php echo $patientcghs['name']; ?></h4>
         <p style="font-size:14.5px;">Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; C/o : <b><?php echo $patientcghs['parent_name']; ?></b></p>
           <p style="font-size:14.5px;"> Age : <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;Marital Status : <b><?php echo $patientcghs['marital_status']; ?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; Sex : <b><?php echo $patientcghs['gender']; ?></b></p>
            <p style="font-size:14.5px;">Occupation : <?php echo $patientcghs['occupation']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;Blood Group : <b><?php echo $patientcghs['blood_group']; ?></b></p>
            <p style="font-size:14.5px;">Address : <b><?php echo $patientcghs['patient_address']; ?></b></p>
           <p style="font-size:14.5px;"> City : <b><?php echo $patientcghs['patient_city']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;State : <b><?php echo $patientcghs['patient_state']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;Pin Code : <b><?php echo $patientcghs['patient_pincode']; ?></b></p>
          <p style="font-size:14.5px;">  Mobile No. : <b><?php echo $patientcghs['contact_number']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;E-mail ID :<b> <?php echo $patientcghs['email_address']; ?></b></p>
          <p style="font-size:14.5px;">  Diet : <b><?php echo $patientcghs['diet_type']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Addiction :
                 </b><?php $unserializeaddiction = unserialize($patientcghs['addiction']);
            foreach ($unserializeaddiction as $item) {  echo $item . ','; ?> <?php } ?></p>
        <table style="width:100%; font-size:15px; color:#35353a!important;">
          <tr><th style="line-height:20px; color:#333; padding:5px;" >DATE</th><th>B.P</th><th>SUGAR</th><th>WEIGHT</th><th>REMARKS</th></tr>
          <tr><td style="height: 35px;"><b><?php echo date("d-m-Y", strtotime($patientcghs['updated_at']));  ?></b></td><td><b><?php echo $patientcghs['blood_pressure']; ?></b></td><td><b><?php echo $patientcghs['sugar_level']; ?></b></td><td><b><?php echo $patientcghs['weight']; ?></b></td><td><b><?php echo $patientcghs['remark']; ?></b></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height: 35px;"></td><td></td><td></td><td></td><td></td></tr>
        </table>

 <div style="page-break-before: always;"></div>

                           <!--*************************************************
                                   *********cghs page no 2******************
                          ****************************************************-->
 <h2>CHIEF COMPAINTS:</h2>
       <table style="width:100%; font-size:15px; color:#35353a!important; text-align: center;">
          <tr><td rowspan="2" style="line-height:20px; color:#333; padding: 30px; font-size: 20px; " >Symptoms</td><td rowspan="2" style="font-size: 20px;">Duration</td><th colspan="4" style="font-size:22px; height: 50px; padding:-55px;">Relief % After Treatment</th></tr>
          <tr><td style="height: 35px; font-size: 10px; padding: -20px;">After 1 month</td><td style="font-size: 10px; padding:-20px;">After 2 month</td><td style="font-size: 10px; padding:-20px;">After 3 month</td><td style="font-size: 10px; padding:-20px;">After 4 month</td></tr>
          <tr><td style="height:55px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td style="height:35px;"></td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>
<p style="font-size:15px;">History present illness:<br><br><br><br><br><br><br><br><br><br>History past illness:<br><br><br><br><br>
  Family History<br><br>Surgery History<br><br>
  धरण/कौड़ी <input type="checkbox" name="">Yes <input type="checkbox" name="">No<br><br>
  Gynae / Obs History:
</p>

<div style="page-break-before: always;"></div>
                     <!--*************************************************
                           *********cghs page no 3******************
                     ****************************************************-->
 <?php $Tongueinfo=unserialize($patientcghs['Tongue']);
             foreach($Tongueinfo as $drinfo){
             }
             $vatainfo=unserialize($patientcghs['vata']);
             foreach($vatainfo as $drinfoV){
             } ?>
<table style="width:100%; margin-top:5px;" >
      <tr><th>Month</th><th>1st Month</th><th>2nd Month</th><th>3rd Month</th><th>4th Month</th><th>5th Month</th><th>6th Month</th></tr>
      <tr><td bgcolor="black" style=" color: white;" >Tongue (जीभ)</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td>Date</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>

      <tr><td style="height:50px;"></td><td><b><?php echo $drinfo['value1']; ?></b></td><td><b><?php echo $drinfo['value2']; ?></b></td><td><b><?php echo $drinfo['value3']; ?></b></td><td><b><?php echo $drinfo['value4']; ?></b></td><td><b><?php echo $drinfo['value5']; ?></b></td><td><b><?php echo $drinfo['value6']; ?></b></td></tr>
      <tr><td bgcolor="black" style=" color: white;" >Naadi(नाडी)</td><td></td><td></td><td></td><td> </td><td></td><td></td></tr>
      <tr><td>Vata</td><td><b><?php echo $drinfoV['value1']; ?></b></td><td><b><?php echo $drinfoV['value2']; ?></b></td><td><b><?php echo $drinfoV['value3']; ?></b></td><td><b><?php echo $drinfoV['value4']; ?></b></td><td><b><?php echo $drinfoV['value5']; ?></b></td><td><b><?php echo $drinfoV['value6']; ?></b></td></tr>
      <tr><td>Pitta</td><td><b><?php echo $drinfoP['value1']; ?></b></td><td><b><?php echo $drinfoP['value2']; ?></b></td><td><b><?php echo $drinfoP['value3']; ?></b></td><td><b><?php echo $drinfoP['value4']; ?></b></td><td><b><?php echo $drinfoP['value5']; ?></b></td><td><b><?php echo $drinfoP['value6']; ?></b></td></tr>
      <tr><td>Kapha</td><td><b><?php echo $drinfoK['value1']; ?></b></td><td><b><?php echo $drinfoK['value2']; ?></b></td><td><b><?php echo $drinfoK['value3']; ?></b></td><td><b><?php echo $drinfoK['value4']; ?></b></td><td><b><?php echo $drinfoK['value5']; ?></b></td><td><b><?php echo $drinfoK['value6']; ?></b></td></tr>
    </table>
<h4 style="background-color:#D7EBD7; text-align: center;">Dashavidha Parikha / Ashtavidha Parikasha / Sroto Pariksha (Any one ):</h4>
<p>Samanya Pariksha&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; Dosha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;Dushya &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;Agni<br>
Awastha &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; Rog Marg &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; Sadhiya / Asadhiya<hr style="margin-top:-10px; height:2px; color:black;"></p>
<h3 style="padding-top: -15px;">Dashvidh Pariksha</h3>
<p style="padding-top: -15px;">
1. Prakriti (physical constitution)<br>
2. Vikruti (pathological condition)<br>
3. Sara (excellence of tissues)<br>
4. Samhanana (body compactness)<br>
5. Pramana (measurements of body parts)<br>
6. Satmya (homologation)<br>
7. Sattva (mental constitution)<br>
8. Aharashakti (capacity to ingest food and capacity to<br>
Digest and assimilate the food)<br>
9. Vyayamashakti (capacity to exercise)<br>
10. Vaya (age)</p>
<h3 style="padding-bottom: -15px; padding-top: -15px;">HEMATOLOGY</h3>
<table style="width:100%;">
  <tr><th>Investigation Type</th><th>1st Visit </th><th>2nd Visit
</th><th>3rd Visit </th><th>4th Visit </th><th>5th Visit </th><th>6th Visit </th><th>7th Visit </th><th>8th Visit </th><th>9th Visit </th><th>10th Visit </th>
<th>11th Visit </th></tr>
<?php
              $invinfo=unserialize($patientcghs['Investigation']);
             foreach($invinfo as $drinfoIN){
             ?>
<tr><td style="height:20px;"><b><?php echo $drinfoIN['value1']; ?></b></td><td><b><?php echo $drinfoIN['value2']; ?></b></td><td><b><?php echo $drinfoIN['value3']; ?></b></td><td><b><?php echo $drinfoIN['value4']; ?></b></td><td></td><td><b><?php echo $drinfoIN['value5']; ?></b></td><td><b><?php echo $drinfoIN['value6']; ?></b></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
<?php } ?>
<tr><td style="height:32px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
<tr><td style="height:32px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
<tr><td style="height:32px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
</table>
<h3 style="padding-bottom: -15px; padding-top:-15px;">RADIOLOGY</h3>
   <table style="width:100%;">
      <tr><td style="height:35px; width: 20%;"></td><td></td></tr>
      <tr><td style="height:35px;"></td><td></td></tr>
      <tr><td style="height:35px;"></td><td></td></tr>
      <tr><td style="height:35px;"></td><td></td></tr>
    </table>
    <h3 style="padding-bottom: -15px; padding-top:-15px;">Panchkarma Advice:-</h3><br><br><br><br><br><br><br>
      Patient Signature &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;  Doctor Signature

<div style="page-break-before: always;"></div>
                        <!--*************************************************
                            *********cghs page no 3******************
                        ****************************************************-->

<?php
$treatinfo1 = unserialize($patientcghs['treatment']);
// print_r($patientcghs['treatment']);
foreach($treatinfo1 as $treatinfo11){

?>
Date:-
<table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"><b><?php echo $treatinfo11['value2']; ?></b></td><td><b><?php echo $treatinfo11['value1']; ?></b></td><td><b><?php echo $treatinfo11['value3']; ?></b></td></tr>
  </table><br>
<?php } ?>
Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
  Date:-
 <table style="width:100%;">
  <tr><td>Churan I Powder I Kit</td><td>Tablets / Capsule</td><td>Liquid / Drops</td></tr>
  <tr><td style="height:90px;"></td><td></td><td></td></tr>
  </table><br>
  <h5 style="padding-top: -15px;"></h5>
   <div style="page-break-before: always;"></div>
<h5 style="padding-top: -15px;"></h5>

               <!--*************************************************
                      *********cghs page no 4******************
                ****************************************************-->
<h2 style="text-align:center;">DATE MORNING TO NIGHT DIET FULL DETAILS</h2>
<table style="width:100%;">
  <tr><th style="height:25px;">DATE</th><th>MORNING TO NIGHT DIET FULL DETAILS</th></tr>
    <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr>
 <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr> <tr><td rowspan="2"></td><td style="height:80px; padding-top: -45px;">Last Day - </td></tr>
    <tr><td style="height:30px;">Today -</td></tr>
</table>


<div style="page-break-before: always;"></div>

                 <!--*************************************************
                      *********cghs page no 6******************
                ****************************************************-->
<div class="top_header" style="padding:-20px; margin:0px;">
     <div class="row" style="padding-top:-50px;"> 
     <table class="logo-table" style="border:none;" border="none">
       <tr style="border:none">
         <td style="border:none">
            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\shuddhi_logo.png" alt="logo">
          </td>
         <td style="border:none">
            <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          </td>
          <?php
          if(!empty($getCurrentBranch['branch_logo'])) { ?>
             <td style="border:none">
               <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
             </td>
         <?php
          } ?>
       </tr>
     </table><br>
     </div> 
 </div>
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>,  <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?>, PH.<?php echo $patientcghs['phone_number']; ?>
    
     <div style="border-top:1px solid #333;">
     </div>
     <h2 style="text-align: center; padding-top:-5px;">Nutritional Assessment Form</h2>
     <h4 style="font-weight: bold; ">I. Identifying Information </h4>
      <div style="padding:-20px 0px -10px 20px;"><p>Full Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Date :________________________</p>
     <p>UHID NO: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Age: <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
     </div>
     <p> <b>Ethnicity: <?php echo $patientcghs['religion']; ?>  </b>
     Hindu Muslim <input type="checkbox">&nbsp;&nbsp;
     Christian  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Sikh  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Jain  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Tribe  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Other: -<input type="checkbox"></p>
     <p>Referring Clinician:_______________________________________________________________</p>
     <p>Reason(s) For Visit:______________________________________________________________</p>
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
          <p>HBA1C .................................... SINCE ......................................... MEDICATION <br>
          LAST RECORDED VALUE ........................... SINCE ........................ MEDICATION<br>
          STENT/BYPASS/MEDICINE SINCE ................................................. MEDICATION<br>
          REPORTS .................................... SINCE .................................. MEDICATION<br>
          MENSTRUALCYCLE ......................... SINCE ............................. MEDICATION</p>
       </div>
       <div class="middlediv" style="width: 15%; float: right;">
          <p>Yes or No<br>Yes or No<br>Yes or No<br>Yes or No<br> HISTORY </p>
       </div>
    </div>
    <p style="line-height: 18px; padding-top:-10px;"><b>Are you allergic to any food or drink? Yes or No</b><br>
    If yes, please specify: --_______________________________________________________________________________________________<br>
    Do you get a rash or edema from your allergy? Yes or No<br>
    <b>Do you take any vitamins, minerals and/or food supplements? Yes or No</b><br>
    If yes, which ones<br>
    <b>Have you had any major injuries, hospitalizations, or operations? Yes or No</b><br>
    If yes, what__________________________________________________________________________________________________________<br>
    <b> Do you have any chronic illnesses? Yes or No</b><br>
    If yes, please explain_________________________________________________________________________________________________<br>
    (Examples: Shortness of breath, Heartburn, Constipation, Excessive thirst, Headaches, Pain, bleeding etc)<br>
    <b>Do you take any medications on a regular basis? Yes or No</b><br>
    If yes, what medication and what dosage_______________________________________________________________________________<br>
    <b>Please explain about</b><br>
    Appetite:&nbsp;&nbsp;Food habits:&nbsp;&nbsp; Daily working hours:&nbsp;&nbsp;Exercise:&nbsp;&nbsp;Job profile:&nbsp;Height:&nbsp;&nbsp;Weight:<br>
    <b> Have you ever been diagnosed or do you suffer from anxiety? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br>
    <b>Have you ever been diagnosed or do you suffer from depression? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br>
    <b> Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br><br></p>

    <div class="outerDiv">
       <div class="leftDiv" style=" width: 50%; float: left;">
            <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Doctor Signature</p>
           </div>
       <div class="rightDiv" style="width: 50%; float: right;">
            <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Patient Signature</p>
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
