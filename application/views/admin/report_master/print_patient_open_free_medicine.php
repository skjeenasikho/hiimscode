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
		<th align="left">Patient Number</th>
		<th align="left">Patient Uhid</th>
		<th align="left">Patient Name</th>	
		<th align="left">Medicine Name</th>
		<th align="left">Quantity</th>
		<th align="left">Date</th>
		<th align="left">Remarks</th>
		<th align="left">Status</th>				
	</tr>
	<?php $sr=1;
	    foreach($reportData as $c){ 
	 		if ($c['delivery_status'] != 'cancel' || $c['delivery_status'] != 'cancelled') {
	?>
			    <tr>
					<td><?php echo $sr; ?></td>
					<td><?php echo $c['patient_id']; ?></td>
					<td><?php echo $c['uhid']; ?></td>
					<td><?php echo $c['patient']; ?></td>
					<td><?php echo $c['medicine_name']; ?></td>	
					<td><?php echo $c['qty']; ?></td>
					<td><?php echo $c['created_at']; ?></td>
					<td><?php echo $c['remark']; ?></td>
					<td><?php echo $c['status']; ?></td>
				</tr>
	<?php 	
				$sr++; 
	 		} 
	    }
	?>
</table>
<!--End of Data display of report Data//--> 