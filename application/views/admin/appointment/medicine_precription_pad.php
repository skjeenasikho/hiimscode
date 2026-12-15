<!--*************************************************
   *********mpdf header footer page no******************
   ****************************************************-->
<html>
   <head></head>
   <body>
      <htmlpageheader name="firstpage" class="hide">
      </htmlpageheader>
      <htmlpageheader name="otherpages" class="hide">
         <span class="float_left"></span>
         <span class="padding_5"></span>
         <span class="float_right"></span>
      </htmlpageheader>
      <sethtmlpageheader name="firstpage" value="on" show-this-page="1">
      <sethtmlpageheader name="otherpages" value="on">
      <htmlpagefooter name="myfooter" class="hide">
         <div align="center">
            <br>
            <span class="padding_10">Page {PAGENO} of {nbpg}</span>
         </div>
      </htmlpagefooter>
      <sethtmlpagefooter name="myfooter" value="on">
      <!--*************************************************
         *********#////mpdf header footer page no******************
         ****************************************************-->
      <style>
         p{
         padding-left: 10px;
         }                      
         table, th, td {
         border: 1px solid black;
         border-collapse: collapse;
         padding:5px;
         }
      </style>           
      <div class="main-content">
         <div class="top_header" style="padding:-20px; margin:0px; ">
     <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
        <img style="max-width: 200px; margin-left:-20px; margin-top:-10px;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 70%; float: left; padding-left:15px">
        <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare.jpeg" >
          <p style="text-align: center;"><?php echo $patient_medicine['branch_address']; ?>,<?php echo $patient_medicine['branch_state']; ?>,<?php echo $patient_medicine['branch_district']; ?>,<?php echo $patient_medicine['branch_pincode']; ?>,Ph:-<?php echo $patient_medicine['phone_number']; ?></p>
     </div>
     </div>
         <div style="border:1px solid black; margin-top: 5px;">
            <h3 style="padding-left: 20px;">Doctor Details :-</h3>
            <p><?php echo $patient_medicine['name']; ?><br>
               <?php echo $patient_medicine['doctor_address']; ?><br>
               <?php echo $patient_medicine['email']; ?>
            </p>
            <div class="mainDiv" style="border-top:1px solid black;">
               <div class="leftDiv" style="width: 60%; float: left;">
                  <h3 style="padding-left: 10px;">Patient Details :-</h3>
                  <p>Patient Name :<?php echo $patient_medicine['patient']; ?><br>
                     Patient ID.<?php echo $patient_medicine['patient_id']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Gender:<?php echo $patient_medicine['gender']; ?><br>
                     UHID:<?php echo $patient_medicine['uhid']; ?>&nbsp;&nbsp;&nbsp;&nbsp; Age:<?php echo $patient_medicine['age']; ?><br>
                     Patient Contact No :<?php echo $patient_medicine['contact_number']; ?><br>
                     Patient Email:<?php echo $patient_medicine['email_address']; ?><br>
                     Address:<?php echo $patient_medicine['address']; ?>
                  </p>
               </div>
               <!-- <div class="rightDiv1" style="width: 40%; float: right;">
                  <h3 style="padding-left: 10px;">ORDER NO :</h3>
                  <table>
                     <tr>
                        <th>PRICE:<?php //echo $medTotal; ?></th>
                     </tr>
                     <tr>
                        <th>DISCOUNT:</th>
                     </tr>
                     <tr>
                        <th>ADVANCED:</th>
                     </tr>
                     <tr>
                        <th>RECEIVED:</th>
                     </tr>
                     <tr>
                        <th>DUE:</th>
                     </tr>

                  </table>
               </div> -->
            </div>
         </div>
         <div class="mainDiv" style="border-bottom: 1px solid black;">
            <h3 style="padding-left: 10px;">PRESCRIPTION:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DATE:<?php echo date("d-m-Y"); ?></h3>
         </div>
         <div class="mainDiv" style="margin: 10px 10px 10px;">
            <table style="width:100%;">
               <tbody>
                  <tr>
                     <th style="text-align:left; width:250px;">Drug Name</th>
                     <th style="width: 20px;">QTY</th>
                     <th>Prescription</th>
                  </tr>
                  <?php  
                     $sr=1;
                     // print_r($patient_medicine);
                     
                     foreach($PatientMedicineList as $medicine){
                     	
                     	// echo "hjfcshdc ".$medicine1['medicine_name'];die;
                      ?>
                  <tr>
                     <td><?php echo $medicine['medicine_name']; ?></td>
                     <td><?php echo $medicine['qty']; ?></td>
                     <td>
                        <!-- dosage-:<?php //echo $medicine['dosage']; ?>,frequency-:<?php //echo $medicine['frequency']; ?>,days-:<?php //echo $medicine['days']; ?> -->
                               
                        </td>
                  </tr>
                  <?php  $sr++; 
                     }
                       ?>
               </tbody>
            </table>
         </div>
      </div>
      <div><br>
         <img style="height: 30px; width: 100%;" src="public\uploads\images\medicine1-inv.jpg">
      </div>
      </div>
      </div>