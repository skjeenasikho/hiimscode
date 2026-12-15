<?php
// print('<pre>');
// print_r($patient);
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
<a  href="<?php echo site_url('admin/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
    <!-- <button type="button" class="btn btn-info" id="show_hidden_form">ADD Patient PDF File</button> -->
</div>
<div class="clearfix"></div>
<div class="padding_10">
  <?php
  $this->CI->load->model('Registration_model');
  $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
  //echo $patientArr['branch_id'];

  $this->CI->load->model('Configuration_model');
  $configArr = $this->CI->Configuration_model->get_configuration();
  $getPatientStatus = $patient['status'];
  // echo $getPatientStatus;
  ?>
 <span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php //echo form_open_multipart('admin/patient/upload_patient_pdf_file/'.$patient['id'],array("class"=>"form-horizontal")); ?>

<?php //echo form_close(); ?>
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
	 $this->CI->load->model('Patient_model');
   $patientType = $patient['type'];
	 $patientPdfFiles = $this->CI->Patient_model->list_patient_pdf_files_by_uhid($patient['uhid'],$patientType);
   // print('<pre>');
   // print_r($patientPdfFiles);
    if(!empty($patientPdfFiles)){
      $i=1;
	  foreach($patientPdfFiles as $c){
      if($c['add_by_group_name'] == "doctor") {
        $getAddedBy = $this->CI->Patient_model->getAddedByDoctor($c['added_by']);
        $addedBy = $getAddedBy['doctor_name'];
      } else {
        $getAddedBy = $this->CI->Patient_model->getAddedByUser($c['added_by']);
        $addedBy = $getAddedBy['users_name'];
      }

      if($c['updated_by_group_name'] == "doctor") {
        $getUpdatedBy = $this->CI->Patient_model->getAddedByDoctor($c['updated_by']);
        $updatedBy = $getUpdatedBy['doctor_name'];
        // print('<pre>');
        // print_r($getUpdatedBy);
      } else {
        $getUpdatedBy = $this->CI->Patient_model->getAddedByUser($c['updated_by']);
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
