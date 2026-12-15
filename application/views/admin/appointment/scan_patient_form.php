<a  href="<?php echo site_url('admin/appointment/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
	<div class="padding_10 float_right">
		<button type="button" class="btn btn-info" id="show_hidden_form">Add patient Scan form</button>
	</div>
<?php } ?>
<div class="clearfix"></div>
<?php
	$c = $patient; 
?> 
<div class="padding_10">
<span><b>Patient:</b> <?php echo $c['patient'].'('.$c['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered" id="medical_report">
    <tr>
		<th>Patient Form File</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('admin/appointment/form/'.$c['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="uhid" class="form-control" id="uhid" value="<?=$c['uhid'];?>">   
	  <td>
		  <input type="file" name="patient_form" value="" class="form-control" id="patient_form" required> 
        </td>
		<td><textarea name="remark" class="form-control" id="remark"></textarea></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Patient_model');
	 $dataReport = $this->CI->Patient_model->get_patient_form($c['uhid']);
	foreach($dataReport as $c){ ?>
    <tr>
	   <td>
		<?php 
		if(is_file(APPPATH.'../public/'.$c['patient_form']) && file_exists(APPPATH.'../public/'.$c['patient_form']))
		  {
           $reportType = pathinfo($c['patient_form'], PATHINFO_EXTENSION);
		   if($reportType=='pdf'){ 				
		 ?>
		  <a href="<?php echo base_url().'public/'.$c['patient_form']?>" target="_blank">
		   <img src="<?php echo base_url().'public/uploads/pdf-logo.jpg'; ?>" class="picture_50x50">
		  </a>
		  <?php }else{ ?>
		  <a href="<?php echo base_url().'public/'.$c['patient_form']?>" target="_blank">
		  <img src="<?php echo base_url().'public/'.$c['patient_form']?>" class="picture_50x50" id="reportModal_<?= $c['id']?>">
		  </a>
		  <?php
		   }
			}
			else
			{
		?>
		<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
		<?php		
			}
		  ?>	
		 </td>
		 <td><?php echo $c['remark']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataReport)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

 
			