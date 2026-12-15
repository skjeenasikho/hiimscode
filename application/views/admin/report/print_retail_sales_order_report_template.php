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
		<th align="left">Order ID</th>
		<th align="left">Order Date</th>
		<th align="left">Customer ID</th>
		<th align="left">Patient Name</th>
        <th align="left">Product Name</th>
       <th align="left">Product Code</th>
        <th align="left">HSN Code</th>
		<th align="left">Quantity</th>
		<th align="left">Address</th>
		<th align="left">State</th>
		<th align="left">District</th>
		<th align="left">Tehsil</th>
		<th align="left">Area</th>
		<th align="left">Pin Code</th>
		<th align="left">Order Price</th>
		<th align="left">Discount</th>
		<th align="left">Final Price</th>
		<th align="left">Clinic Name</th>
		<th align="left">Doctor Name</th>
		<th align="left">GST Rate</th>
		<th align="left">Payment Method</th>
        <th align="left">Goods/Service</th>
        <th align="left">KS Order Id</th>
        <th align="left">Remark</th>

	</tr>
	<?php $sr=1;
	 foreach($reportData as $c){

	   if ($c['status'] != 'returned') {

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
		<td><?php echo $c['medicine_name']; ?></td>
		<td><?php echo $c['prodcode']; ?></td>
		<td><?php echo $c['hsn_code']; ?></td>
		<td><?php echo $c['quantity']; ?></td>
		<td><?php echo $c['address']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo $c['district']; ?></td>
		<td><?php echo $c['tehsil']; ?></td>
		<td><?php echo $c['area']; ?></td>
		<td><?php echo $c['pin_code']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo $c['discount']; ?></td>
		<td><?php echo $c['final_price']; ?></td>
		<td><?php echo $c['branch_user']; ?></td>
		<td><?php if ($c['doctor_name']) {echo $c['doctor_name']; } else{ echo $c['doctorName'];} ?></td>
	    <td><?php echo $c['gst_rate']; ?></td>
		<td><?php if ($c['doctor_name']) {echo $c['payment_method']; } else{ echo "N/A";} ?></td>
        <td><?php if($c['sell_type']=='product') { echo 'G'; }elseif($c['sell_type']=='service') { echo 'S'; } ?></td>
        <td><?php echo $c['response_id']; ?></td>
        <td><?php echo $c['payment_remark']; ?></td>
    </tr>
	<?php $sr++;
	   }
	 }
	?>
</table>
<!--End of Data display of report Data//-->
