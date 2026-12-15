<?php
// print('<pre>');
// print_r($appointment);
// print('</pre>');
?>

<style>
.gimdi-btn  {
    -webkit-transition-duration: 400ms;
    -o-transition-duration: 400ms;
    transition-duration: 400ms;
    font-size: 18px;
    padding: 3px 3px 3px 5px;
    border-radius: 0.15rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin:3px 5px;
}
.edit-btn{
  font-size: 18px;
  padding: 3px 8px ;
    margin:3px 5px;
}
</style>
<a  href="<?php echo site_url('doctor/appointment/details/'.$appointment['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">ADD Patient File</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);

    $this->CI->load->model('Configuration_model');
   $configArr = $this->CI->Configuration_model->get_configuration();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('doctor/appointment/upload_patient_pdf_file/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">
 <div class="row">
  <div class="col-md-6">
   <h5 class="font-20 mt-15 mb-1">Add Patient File</h5>
        <div class="form-group">
          <label for="payment_category_id" class="col-md-8 control-label">File Title</label>
          <div class="col-md-10">
            <input type="text" name="pdf_title" value="" class="form-control" id="pdfTitle" required>
            <input type="hidden" name="patient_uhid" value="<?php echo $appointment['uhid']; ?>" class="form-control">
            <input type="hidden" name="patient_type" value="opd" class="form-control">
          </div>
        </div>
        <div class="form-group ">
          <label for="price" class="col-md-8 control-label">Select File</label>
          <div class="col-md-10">
            <input type="file" name="pdf_file" value="" class="form-control" id="pdfFile" required>
          </div>
        </div>
       </div>
     </div>
     <div class="form-group">
        <div class="col-sm-offset-4 col-sm-8">
            <button type="submit" class="btn btn-success">Save</button>
        </div>
    </div>
  </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
</div>
<div class="row">
    <div class="col-md-12">
	<h5>Patient Files Details</h5>
<!--Data display payment deposit-->
<table class="table table-striped table-bordered">
    <tr>
      <th>S No.</th>
  		<th>UHID</th>
  		<th>Branch</th>
  		<th>Patient Type</th>
  		<th>Added By</th>
  		<th>Updated By</th>
  		<th>Date</th>
  		<th>Action</th>
    </tr>
	<?php
	 $this->CI->load->model('Appointment_model');
	 $patientPdfFiles = $this->CI->Appointment_model->list_patient_pdf_files_by_uhid($appointment['uhid']);
   // print('<pre>');
   // print_r($patientPdfFiles);
    if(!empty($patientPdfFiles)){
      $i=1;
	  foreach($patientPdfFiles as $c){
      if($c['add_by_group_name'] == "doctor") {
        $getAddedBy = $this->CI->Appointment_model->getAddedByDoctor($c['added_by']);
        $addedBy = $getAddedBy['doctor_name'];
      } else {
        $getAddedBy = $this->CI->Appointment_model->getAddedByUser($c['added_by']);
        $addedBy = $getAddedBy['users_name'];
      }

      if($c['updated_by_group_name'] == "doctor") {
        $getUpdatedBy = $this->CI->Appointment_model->getAddedByDoctor($c['updated_by']);
        $updatedBy = $getUpdatedBy['doctor_name'];
        // print('<pre>');
        // print_r($getUpdatedBy);
      } else {
        $getUpdatedBy = $this->CI->Appointment_model->getAddedByUser($c['updated_by']);
        $updatedBy = $getUpdatedBy['users_name'];
        // print('<pre>');
        // print_r($getUpdatedBy);
      }
      ?>
      <tr>
       <td><?php echo $i; ?></td>
  		 <td><?php echo $c['uhid']; ?></td>
  		 <td><?php echo $c['branch_name']; ?></td>
  		 <td><?php echo $c['patient_type']; ?></td>
  		 <td><?php echo $addedBy; ?></td>
  		 <td><?php echo $updatedBy ? $updatedBy : "N\A"; ?></td>
  		 <td><?php echo date("d,M Y", strtotime($c['created_at'])); ?></td>
       <td>

  		     <a href="<?php echo site_url().'public/'.$c['pdf_file']; ?>" id="patient_payment_print_btn" target="_blank" class="gimdi-btn  btn-danger">
             <i class="zmdi zmdi-collection-pdf"></i>
           </a>
           <a href="<?php echo site_url('doctor/appointment/edit_patient_pdf_file/'.$c['id']); ?>" id="patient_payment_print_btn" class="gimdi-btn edit-btn  btn-success">
             <i class="zmdi zmdi-edit"></i>
           </a>
  		 </td>
      </tr>
	<?php //$totalDepositPrice = $totalDepositPrice + $depositTotal;
  $i++;
	} ?>
	<?php }else{ ?>
	 <tr>
	 <th colspan="9" class="text-center"> No Patient Files</th>
	</tr>
	<?php } ?>
</table>
<!--End of Data display deposit//-->
</div>


</div>

<!--  Pattient service listing start for Normal patient-->

<!--End of No data//-->
<!--End of No data//-->
<?php //include('confirm_invoice_modal.php'); ?>
<?php //include('confirm_discount_modal.php'); ?>
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
	    maxDate: '0',
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});

  $('#pdfTitle').keyup(function () {
      // this.value = this.value.replace(/ /g, "_");
      this.value = this.value.replace(/[^a-zA-Z0-9]/g, '_')
  });
</script>
