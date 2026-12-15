<a  href="<?php echo site_url('doctor/feedback/discharge'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','DISCHARGE DETAIL'); ?></h5>  
<!--Data display of Feedback--> 	

<?php echo form_open_multipart('doctor/feedback/discharge_save/'.$discharge['id'],array("class"=>"form-horizontal")); ?>

<div style="clear:both;"></div>    
<table class="table table-striped table-bordered">  


        <tr><td width="50%">Patient Id</td><td><?php echo $discharge['patient_id']; ?></td></tr>

        <tr><td>Patient Uhid</td><td><?php echo $discharge['p_uhid']; ?></td></tr>

		<tr><td>Patient Name</td><td><?php echo $discharge['patient_name']; ?></td></tr>

        <tr><td>Contact Number</td><td><?php echo $discharge['contact_number']; ?></td></tr>

        <tr><td>Address</td><td><?php echo $discharge['address']; ?></td></tr>
		
		<tr><td>Date</td><td><?php echo date("d-m-Y", strtotime($discharge['created_at'])); ?></td></tr>

        <tr><td>Medical System of HiiMS</td><td><?php echo ucfirst($discharge['medical_system']); ?></td></tr>

       <tr><td>Staff Behavior at HIIMS</td><td><?php echo ucfirst($discharge['staff_behavior']); ?></td></tr>

        <tr><td>HIIMS FOR Kidney patients</td><td><?php echo ucfirst($discharge['kidney_patient']); ?></td></tr>

       <tr><td>Hiims DIP Diet</td><td><?php echo ucfirst($discharge['DIP_diet']); ?></td></tr>
  
       <tr><td>Daily morning yoga and meditation at HiiMS</td><td><?php echo ucfirst($discharge['morning_yoga']); ?></td></tr>

        <tr><td>Tub(HWI) therapy for Kidney Patients</td><td><?php echo ucfirst($discharge['tub_therapy_kp']); ?></td></tr>

       <tr><td>Hospital Envirnment</td><td><?php echo ucfirst($discharge['hospital_environment']); ?></td></tr>

       <tr><td>Hospitality & Stays</td><td><?php echo ucfirst($discharge['hospitality_stays']); ?></td></tr>

       <tr><td>Patient Treatment Procedures</td><td><?php echo ucfirst($discharge['patient_treatment']); ?></td></tr>

       <tr><td>Establishment of HiiMS Scross India</td><td><?php echo ucfirst($discharge['across_india']); ?></td></tr>

		<tr><td>Status</td>
        <td>
        <select name="status"  id="status"  class="form-control" style="width:20%"/> 
            <option value="active" <?php if($discharge['status']=='active'){ echo "selected";} ?>>Active</option> 
			<option value="inactive" <?php if($discharge['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select></td>
    </tr>
</table>
<button type="submit" class="btn btn-success"><?php if(empty($discharge['id'])){?>discharge_Save<?php }else{?>update<?php } ?></button>
<?php echo form_close(); ?>