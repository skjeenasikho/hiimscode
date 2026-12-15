<?php
$this->CI->load->model('Patient_model');
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
if(empty($dischargeArr)){ ?>
<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php }else{ ?>
<a  href="<?php echo site_url('clinic/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php } ?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add patient Scan form</button>
</div>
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
		<th>Document Type</th>
		<th>Remark</th>
		<th>Date</th>
		<th>Action</th>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('clinic/patient/form/'.$c['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="uhid" class="form-control" id="uhid" value="<?=$c['uhid'];?>">   
	   <td>
	   <input type="file" name="patient_form" value="" class="form-control" id="patient_form" required> 
	   		  		  <code>Maximum file size allowed is 20 MB.</code>

       </td>
	   <td>
	       <select name="document_type" id="document_type" class="form-control" style="margin-top:-23px" required> 
				<option value="">--Select Document Type--</option> 
				<option value="Prescription"> Prescription </option> 
				<option value="Referral"> Referral </option> 
				<option value="Card"> Card</option> 
				<option value="Consent Form"> Consent Form</option> 
				<option value="Bill Summary"> Bill Summary </option> 
				<option value="Progress Notes"> Progress Notes </option> 
				<option value="Other"> Other</option> 
			</select>
	   </td>
		<td><textarea name="remark" class="form-control" rows="5" id="remark" style="margin-top:-23px"></textarea></td>
		<td><button type="submit" class="btn btn-success" style="margin-top:-23px">Save</button></td>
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
		 <td><?php echo $c['document_type']; ?></td>
		  <td><?php echo $c['remark']; ?><br><a href="#" id="add_document_remark" data-toggle="modal" data-target="#clickAddRemarksModal_<?php echo $c['id']; ?>">Add</a>
		  
		  <?php include('patient_document_remark_modal.php'); ?>
		  </td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
		 <td>
		   <a href="<?php echo base_url().'public/'.$c['patient_form']?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
		   <a href="<?php echo site_url('clinic/patient/document_del/'.base64_encode($id.'_'.$c['id'])); ?>" onclick="return confirm('Are you sure you want to delete this document?');" class="action-icon" title="delete"> <i class="zmdi zmdi-delete"></i></a>
		 </td>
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


 
			