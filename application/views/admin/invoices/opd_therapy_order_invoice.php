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
    	          <span style="font-size:16.2px; font-weight:600;"> <strong>Jeena Sikho Lifecare Limited-<?php echo $invoiceDetail['branch_name']; ?></strong></span><br>
                  <?php echo $invoiceDetail['branch_address'].', '.$invoiceDetail['branch_area']; ?><br>
                  Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?><br>
                  Distt-<?php echo $invoiceDetail['branch_district']; ?><br>
                  <span style="font-weight:600;">GSTIN/UIN :</span> 03AADCJ9908J1ZE<br>
                  <span style="font-weight:600;">State Name :</span> Punjab, Code : 03
                </td>
                <td width="27%" style="line-height: 24px; border-right:1px solid #ccc;">
				  <p class="top_head">Invoice No. <br><strong><?php echo $invoiceSrNumber; ?></strong><br></p>
				  <p class="top_head"><strong></strong> <br></p>
				  <p class="top_head" style="border-bottom:none;"></p>
                </td>
    	        <td width="27%"style="line-height: 24px;">
                  <p class="top_head">Dated  <br> <strong><?php echo date("d-m-Y", strtotime($invoiceDetail['created'])); ?></strong><br></p>
				  <p class="top_head">Mode/Terms of Payment<br></p>
				  <p class="top_head" style="border-bottom:none;">Other References</p>
                </td>
            </tr>
        </table>
        <table width="100%" style="border-bottom:1px solid #ccc;">
            <tr>
                <td width="60%" style="padding:15px; line-height: 24px; border-right:1px solid #ccc;">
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
        <table width="100%" style="border-collapse: collapse;border-bottom:1px solid #eee; border-left: 1px solid #eee; line-height:20px;">
            <tr>
                <td width="5%" class="column-header">#</td>
				<td width="20%" class="column-header">Description of Services</td>
                <td width="10%" class="column-header">Unit Price</td>
				<td width="10%" class="column-header">Quantity</td>
                <td width="15%" class="column-header">Amount</td>
            </tr>
			 <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Therapy){ 
			  ?>
			<tr>
			<td class="row"><?php echo $sr; ?></td>
			 <td class="row"><?php echo $Therapy['therapy_name']; ?></td>
			 <td class="row"><?php echo $Therapy['therapy_price']; ?></td>
			 <td class="row"> <?php echo $Therapy['total']; ?> </td>
			 <td class="row"><?php echo $totalPrice=$Therapy['total']*$Therapy['therapy_price']; ?></td>			 
			 </tr>
			 <?php 
			   $sr++; 
			 }
			  ?>
			  <tr>
                <td colspan="4" class="row" style="font-size:15px;"><strong>Total ₹</strong></td>
                <td class="row"><strong> <?php echo $invoiceDetail['amount_with_tax']; ?></strong></td>
            </tr>
		  
			
    	    <tr>
                <td  colspan="4" class="row"><strong>Discount</strong><?php if(!empty($invoiceDetail['discount_percentage'])) echo $invoiceDetail['discount_percentage']."%"; ?></td>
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
                <td  colspan="4" class="row" style="font-size:15px; font-weight:bold;">Payable  Total ₹</td>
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
                  Being Panchkarma sale invoice no-<?php echo $invoiceSrNumber; ?>, card<br>
                  <strong>Declaration</strong><br>
                  We declare that this invoice shows the actual price of
                  the goods described and that all particulars are true and
                </td>
                <td width="40%" style="font-size:12px; background:#eeeeee3d; padding:20px 15px; text-align: end;">
                  <strong>for Jeena Sikho Lifecare Limited-<?php echo $invoiceDetail['branch_name']; ?></strong><br>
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