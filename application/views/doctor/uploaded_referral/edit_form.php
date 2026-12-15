<?php
// print('<pre>');
// print_r($ccm_followup);
// print('</pre>');
 ?>
 <a  href="<?php echo site_url('doctor/ccmfollowup/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
 <h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','CCM Followup'); ?></h5>
 <!--Form to save data-->
 <?php echo form_open_multipart('doctor/ccmfollowup/update/'.$ccm_followup['id'],array("class"=>"form-horizontal")); ?>
 <div class="card">
    <div class="card-body">
           <div class="form-group">
             <label for="Name" class="col-md-4 control-label">Clinic Name</label>
             <div class="col-md-8">
              <input type="hidden" name="ccm_followup_id" value="<?php echo $ccm_followup['id']; ?>">
              <input type="text" name="clinic_name" value="<?php echo ($this->input->post('clinic_name') ? $this->input->post('clinic_name') : $ccm_followup['clinic_name']); ?>" class="form-control" id="name" readonly />
             </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">doctor_name</label>
              <div class="col-md-8">
                <input type="hidden" name="doctor_id" value="<?php echo $ccm_followup['doctor_id']; ?>">
                <input type="text" name="doctor_name" value="<?php echo ($this->input->post('doctor_name') ? $this->input->post('doctor_name') : $ccm_followup['doctor_name']); ?>" class="form-control" id="doctor_name" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">emp_id</label>
              <div class="col-md-8">
                <input type="text" name="emp_id" value="<?php echo ($this->input->post('emp_id') ? $this->input->post('emp_id') : $ccm_followup['emp_id']); ?>" class="form-control" id="emp_id" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">patient_name</label>
              <div class="col-md-8">
                <input type="text" name="patient_name" value="<?php echo ($this->input->post('patient_name') ? $this->input->post('patient_name') : $ccm_followup['patient_name']); ?>" class="form-control" id="patient_name" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">contact_no</label>
              <div class="col-md-8">
                <input type="text" name="contact_no" value="<?php echo ($this->input->post('contact_no') ? $this->input->post('contact_no') : $ccm_followup['contact_no']); ?>" class="form-control" id="contact_no" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">delivered_date</label>
              <div class="col-md-8">
                <input type="text" name="delivered_date" value="<?php echo ($this->input->post('delivered_date') ? $this->input->post('delivered_date') : $ccm_followup['delivered_date']); ?>" class="form-control" id="delivered_date" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">order_status</label>
              <div class="col-md-8">
                <input type="text" name="order_status" value="<?php echo ($this->input->post('order_status') ? $this->input->post('order_status') : $ccm_followup['order_status']); ?>" class="form-control" id="order_status" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">scheme_name</label>
              <div class="col-md-8">
                <input type="text" name="scheme_name" value="<?php echo ($this->input->post('scheme_name') ? $this->input->post('scheme_name') : $ccm_followup['scheme_name']); ?>" class="form-control" id="scheme_name" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">cod_amount</label>
              <div class="col-md-8">
                <input type="text" name="cod_amount" value="<?php echo ($this->input->post('cod_amount') ? $this->input->post('cod_amount') : $ccm_followup['cod_amount']); ?>" class="form-control" id="cod_amount" readonly />
              </div>
            </div>

            <div class="form-group">
              <label for="Description" class="col-md-4 control-label">doctor_remarks</label>
              <div class="col-md-8">
                <textarea name="doctor_remarks" class="form-control" rows="4" cols="40"><?php echo ($this->input->post('doctor_remarks') ? $this->input->post('doctor_remarks') : $ccm_followup['doctor_remarks']); ?></textarea>
              </div>
            </div>

    </div>
 </div>
 <div class="form-group">
     <div class="col-sm-offset-4 col-sm-8">
         <button type="submit" class="btn btn-success"><?php if(empty($ccm_followup['id'])){?>Save<?php }else{?>Update<?php } ?></button>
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
 </script>
