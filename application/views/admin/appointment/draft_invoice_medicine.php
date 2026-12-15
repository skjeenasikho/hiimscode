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
    /*.column-header{background:#eee;letter-spacing: 1px; padding:4px;font-size:11px; font-weight: 600; border-right:1px solid #d9d5d5;}
	.top_head {border-bottom: 1px solid #ccc; padding:10px; margin: 0px;}
    .row{font-size:10px; padding:6px 8px;border-left:1px solid #eee;border-right:1px solid #eee;border-bottom:1px solid #eee;}
	
    table tr td{
      border: 1px solid #c9c7c7;
    }*/
    .container-fluid{
     width:100%;
     padding:0px;
     margin:0px;
    }

   table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
    </style>
<?php
    // echo "<pre>";
    // print_r($patient_medicine);
    // die;
?>
<div class="container-fluid" style="border:1px solid #000!important; width:100%; max-width:100%;">
<p style="text-align:center;"><span style="font-size:14px; font-weight:500;">Medicines will be returned or replaced only at the same branch from where they were purchased.</span></p>
    	<div class="row" style="text-align:center; margin-bottom:-20px;">
    		 <h5 style="text-align: center;  letter-spacing: .4px; font-size:15px; font-family: Calibri;"><span style="font-size:15px; font-weight:600; padding-top:2px;"> <strong>Jeena Sikho Lifecare Limited-<?php echo $patient_medicine['branch_name']; ?></strong></span></h5>
    		 <p style="padding-top:-20px">
                   <span style="font-size:11px; font-weight:400;">
				    <?php echo $patient_medicine['branch_address']; ?><br>
                    Tehsil-<?php echo $patient_medicine['branch_tehsil']; ?>
                    Distt-<?php echo $patient_medicine['branch_district']; ?>
				   </span></p>
				   <p style="padding-top:-10px">
				   <span style="font-size:11px; text-align:center;" >GSTIN/UIN : <strong><?php echo $patient_medicine['gst_number']; ?></strong></span><br>
				   <span style="font-size:11px; text-align:center;">State Name : <strong><?php echo $patient_medicine['branch_state']; ?>, Code : <?php echo $patient_medicine['state_code']; ?></strong></span></p>
    	</div>
    	<div class="row" style="text-align: center;">
    		<h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size:16px; font-family: Calibri;">Drafted Invoice</h3>
    	</div>
        
        <table width="100%">
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Invoice Date <strong><?php echo date("d-m-Y"); ?></td>
       	 	 	 <td width="30%" rowspan="2" style="border:none; vertical-align: middle; padding:5px 10px; font-size: 12px;">Invoice No. <strong>---------</strong></td>
       	 	 </tr>
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Order No. <strong>--------</strong></td>
       	 	 </tr>
       	 	 <tr>
                <td colspan="2" width="100%" style="font-size:12px; padding:5px 10px; line-height: 18px;">
    	            Buyer (Bill to)<br>
                    <strong><?php echo $patient_medicine['patient_name']; ?></strong><br>
					Mobile : <strong><?php echo $patient_medicine['contact_number']; ?></strong><br>
					Address : <strong><?php if(!empty($patient_medicine['patient_address'])){ echo $patient_medicine['patient_address']; }else{ echo $patient_medicine['client_address']; } ?></strong><br>
                 </tr>
       	</table>
        <table width="100%" style="font-size: 11px;">
       	 	<tr style=" padding: 5px 10px; background:#d0ebff;">
       	 		<th style="text-align:left; padding: 5px 10px;">Product Name</th>
       	 		<th style="text-align:center;">HSN Code</th>
       	 		<th style="text-align:center;">Barcode</th>
       	 		<th style="text-align:center;">Item code</th>
       	 	</tr>
       	 	<?php  
			 $sr=1;
			 foreach($PatientMedicineList as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			  <tr style="font-size: 11px;">
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['hsn_code']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['barcode']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['prodcode']; ?> </td>
			  </tr>
			 <?php  $sr++; 
			  } 
			 }
			  ?>
       	</table>
        <table width="100%" style="font-size: 11px;">
       	 	<tr style=" padding: 5px 10px; background:#d0ebff;">
       	 		<th style="text-align:left; padding: 5px 10px; ">Description of Services</th>
       	 		<th style="text-align:center;">Unit Price</th>
       	 		<th style="text-align:center;">Quantity</th>
       	 		<th style="text-align:center;">GST Tax</th>
       	 		<th style="text-align:center;">GST Amt</th>
       	 		<th style="text-align:center;">Amount</th>
       	 		</tr>
       	 	 <?php  
			 $sr=1;
			 foreach($PatientMedicineList as $Medicine){ 
			  if($Medicine['status']!='returned'){
			      $quantity = 1;
			  ?>
			 <tr>
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['total_without_gst']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $quantity; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_rate']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_price']; ?></td>
		      <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['total_without_gst']+$Medicine['gst_price']; ?></td>			 
			 </tr>
			 <?php 
			   $totalUnitPrice+=$Medicine['total_with_gst'];
			   //$totalDiscount+=$Medicine['discount'];
			   $totalGSTPrice+=$Medicine['gst_price'];
			   $sr++; 
			   }
			  } 
			  ?>
			<tr style="font-size: 11px; ">
                <td colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Total ₹</strong></td>
                <td style="border-bottom:none; text-align:center;"><strong> <?php echo $totalUnitPrice; ?></strong></td>
            </tr>
		   <tr style="font-size: 11px;">
                <td  colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Discount</strong></td>
				<td style="border-bottom:none; text-align:center;">
				     <?php if(!empty($discount_ser_percentage)){  $percentage_dis = $patientServiceDiscount['total_amount'] * ($discount_ser_percentage / 100); if($percentage_dis){ echo $percentage_dis; }else{ echo "0"; } }else{  $percentage_dis = $discount_ser_fixed; if($percentage_dis){ echo $percentage_dis; }else{ echo "0"; } }
            		 ?>
				</td>
            <tr style="font-size: 11px;">
                <td  colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>HSN/SAC</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo $totalGSTPrice;	?></td>
            </tr>
    	    <tr style="font-size: 11px;">
                <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Payable  Total ₹</td>
                <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php //echo $totalUnitPrice - $patientServiceDiscount['total_amount']; ?>
                    <?php  
        		         if($discount_ser_percentage!=''){ 
                            echo $totalPayable= $totalUnitPrice - ($totalUnitPrice * ($discount_ser_percentage / 100));
        		 	       //echo $totalPayable = $totalPrice - $totalDiscount ;
        	             }else{
            		 	      $totalPayable = $totalUnitPrice - $discount_ser_fixed;
            		          echo $totalPayable;
        	             }
			   
	                ?>
                </td>
            </tr>
                <tr>
                	<td  colspan="6"  style="font-size:11px; padding: 5px 10px; text-align:center; border-bottom:0px;">Subject to <?php echo $patient_medicine['branch_district']; ?> Jurisdiction</td>
                </tr>
       	</table>
        <p style="font-size:10px; padding:-10px 0px; text-align:center; border:0px solid #000;"> THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE</p>
</div>

    <!-- container -->
<!-- partial -->
