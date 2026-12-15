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
	.top_head {border-bottom: 1px solid #ccc; padding:15px; margin: 0px;}
    .row{font-size:14.6px; padding:12px 10px;border-left:1px solid #eee;border-right:1px solid #eee;border-bottom:1px solid #eee;}
	  table tr td{
      border: 1px solid #c9c7c7;
    }
    </style>
    <h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size: 20px; font-family: Calibri;">Bill of Supply</h3>
    <div class="container" style="max-width: 54%; font-family: Calibri; font-size: 15.2px; margin:0 auto; border: 1px solid #ccc; padding: 0px; letter-spacing: .7px;">
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="46%" style="padding:12px 15px; line-height: 24px; border-right:1px solid #ccc;">
    	          <span style="font-size:14px; font-weight:600;"> <strong>Jeena Sikho Lifecare Limited-<?php echo $branchData['name']; ?></strong></span><br>
				   <span style="font-size:12px; font-weight:400;">
                  <?php echo $branchData['address'].', '.$branchData['area']; ?><br>
                  Tehsil-<?php echo $branchData['tehsil']; ?><br>
                  Distt-<?php echo $branchData['district']; ?>(<?php echo $branchData['pin_code']; ?>)<span><br>
                  <span style="font-size:12px; font-weight:600;">GSTIN/UIN :</span> <?php echo $invoiceDetail['gst_number']; ?><br>
                  <span style="font-size:12px; font-weight:600;">State Name : <?php echo $branchData['state']; ?>, Code : <?php echo $branchData['state_code']; ?></span> 
                </td>
                <td width="27%" style="font-size:12px; line-height: 24px; border-right:1px solid #ccc;">
				  <p class="top_head">Invoice No. <br><strong><?php echo $invoiceID; ?></strong><br></p>
				  <p class="top_head"><strong></strong> <br></p>
				  <p class="top_head" style="border-bottom:none;">Reference No. & Date.</p>
                </td>
    	        <td width="27%"style="font-size:12px; line-height: 24px;">
                  <p class="top_head">Dated  <br> <strong><?php echo date("d-M-Y"); ?></strong><br></p>
				  <p class="top_head">Mode/Terms of Payment<br></p>
				  <p class="top_head" style="border-bottom:none;">Other References</p>
			    </td>
            </tr>
        </table>
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="60%" style="font-size:12px; padding:15px; line-height: 24px; border-right:1px solid #ccc;">
    	            Buyer (Bill to)<br>
                    <strong><?php echo $PatientPackage['patientDetails']['patient']; ?></strong><br>
                    
                    State Name : <?php echo $PatientPackage['patientDetails']['state'].", ".$PatientPackage['patientDetails']['city	']; ?><br>
                    Place of Supply : <?php echo $PatientPackage['patientDetails']['state']; ?>
                </td>
                <td width="40%" style="padding:15px; line-height: 22px;">
                    Terms of Delivery
                </td>
            </tr>
        </table>    
        <table width="100%" style="border-collapse: collapse;border-bottom:1px solid #eee; border-left: 1px solid #eee; line-height:20px;">
            <tr>
                <td width="25%" class="column-header">Description of Services</td>
                <td width="15%" class="column-header">Quantity</td>
                <td width="10%" class="column-header">Rate</td>
                <td width="10%" class="column-header">Disc. %</td>
                <td width="15%" class="column-header">Amount</td>
            </tr>
			 <?php  
			  $therapyTotalPrice=0;  
			  foreach($PatientPackage['PatientTherapy'] as $ExtraTherapy){ ?>
	          <tr>
                <td class="row"><?php echo $ExtraTherapy['therapy_name']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row"></td>
                <td class="row"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
            </tr>
			<?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
			  } 
			 ?>
            <tr>
                <td  colspan="4" class="row"></td>
    	        <td  colspan="1" class="row"></td>
            </tr>
    	    <tr>
                <td colspan="4" class="row" style="font-size:15px;"><strong>Total ₹</strong></td>
                <td class="row"><strong> <?php echo $therapyTotalPrice; ?></strong></td>
            </tr>
    	    <tr>
                <td  colspan="4" class="row"><strong>Discount </strong>
				<?php if($PatientPackage['patientDiscount']['discount_percentage']){
				 echo $PatientPackage['patientDiscount']['discount_percentage']."%";
			    } ?></td>
                <td  class="row">
				 <?php $totalPrice= $therapyTotalPrice;				 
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
                <td  colspan="4" class="row"><strong>HSN/SAC</strong></td>
                <td  class="row">Taxable Value</td>
            </tr>
    	   
    	    <tr>
                <td  colspan="4" class="row" style="font-size:15px; font-weight:700;">Payable  Total ₹</td>
                <td  class="row" style="font-size:15px; font-weight:700;">
				<?php 
				if(!empty($PatientPackage['patientDiscount'])){ 	 
			    if($PatientPackage['patientDiscount']['discount_percentage']!=''){
                   echo $totalPayable= $totalPrice - ($totalPrice * ($PatientPackage['patientDiscount']['discount_percentage'] / 100));
		 	       //echo $totalPayable = $totalPrice - $totalDiscount ;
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
                <td width="55%" style="font-size:12px; background:#eeeeee3d;padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">		
    	    	  <strong>Remarks:</strong>
                  Subject to <?php echo $invoiceDetail['branch_district']; ?> Jurisdiction.<br>
                  THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:12px; background:#eeeeee3d; padding:20px 15px; text-align: end;">
                  <strong>for Jeena Sikho Lifecare Limited-<?php echo $branchData['name']; ?></strong><br>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>
    </div><!-- container -->
<!-- partial -->