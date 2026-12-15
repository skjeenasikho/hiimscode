<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css">
<h3 class="font-20 mt-15 mb-1"><?php echo 'Retail Sales Report'; ?></h3>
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
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left">S No.</th>
		<th align="left">Order Number</th>
		<th align="left">Order Date</th>
		<th align="left">Customer ID</th>
		<th align="left">Patient Name</th>
		<th align="left">Quantity</th>
		<th align="left">Order Price</th>
		<th align="left">Discount</th>
		<th align="left">Advance Amount</th>
		<th align="left">Recieved Amount</th>
		<th align="left">Due Amount</th>
		<th align="left">Payment Mode</th>
		<th align="left">Payment Method</th>
		<th align="left">Payment Date</th>
		<th align="left">Doctor Name</th>
		<th align="left">Clinic Name</th>
		<th align="left">Order Type</th>
		<th align="left">Delivery Status</th>
		<th align="left">Remark</th>
        <th align="left">Goods/Service</th>
        <th align="left">Remark</th>
	</tr>
	<?php $sr=1;
		foreach($reportData as $c){
			 if ($c['doctor_name']) {
				$doctorname = $c['doctor_name'];
			}else{
				$doctorname = $c['doctorName'];
			}


			if(!empty($c['resale_id'])) {
				$orderNumber = $c['id']." (999)";
			} else {
				$orderNumber = $c['id'];
			}
	?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $orderNumber; ?></td>
		<td><?php echo $c['order_date']; ?></td>
		<td><?php echo $c['patient_uhid']; ?></td>
		<td><?php echo $c['customer_name']; ?></td>
		<td><?php echo $c['quantity']; ?></td>
		<td><?php echo $c['order_price']; ?></td>
		<td><?php echo $c['discount']; ?></td>
		<td><?php echo $c['advance_amount']; ?></td>
		<td><?php echo $c['recieved_amount']; ?></td>
		<td><?php echo $c['due_amount']; ?></td>
		<td><?php echo $c['payment_mode']; ?></td>
		<td><?php echo $c['payment_method']; ?></td>
		<td><?php echo $c['payment_date']; ?></td>
		<td><?php echo $doctorname; ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['order_type']; ?></td>
		<td><?php echo $c['delivery_status']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php if($c['sell_type']=='product') { echo 'G'; }elseif($c['sell_type']=='service') { echo 'S'; } ?></td>
        <td><?php echo $c['payment_remark']; ?></td>

    </tr>
	<?php $sr++;
	 }
	?>
</table>
<!--End of Data display of report Data//-->
