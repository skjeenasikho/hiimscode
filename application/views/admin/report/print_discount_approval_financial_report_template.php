<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Discount Approval Financial Report'; ?></h3>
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
		<th align="left">Discount Type</th>
		<th align="left">Total Amount</th>
		<th align="left">Discount %</th>
		<th align="left">Discount Fixed</th>
		<th align="left">Payable Amount</th>
		<th align="left">Invoice ID</th>
		<th align="left">UHID</th>
		<th align="left">Patient Name</th>
		<th align="left">Age</th>
		<th align="left">Gender</th>
		<th align="left">Contact No</th>
		<th align="left">Location</th>
		<th align="left">Address</th>
		<th align="left">Doctor</th>
		<th align="left">Diagnosis</th>
		<th align="left">Patient Type</th>
        <th align="left">Added By</th>
		<th align="left">Approved By</th>
				
		<th align="left">Date</th>		
	</tr>
	<?php $sr=1;
	 foreach($reportData as $c){ ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['discount_type']; ?></td>
		<td><?php echo $c['total_amount']; ?></td>
		<td><?php echo $c['discount_percentage']; ?></td>
		<td><?php echo $c['discount_fixed']; ?></td>
		<td><?php if(!empty($c['discount_fixed'])){
            	  echo $c['total_amount']-$c['discount_fixed'];
		          }
				  if(!empty($c['discount_percentage'])){   
				   echo $c['total_amount']-($c['discount_percentage'] / 100) * $c['total_amount']; 
				  } 
		?></td>
		<td><?php echo $c['invoice_id']; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo $c['age']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['contact_number']; ?></td>
		<td><?php echo $c['patient_location']; ?></td>
		<td><?php echo $c['patient_address']; ?></td>
		<td><?php echo $c['doctor_name']; ?></td>
		<td><?php echo $c['diagnosis']; ?></td>
		<td><?php echo ucfirst($c['patient_type']); ?></td>
		<td><?php echo $c['added_by']; ?></td>
		<td><?php echo $c['approved_by']; ?></td>
		<td><?php echo $c['created_at'];  ?></td>		
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 