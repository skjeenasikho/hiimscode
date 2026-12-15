<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Naturopathy Staff Sheet Report'; ?></h3>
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
		<th align="left">UHID</th>
		<th align="left">Therapy</th>
		<th align="left">Bed Number</th>
		<th align="left">Swelling</th>
		<th align="left">Weight Before</th>
		<th align="left">Weight After</th>
		<th align="left">BP Before</th>
		<th align="left">BP After</th>
		<th align="left">Pulse Before</th>
		<th align="left">Pulse After</th>		
        <th align="left">Water Intake</th>
		<th align="left">Urine Output</th>
		<th align="left">Therapy Timing</th>
		<th align="left">Total Hour Minute</th>
		<th align="left">Remark</th>
		<th align="left">Date</th>		
    </tr>
	<?php $sr=1;
	 foreach($reportData as $c){ ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['therapy_name']; ?></td>
		<td><?php echo $c['bed_number']; ?></td>	
		<td><?php echo $c['weight_before']; ?></td>
		<td><?php echo $c['weight_after']; ?></td>
		<td><?php echo $c['bp_before']; ?></td>
		<td><?php echo $c['bp_after']; ?></td>		
        <td><?php echo $c['pulse_before']; ?></td>
		<td><?php echo $c['pulse_after']; ?></td>
		<td><?php echo $c['swelling']; ?></td>
		<td><?php echo $c['water_intake']; ?></td>
		<td><?php echo $c['urine_output']; ?></td>
		<td><?php echo $c['therapy_timing']; ?></td>
		<td><?php echo $c['total_hour_minute']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo $c['created_at']; ?></td>		
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 