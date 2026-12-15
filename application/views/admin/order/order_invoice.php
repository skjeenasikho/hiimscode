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

<div class="container-fluid" style="border:1px solid #000!important; width:100%; max-width:100%;">
			

		<div class="row" style="text-align:center; margin-bottom:-20px;">
		
    		 <h5 style="text-align: center;  letter-spacing: .4px; font-size:15px; font-family: Calibri;"><span style="font-size:15px; font-weight:600; padding-top:2px;"> <strong><?php if($invoiceDetail['firm_name']){ echo $invoiceDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></strong></span></h5>
    		 <p style="padding-top:-20px">
                   <span style="font-size:11px; font-weight:400;">
				    <?php echo $invoiceDetail['branch_address']; ?><br>
                    Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?>
                    Distt-<?php echo $invoiceDetail['branch_district'].' ('.$invoiceDetail['branch_pincode'].')'; ?>
				   </span></p>
				   <p style="padding-top:-10px">
				   <span style="font-size:11px; text-align:center;" >GSTIN/UIN : <strong><?php echo $invoiceDetail['gst_number']; ?></strong></span><br>
				   <span style="font-size:11px; text-align:center;">State Name : <strong><?php echo $invoiceDetail['branch_state']; ?>, Code : <?php echo $invoiceDetail['state_code']; ?></strong></span></p>
    	</div>
    	<div class="row" style="text-align: center;">
    		<h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size:16px; font-family: Calibri;"><?php if($invoiceDetail['payment_type']=='product'){ echo 'Tax'; } ?> Invoice</h3>
			
    	</div>
        <table width="100%" style="border:none;" >
       	 	<tr>
       	 	 	 <td width="90%" style="border:none; padding:3px 10px 10px 10px; font-size: 12px;"><strong> Total Amount : </strong><?php echo $invoiceDetail['order_price']; ?></td>
       	 	 	 <td width="10%" style="border:none!important; vertical-align: middle; padding:0px; font-size: 12px;"><strong>Qty: <?php echo $invoiceDetail['quantity']; ?> </strong></td>
       	 	 </tr>
       	</table>
        <table width="100%">
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Invoice Date <strong><?php echo date("d-m-Y", strtotime($invoiceDetail['created'])); ?></td>
       	 	 	 <td width="30%" rowspan="2" style="border:none; vertical-align: middle; padding:5px 10px; font-size: 12px;">Invoice No. <strong><?php echo $invoiceSrNumber; ?></strong></td>
       	 	 </tr>
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Order No. <strong><?php echo $invoiceDetail['order_id']; ?></strong></td>
       	 	 </tr>
       	 	 <tr>
                <td colspan="2" width="100%" style="font-size:12px; padding:5px 10px; line-height: 18px;">
    	            
                   	<?php if($invoiceDetail['patient_uhid'] == ""){ 
                   	 $contact = $invoiceDetail['dierect_contact']; 
					 $patient_name = $invoiceDetail['patient_name'];
                   	 $puhid = "";
                   	 }else{ 
                   	 $contact = $invoiceDetail['contactNo'];
					 $patient_name = $invoiceDetail['pat_name'];
                   	 $puhid = $invoiceDetail['patient_uhid'];
                   	 } ?>
					 Buyer (Bill to)<br>
                    <strong><?php echo $patient_name; ?></strong><br>
					 UHID: <strong><?php echo $puhid; ?></strong><br>
					 <?php if($invoiceDetail['patientGSTNumber']){ ?>
					 GST Number : <strong><?php echo $invoiceDetail['patientGSTNumber']; ?></strong><br> 
					 <?php } ?>
					Address : <strong><?php if(!empty($invoiceDetail['patient_address'])){ echo $invoiceDetail['patient_address']; }else{ echo $invoiceDetail['client_address']; } ?></strong><br>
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
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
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
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			 <tr>
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['unit_price']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['quantity']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_rate']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_price']; ?></td>
		      <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['quantity']*$Medicine['unit_price']; ?></td>			 
			 </tr>
			 <?php 
			   $totalUnitPrice+=$Medicine['unit_price'];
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
				<td style="border-bottom:none; text-align:center;"><?php echo  $invoiceDetail['discount']; ?></td>
            <tr style="font-size: 11px;">
                <td  colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>HSN/SAC</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo $totalGSTPrice;	?></td>
            </tr>
             <tr style="font-size: 11px;">
                <td  colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>SGST Tax</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo number_format($totalGSTPrice/2,2);	?></td>
            </tr>
            <tr style="font-size: 11px;">
                <td  colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>CGST Tax</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo number_format($totalGSTPrice/2,2);	?></td>
            </tr>
    	    <tr style="font-size: 11px;">
                <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Payable Total ₹ </td>
                <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php echo $totalUnitPrice -   $invoiceDetail['discount']; ?></td>
            </tr>

            <tr style="font-size: 11px;">
                <td  colspan="6"  style="font-size:11px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Amount in Words :  <?php echo $invoiceTotalinWord ? $invoiceTotalinWord.' Only' : 'NIL'; ?> </td>
            </tr>
       	</table>
       	<div style="clear: both;"></div>
       	<h5 style="text-align: center;"> <strong>HSN SUMMARY</strong></h5>
       	<div style="clear: both;"></div>
       	 <table width="100%" style="font-size: 11px;">
       	 	<tr style=" padding: 5px 10px; background:#d0ebff;">
       	 		<th style="text-align:center;">HSN Code</th>
       	 		<th style="text-align:center;">Taxable Value</th>
       	 		<th style="text-align:center;">GST Tax</th>
       	 		<th style="text-align:center;">GST %</th>
       	 		<th style="text-align:center;">Amount</th>
       	 	</tr>
       	 	<?php  
			 $hsn = array();
			 $hsnFinalArray = array();
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			    if(!in_array($Medicine['hsn_code'], $hsn)){
                  $hsn[] = $Medicine['hsn_code'];
                  $hsnFinalArray[$Medicine['hsn_code']] = array('hsn_code' => $Medicine['hsn_code'], 'unit_price' => $Medicine['unit_price'], 'gst_rate' => $Medicine['gst_rate'],'gst_price' => $Medicine['gst_price']);
                }else{
                  $hsnFinalArray[$Medicine['hsn_code']]['unit_price'] += $Medicine['unit_price'];
                  $hsnFinalArray[$Medicine['hsn_code']]['gst_price'] += $Medicine['gst_price'];
                }
			  } 
		   }
		   //Final HSN Array
		   
		  foreach($hsnFinalArray as $Medicine){ 
			  ?>
			 <tr>
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['hsn_code']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['unit_price']-$Medicine['gst_price']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_price']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_rate']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['unit_price']; ?></td>
		   	 </tr>
			 <?php } ?> 
			 <tr>
              <td  colspan="5"  style="font-size:11px; padding: 5px 10px; text-align:center; border-bottom:0px;">Subject to <?php echo $invoiceDetail['branch_district']; ?> Jurisdiction</td>
             </tr>
       	</table>
        <p style="font-size:10px; padding:-10px 0px; text-align:center; border:0px solid #000;"> THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE</p>

		<p style="text-align:center; border:0px solid #000; font-size:12px;"><span style="text-transform: uppercase; "><strong>NOTE:-</strong> Medicines will be returned or replaced only at the same branch from where they were purchased.</span></p>
		<p style="line-height:14px; margin-left:10px; text-align:left; font-size:10px;"><strong>Note: Incase of any queries kindly mail to care@jeenasikho.co.in</strong></p>
</div><!-- container -->
<!-- partial -->
