<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Refund Product Report'; ?></h3>
<hr>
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
<!--Data display of department-->    
<table   style="width:100%;" cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left" >S No.</th>
		<th align="left">Order Number</th>
		<th align="left">CUSTOMER NAME</th>
		<th align="left">SCHEME NAME</th>	
		<th align="left">REFUND AMOUNT</th>
		<th align="left">REFUND REMARK</th>
		<th align="left">DELIVERED BY</th>
		<th align="left">DELIVERED DATE</th>
		<th align="left">EDP DATE</th>
		<th align="left">ORDER DATE</th>
		<th align="left">AGENT</th>
		<th align="left">RECEIVED BY</th>
		<th align="left">PRICE</th>
		<th align="left">RECEIVED DATE</th>
		<th align="left">COUNT PRODUCT</th>
		<th align="left">COUNT RECEIVED</th>			
	</tr>
	<?php $sr=1;
	 foreach($reportData as $c){ ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['order_id']; ?></td>
		<td><?php echo $c['customer_name']; ?></td>
		<td><?php echo $c['namesh']; ?></td>	
		<td><?php echo $c['refund_price']; ?></td>
		<td><?php echo $c['remarks']; ?></td>
		<td><?php echo $c['branchName']; ?></td>
		<td><?php echo $c['order_date']; ?></td>
		<td><?php echo $c['orders_date']; ?></td>
		<td><?php echo $c['op_date']; ?></td>
		<td><?php echo $c['namesh']; ?></td>
		<td><?php echo $c['branch_user']; ?></td>
		<td><?php echo $c['order_price']; ?></td>
		<td><?php echo $c['od_date']; ?></td>
		<td><?php echo $c['quantity']; ?></td>
		<td><?php echo $c['qty']; ?></td>
		
				
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 