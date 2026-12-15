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
        
        .noBorder {
            border:none !important;
        }
        .noBorder th , .noBorder td{
                        border:none !important;
                        padding-bottom:10px;
                        padding-right:5px !important;

        }
        
        .outer_noBorder{width:140px !important;padding-left:5px;}
     </style>

  </head>
  <body>


                        <!--*************************************************
                               *********cghs page no 2*****************
                        ****************************************************-->
                    <?php
$branchId=$this->session->userdata('login_branch');
// print_r($getCurrentBranch); echo "<br>"; die;
    ?>
    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="row" style="padding-top:-20px;padding-bottom:10px;">
     <table class="logo-table" style="border:none;" border="none">
       <tr style="border:none">
         <td style="border:none">
            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\logo11.png" alt="logo">
          </td>
         <td style="border:none">
            <img style="max-width: 500px; margin-top:10px" src="public\uploads\jeenasikho_lifecare.jpeg" >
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
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
    <hr style="border-top:3px solid #000;">
    <h4 style="text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:25px; font-size:18px;">DISCHARGE SUMMARY (छुट्टी फार्म) /LAMA</h4>
    <p style="font-size:14px;">UHID :<b><?php echo $patientcghs['uhid']; ?>&nbsp; &nbsp;</b>
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Bed No. :
    Date:.............................  &nbsp;
    </p>
<div style="border: 1px solid black;">
     <p style="padding-left:5px;  line-height: 2 ;">
    Patient's Name (रोगी का नाम): <b><?php echo $patientcghs['patient']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    Sex ( लिंग ): <b><?php echo $patientcghs['gender']; ?></b><br>
    W/O, S/O, D/O (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
   Address: <b> <?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b><br>
  DOA (भर्ती की तारीख): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  DOD (भर्ती की तारीख): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  TOA (भर्ती की तारीख): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b><br>
 TOD (भर्ती की तारीख): <b></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
Chief Consultant(मुख्य सलाहकार): ......................................................................................</p>
</div>
<p style="line-height:2">CHIEF COMPLAINT AND HISTORY (मुख्य शिकायत और इतिहास)................................................................................................................<br>................................................................................................................................................................................................<br>
................................................................................................................................................................................................<br>.............................................................................................................................................................................................<br>
Past Medical History(पिछला मेडिकल इतिहास)............................................................................................................................................<br>
................................................................................................................................................................................................<br>
Family History(परिवार के इतिहास)..................................................................................................................................................................</p>
 <h4 style="margin-top:-5px;">Pain Scale - </h4>
    <div class="outer" style="font-size:13px; padding-top:-20px;">
       <div class="leftdiv" style=" width: 33%; float: left;">
        <h4>VITAL PARAMETERS</h4>
          <!--<ol style="color:#35353a; font-size:13px; line-height: 20px;">-->
          <!--  <li>B.P. <input type="text" ></li>-->
          <!--   <li>P/R <input type="text"></li>-->
          <!--   <li>SUGAR <input type="text" ></li>-->
          <!--   <li>WEIGHT <input type="text" ></li>-->
          <!--   <li>HEIGHT <input type="text" ></li>-->
          <!--   <li>MENSTRUAL HISTORY <input type="text" ></li>-->
          <!--</ol>-->
          <table class="noBorder" cellspacing="0" cellpadding="0">
              <tr>
                  <td style="width:50px">B.P.</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
               <tr>
                   <td style="width:50px">P/R</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                   <td style="width:50px">SUGAR</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
               <tr>
                   <td style="width:50px" >WEIGHT</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
               <tr>
                  <td style="width:50px">HEIGHT</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
                <tr>
                   <td style="width:50px">MENSTRUAL HISTORY </td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
          </table>
        </div>
       <div class="rightdiv" style="width: 33%; float: right;">
        <h4>ASTHA VIDHA PARIKSHA</h4>
         <!--<ol style="color:#35353a; font-size:13px; line-height: 20px;">-->
         <!--   <li>NADI <input type="text" ></li>-->
         <!--    <li>MALA <input type="text" ></li>-->
         <!--    <li>MUTRA <input type="text" ></li>-->
         <!--    <li>JIWHA <input type="text" ></li>-->
         <!--    <li>SHABDA <input type="text" ></li>-->
         <!--    <li>SPARSHA <input type="text" ></li>-->
         <!--    <li>AKRUTI <input type="text" ></li>-->
         <!--    <li>DRIKA <input type="text" ></li>-->
         <!--    </ol>-->
         
         <table class="noBorder" cellspacing="0" cellpadding="0">
          <tr>
            <td>NADI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>MALA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>MUTRA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>JIWHA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>SHABDA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>SPARSHA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>AKRUTI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
          <tr>
            <td>DRIKA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
          </tr>
        </table>
        </div>
        <div class="rightdiv" style="width: 33%; float: right;">
          <h4>DASH VIDHA PARIKSHA</h4>
          <!--<ol style="color:#35353a; font-size:13px; line-height: 20px;">-->
          <!--  <li>PRAKRUTI <input type="text" ></li>-->
          <!--   <li>VIKRUTI <input type="text" ></li>-->
          <!--   <li>SARA <input type="text" ></li>-->
          <!--   <li>SAMHANA <input type="text" ></li>-->
          <!--   <li>PRAMANA <input type="text" ></li>-->
          <!--   <li>SATMYA <input type="text" ></li>-->
          <!--   <li>SATVA <input type="text" ></li>-->
          <!--   <li>AGNI <input type="text" ></li>-->
          <!--   <li>VAYA <input type="text" ></li>-->
          <!--   <li>VYAYAM SHAKTI <input type="text" ></li>-->
          <!--  </ol>-->
          
          <table class="noBorder" cellspacing="0" cellpadding="0">
              <tr>
                <td>PRAKRUTI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>VIKRUTI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>SARA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>SAMHANA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>PRAMANA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>SATMYA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>SATVA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>AGNI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>VAYA</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
              <tr>
                <td>VYAYAM SHAKTI</td>
                  <td> <input type="text" class="outer_noBorder" /></td>
              </tr>
            </table>
       </div>
       </div>
            <p style="padding-left:5px;  line-height: 2 ;">INVESTIGATION EXAMINATION_____________________________________________________________________________<br>
            PANCHKARMA PROCEDURE_____________________________________________________________________________<br>
            DIAGNOSIS AND TREATMENT SUMMARY(रोग चिकित्सा वृतांत):<br><br><br>
        DIET ADVISE ON DISCHARGE (आहार निर्देष):_________________________________________________________________________</p>

     <div style="page-break-before: always;"></div>


                        <!--*************************************************
                               *********cghs page no 3******************
                        ****************************************************-->



  <h4>CONDITION AT THE TIME OF DISCHARGE</h4><br><br>
    <p>Home
    <input type="text"> &ensp;&ensp;
    Dead
    <input type="text"> &ensp;&ensp;
    Referred
    <input type="text"> &ensp;&ensp;
    Lama
    <input type="text"> &ensp;&ensp;
    </p><br><br>
    <p>Other Discharge Grounds(if any) - DAMA / LAMA / DORP</p><br><br><br>
    <p>Follow Up</p><br><br>
    <p>1. WHEN TO OBTAIN EMERGENCY CALL (आपातकालीन समस्या में सम्पर्क)  PH No.</p><br><br><br>

    <div class="outerDiv">
       <div class="leftDiv" style="  width: 65%; float: left;">
          A)
       </div>
       <div class="rightDiv" style="width: 30%; float: right;">
         B)
       </div>
    </div><br><br><br>
    <p>Treatment Outcome at Discharge Time</p><br><br><br><br>
    <p>Medicine After Discharge (औषधि छुट्टी के बाद ):<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        Date .....................................................
        Dr. Name .....................................................
        Sign ......................................................</p>


    <div style="page-break-before: always;"></div>
                         <!--*************************************************
                                *********cghs page no 4******************
                         ****************************************************-->
    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="row" style="padding-top:-20px;padding-bottom:10px;">
     <table class="logo-table" style="border:none;" border="none">
       <tr style="border:none">
         <td style="border:none">
            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\logo11.png" alt="logo">
          </td>
         <td style="border:none">
            <img style="max-width: 500px; margin-top:10px" src="public\uploads\jeenasikho_lifecare.jpeg" >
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
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     
     <div style="border-top:1px solid #000;">
     </div>
    <h4 style="text-align: center;"><u>Feedback Form</u>(प्रतिक्रिया फॉर्म)</h4>
     <p>Name/ नाम: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Age(आयु): <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Sex(लिंग): <b><?php echo $patientcghs['gender']; ?></b></p>
     <p>OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; UHID No: <b><?php echo $patientcghs['uhid']; ?></b></p>
     <p>Address/ पता: <b> <?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b></p>
     <p>Phone No./ फोन न.: <b><?php //echo $patientcghs['contact_number']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Email/ईमेल : <b><?php echo $patientcghs['email_address']; ?></b></p>
     <p>Name of Doctor / डॉक्टर का नाम: <b><?php echo $patientcghs['name']; ?></b></p>
     <h4 style="padding:10px 0px -10px 0px;">Dear Sir/Madam,प्रिय महोदय/ महोदया</h4>
     <p> We want to know your opinion. We would appreciate if you would spare us a moment of your valuable time in providing: us your feedback regarding various aspects of medical care and hospitality that were extended to your stay here with us.</p>
     <p>
     हम आपकी राय जानना चाहते हैं हम आप की सराहना करेंगे अगर आप हमें अपने मूल्यवान समय का एकक्षण देंगे जो हमें आपकी चिकित्सा, देखभाल और आतिथ्य के विभिन्न पहलुओं के बारे में आप की प्रतिक्रिया प्रदान करने में मदद करता है।
    जो हमारे यहाँ इलाज के दौरान अनुभव किया।</p>
    <table style="width:100%; color:#35353a; font-size:13px; line-height: 20px; ">
       <tr style="text-align: center;">
       <th >S.No</th>
       <th>Services/सेवाएं</th>
       <th>OUT OF 10</th>
       </tr>
       <tr>
       <td style="text-align: center;">1.</td>
       <td>Do you found,Time period spent on your assessment is sufficient or not?</td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>आपकी जांच के लिए डॉक्टर के द्वारा दिया गया समय पर्याप्त है या नहीं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">2.</td>
       <td>Explained about diagnosis and treatment?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>निदान और उपचार के बारे में समझाया ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">3.</td>
       <td>How is work experience of staff?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>कर्मचारियों का कार्य अनुभव कैसा हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">4.</td>
       <td>During your problem did employee or staff respond you on time or not?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>जब आप अपनी समस्या बताते हैं, तो कर्मचारी ठीक से सुनते हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">5.</td>
       <td>Did staff treat you with dignity and respect?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>क्या कर्मचारी आप से गरिमा और सम्मान के साथ व्यवहार करते हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">6.</td>
       <td>How would you feel during treatment?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>ईलाज के दौरान आपने कैसा अनुभव किया ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">7.</td>
       <td>Did you have confidence and trust in the staff?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>क्या आप कर्मचारी के कार्य क्षमता से संतुष्ट हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">8.</td>
       <td>What one thing would you change about the department?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>इस विभाग में कोई एक भी ऐसी चीज जिस में आप सुधार चाहते हैं ? </td>
       <td></td>
       </tr>
       <tr>
       <td colspan="2" style="outline: none; border:none;">
       <b>Your comments / आपके सुझाव</b>
       </td>
       <td style="outline: none; border:none;"> <b>OUT OF 10 Total Out of  &nbsp; &nbsp; /70 </b> </td>
       </tr>
    </table><br>
    <div class="outerDiv">
       <div class="leftDiv" style=" width: 60%; float: left;">
           <p>Signature(Hospital Authority)</p>
           <p>Date:....................................... </p>
       </div>
       <div class="rightDiv" style="width: 35%; float: right;">
           <p>Signature(Patient/Guardian)</p>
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
