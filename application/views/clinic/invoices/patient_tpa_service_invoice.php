<!DOCTYPE html>
<html lang="en">
  <head>
      <title>PATIENT BILL</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <style>
     @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
    .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
   .top-header h4 {
    width:110px;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
    }
    th{
        font-size:12px;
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

    .table-border table,
    .table-border th,
    .table-border td {
        border: 1px solid black;
        border-collapse: collapse;
        font-family: Calibri;
        font-size:11px;
    }

    table,
    th,
    td {
        border-collapse: collapse;
        font-family: Calibri;
          font-size:11px;
    }
   .invoice-table p{
     font-size: 11px;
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
                    <div class="col-md-12" style="text-align:center;">

                        <!-- Page Title at TOP -->
                        <h4 style="letter-spacing:0.4px; text-decoration:underline; 
                                margin-bottom:10px; font-family:'Open Sans', sans-serif;">
                            PATIENT BILL
                        </h4>

                    </div>

                    <!-- Logo Right + Branch Info Center -->
                    <div class="col-md-12" style="position:relative; text-align:center;">

                        <!-- Branch Name Center -->
                        <h2 style="color:#120573; font-family:'Open Sans', sans-serif; 
                                letter-spacing:0.5px; margin:0 0 5px 0; line-height:normal;">
                            <?php echo !empty($branchDetail['firm_name']) ? $branchDetail['firm_name'] : 'JEENA SIKHO LIFECARE LTD'; ?>
                        </h2>

                        <!-- Unit name (only for branch 102) -->
                        <?php if($branchDetail['id'] == 102) { ?>
                            <p style="color:#120573; font-size:12px; margin:2px 0; 
                                    font-family:'Open Sans', sans-serif;">
                                (A UNIT OF JEENA SIKHO LIFECARE LTD)
                            </p>
                        <?php } ?>

                        <!-- Address Center -->
                        <p style="color:#120573; font-size:12px; line-height:18px; 
                                font-family:'Open Sans', sans-serif; margin:4px 0;">
                            <?php echo $branchDetail['address']; ?><br>
                            Tehsil-<?php echo $branchDetail['tehsil']; ?>&nbsp; 
                            Distt-<?php echo $branchDetail['district']; ?>, 
                            <?php echo $branchDetail['state']; ?>
                        </p>

                        <!-- Logo Fixed to Right -->
                        <?php if(!empty($getCurrentBranch['branch_logo'])) { ?>
                            <div style="position:absolute; top:0; right:0;">
                                <img style="max-width:120px; height:100px; object-fit:contain;" 
                                    src="public/<?php echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
                            </div>
                        <?php } ?>

                    </div>
                </div>                   
                  <!--<div class="row">
                    <div class="col-md-12">
                         <h4 style="letter-spacing:.4px;">PATIENT BILL</h4>
                          <table class="logo-table" style="border:none;" border="none">
                               <tr style="border:none">
                                 <td style="border:none">
                                    <span>&nbsp;</span>
                                  </td>
                                 <td style="border:none">
                                <h2 style="line-height:10px; color:#120573; font-family:'Open Sans', sans-serif; margin-bottom:-10px;"><?php //if($branchDetail['firm_name']){ echo $branchDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></h2>
                                                
                                  </td>
                                  <?php
                                  //if(!empty($getCurrentBranch['branch_logo'])) { ?>
                                     <td style="border:none">
                                       <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php //echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
                                     </td>
                                 <?php
                                 // } ?>
                               </tr>
                              </table>
                              <br/>
                         <?php //if($branchDetail['id']==102){ ?>
						 <p style=" width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:12px; font-family: 'Open Sans', sans-serif;">(A UNIT OF JEENA SIKHO LIFECARE LTD)</p>
                         <?php //} ?>
                         <p style="padding-top: -30px; width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                           <?php //echo $branchDetail['address']; ?><br>
                            Tehsil-<?php //echo $branchDetail['tehsil']; ?>&nbsp; Distt-<?php //echo $branchDetail['district']; ?>, <?php //echo $branchDetail['state']; ?></span>
                         </p>
                    </div>
                 </div> -->
             </div>
       </div>
	    <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <strong><?php echo $branchDetail['gst_number']; ?></strong></span></p>
       </div>
</div>

<div class="detail" width="100%" style="border:1px solid #000;">
         <div class="row">
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:12px; float:left;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Bill date: <?php echo date("d/m/Y", strtotime($invoiceDetail['created'])); ?></p>
                <p style="line-height:20px; font-size:11px; "> Patient Name: <?php echo $patientDetail['patient']; ?><br>
                 Phone No.: <?php echo $patientDetail['contact_number']; ?><br>
				 Father/Husband Name: <?php echo $patientDetail['parent_name']; ?><br>
                 Admission date: <?php echo date("d/m/Y", strtotime($invoiceDetail['created_at'])); ?><br>		
                 <?php /*Address : <?php echo $patientDetail['address'].', '.$patientDetail['area'].', '.$patientDetail['tehsil'].', '.$patientDetail['city'].', '.$patientDetail['state'].'('.$patientDetail['pin_code'].')';*/?>
				 <?php if(!empty($dischargeDetail['dischargeDate'])){ ?>
                 <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Discharge date: <?php echo date("d/m/Y", strtotime($dischargeDetail['dischargeDate'])); ?></p>
                 <?php } ?>		
				 </p>
             </div>
             <div class="col-md-6" width="15%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="25%" style="font-size:12px; line-height: 15px; float: right;">
               <p style="padding:-8px 0px 0px 0px; font-size:11px;">Invoice No: <?php echo $invoiceSrNumber; ?></p>
				<p style="line-height:16px; font-size:11px; ">Sex: <?php echo $patientDetail['gender']; ?></p>
                <p style=" font-size:11px; line-height:16px; padding-top:-10px;">Age: <?php echo $patientDetail['age']; ?><br>
				 UHID : <?php echo $invoiceDetail['uhid']; ?><br>
				  <?php echo $PatientTherapy[0]['patient_type'] == "day_care" ? "OPD" : "IPD"; echo ' No. :'.$invoiceDetail['patient_id']; ?><br>
                 State Name : <?php echo $branchDetail['state']; ?>, Code : <?php echo $branchDetail['state_code']; ?><br>
                 </p>
             </div>
         </div>
    </div>
	
	<div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">  							
	</span></p>
  </div>
  
    
  <?php
        $hasConsultancyTherapy = false;
        if (!empty($PatientPackage['PatientTherapy'])) {
            foreach ($PatientPackage['PatientTherapy'] as $ExtraTherapy) {
                if (!empty($ExtraTherapy['therapy_category']) && 
                    ($ExtraTherapy['therapy_category'] == 'consultancy')) {
                    $hasConsultancyTherapy = true;
                    break; // stop checking after first match
                }
            }
        }
   ?>
	   <?php  if($hasConsultancyTherapy){?>
	<div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
           <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p></div>
    <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "><strong>CONSULTANCY CHARGES</strong></span></p></div>   
       <table width="100%" >
            <tr style="background: #c2fafc;">
			    <th class="column-header" style="padding:10px;">S No.</th>
			    <th colspan="3" align="left" class="column-header">Consultancy Name</th>
                <!-- <th width="15%" class="column-header">Code</th> -->
				<th class="column-header">Qty.</th>
                <th class="column-header">Rate</th>
                <th class="column-header">Total</th>
            </tr>
			  <?php  $therapyConsultancyTotalPrice=0; 
              $srno=1;			  
			  foreach($PatientPackage['PatientTherapy'] as $ExtraTherapy){ ?>
              <?php  if($ExtraTherapy['therapy_category'] == 'consultancy'){?>
	          <tr style="border:1px solid #000; padding:10px;">
			    <td class="row"><?php $ExtraTherapy['therapy_date'] = date("d/m/Y", strtotime($ExtraTherapy['therapy_date']));
                       //echo $ExtraTherapy['therapy_date'];
                      echo $srno;
                      ?></td>
                <td colspan="3" align="left" class="row" style="padding:10px;"><?php echo $ExtraTherapy['therapy_name']; ?></td>
				        <!-- <td colspan="1" class="row"><?php echo $ExtraTherapy['hsn_code']; ?></td> -->
                <td class="row"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
            </tr>
			<?php $therapyConsultancyTotalPrice = $therapyConsultancyTotalPrice + $therapyTotal;
			$srno++;
			  } 
            }
			 ?>
            <tr style="border:1px solid;">
			    <td align="center" style="padding:10px;"></td>
			    <td align="center" colspan="4" style="border-right: 1px solid #000; padding-left:15px;">TOTAL CONSULTANCY CHARGES</td>
                <td style=" padding-left:15px;  border-right: 1px solid #000;"></td>    
                <td style="border:1px solid;" class="row"> <?php echo $therapyConsultancyTotalPrice; ?></td> 
            </tr>
    	    
		</table>  
        <?php } ?>
        
        <?php
        $hasPanchkarmaTherapy = false;
        if (!empty($PatientPackage['PatientTherapy'])) {
            foreach ($PatientPackage['PatientTherapy'] as $ExtraTherapy) {
                if (!empty($ExtraTherapy['therapy_category']) && 
                    ($ExtraTherapy['therapy_category'] == 'panchkarma')) {
                    $hasPanchkarmaTherapy = true;
                    break; // stop checking after first match
                }
            }
        }
        ?>
        <?php if($hasPanchkarmaTherapy){ ?>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
           <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p>
        </div>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "><strong>PANCHKARMA CHARGES</strong></span></p></div>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
          <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "></span></p>
        </div>
  		      
       <table width="100%" >
            <tr style="background: #c2fafc;">
			    <th class="column-header" style="padding:10px;">S No.</th>
			    <th colspan="3" align="left" width="40%" class="column-header">Panchkarma Name</th>
                <th class="column-header">QTY</th>
                <th class="column-header">Rate</th>
                <th class="column-header">Amount</th>
            </tr>
			  <?php  $therapyPanchkarmaTotalPrice=0; 
              $srno=1;			  
			  foreach($PatientPackage['PatientTherapy'] as $ExtraTherapy){ ?>
              <?php  if($ExtraTherapy['therapy_category'] == 'panchkarma' || $ExtraTherapy['therapy_category'] == 'Other'){?>
	          <tr style="border:1px solid #000;">
			    <td class="row"><?php $ExtraTherapy['therapy_date'] = date("d/m/Y", strtotime($ExtraTherapy['therapy_date']));
                      //echo $ExtraTherapy['therapy_date'];
                      echo $srno;
                      ?></td>
                <td colspan="3"  align="left" class="row" style="padding:10px;"><?php echo $ExtraTherapy['therapy_name']; ?></td>
				<td class="row"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
              </tr>
			<?php $therapyPanchkarmaTotalPrice = $therapyPanchkarmaTotalPrice + $therapyTotal;
			$srno++;
			  } 
            }
			 ?>
            <tr style="border:1px solid;">
			    <td align="center" style="padding:10px;"></td>
			    <td align="center" colspan="4" style="border-right: 1px solid #000; padding-left:15px;">TOTAL PANCHKARMA CHARGES</td>
                <td style=" padding-left:15px;  border-right: 1px solid #000;"></td>    
                <td style="border:1px solid;" class="row"> <?php echo $therapyPanchkarmaTotalPrice; ?></td>
            </tr>
    	</table>
        <?php } ?>
        
<?php
$hasRoomTherapy = false;
if (!empty($PatientPackage['PatientTherapy'])) {
    foreach ($PatientPackage['PatientTherapy'] as $ExtraTherapy) {
        if (!empty($ExtraTherapy['therapy_category']) && 
            ($ExtraTherapy['therapy_category'] == 'room rent')) {
            $hasRoomTherapy = true;
            break; // stop checking after first match
        }
    }
}
?>
<?php  if ($hasRoomTherapy): ?>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "></span></p>
        </div>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
           <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p>
        </div>
         <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "><strong>ROOM RENT CHARGES</strong></span></p></div>
         
       <table width="100%">
            <tr style="background: #c2fafc;">
			    <th class="column-header" style="padding:10px;">S No.</th>
			    <th colspan="3" align="left" width="40%" class="column-header">Room Rent Name</th>
                <th class="column-header">Day</th>
                <th class="column-header">Rate</th>
                <th class="column-header">Amount</th>
            </tr>
			  <?php  $therapyTotalRoomPrice=0; 
              foreach($PatientPackage['PatientTherapy'] as $ExtraTherapy){ ?>
              <?php  if($ExtraTherapy['therapy_category'] == 'room rent'){?>
	          <tr style="border:1px solid #000;">
			    <td class="row"><?php $ExtraTherapy['therapy_date'] = date("d/m/Y", strtotime($ExtraTherapy['therapy_date']));
                      // echo $ExtraTherapy['therapy_date'];
                      echo $srno;
                      ?></td>
                <td colspan="3"  align="left" style="padding:10px;"><?php echo $ExtraTherapy['therapy_name']; ?></td>
			    <td class="row"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
            </tr>
			<?php $therapyTotalRoomPrice = $therapyTotalRoomPrice + $therapyTotal;
			    $srno++;	
			  } 
            }
			 ?>
            <tr style="border:1px solid;">
			    <td align="center" style="padding:10px;"></td>
			    <td align="center" colspan="4" style="border-right: 1px solid #000; padding-left:15px;">TOTAL ROOM RENT CHARGES</td>
                <td style=" padding-left:15px;  border-right: 1px solid #000;"></td>    
                <td style="border:1px solid;" class="row"><?php echo $therapyTotalRoomPrice; ?></td>
                <!-- ₹ -->
            </tr>
    	</table> 
    <?php endif; ?>    
    
  <?php if(isset($combinedMedicines) && !empty($combinedMedicines)){?>
  <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p>
  </div>
    <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
            <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "><strong>MEDICINES CHARGES</strong></span></p>
    </div>
    <?php 
            $extraCols = 0;
            if ($showExpiryDate) $extraCols++;
            if ($showBatchNo) $extraCols++;

            $baseColspan = 5;
            $totalColspan = $baseColspan + $extraCols;
            $colspanValue = ($extraCols > 0) ? ($extraCols + 1) : null;
        ?>
        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:10px; font-size: 11px;width: 100%;">
            <tbody>
                <tr style="background: #c2fafc;">
                    <th align="center" style="padding:10px;">S No.</th>
                    <th align="left" colspan="4" style="padding:10px;">Product Name</th>
                    <th align="center" style="padding:10px;">Quantity</th>
                    <th align="center" style="padding:10px;">Rate</th>
                    <!-- <th align="center" style="padding:10px;">Disc.</th> (Excl GST)-->
                    <th align="center" style="padding:10px;">Amount</th>
                </tr>
                 <?php  
    			    $sr=1;
    			    $gstRate=array();
    			    foreach($combinedMedicines as $Medicine){  
    			    if($Medicine['status']!='returned'){
    			        $totalAmount=$Medicine['quantity']*$Medicine['unit_price'];
    			        $amountAtferDisc=$totalAmount-$Medicine['discount'];
    			        $totalGST= number_format($amountAtferDisc-($amountAtferDisc*(100/(100+$Medicine['gst_rate']))),2);
    			        $totalFinalAmount=$amountAtferDisc-$totalGST;
    			        $totalGSTPrice+=$totalGST;
    			        $GrandtotalWithoutGST+=$totalFinalAmount;
    			        $totalQuantity+=$Medicine['quantity'];
    			        $totalDiscount+=$Medicine['discount'];
    			        $GrandtotalPrice+=$amountAtferDisc;
    			        //$GrandtotalPrice
    			        if(!in_array($Medicine['gst_rate'], $gstRate)){
                         $gstRate[] = $Medicine['gst_rate'];
                         $gstFinalArray[$Medicine['gst_rate']] = array('gst_price' => $totalGST);
    			        }else{
                         $gstFinalArray[$Medicine['gst_rate']]['gst_price'] += $totalGST;
                       }
            	    ?>
                    <tr>
                        <td align="center" style="padding:10px;"><?php echo $sr; ?></td>
                        <td align="left" colspan="4"  style="padding:10px;"><?php echo $Medicine['medicine_name']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['quantity']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['unit_price']; ?></td>
                        <!-- <td align="center" style="padding:10px;"><?php echo number_format($Medicine['discount'],2); ?></td> -->
                        <td align="center" style="padding:10px;"><?php echo number_format( $totalAmount,2); ?></td>
                    </tr>
                    <?php  $sr++; 
    			    } 
    			   }
    			  ?>
			    <tr>
			       <td align="center" style="padding:10px;"></td>
                   <td align="center" style="padding:10px;" colspan="<?php echo $totalColspan; ?>">DISCOUNT AMOUNT</td>
                   <td align="center" style="padding:10px;"></td>
                   <td align="center" style="padding:10px;"><?php  echo number_format($totalDiscount,2);	?></td>
                </tr>
                <tr>
                   <td align="center" style="padding:10px;"></td>
                   <td align="center" style="padding:10px;" colspan="5">TOTAL MEDICINES CHARGES</td>
                   <td align="center" style="padding:10px;"></td>
                   <td align="center" style="padding:10px;"><?php  echo number_format($GrandtotalPrice,2);	?></td>
                </tr>
            </tbody>
        </table>
        <?php } ?>
        
        <?php 
        if(isset($labTestDetail['rows']) && !empty($labTestDetail['rows'])){
        ?>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
           <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p>
        </div>
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
           <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; "><strong>PATHALOGY CHARGES</strong></span></p>
        </div>
        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:10px; font-size: 11px;width: 100%;">
            <tbody>
                <tr style="background: #c2fafc;">
                    <th align="center" style="padding:10px;">S No.</th>
                    <th align="left" colspan="4" style="padding:10px;">Test Name</th>
                    <th align="center" style="padding:10px;">Rate</th>
                </tr>
                 <?php
                    $srlb=1;
    			    foreach($labTestDetail['rows'] as $lab){  
    			        $amount=$lab['test_fee'];
    			        $GrandlabtotalPrice+=$amount;
    			        ?>
                <tr>
                    <td align="center" style="padding:10px;"><?php echo $srlb; ?></td>
                    <td align="left" colspan="4"  style="padding:10px;"><?php echo $lab['test_name']; ?></td>
                    <td align="center" style="padding:10px;"><?php echo $lab['test_fee']; ?></td>
                </tr>
                    <?php  $srlb++; 
    			   }
    			  ?>
			    <tr>
			        <td align="center" style="padding:10px;"></td>
                    <td align="center"  colspan="4" style="padding:10px;" >TOTAL PATHALOGY CHARGES </td>
                    <td align="center" style="padding:10px;"><?php  echo number_format($GrandlabtotalPrice,2);	?></td>
                </tr>
            </tbody>
        </table>
        <?php } ?>
        <!--<div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">-->
        <!--   <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">&nbsp;</span></p>-->
        <!--</div>           -->
        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:10px; font-size: 11px;width: 100%;">
            <tbody>
                <!--<tr>-->
                <!--    <th align="left" colspan="5" style="padding:10px;">&nbsp;</th>-->
                <!--    <th align="center" style="padding:10px;">&nbsp;</th>-->
                <!--</tr>-->
                <?php 
                 $completeTherapyTotalPrice = array_sum([
                                            $therapyTotalRoomPrice ?? 0,
                                            $therapyPanchkarmaTotalPrice ?? 0,
                                            $therapyConsultancyTotalPrice ?? 0
                                        ]);
                $completeTotalAmount = array_sum([
                                            $therapyTotalRoomPrice ?? 0,
                                            $therapyPanchkarmaTotalPrice ?? 0,
                                            $therapyConsultancyTotalPrice ?? 0,
                                            $GrandlabtotalPrice ?? 0,
                                            $GrandtotalPrice ?? 0,
                                        ]);                        
                  

                  if(!empty($PatientPackage['patientDiscountService'])){ 	 
			        if($PatientPackage['patientDiscountService']['discount_percentage']!=''){
                         $serviceDiscount = ($completeTherapyTotalPrice * ($PatientPackage['patientDiscountService']['discount_percentage'] / 100));
                         $totalTherapyPayable    = $completeTherapyTotalPrice -  $serviceDiscount;
                    }
				 if($PatientPackage['patientDiscountService']['discount_fixed']!=''){
                     $serviceDiscount = $PatientPackage['patientDiscountService']['discount_fixed'];
                     $totalTherapyPayable = $completeTherapyTotalPrice - $serviceDiscount;
		         }
				 }else{
					 $totalTherapyPayable=$completeTherapyTotalPrice;
				 }

                  $completeTotalPrice = array_sum([
                                            $totalTherapyPayable ?? 0,
                                            $GrandlabtotalPrice ?? 0,
                                            $GrandtotalPrice ?? 0,
                                        ]);

                    $CI =& get_instance();  
                    $CI->load->model('Order_model');  
                    $invoiceTotalinWord = $CI->Order_model->convert_number_to_word(trim($completeTotalPrice));                                          
                ?>
                <tr>
			        <td align="left"  colspan="5" style="padding:10px;" >TOTAL AMOUNT</td>
                    <td align="center" style="padding:10px;"><?php  echo number_format($completeTotalAmount,2);	?></td>
                </tr>
               <tr>
			        <td align="left"  colspan="5" style="padding:10px;" >DISCOUNT AMOUNT</td>
                    <td align="center" style="padding:10px;"><?php  echo number_format($serviceDiscount,2);	?></td>
                </tr>
                <tr>
			        <td align="left"  colspan="5" style="padding:10px;" >TOTAL PAYABLE AMOUNT</td>
                    <td align="center" style="padding:10px;"><?php  echo number_format($completeTotalPrice,2);	?></td>
                </tr>
            </tbody>
        </table>
        <div align="right" style="margin-bottom:20px;">E. & O.E</div>
        <div style="font-size:11px;margin:0;">Total Payable Amount In Words</div>
        <div style="font-size:11px;margin:5px 0 20px;"><strong>INR <?php echo $invoiceTotalinWord; ?> Only
            </strong></div>                
                                        

        
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:10px; padding:10px 15px 20px; line-height:15px; border-right: 1px solid #cccccc9c; text-align:left;"> 
				<p>
                 <?php 
					$number=$completeTotalPrice;
					$words = array(
					'0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five',
					'6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten',
					'11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen',
					'16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty',
					'30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy',
					'80' => 'eighty','90' => 'ninty'
					);
                    //First find the length of the number
					$number_length = strlen($number);
					//Initialize an empty array
					$number_array = array(0,0,0,0,0,0,0,0,0);
					$received_number_array = array();

					//Store all received numbers into an array
					for($i=0;$i<$number_length;$i++){
					$received_number_array[$i] = substr($number,$i,1);
					}

					//Populate the empty array with the numbers received - most critical operation
					for($i=9-$number_length,$j=0;$i<9;$i++,$j++){
					$number_array[$i] = $received_number_array[$j];
					}

					$number_to_words_string = "";
					//Finding out whether it is teen ? and then multiply by 10, example 17 is seventeen, so if 1 is preceeded with 7 multiply 1 by 10 and add 7 to it.
					for($i=0,$j=1;$i<9;$i++,$j++){
					if($i==0 || $i==2 || $i==4 || $i==7){
					if($number_array[$j]==0 || $number_array[$i] == "1"){
					$number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
					$number_array[$i] = 0;
					}
					}
					}
					$value = "";
					for($i=0;$i<9;$i++){
					if($i==0 || $i==2 || $i==4 || $i==7){
					$value = $number_array[$i]*10;
					}
					else{
					$value = $number_array[$i];
					}
					if($value!=0) { $number_to_words_string.= $words["$value"]." "; }
					if($i==1 && $value!=0){ $number_to_words_string.= "Crore "; }
					if($i==3 && $value!=0){ $number_to_words_string.= "Lakh "; }
					if($i==5 && $value!=0){ $number_to_words_string.= "Thousand "; }
					if($i==6 && $value!=0){ $number_to_words_string.= "Hundred "; }
					}
					//if($number_length>9){ $number_to_words_string = "Sorry This does not support more than 99 Crores"; }
					//echo  "<b>Amount (in words): </b>".ucwords(strtolower($number_to_words_string)." Only.");
					?>
				 </p><br>			
                  <p style="line-height:25px;">THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.</p>
                  <p style="line-height:35px;"><strong>Note: Incase of any queries kindly mail to care@jeenasikho.co.in</strong></p>
                </td>
                <td width="45%" style="padding:15px 15px 0px 15px; text-align: end;">
                  <p style="line-height:25px;"><strong>FOR JEENA SIKHO LIFE CARE LTD.</strong></p>
                  
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>

 
    </div><!-- container -->
<!-- partial -->


