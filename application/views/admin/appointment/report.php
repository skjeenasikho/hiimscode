<a  href="<?php echo site_url('admin/appointment/details/'.$appointment['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php if(!in_array(_allSession('group_id'), [VIEWGROUP])){ ?>
<div class="padding_10 float_right">
	<button type="button" class="btn btn-info" id="show_hidden_form">Add patient report</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered" id="medical_report">
    <tr>
		<th>Category</th>
		<th>Report Image</th>
		<th>Follow Up</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('admin/appointment/report/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="branch_id" class="form-control" id="beds_branch_id" value="<?=$appointment['branch_id'];?>">   
	   <td>
		      <?php 
               $this->CI->load->model('Diagnosis_model'); 
               $categoryArr = $this->CI->Diagnosis_model->get_medical_report_category_list();
		      ?>	
               <select name="report_id"  id="report_id"  class="form-control select_search" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($categoryArr);$i++) 
				 {  
				?> 
				 <option value="<?=$categoryArr[$i]['id']?>"><?=$categoryArr[$i]['category']?></option> 
				<?php 
				 } 
				?> 
			  </select>
	    </td>
		<td>
		  <input type="file" name="report_image" value="" class="form-control" id="report_image"> 
        </td>
		<td>
		   <input type="text" name="follow_up_date" value="" class="form-control datepicker" id="follow_up_date" readonly style="width:80%; float:left"> 	
        </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Appointment_model');
	 $dataReport = $this->CI->Appointment_model->get_opd_patient_report_list($appointment['id']);
	foreach($dataReport as $c){ ?>
    <tr>
	    <td><?php echo $c['report_name']; ?></td>
		<td>
		<?php 
		if(is_file(APPPATH.'../public/'.$c['report_image']) && file_exists(APPPATH.'../public/'.$c['report_image']))
		  {
           $reportType = pathinfo($c['report_image'], PATHINFO_EXTENSION);
		   if($reportType=='pdf'){ 				
		 ?>
		  <a href="<?php echo base_url().'public/'.$c['report_image']?>" target="_blank">
		   <img src="<?php echo base_url().'public/uploads/pdf-logo.jpg'; ?>" class="picture_50x50 img_patient_report">
		  </a>
		  <?php }else{ ?>
		  <img src="<?php echo base_url().'public/'.$c['report_image']?>" class="picture_50x50 img_patient_report" data-toggle="modal" data-target="#patientReportModal" onClick="patientReportClick(this.id)" id="reportModal_<?= $c['id']?>">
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
		 <td><?php echo $c['follow_up_date']!='0000-00-00' ? $c['follow_up_date'] : ''; ?></td>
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

<!-- Modal start-->
<div class="modal fade" id="patientReportModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Patient Report</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	    <img id="modal_patient_report" src="" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> 
      </div>
    </div>
  </div>
</div>
<!-- Modal END -->
 <script>
$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	
$('.select_search').select2();
</script>
			