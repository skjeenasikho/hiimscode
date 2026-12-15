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
	  table tr td{
      border: 1px solid #c9c7c7;
    }
    </style>
    <h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size: 20px; font-family: Calibri;">Tax Invoice</h3>
    <div class="container" style="max-width: 54%; font-family: Calibri; font-size: 15.2px; margin:0 auto; border: 1px solid #ccc; padding: 0px; letter-spacing: .7px;">
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="46%" style="padding:12px 15px; line-height: 24px; border-right:1px solid #ccc;">
    	          <span style="font-size:14px; font-weight:600;"> <strong>Jeena Sikho Lifecare Limited-<?php echo $invoiceDetail['branch_name']; ?></strong></span><br>
				   <span style="font-size:12px; font-weight:400;">
                  <?php echo $invoiceDetail['branch_address']; ?><br>
                  Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?><br>
                  Distt-<?php echo $invoiceDetail['branch_district']; ?></span><br>
                  <span style="font-size:12px; font-weight:600;">GSTIN/UIN : <?php echo $invoiceDetail['gst_number']; ?></span><br>
                  <span style="font-size:12px; font-weight:600;">State Name : <?php echo $branchData['state']; ?>, Code : <?php echo $branchData['state_code']; ?></span>
                </td>
                <td width="27%" style="font-size:12px; line-height: 24px; border-right:1px solid #ccc;">
				  <p class="top_head">Invoice No. <br><strong><?php echo $invoiceSrNumber; ?></strong><br></p>
				  <p class="top_head"><strong></strong> <br></p>
				  <p class="top_head" style="border-bottom:none;">Order No. <?php echo $invoiceDetail['order_id']; ?></p>
                </td>
    	        <td width="27%"style="font-size:12px; line-height: 24px;">
                  <p class="top_head">Dated  <br> <strong><?php echo date("d-m-Y", strtotime($invoiceDetail['created'])); ?></strong><br></p>
				  <p class="top_head">Mode/Terms of Payment<br></p>
				  <p class="top_head" style="border-bottom:none;">Other References</p>
				    <?php if(!empty($invoiceDetail['benificiary_id'])){ ?>
				  <p class="top_head" style="border-bottom:none;">Card no. <?php echo $invoiceDetail['benificiary_id']; ?> </p>
				  <?php } ?>
                </td>
            </tr>
        </table>
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="60%" style="font-size:12px; padding:15px; line-height: 24px; border-right:1px solid #ccc;">
    	            Buyer (Bill to)<br>
                    <strong><?php echo $invoiceDetail['patient_name']; ?></strong><br>
                    
                    State Name : <?php echo $invoiceDetail['patient_location'].", ".$invoiceDetail['city']; ?><br>
                    Place of Supply : <?php echo $invoiceDetail['patient_location']; ?>
                </td>
                <td width="40%" style="padding:15px; line-height: 22px;">
                    Terms of Delivery
                </td>
            </tr>
        </table> 
         <table width="100%" style="border-collapse: collapse; border-bottom:1px solid #bbb; margin-bottom:5px; border-left: 1px solid #eee; line-height:20px;">
            <tr>
                <td width="5%" class="column-header">#</td>
				<td width="20%" class="column-header">Product Name </td>
                <td width="15%" class="column-header">HSN Code</td>
                <td width="10%" class="column-header">Barcode</td>
				<td width="10%" class="column-header">Item code</td>
		    </tr>
			 <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			  <tr>
			  <td class="row"><?php echo $sr; ?></td>
			  <td class="row"><?php echo $Medicine['medicine_name']; ?></td>
			  <td class="row"><?php echo $Medicine['hsn_code']; ?> </td>
			  <td class="row"><?php echo $Medicine['barcode']; ?></td>
			  <td class="row"><?php echo $Medicine['prodcode']; ?> </td>
			  </tr>
			 <?php 
			  } 
			 }
			  ?>
		</table>		
        <table width="100%" style="border-collapse: collapse;border-bottom:1px solid #eee; border-left: 1px solid #eee; line-height:20px;">
            <tr>
                <td width="5%" class="column-header">#</td>
				<td width="20%" class="column-header">Description of Services</td>
                <td width="15%" class="column-header">HSN/SAC</td>
                <td width="10%" class="column-header">Unit Price</td>
				<td width="10%" class="column-header">Quantity</td>
                <td width="8%" class="column-header">GST%</td>
                <td width="7%" class="column-header">Per</td>
				<td width="10%" class="column-header">Disc%</td>
                <td width="15%" class="column-header">Amount</td>
            </tr>
			 <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			<tr>
			<td class="row"><?php echo $sr; ?></td>
			 <td class="row"><?php echo $Medicine['medicine_name']; ?></td>
			 <td class="row"><?php echo $Medicine['hsn_code']; ?> </td>
			 <td class="row"><?php echo $Medicine['price_with_gst']; ?></td>
			 <td class="row"> <?php echo $Medicine['qty']; ?> </td>
			 <td class="row"><?php echo $Medicine['gst_rate']; ?> </td>
			 <td class="row">Nos.</td>
			 <td class="row"><?php echo $Medicine['medicine_type']=='free' ? '100%' : '0'; ?> </td>
			 <td class="row"><?php echo $Medicine['total_with_gst']; ?></td>			 
			 </tr>
			 <?php 
			   $totalUnitPrice+=$Medicine['unit_price'];
			   $totalDiscount+=$Medicine['discount'];
			   $totalGSTPrice+=$Medicine['gst_price'];
			   $sr++; 
			  } 
			 }
			  ?>
			  <tr>
                <td colspan="8" class="row" style="font-size:15px;"><strong>Total ₹</strong></td>
                <td class="row"><strong> <?php echo $totalUnitPrice; ?></strong></td>
            </tr>
		  
			
    	    <tr>
                <td  colspan="8" class="row"><strong>Discount</strong><?php if(!empty($invoiceDetail['discount_percentage'])) echo $invoiceDetail['discount_percentage']."%"; ?></td>
				<td class="row"> <?php 
				if($invoiceDetail['discount_status']=='approved'){
					if($invoiceDetail['discount_percentage']!='' || $invoiceDetail['discount_fixed']!=''){ 				 
					  if($invoiceDetail['discount_percentage']){
					    echo $discount=$invoiceDetail['amount_with_tax'] * ($invoiceDetail['discount_percentage'] / 100);
					   }else{
					    $discount =	$invoiceDetail['discount_fixed'];
					    echo "₹ ".$invoiceDetail['discount_fixed']; 
					   }
					}else{ 
					echo $invoiceDetail['discount'] ? $invoiceDetail['discount'] : 0;
					$discount=0; 
					}
				}else{
					echo $discount=0;
				}
			    ?></td>
            <tr>
                <td  colspan="8" class="row"><strong>HSN/SAC</strong></td>
                <td class="row"><?php  echo $invoiceDetail['gst_amount'];	?></td>
            </tr>
    	   
    	    <tr>
                <td  colspan="8" class="row" style="font-size:15px; font-weight:bold;">Payable  Total ₹</td>
                <td style="font-size:15px; font-weight:bold;">
				<?php echo $invoiceDetail['amount_with_tax']-$discount;  ?>
	         </td>
            </tr>
        </table>
    
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="60%" style="font-size:12px; background:#eeeeee3d;padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">		
    	    	  <strong>Tax Amount (in words)</strong> : NIL<br>
                  <strong>Remarks:</strong>
                  Subject to <?php echo $invoiceDetail['branch_district']; ?> Jurisdiction.<br>
                  THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="40%" style="font-size:12px; background:#eeeeee3d; padding:20px 15px; text-align: end;">
                  <strong>for Jeena Sikho Lifecare Limited-<?php echo $invoiceDetail['branch_name']; ?></strong><br>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>
    </div><!-- container -->
<!-- partial -->