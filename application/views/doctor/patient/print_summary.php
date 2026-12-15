<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient CGHS</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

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

        #outer {
   padding-top:50px;
  width: 500px;
  margin: 50px auto 0 auto;
  display: block;
}

#inner {
  background: #000;
  margin: 50px 0px 0px 0px;
  padding: 10px;
  display: block;
  color:white;
  text-align: center;
}
     </style>

  </head>
  <body>


                        <!--*************************************************
                               *********cghs page no 2*****************
                        ****************************************************-->
   <div id="outer">
      <div id="inner"> 
      <b>DISCHARGE SUMMARY (छुट्टी फार्म) /LAMA </b>
  </div>
</div>

 
    <p style="font-size:14px;">UHID :<b><?php echo $patient['uhid']; ?>&nbsp; &nbsp;</b>
    OPD: <?php echo $patient['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Bed No. :
    </p>
<div style="border: 1px solid black;">
    <p style="padding-left:5px;  line-height: 2 ;">
    Patient's Name (रोगी का नाम): <b><?php echo $patient['patient']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    Age (उम्र): <b><?php echo $patient['age']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    Sex ( लिंग ): <b><?php echo $patient['gender']; ?></b><br>
    W/O, S/O, D/O (पिता/पति का नाम): <b><?php echo $patient['parent_name']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    Address: <b> <?php echo $patient['address']; ?>,<?php echo $patient['city']; ?>,<?php echo $patient['state']; ?>-<?php echo $patient['pin_code']; ?></b><br>
    DOA : <b><?php echo date("d-m-Y", strtotime($patient['registration_date']));  ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    TOA : <b><?php echo date("h:i A", strtotime($patient['registration_date']));  ?></b><br>
    DOD : <b><?php echo $patient['discharge_date'] ? date("d-m-Y", strtotime($patient['discharge_date'])) : '';  ?></b>&ensp;&ensp;&ensp; &ensp; &ensp; &ensp;
    TOD : <b><?php echo $patient['discharge_date'] ? date("h:i A", strtotime($patient['discharge_date'])) : '';  ?></b></p>
    </div>
    <p style="line-height:2">
    Chief Consultant(मुख्य सलाहकार):<b> <?php echo $patient['opd_doctor_name'] ? $patient['opd_doctor_name'] : '' ?></b><br>
    CHIEF COMPLAINT AND HISTORY (मुख्य शिकायत और इतिहास):<b><?php echo $patient['chief_complaint']; ?></b><br>
      <?php echo ['chief_complaint']; ?>
    Past Medical History(पिछला मेडिकल इतिहास):<b><?php echo $patient['past_medical_history']; ?></b><br>
    Family History(परिवार के इतिहास):<b><?php echo $patient['family_history']; ?></b></p>
 <h4 style="margin-top:-5px;">Pain Scale - </h4>
<p>Starting Pain Scale-<b><?php echo $patient['starting_scale'] ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;Discharge Time Pain Scale-<b><?php echo $patient['discharge_scale'] ?></b></p>



    <div class="outer" style="font-size:13px; padding-top:-20px;">
       <div class="leftdiv" style=" width: 33%; float: left;">
            <h4>VITAL PARAMETERS</h4>
               <?php
                     $vitalinName = array("B.P", "P/R", "SUGAR", "WEIGHT", "HEIGHT", "MENSTRUAL HISTORY");
                     if(!empty($patient['vitals_parameters'])) {
                           $cadinfo=unserialize($patient['vitals_parameters']);
                     } else {
                           $cadinfo=array("","","","","","");
                     }
                     $vitalData = array_combine($vitalinName,$cadinfo);
                            ?>

                        <?php
                        foreach($vitalData as $key => $cadinfo1){ ?>
                     <?php echo $key; ?>: <b><?php echo $cadinfo1; ?></b><br>
                     <?php } ?>
               </div>

           <div class="rightdiv" style="width: 33%; float: left;">
            <h4>ASTHA VIDHA PARIKSHA</h4>
             <?php
                     $dischargeName = array("NADI","MALA", "MUTRA", "JIWHA", "SHABDA", "SPARSHA", "AKRUTI", "DRIKA");
                     if(!empty($patient['discharge_time_pain'])) {
                           $cadinfo1=unserialize($patient['discharge_time_pain']);
                     } else {
                           $cadinfo1=array("","","","","","","","");
                     }
                     $dischargeData = array_combine($dischargeName,$cadinfo1);
                            ?>

                            <?php
                        foreach($dischargeData as $key => $cadinfo2){ ?>
                    <?php echo $key; ?>:<b><?php echo $cadinfo2; ?></b><br>
                     <?php } ?>
         </div>
        <div class="rightdiv" style="width: 30%; float: right;">
          <h4>DASH VIDHA PARIKSHA</h4>
           <?php
                     $dashVidhaName = array("PRAKRUTI", "VIKRUTI", "SARA", "SAMHANA", "PRAMANA", "SATMYA", "SATVA", "AGNI", "VAYA", "VYAYAM SHAKTI");
                     if(!empty($patient['dash_vidha_pariksha'])) {
                           $cadinfo2=unserialize($patient['dash_vidha_pariksha']);
                     } else {
                           $cadinfo2=array("","","","","","","","","","");
                     }
                     $dashVidhaData = array_combine($dashVidhaName,$cadinfo2);

                        foreach($dashVidhaData as $key => $cadinfo3){ ?>
                    <?php echo $key; ?>:<b><?php echo $cadinfo3; ?></b><br>
                     <?php } ?>
         </div>
       </div>
            <p style="padding-left:5px;  line-height: 2 ;">INVESTIGATION EXAMINATION:<b><?php echo $patient['investigation']; ?></b><br>
            PANCHKARMA PROCEDURE: <b><?php echo $patient['panchkarma_procedure']; ?></b><br>
            DIAGNOSIS AND TREATMENT SUMMARY(रोग चिकित्सा वृतांत): <b><?php echo $patient['diagnose_treatment']; ?></b><br><br><br>
        DIET ADVISE ON DISCHARGE (आहार निर्देष): <b><?php echo $patient['diet_advise']; ?></b></p>

     <div style="page-break-before: always;"></div>


                        <!--*************************************************
                               *********cghs page no 3******************
                        ****************************************************-->
            <div id="outer">
               <b>CONDITION AT THE TIME OF DISCHARGE</b>
                        </div><br>
   <b> <?php echo $patient['condition_disharge_text']; ?></b><br><br>
               <?php
                     $conditionName = array("Home", "Dead", "Referred", "Lama");
                     if(!empty($patient['condition_at_the_time'])) {
                           $cadinfo3=unserialize($patient['condition_at_the_time']);
                     } else {
                           $cadinfo3=array("","","","");
                     }
                     $conditionData = array_combine($conditionName,$cadinfo3);
                        foreach($conditionData as $key => $cadinfo4){ ?>
                    <?php echo $key; ?> : <b><?php echo $cadinfo4; ?><br></b>
               <?php } ?>

    <p>Other Discharge Grounds(if any) - DAMA / LAMA / DORP</p><br><br><br>
    <!-- <p>Follow Up:<b><?php //echo $patient['follow_up']; ?></b></p><br><br> -->
    <p>1. WHEN TO OBTAIN EMERGENCY CALL (आपातकालीन समस्या में सम्पर्क)  PH No.<br>
      <b><?php echo $patient['emergency_call']; ?></b></p>

    <div class="outerDiv">
       <div class="leftDiv" style="  width: 50%; float: left;">
          A)<?php echo $patient['emergency_callA']; ?>
       </div>
       <div class="rightDiv" style="width: 50%; float: right;">
         B)<?php echo $patient['emergency_callB']; ?>
       </div>
    </div><br><br><br>
        <div class="sub-card4">
            <p style="padding-right:5px; font-size:13px !important; font-weight:bold; color:#000;">2. Medicine After Discharge (औषधि छुट्टी के बाद ):<br>
             <b><?php echo nl2br($patient['medicine_after_discharge']); ?></b></p>

           <!--  <span style="padding-right:5px; color:#444; padding-right:5px; font-size:12px !important;">
                <?php
           // $this->CI =& get_instance();
          //  $this->CI->load->database();
//$this->CI->load->model('Medicine_model');
           // $medicineArr = $this->CI->Medicine_model->get_patient_medicine_list($patient['patient_id']);
           // $sr=A;
            //foreach($medicineArr as $c){
           // if(!empty($c['medicine_id'])){
            //$medicineData = $this->CI->Medicine_model->//get_medicine($c['medicine_id']);
             //echo "<p style='font-size:12px; color:#444;' class='medi-text'> $sr) ".$medicineData['name']." &nbsp;  &nbsp; Days:".$c['days']."</p>";
            //}else{
             //echo "<p style='font-size:12px; color:#444;' class='medi-text'> $sr) ".$c['medicine_name']." &nbsp;  &nbsp; Days:".$c['days']."</p>";
            //}
         //   $sr++;
           //}
            ?></span> -->
        </div>
        Date .............................
        Dr. Name .........................
        Sign ..............................</p>

