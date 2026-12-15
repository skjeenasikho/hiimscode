<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Entry Report_'); ?></h3>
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
<table  cellspacing="3" cellpadding="3" class="table" align="center">
	<tr>
	<th>S No.</th>
	<th>Name</th>
	<th>Age</th>
	<th>Gender</th>
	<th>Contact No.</th>
	<th>Gatekeeper Name</th>
	<th>Patient Problem</th>
	<th>No. of Attendent</th>
	<th>Status</th>
	<th>Token</th>
</tr>
<?php $sr=1;
	 foreach($reportData as $c){ ?>
<tr>
	<td><?php echo $sr; ?></td>
	<td><?php echo $c['name']; ?></td>
	<td><?php echo $c['age']; ?></td>
	<td><?php echo $c['gender']; ?></td>
	<td><?php echo $c['contact_no']; ?></td>
	<td><?php echo $c['gatekeeper_name']; ?></td>
	<td><?php echo $c['patient_problem']; ?></td>
	<td><?php echo $c['no_of_attendent']; ?></td>
	<td><?php echo $c['status']; ?></td>
	<td><?php echo $c['token']; ?></td>
</tr>
<?php $sr++; 
	 } 
	?>
</table>