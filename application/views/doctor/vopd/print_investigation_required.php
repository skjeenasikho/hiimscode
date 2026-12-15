<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Investigation Required Form</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.min.css" integrity="sha510-FEQLazq9ecqLN5T6wWq26hCZf7kPqUbFC9vsHNbXMJtSZZWAcbJspT+/NEAQkBfFReZ8r9QlA9JHaAuo28MTJA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha510-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  </head>
  <body>

<div class="main-content" >
     <div class="row" style="padding-top:-50px;">
          <div class="leftdiv1" style="width: 25%; float: left; margin: 5px;">
            <img style="max-width: 150px; margin-left:0px; margin-top:18px;" src="public\uploads\Acharya-Manish-ji.png" alt="logo">
         </div>
   <div class="rightdiv1" style="width: 70%; float: left;  margin: 5px; ">
     <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
      <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;"><b>REGD OFFICE: </b><?php echo $patient['address']; ?>, <?php echo $patient['district']; ?>, <?php echo $patient['state']; ?>-<?php echo $patient['pin_code']; ?>
   </div>
<hr style="margin-top:-9px; height:2px; color:#39594c;">
  </div>
<div class="row padding_9 d-flex justify-content-between">
<div class="leftdiv1" style="width: 20%; float: left; border-right: 1px dotted #000; margin: 5px; margin-left: -35px; ">
<p style="border-bottom:1px solid #000; ">Advisor & Consultants:-</p>
<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR.GITIKA CHAUDHARY<br></b>
BAMS (Ayurvedacharya)
Registration No. 4318-1 </p>

<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR. NIDHI POONIA<br></b>
BAMS (Ayurvedacharya)
Regn. No. 55350</p>

<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR. AVIRA GAUTAM<br></b>
MD (Rog Nidan), M.B.A (H.M)
CCIM Registration No-179629</p>

<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR. PRIYANK<br></b>
BAMS (Ayurvedacharya)
Registration No. 3758</p>

<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR. NIDHI GOSWAMI<br></b>
BAMS (Ayurvedacharya)</p>

<p style="border-bottom:1px dotted #000; padding-bottom:5px; font-size: 9px;"><b style="font-size:10px;">DR. RAGHVENDRA</b>
BAMS (Ayurvedacharya)</p>

<span style="font-size:9px;">Website: www.shuddhi.com<br>
Email Id: custcare@jeenasikho.co.in</span>
<div>
<!-- <p style="border-bottom:1px dotted #000; padding-bottom:5px; text-align: center;">REMARKS</p>
 <p style="border-bottom:1px solid #000; padding-bottom:5px;"><?php //echo $patient['remarks']; ?></p> -->
<p>Referred by.</p>
<?php echo $patient['file_signed']; ?>
<?php echo $patient['file_stamp']; ?>
<span style="font-size:9px;">Signature & Stamp of Doctor</span>
</div>
</div>
<div class="rightdiv2" style="width: 80%; float: left;  margin: 5px; ">
    <table style="border: 1px solid #000; width:100%; margin-top:-15px;">
          <tr><td>Date: <?php echo date("d-m-Y", strtotime($patient['created_at']));  ?></td></tr>
          <tr><td>Name: <?php echo $patient['patient']; ?></td></tr>
          <tr><td>Mob: <?php echo $patient['contact_number']; ?></td>
          <td>Age: <?php echo $patient['age']; ?></td>
          <td>Sex: <?php echo $patient['gender']; ?></td></tr>
    </table>
       <h3 style="text-align: center; "><u style="padding-top:2px;">INVESTIGATION REQUIRED</u></h3>
<?php
if(!empty(unserialize($patient['LFT'])) || !empty(unserialize($patient['LP'])) || !empty(unserialize($patient['RT'])) || !empty(unserialize($patient['UE'])) || !empty(unserialize($patient['DIABETES']))){ ?>
      <div class="leftdiv">
<p style="font-size:10px;">
 <?php
     if($patient['LFT'] != 'N;') {
          echo '<b style="font-size:9px;">LIVER FUNCTION TEST(LFT)</b>'."<br>";
     } else {

     }
     $LFT1=unserialize($patient['LFT']);
     $sr=1;
     foreach($LFT1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
    ?><br>

<?php
 if($patient['LP'] != 'N;') {
          echo '<b style="font-size:9px;">LIPID PROFILE</b>'."<br>";
     } else {

     }
     $LP1=unserialize($patient['LP']);
  $sr=1;
     foreach($LP1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
 ?><br>

<?php
if($patient['RT'] != 'N;') {
          echo '<b style="font-size:9px;">RENAL TEST</b>'."<br>";
     } else {

     }
     $RT1=unserialize($patient['RT']);
   $sr=1;
     foreach($RT1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
 ?><br>

<?php
if($patient['UE'] != 'N;') {
          echo '<b style="font-size:9px;">URINE EXAMINATION</b>'."<br>";
     } else {

     }
     $UE1=unserialize($patient['UE']);
    $sr=1;
     foreach($UE1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
 ?><br>

<?php
if($patient['DIABETES'] != 'N;') {
          echo '<b style="font-size:9px;">DIABETES</b>'."<br>";
     } else {

     }
       $DIABETES1=unserialize($patient['DIABETES']);
      $sr=1;
     foreach($DIABETES1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
    ?>
</p>
</div>
<?php } ?>
<?php if(!empty(unserialize($patient['CARDIOLOGY'])) || !empty(unserialize($patient['RAD'])) || !empty(unserialize($patient['SE'])) || !empty(unserialize($patient['GDI']))){ ?>
 <div class="centerdiv">
     <p style="font-size:10px;">
<?php
if($patient['CARDIOLOGY'] != 'N;') {
          echo '<b style="font-size:9px;">CARDIOLOGY</b>'."<br>";
     } else {
     }
       $CARDIOLOGY1=unserialize($patient['CARDIOLOGY']);
      $sr=1;
     foreach($CARDIOLOGY1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
 ?><br>

<?php
if($patient['RAD'] != 'N;') {
          echo '<b style="font-size:9px;">RHEUMATOLOGY/AUTOIMMUNE DISORDER</b>'."<br>";
     } else {

     }
     $RAD1=unserialize($patient['RAD']);
      $sr=1;
    foreach($RAD1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
     ?><br>

<?php
if($patient['SE'] != 'N;') {
          echo '<b style="font-size:9px;">STOOL EXAMINATION</b>'."<br>";
     } else {

     }
   $SE1=unserialize($patient['SE']);
   $sr=1;
foreach($SE1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
     ?><br>

<?php
if($patient['GDI'] != 'N;') {
          echo '<b style="font-size:9px;">GENETIC DISEASE INVESTIGATIONS (During Pregnancy)</b>'."<br>";
     } else {

     }
      $GDI1=unserialize($patient['GDI']);
      $sr=1;
   foreach($GDI1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
?>
</p>
</div>
<?php } ?>
<?php
if(!empty(unserialize($patient['HP'])) || !empty(unserialize($patient['ENDOCRINOLOGY'])) || !empty(unserialize($patient['SA'])) || !empty(unserialize($patient['NEUROLOGY'])) || !empty(unserialize($patient['HEMATOCRIT'])) || !empty(unserialize($patient['DEFICIENCIES'])) || !empty(unserialize($patient['TUBERCULOSIS'])) || !empty(unserialize($patient['ALLERGY'])) || !empty(unserialize($patient['TM'])) || !empty(unserialize($patient['RADIOLOGY']))){
  ?>
  <div class="rightdiv">
     <p style="font-size:10px;">
<?php
if($patient['HP'] != 'N;') {
          echo '<b style="font-size:9px;">HORMONE PROFILE</b>'."<br>";
     } else {

     }
     $HP1=unserialize($patient['HP']);
     $sr=1;
  foreach($HP1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
     ?><br>

<?php
if($patient['ENDOCRINOLOGY'] != 'N;') {
          echo '<b style="font-size:9px;">ENDOCRINOLOGY</b>'."<br>";
     } else {

     }
$ENDOCRINOLOGY1=unserialize($patient['ENDOCRINOLOGY']);
$sr=1;
     foreach($ENDOCRINOLOGY1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "<br>";
      $sr++;
    }
 ?><br>

<?php
if($patient['SA'] != 'N;') {
          echo '<b style="font-size:9px;">SEMEN ANALYSIS</b>'."<br>";
     } else {

     }
     $SA1=unserialize($patient['SA']);
     $sr=2;
     foreach($SA1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br>

<?php
if($patient['NEUROLOGY'] != 'N;') {
          echo '<b style="font-size:9px;">NEUROLOGY</b>'."<br>";
     } else {

     }
     $NEUROLOGY1=unserialize($patient['NEUROLOGY']);
     $sr=1;
  foreach($NEUROLOGY1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br><br>

<?php
if($patient['HEMATOCRIT'] != 'N;') {
          echo '<b style="font-size:9px;">HEMATOCRIT</b>'."<br>";
     } else {

     }
     $HEMATOCRIT1=unserialize($patient['HEMATOCRIT']);
     $sr=1;
    foreach($HEMATOCRIT1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br><br>

<?php
if($patient['DEFICIENCIES'] != 'N;') {
          echo '<b style="font-size:9px;">DEFICIENCIES</b>'."<br>";
     } else {

     }
     $DEFICIENCIES1=unserialize($patient['DEFICIENCIES']);
       $sr=1;
    foreach($DEFICIENCIES1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br><br>

<?php
if($patient['TUBERCULOSIS'] != 'N;') {
          echo '<b style="font-size:9px;">TUBERCULOSIS</b>'."<br>";
     } else {

     }
     $TUBERCULOSIS1=unserialize($patient['TUBERCULOSIS']);
     $sr=1;
    foreach($TUBERCULOSIS1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br></br>

<?php
if($patient['ALLERGY'] != 'N;') {
          echo '<b style="font-size:9px;">ALLERGY</b>'."<br>";
     } else {

     }
     $ALLERGY1=unserialize($patient['ALLERGY']);
     $sr=1;
    foreach($ALLERGY1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br><br>

<?php
if($patient['TM'] != 'N;') {
          echo '<b style="font-size:9px;">TUMOUR MARKER</b>'."<br>";
     } else {

     }
     $TM1=unserialize($patient['TM']);
     $sr=1;
    foreach($TM1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
 ?><br><br>

<?php
if($patient['RADIOLOGY'] != 'N;') {
          echo '<b style="font-size:9px;">RADIOLOGY</b>'."<br>";
     } else {

     }
     $RADIOLOGY1=unserialize($patient['RADIOLOGY']);
      $sr=1;
    foreach($RADIOLOGY1 as $name => $value)
 {
      echo $sr.'.'. ($value) . "&nbsp;&nbsp;&nbsp;";
      $sr++;
    }
  ?>

</p>

</div>
<?php } ?>
<div class="custom-footer">
  <p style="border-bottom:1px dotted #000; padding-bottom:5px; text-align: center;">REMARKS</p>
   <p style="border-bottom:1px solid #000; padding-bottom:5px;"><?php echo $patient['remarks']; ?></p>
</div>
</body>
<style>
.leftdiv {
    width: 35%;
    float: left;
  }

  .centerdiv {
    width: 35%;
    float: left;
  }

  .rightdiv {
    width: 25%;
    float: left;
  }

  .custom-footer {
    margin-top: 20px;
    width: 100%;
    float: left;
  }
</style>
</html>
