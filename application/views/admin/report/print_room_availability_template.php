<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Room Availability Report_'); ?></h3>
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
		<th align="left">Floor</th>
		<th align="left">Room</th>
		<th align="left">Room Type</th>
		<th align="left">Bed Capacity</th>
		<th align="left">Occupied</th>		
	</tr>
	<?php $sr=1;
	 foreach($reportData as $c){ ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['floor']; ?></td>
		<td><?php echo $c['room_number']; ?></td>
		<td><?php echo $c['room_type']; ?></td>
		<td><?php echo $c['bed_capacity']; ?></td>
		<td><?php echo $c['occupied']; ?></td>		
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 