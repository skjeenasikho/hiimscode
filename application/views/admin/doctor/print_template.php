<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Doctor List'); ?></h3>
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
<!--Data display of doctor-->    
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
	<th align="left">Branch</th>
	<th align="left">Photo</th>
	<th align="left">Name</th>
	<th align="left">Email</th>
	<th align="left">Address</th>
	<th align="left">Phone</th>
	<th align="left">Department</th>
    </tr>
	<?php foreach($doctor as $c){ ?>
    <tr>
		<td><?php
			   $this->CI =& get_instance();
			   $this->CI->load->database();	
			   $this->CI->load->model('Branch_model');
			   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $dataArr['name'];?>
			</td>
        <td><?php
			if(is_file(APPPATH.'../public/'.$c['img_url'])&&file_exists(APPPATH.'../public/'.$c['img_url']))
				{
			 ?>
			  <img src="<?php echo base_url().'public/'.$c['img_url']?>" class="picture_50x50">
			  <?php
				}
				else
				{
			?>
			<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
			<?php		
				}
			  ?>	
			</td>
			<td><?php echo $c['name']; ?></td>
			<td><?php echo $c['email']; ?></td>
			<td><?php echo $c['address']; ?></td>
			<td><?php echo $c['phone']; ?></td>
			<td>
			 <?php 
			 $this->CI->load->model('Department_model');
	         $deptDataArr = $this->CI->Department_model->get_department($c['department']);
	         echo $deptDataArr['name'];?>
	     </td>
    </tr>
	<?php } ?>
</table>
<!--End of Data display of doctor//--> 