<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Therapy'); ?></h3>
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
<!--Data display of company-->    
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th>Branch</th>
		<th>Medicine Name</th>
		<th>Price</th>
		<th>Product Code</th>
		<th>Category</th>
		<th>Create At</th>

    </tr>
	<?php foreach($company as $c){ ?>
    <tr>
		<td>
		<?php
	    $this->CI->load->model('Branch_model');
	    $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	    echo $dataArr['name'];?>
	   </td>
		<td><?php echo $c['medicine_name']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo $c['product_code']; ?></td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
    </tr>
	<?php } ?>
</table>
<!--End of Data display of company//--> 