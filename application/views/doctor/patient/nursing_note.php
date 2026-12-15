<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Note</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('doctor/patient/nursing_note/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-1 mb-15">Add Note</h5>  
         <div class="form-group"> 
          <label for="patient_from" class="col-md-8 control-label">PATIENT</label> 
          <div class="col-md-10"> 
		  <select name="patient_from"  id="patient_from"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="NEWLY ADMITTED TO THE HOSPITAL">NEWLY ADMITTED TO THE HOSPITAL</option> 
            <option value="RECEIVED FROM PREVIOUS STAFF">RECEIVED FROM PREVIOUS STAFF</option>
			<option value="READMITTED TO THE HOSPITAL">READMITTED TO THE HOSPITAL</option>
			<option value="COME BACK TO THE HOSPITAL">COME BACK TO THE HOSPITAL</option>			
          </select> 
           </div> 
          </div>   
        <div class="form-group"> 
           <label for="on_examination" class="col-md-8 control-label">ON EXAMINATION</label> 
          <div class="col-md-10"> 
          <select name="on_examination"  id="on_examination"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="CONSCIOUS AND ORIENTED">CONSCIOUS AND ORIENTED</option> 
            <option value="DISORIENTED AND UNCONSCIOUS">DISORIENTED AND UNCONSCIOUS</option>
            <option value="SEMI-CONSCIOUS AND SEMI-ORIENTED">SEMI-CONSCIOUS AND SEMI-ORIENTED</option> 			
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="vitals" class="col-md-8 control-label">VITALS</label> 
          <div class="col-md-10"> 
          <select name="vitals"  id="nursing_note_vitals"  class="form-control" required> 
            <option value="">--Select--</option>
            <option value="WNL & DOCUMENTED">WNL & DOCUMENTED</option>
            <option value="PENDING">PENDING</option>			
	      </select>
          <input type="text" name="vitals_specify"  id="vitals_specify" class="form-control mt-2" value="" placeholder="add specify" style="display:none;">		  
         </div> 
           </div>
		 <div class="form-group"> 
           <label for="therapy" class="col-md-8 control-label">THERAPIES</label> 
          <div class="col-md-10"> 
          <select name="therapy"  id="nursing_note_therapy"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE">DONE</option>
            <option value="PENDING">PENDING</option>			
          </select> 
		  <input type="text" name="therapy_specify"  id="therapy_specify" class="form-control mt-2" value="" placeholder="add specify"  style="display:none;">
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="meals" class="col-md-8 control-label">MEALS</label> 
          <div class="col-md-10"> 
          <select name="meals"  id="meals"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="TAKEN PROPER MEALS">TAKEN PROPER MEALS</option>
            <option value="LOSS OF APPETITE">LOSS OF APPETITE</option>			
          </select> 
         </div> 
           </div>     
       </div>
       <div class="col-md-6 mt-5"> 
           <div class="form-group  mt-18"> 
           <label for="medication" class="col-md-8 control-label">MEDICATION</label> 
          <div class="col-md-10"> 
          <select name="medication"  id="nursing_note_medication"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE AND DOCUMENTED">DONE AND DOCUMENTED</option>
            <option value="PENDING">PENDING</option>		
          </select> 
		  <input type="text" name="medication_specify"  id="medication_specify" class="form-control mt-2" value="" placeholder="add specify"  style="display:none;">
         </div> 
           </div>
		 <div class="form-group"> 
          <label for="doctor_round" class="col-md-8 control-label">DOCTOR ROUND</label> 
          <div class="col-md-10"> 
          <select name="doctor_round"  id="nursing_doctor_round"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE">DONE</option>
            <option value="PENDING">PENDING</option>			
          </select> 
		  <input type="text" name="doctor_round_specify"  id="doctor_round_specify" class="form-control mt-2" value="" placeholder="add specify"  style="display:none;">
          </div> 
         </div>
	    <div class="form-group"> 
          <label for="current_status" class="col-md-8 control-label">CURRENT STATUS</label> 
          <div class="col-md-10"> 
          <select name="current_status"  id="current_status" class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="IPD PATIENT">IPD PATIENT</option>
            <option value="LAMA">LAMA</option>
			<option value="DISCHARGE">DISCHARGE</option>
			<option value="REFFERED">REFFERED</option>
			<option value="DEATH">DEATH</option>			
          </select> 
	      </div> 
         </div>
		  <div class="form-group"> 
          <label for="handover_to" class="col-md-8 control-label">HANDOVER GIVEN TO NEXT</label> 
          <div class="col-md-10"> 
           <?php 
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($patient['branch_id']);
			  ?>
			  <select name="handover_to"  id="handover_to"  class="form-control"> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  if($dataArr[$i]['name']!='Self'){
				?> 
				 <option value="<?=$dataArr[$i]['name']?>"><?=$dataArr[$i]['name']?></option> 
				 <?php }
				 } 
				?> 
			  </select>
          </div> 
         </div>
          <div class="form-group"> 
           <label for="new_order" class="col-md-8 control-label">NEW ORDERS</label> 
           <div class="col-md-10"> 
           <textarea name="new_order"  id="new_order" rows="4" class="form-control" required></textarea>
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
<!--Data display of branch-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th width="150">Patient</th>
		<th width="130">ON Examination</th>
		<th>Vitals</th>
		<th>Therapy</th>
		<th>Meal</th>
		<th>Medication</th>
		<th>Doctor Round</th>
		<th>Current Status</th>
		<th>New Order</th>
		<th>Handover to</th>
		<th>Created At</th>
		 <th>Action</th> 
    </tr>
</thead>
<tbody>		
	<?php  
	 $this->CI->load->model('Nurse_model');
	 $dataNote = $this->CI->Nurse_model->get_nursing_note($patient['id']);
	 $sr=1;
	foreach($dataNote as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['patient_from']; ?></td>
		<td><?php echo $c['on_examination']; ?></td>
		<td><?php echo $c['vitals']; ?></td>
		<td><?php echo $c['therapy']; ?></td>
		<td><?php echo $c['meals']; ?></td>
		<td><?php echo $c['medication']; ?></td>
		<td><?php echo $c['doctor_round']; ?></td>
		<td><?php echo $c['current_status']; ?></td>
		<td><?php echo $c['new_order']; ?></td>
		<td><?php echo $c['handover_to']; ?></td>		 
		<td>
		  <?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?>
		</td>	
        <td><a href="<?php echo site_url('doctor/patient/nursing_note_edit/'.$c['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-edit"></i></a></td>		 
    </tr>
	<?php $sr++; } ?>
</tbody>	
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataNote)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
			