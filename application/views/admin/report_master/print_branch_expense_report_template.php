<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Branch Expense Report'; ?></h3>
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
		<th align="left">Category</th>
		<th align="left">Sub Category</th>
		<th align="left">Items</th>	
		<th align="left">Amount</th>
		<th align="left">Bill Number</th>
		<th align="left">Branch</th>
		<th align="left">Remark</th>
		<th align="left">Bill Date</th>
		<th align="left">Added Date</th>					
	</tr>
	<?php $sr=1;
	 foreach($reportData as $c){ ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo $c['sub_category']; ?></td>
		<td><?php echo $c['title']; ?></td>	
		<td><?php echo $c['amount']; ?></td>
		<td><?php echo $c['bill_number']; ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo $c['bill_date']; ?></td>
		<td><?php echo $c['added_date']; ?></td>		
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 