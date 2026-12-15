<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Users'); ?></h3>
Date: <?php echo date("Y-m-d");?>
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
<!--Data display of users-->    
<table   cellspacing="3" cellpadding="3" class="table" align="left">
    <tr>
	<th>#</th>
	<th>Name</th>
	<th>Username/Email</th>
	<th>Phone</th>
	<th>Group Id</th>
	<th>Created On</th>
	<th>Last Update</th>
    </tr>
	<?php $srNo=1; foreach($users as $c){ ?>
    <tr>
	<td><?php echo $srNo; ?>
	<td><?php echo ucfirst($c['name']); ?></td>
	<td><?php echo $c['email']; ?></td>
	<td><?php echo $c['phone']; ?></td>
	<td><?php echo $c['group_id']; ?></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at']));  ?></td>
    </tr>
	<?php $srNo++; } ?>
</table>
<!--End of Data display of users//--> 