<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Services'); ?></h3>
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
<!--Data display of services-->    
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th>Branch</th>
		<th>Name</th>
		<th>Prodcode</th>
		<th>Category</th>
		<th>Price</th>
		<th>Hsn Code</th>
		<!-- <th>Gst Rate</th>  -->
		<!-- <th>S Tax</th> -->
		<!-- <th>C Tax</th> -->
		<!-- <th>Cess Tax</th> -->
		<th>Barcode Applicable</th>  
		<th>Is Active</th>
		<th>Is Mapped</th>
		<th>Created Date</th>
		<th>Updated Date</th>

    </tr>
	<?php foreach($services as $c){ ?>
    <tr>
		<td><?php
		   $this->CI =& get_instance();
		   $this->CI->load->database();	
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		</td>
	<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['prodcode']; ?></td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo $c['hsn_code']; ?></td>
		<!-- <td><?php //echo $c['gst_rate']; ?></td> -->
		<!-- <td><?php //echo $c['s_tax']; ?></td> -->
		<!-- <td><?php //echo $c['c_tax']; ?></td> -->
		<!-- <td><?php //echo $c['cess_tax']; ?></td> -->
		<td><?php echo $c['barcode_applicable']; ?></td>
		<td><?php echo $c['is_active']; ?></td>
		<td><?php echo $c['is_product_mapped']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>	
		<td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at']));  ?></td>	
    </tr>
	<?php } ?>
</table>
<!--End of Data display of services//--> 