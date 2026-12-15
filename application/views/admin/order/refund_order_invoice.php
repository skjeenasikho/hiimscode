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
		</div>
    	<div class="row" style="text-align: center;">
    		<h3 style="text-align: center; margin-bottom: 5px;  letter-spacing: .4px; font-size:16px; font-family: Calibri;">Refund Order Invoice</h3>
    	</div>
        <table width="100%" style="border:none;" >
       	 	<tr>
       	 	 	 <td width="90%" style="border:none; padding:3px 10px 10px 10px; font-size: 12px;"><strong> Total Amount : </strong><?php echo $invoiceDetail['refund_price']; ?></td>
       	 	 	 <td width="10%" style="border:none!important; vertical-align: middle; padding:0px; font-size: 12px;"><strong>Qty: <?php echo $invoiceDetail['qty']; ?> </strong></td>
       	 	 </tr>
       	</table>
        <table width="100%">
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Refund Date <strong><?php echo date("d-m-Y", strtotime($invoiceDetail['created_at'])); ?></td>
       	 	 </tr>
       	 	 <tr>
       	 	 	 <td width="70%" style="border:none; padding:5px 10px; font-size: 12px;">Order No. <strong><?php echo $invoiceDetail['order_id']; ?></strong></td>
       	 	 </tr>
       	 	 <tr>
                <td colspan="2" width="100%" style="font-size:12px; padding:5px 10px; line-height: 18px;">
    	          	 Customer Name: <strong><?php echo $invoiceDetail['customer_name']; ?></strong><br>
    	          	 UHID: <strong><?php echo $invoiceDetail['patient_uhid']; ?></strong><br>
					 Gender: <strong><?php echo $invoiceDetail['gender']; ?></strong><br>
					Address : <strong><?php echo $invoiceDetail['address']; ?></strong><br>
                 </tr>
       	</table>
        <table width="100%" style="font-size: 11px;">
       	 	<tr style=" padding: 5px 10px; background:#d0ebff;">
       	 		<th style="text-align:left; padding: 5px 10px; ">Product Name</th>
       	 		<th style="text-align:center;">Product ID</th>
       	 		<th style="text-align:center;">HSN Code</th>
       	 		<th style="text-align:center;">Product Condition</th>
       	 		<th style="text-align:center;">Final Price</th>
       	 		</tr>
       	 	 <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  ?>
			 <tr>
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['products_id']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['hsn_code']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['product_condition']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['final_price']; ?></td>
		  	 </tr>
			 <?php  
			 $totalUnitPrice+=$Medicine['final_price']; 
			 }  
			 ?>
			<tr style="font-size: 11px; ">
                <td colspan="4" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Total ₹</strong></td>
                <td style="border-bottom:none; text-align:center;"><strong> <?php echo $totalUnitPrice; ?></strong></td>
            </tr>
    	    <tr style="font-size: 11px;">
                <td  colspan="4"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Refund Total ₹ </td>
                <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php echo $invoiceDetail['refund_price']; ?></td>
            </tr>

            <tr style="font-size: 11px;">
                <td  colspan="5"  style="font-size:11px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Amount in Words :  <?php echo $invoiceTotalinWord ? $invoiceTotalinWord.' Only' : 'NIL'; ?> </td>
            </tr>
       	</table>
       	<div style="clear: both;"></div>
        <p style="font-size:10px; padding:-10px 0px; text-align:center; border:0px solid #000;"> THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE</p>
</div><!-- container -->
<!-- partial -->
