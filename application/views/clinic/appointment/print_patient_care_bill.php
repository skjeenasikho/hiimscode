<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Bill Reciept</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
   
<style>
   @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
     .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
    .top-header h4 {
    width: ;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
    }
    th{
        font-size:11px;
          padding:5px;
    }
    td{
        padding:5px 0px;
        border-right:1px solid #000;
        text-align: center;
        font-size:11px;
    }

    table {
      width: 100%;
    }
    </style>
	</head>
  <body>
   <!--*************************************************
*********mpdf header footer page no******************
****************************************************-->
<htmlpageheader name="firstpage" class="hide">
</htmlpageheader>

<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span  class="padding_5"> &nbsp; &nbsp; &nbsp;
     &nbsp; &nbsp; &nbsp;</span>
    <span class="float_right"></span>         
</htmlpageheader>      
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" /> 
   
<htmlpagefooter name="myfooter"  class="hide">                          
     <div align="center">
               <br><span class="padding_10">Page {PAGENO} of {nbpg}</span> 
     </div>
</htmlpagefooter>    

<sethtmlpagefooter name="myfooter" value="on" />
<!--*************************************************
*********#////mpdf header footer page no******************
****************************************************-->
<!--Data display of patient--> 

<div class="container">
    <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
             <div class="container">
                 <div class="row">
                    <div class="col-md-12">
                         <h4 style="letter-spacing:.4px;"> BILL OF SUPPLY </h4>
                         <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($branchData['firm_name']){ echo $branchData['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
                         <p style="width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                             <?php echo $branchData['address'].', '.$branchData['area']; ?><br>
                             Tehsil-<?php echo $branchData['tehsil']; ?>
                             Distt-<?php echo $branchData['district']; ?>(<?php echo $branchData['pin_code']; ?>)
                         </p>
                    </div>
                 </div>
             </div>
       </div>

        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <?php echo $branchData['gst_number']; ?></strong></span></p>
       </div>
</div>

   <div class="detail" width="100%" style="border:1px solid #000;">
         <div class="row">
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:16px; float:left;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Dated:<?php echo date("d-M-Y", strtotime($invoice_date)) ; ?></p>
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Name: <?php echo $PatientPackage['patientDetails']['patient']; ?><br>
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Father/Husband Name: <?php echo $patientDetails['parent_name']; ?><br>
              Address: <?php echo $PatientPackage['patientDetails']['address'].','.$PatientPackage['patientDetails']['city'].','.$PatientPackage['patientDetails']['state'].','.$PatientPackage['patientDetails']['pin_code']; ?><br>
                 Place of Supply : <?php echo $PatientPackage['patientDetails']['state']; ?></p>
             </div>
             <div class="col-md-6" width="15%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="25%" style="font-size:12px; line-height: 24px; float: right;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;" > Invoice: <?php echo $invoiceID; ?></p>
                <p style="line-height:16px; font-size:11px; ">Sex: <?php echo $PatientPackage['patientDetails']['gender']; ?></p>
                <p style=" font-size:11px; line-height:16px; padding-top:-10px;">UHID : <?php echo $PatientPackage['patientDetails']['uhid']; ?><br>
                  State Name :<?php echo $branchData['state']; ?>, Code : <?php echo $branchData['state_code']; ?><br>
                 </p>
             </div>
         </div>
    </div>


        <table width="100%" >
            <tr style="background: #c2fafc;">
                <th width="40%">Description of Services</th>
                <th width="10%">Code</th>
                <th width="10%" style="text-align: left; padding-left:15px;">Quantity</th>
                <th width="10%">Rate</th>
              
                <th width="10%">Amount</th>
             </tr>
              <?php  
              $therapyTotalPrice=0;  
              foreach($PatientPackage['PatientTherapy'] as $ExtraTherapy){ ?>
              <tr style="border:1px solid #000;">
                <td class="row" style="border:1px solid #000;"><?php echo $ExtraTherapy['therapy_name']; ?></td>
                <td class="row" style="border:1px solid #000;"><?php echo $ExtraTherapy['hsn_code']; ?></td>
                <td class="row" style="border:1px solid #000;"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row" style="border:1px solid #000;"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row" style="border:1px solid #000;"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
            </tr>
            <?php
            $totalTherapyPrice+=$ExtraTherapy['total']*$ExtraTherapy['therapy_price'];
              }
             ?>
   <tr >
       	 	<td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px;"> Total Amount </td>
       	   <td style="text-align: center; border-right: 1px solid #000; padding-left:15px;"> <?php echo $totalTherapyPrice; ?></td>
       	 </tr>
           
            <tr >
            <td colspan="2"  style=" padding-left:15px;  border-bottom:none;"></td>
                <td  colspan="2" class="row" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; border-top: 1px solid #000; border-left: 1px solid #000;">Discount </strong>
                <?php if($PatientPackage['patientDiscount']['discount_percentage']){
                 echo $PatientPackage['patientDiscount']['discount_percentage']."%";
                } ?></td>
                <td  class="row"  style="border-bottom: 1px solid #000; border-top: 1px solid #000;">
                 <?php $totalPrice= $totalTherapyPrice;              
                if(!empty($PatientPackage['patientDiscount'])){      
                  if($PatientPackage['patientDiscount']['discount_percentage']){
                   echo $totalPrice * ($PatientPackage['patientDiscount']['discount_percentage'] / 100);
                  }else{
                   echo "₹ ".$PatientPackage['patientDiscount']['discount_fixed']; 
                  }
                }else{ echo 0; }
                ?>
                </td>
            </tr>
           
    	<tr>
          <td colspan="2"  style=" padding-left:15px; border-top:none; border-right: 1px solid #000; text-align:left;"> Bank Name : <?php echo $patientDetails['bank_name']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> SGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	  <tr>
       	   
            <td colspan="2" style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> A/C No. : <?php echo $patientDetails['acc_no']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;"> CGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	 <tr>
       	   
            <td colspan="2"  style=" padding-left:15px;  border-bottom:none; border-right: 1px solid #000; text-align:left;"> Ifsc Code : <?php echo $patientDetails['ifsc_code']; ?></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> IGST@  0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

           
            <tr >
            <td colspan="2"  style=" padding-left:15px; border-top:none; border-right: 1px solid #000; text-align:left;"> Branch Name: <?php echo $patientDetails['branch_name']; ?> </td> 
                <td  colspan="2" class="row" style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px; ">Payable Total ₹</td>
                <td  class="row" style="font-size:15px; font-weight:700;">
                <?php 
                $totalPrice= $totalTherapyPrice; 
                if(!empty($PatientPackage['patientDiscount'])){      
                if($PatientPackage['patientDiscount']['discount_percentage']!=''){
                   echo $totalPayable= $totalPrice - ($totalPrice * ($PatientPackage['patientDiscount']['discount_percentage'] / 100));
                //    echo $totalPayable = $totalPrice - $totalDiscount ;
                 }
                  if($PatientPackage['patientDiscount']['discount_fixed']!=''){
                 
                  $totalPayable = $totalPrice - $PatientPackage['patientDiscount']['discount_fixed'];
                  echo $totalPayable;
                 }
                 }else{
                     echo $totalPayable=$totalPrice;
                 }
               ?>
             </td>
            </tr>
        </table> 
        
    
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">        
                   THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:11px; line-height: 20px;  padding:20px 15px; text-align: end;">
                  <p>For JEENA SIKHO LIFE CARE LTD.</p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>

 </div><!-- container -->
  </body>
</html>
	