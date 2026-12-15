<style media="screen">
  .c-view {
    background-color: #28a745;
    border-color: #28a745;
    color: #fff;
    padding: 4px 10px;
    border-radius: 3px;
    font-size: 13px;
  }
</style>
<?php
// print('<pre>');
// print_r($patient_pdf_file);
// print('</pre>');

$getAppointmentDetail = $this->CI->Appointment_model->get_appointment_detail_for_patient_pdf_files($patient_pdf_file['uhid']);
// print('<pre>');
// print_r($getAppointmentDetail);
// print('</pre>');
?>
<a  href="<?php echo site_url('admin/appointment/patient_pdf_file/'.$getAppointmentDetail['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Patient File'); ?></h5>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($getAppointmentDetail['patient_id']);

    $this->CI->load->model('Configuration_model');
   $configArr = $this->CI->Configuration_model->get_configuration();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($getAppointmentDetail['created_at'])); ?></span>
</div>
<!--Form to save data-->
<?php
if($patient_pdf_file['add_by_group_name'] == "doctor") {
  $getAddedBy = $this->CI->Appointment_model->getAddedByDoctor($patient_pdf_file['added_by']);
  $addedBy = $getAddedBy['doctor_name'];
  // print('<pre>');
  // print_r($getAddedBy);
} else {
  $getAddedBy = $this->CI->Appointment_model->getAddedByUser($patient_pdf_file['added_by']);
  $addedBy = $getAddedBy['users_name'];
  // print('<pre>');
  // print_r($getAddedBy);
}
 ?>
<?php echo form_open_multipart('admin/appointment/update_patient_pdf_file/'.$patient_pdf_file['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">
   <h5 class="font-20 mt-15 mb-1">Update Patient File</h5>
 <div class="row">

  <div class="col-md-6">
        <div class="form-group">
          <label for="payment_category_id" class="col-md-8 control-label">File Title</label>
          <div class="col-md-10">
            <input type="text" name="pdf_title" value="<?php echo $patient_pdf_file['pdf_title']; ?>" class="form-control" id="pdfTitle" required>
            <input type="hidden" name="patient_uhid" value="<?php echo $patient_pdf_file['uhid']; ?>" class="form-control">
            <input type="hidden" name="patient_type" value="<?php echo $patient_pdf_file['patient_type']; ?>" class="form-control">
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group ">
          <label for="price" class="col-md-8 control-label">Added By</label>
          <div class="col-md-10">
            <input type="text" name="added_by" value="<?php echo $addedBy; ?>" class="form-control" id="pdfFile" disabled>
          </div>
        </div>
       </div>

       <div class="col-md-6">
         <div class="form-group ">
           <label for="price" class="col-md-8 control-label">Select File</label>
           <div class="col-md-10">
             <input type="file" name="pdf_file" value="" class="form-control" id="pdfFile" required>
           </div>
         </div>
        </div>

      <?php
      if(!empty($patient_pdf_file['pdf_file'])) {
      ?>
      <div class="col-md-6">
        <div class="form-group ">
          <label for="price" class="col-md-8 control-label">Patient File</label>
          <a href="<?php echo site_url().'public/'.$patient_pdf_file['pdf_file']; ?>" target="_blank">
            <span class="c-view">View File</span>
          </a>
          <div class="col-md-10">
            <div style="height":"100vh">
              <iframe height="100%" width=100% src="<?php echo site_url().'public/'.$patient_pdf_file['pdf_file']; ?>"></iframe>
            </div>
          </div>
        </div>
       </div>
       <?php
        }
       ?>

     </div>
     <div class="form-group">
        <div class="col-sm-offset-4 col-sm-8">
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </div>
  </div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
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
