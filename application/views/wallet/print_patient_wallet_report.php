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
		<th align="left">Patient Name</th>
		<th align="left">Patient UHID</th>
	    <th align="left">Branch</th>
	    <th align="left">Doctor</th>
		<th align="left">Package Type</th>
		<th align="left">Total Amount</th>
		<th align="left">Paid Amount</th>
		<th align="left">Discount %</th>
        <th align="left">Wallet Amount</th>
        <th align="left">Payment Method</th>			
        <th align="left">Expire</th>
		<th align="left">Status</th>		
		<th align="left">Created Date</th>		
	</tr>
	<?php 
	 foreach($result as $key => $value){  ?>
	 	<tr>
		<td><?= ($key + 1) ?></td>	
		<td><?= $value->patient_name ?></td>	
		<td><?= $value->patient_id ?></td>	
		<td><?= "{$value->bName}" ?></td>	
		<td><?= "{$value->dName}" ?></td>	
		<td><?= "{$value->type}" ?></td>	
		<td><?= "Rs. ". number_format($value->totalamount,2) ?></td>	
		<td><?= "Rs. ". number_format($value->amount,2) ?></td>	
		<td><?= $value->discount."%" ?></td>	
		<td><?= "Rs. ". number_format($value->pwrm,2) ?></td>
		<td><?= $value->payment_method ?></td>	
		<td><?= date('d M Y', strtotime($value->expire)); ?></td>	
		<td><?= ($value->status)?'Active':'Inactive' ?></td>	
		<td><?= date('d M Y', strtotime($value->pwcreated_at)); ?></td>	
		</tr>
	<?php  }   ?>
</table>
<!--End of Data display of report Data//--> 