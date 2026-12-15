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
	 <style>
    .column-header{background:#eee;letter-spacing: 1px; padding:4px;font-size:13px; font-weight: 600; border-right:1px solid #d9d5d5;}
	.top_head {border-bottom: 1px solid #ccc; padding:12px; margin: 0px;}
    .row{font-size:12px; padding:6px 8px;border-left:1px solid #eee;border-right:1px solid #eee;border-bottom:1px solid #eee;}
    </style>
    <h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size: 20px; font-family: Calibri;">Tax Invoice</h3>
    <div class="container" style="max-width: 54%; font-family: Calibri; font-size: 15.2px; margin:0 auto; border: 1px solid #ccc; padding: 0px; letter-spacing: .7px;">
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="46%" style="padding:12px 15px; line-height: 24px; border-right:1px solid #ccc;">
    	          <span style="font-size:16.2px; font-weight:600;"> <strong>Jeena Sikho Lifecare Limited-<?php echo $branchDetail['name']; ?></strong></span><br>
                  <?php echo $branchDetail['address']; ?><br>
                  Tehsil-<?php echo $branchDetail['tehsil']; ?><br>
                  Distt-<?php echo $branchDetail['district']; ?><br>
                  <span style="font-weight:600;">GSTIN/UIN :</span> 03AADCJ9908J1ZE<br>
                  <span style="font-weight:600;">State Name :</span> <?php echo $branchDetail['state']; ?>
                </td>
                <td width="27%" style="line-height: 24px; border-right:1px solid #ccc;">
				  <p class="top_head">Invoice No. <br><strong><?php echo $invoiceID; ?></strong><br></p>
				  <p class="top_head"><strong></strong> <br></p>
				  <p class="top_head" style="border-bottom:none;">Reference No. & Date.</p>
                </td>
    	        <td width="27%"style="line-height: 24px;">
                  <p class="top_head">Dated  <br> <strong><?php echo date("d-M-Y"); ?></strong><br></p>
				  <p class="top_head">Mode/Terms of Payment<br></p>
				  <p class="top_head" style="border-bottom:none;">Other References</p>
                </td>
            </tr>
        </table>
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="60%" style="padding:15px; line-height: 24px; border-right:1px solid #ccc;">
    	            Buyer (Bill to)<br>
                    <strong><?php echo $PatientProduct['patientDetails']['patient']; ?></strong><br>
                    
                    State Name : <?php echo $PatientProduct['patientDetails']['state'].", ".$PatientProduct['patientDetails']['city	']; ?><br>
                    Place of Supply : <?php echo $PatientProduct['patientDetails']['state']; ?>
                </td>
                <td width="40%" style="padding:15px; line-height: 22px;">
                    Terms of Delivery
                </td>
            </tr>
        </table>    
        <table width="100%" style="border-collapse: collapse;border-bottom:1px solid #eee; border-left: 1px solid #eee; line-height:20px;">
            <tr>
                <td width="5%" class="column-header">#</td>
				<td width="20%" class="column-header">Description of Services</td>
                <td width="15%" class="column-header">HSN/SAC</td>
                <td width="10%" class="column-header">Quantity</td>
                <td width="10%" class="column-header">Rate</td>
				<td width="5%" class="column-header">GST</td>
                <td width="10%" class="column-header">Per</td>
                <td width="10%" class="column-header">Disc. %</td>
                <td width="15%" class="column-header">Amount</td>
            </tr>
			 <?php  
			  $pcareTotalPrice=0;
			  $totalWithoutGST=0;
			 $sr=1;
			 foreach($PatientProduct['PatientMedicine'] as $Medicine){ ?>
			<tr>
			<td class="row"><?php echo $sr; ?></td>
			 <td class="row"><?php echo $Medicine['medicine_name']; ?></td>
			 <td class="row"><?php echo $Medicine['hsn_code']; ?> </td>
			 
			 <td class="row"><?php echo $Medicine['qty']; ?></td>
			 <td class="row"> <?php echo $Medicine['price_with_gst']; ?> </td>
			  <td class="row"><?php echo $Medicine['gst_rate']; ?> </td>
			 <td class="row">Nos.</td>
			 <td class="row"><?php echo $Medicine['medicine_type']=='free' ? "100%" : "0%"; ?></td>
             <td class="row"><?php if($Medicine['medicine_type']=='free'){
 			      echo $withGSTotal=0;
				 }else{
				  echo $withGSTotal=$Medicine['total_with_gst'];
				       $withoutGSTotal=$Medicine['total_without_gst'];
				 }		 
		      ?>
			 </td>			 
			 </tr>
			 <?php 
			   $totalWithoutGST= $totalWithoutGST + $withoutGSTotal;
			   $pcareTotalPrice = $pcareTotalPrice + $withGSTotal;
			   $taxSumArray[$Medicine['gst_rate']]+=$withGSTotal;
			   $sr++; 
			  } 
			  ?>
			  <tr>
                <td colspan="8" class="row" style="font-size:15px;"><strong>Total ₹</strong></td>
                <td class="row"><strong> <?php echo $pcareTotalPrice; ?></strong></td>
            </tr>
			 <?php $totalTax=0;  
			  foreach($taxSumArray as $gst=>$taxSum){ 
			  if($taxSum>0){
			    $totalGST= $taxSum * ($gst / 100);
				$totalTax+=$totalGST;
			 ?> 
		    <tr>
                <td  colspan="1" class="row"></td>
                <td  colspan="7" class="row" style="font-size:12px; text-align:center;"><strong>Output CGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td  colspan="1" class="row">
				<?php  $totalCgst=$totalGST/2; 
				       echo round($totalCgst, 2);
				?>
				</td>
            </tr>
			 <tr>
			    <td  colspan="1" class="row"></td>
                <td  colspan="7" class="row" style="font-size:12px; text-align:center;"><strong>Output SGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td  colspan="1" class="row">
				<?php  $totalSgst=$totalGST/2; 
				      echo round($totalSgst, 2);
				?>
				</td>
            </tr>
			  <?php 
			  }
			  } 
			  ?>
		    
    	    <tr>
                <td  colspan="8" class="row"><strong>Discount</strong>
				<?php if(!empty($PatientProduct['patientDiscount']['discount_percentage'])) echo $PatientProduct['patientDiscount']['discount_percentage']."%"; ?>
				</td>
                <td  class="row">
				 <?php
                if($PatientProduct['patientDiscount']['discount_percentage']!='' || $PatientProduct['patientDiscount']['discount_fixed']!=''){ 				 
			    if($PatientProduct['patientDiscount']['discount_percentage']){
				 //echo $PatientProduct['patientDiscount']['discount_percentage']."%";
				 echo $pcareTotalPrice * ($PatientProduct['patientDiscount']['discount_percentage'] / 100);
			    }else{
                 echo "₹ ".$PatientProduct['patientDiscount']['discount_fixed']; 
			    }
				}else{ echo 0; }
			    ?>
			    </td>
            </tr>
    	    <tr>
                <td  colspan="8" class="row"><strong>HSN/SAC</strong></td>
                <td  class="row"><?php echo round($totalTax, 2); ?></td>
            </tr>
    	   
    	    <tr>
                <td  colspan="8" class="row" style="font-size:15px; font-weight:bold;">Payable  Total ₹</td>
                <td  class="row" style="font-size:15px; font-weight:bold;">
				<?php $totalPrice=$pcareTotalPrice;
				 if($PatientProduct['patientDiscount']['discount_percentage']!='' || $PatientProduct['patientDiscount']['discount_fixed']!='') { 
					 if($PatientProduct['patientDiscount']['discount_percentage']!='') { 
					    $totalPayable= $totalPrice - ($totalPrice * ($PatientProduct['patientDiscount']['discount_percentage'] / 100));
					   echo $finalAmount=round($totalPayable, 2);
					   //echo $totalPayable = $totalPrice - $totalDiscount ;
					 }
					 if($PatientProduct['patientDiscount']['discount_fixed']!='') {  
					  $totalPayable = $totalPrice - $PatientProduct['patientDiscount']['discount_fixed'];
					  echo $finalAmount=round($totalPayable, 2);
					 }
				 }else{
				   echo $finalAmount=round($totalPrice, 2);
				 }
			   ?>
	         </td>
            </tr>
        </table>
    
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="60%" style="background:#eeeeee3d;padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">		
    	    	  <strong>Tax Amount (in words)</strong> : NIL<br>
                  <strong>Remarks:</strong>
                  Being Panchkarma sale invoice no-<?php echo $invoiceID; ?>, card<br>
                  <strong>Declaration</strong><br>
                  We declare that this invoice shows the actual price of
                  the goods described and that all particulars are true and
                </td>
                <td width="40%" style="background:#eeeeee3d; padding:20px 15px; text-align: end;">
                  <strong>for Jeena Sikho Lifecare Limited-<?php echo $branchDetail['name']; ?></strong><br>
                 <br>
                 <br>
                 <br>
                 <br>
                  Authorised Signatory
                </td>
            </tr>
        </table>
    </div><!-- container -->
<!-- partial -->
