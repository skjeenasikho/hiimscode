<a  href="<?php echo site_url('admin/doctor/camp_doctor'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo 'Camp Doctor'; ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/doctor/camp_doctor_save/'.$camp_detail['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
     <div class="form-group">
          <div class="row m-5">
		    <?php 
			if(!empty($branch)){
		    ?>
           <label for="branch_id" class="col-md-2 control-label">Branch</label>
           <div class="col-md-4">
           <select name="branch_id"  id="camp_branch_id"  class="form-control select_search" required>
            <option value="">--Select--</option>
            <?php
             foreach($branch as $c){ ?>
               <option value="<?=$c['id']?>" <?php if($c['id']==$camp_detail['branch_id']) echo 'selected' ?>><?=$c['name']?></option>
             <?php } ?>
          </select>
		    <?php } ?>
	    </div>
	    </div>
     <div class="form-group">
       <div class="row m-5">
          <label for="doctor_id" class="col-md-2 control-label">Doctor</label>
         <div class="col-md-4">
              <select name="doctor_id"  id="camp_doctor_id"  class="form-control doc_select_search" required>
				<option value="">--Select--</option>
				 <?php
             foreach($doctor as $c){ ?>
               <option value="<?=$c['id']?>" <?php if($c['id']==$camp_detail['doctor_id']) echo 'selected' ?>><?=$c['name'].' ('.$c['emp_id'].')'.' ('.$c['phone'].')'?></option>
             <?php } ?>
			  </select>
         </div>
       </div>
    </div>
     <div class="form-group">
        <div class="row m-5">
            <label for="discount_percentage" class="col-md-2 control-label">Discount Percentage</label>
            <div class="col-md-4">
            <input type="number" name="discount_percentage" value="<?php echo ($this->input->post('discount_percentage') ? $this->input->post('discount_percentage') : $camp_detail['discount_percentage']); ?>" class="form-control" id="discount_percentage" required/>
            </div>
          </div>

          <div class="row m-5">
        <label for="disease_reversal_camp" class="col-md-2 control-label">Disease Reversal</label>
        <div class="col-md-4">
            <select name="disease_reversal_camp" class="form-control" id="disease_reversal_camp" required>
                <option value="">-- Select --</option>
                <option value="yes" <?php echo ($this->input->post('disease_reversal_camp') == 'yes' || $camp_detail['disease_reversal_camp'] === 'true') ? 'selected' : ''; ?>>Yes</option>
                <option value="no" <?php echo ($this->input->post('disease_reversal_camp') == 'no' || $camp_detail['disease_reversal_camp'] === 'false') ? 'selected' : ''; ?>>No</option>
            </select>
        </div>
      </div>
    <div class="row m-5">
        <label for="description" class="col-md-2 control-label">Camp Description</label>
        <div class="col-md-4">
            <textarea name="description" class="form-control" id="description" rows="4" required><?php echo ($this->input->post('description') ? $this->input->post('description') : $camp_detail['description']); ?></textarea>
        </div>
    </div>

     </div>
     <div class="form-group">
     <div class="row m-5">
        <label for="camp_date" class="col-md-2 control-label">Camp Date</label>
        <div class="col-md-4">
         <input type="text" name="camp_date" value="<?php echo ($this->input->post('camp_date') ? $this->input->post('camp_date') : $camp_detail['camp_date']); ?>" class="form-control-static datepicker" id="camp_date" required/>
       </div>
      </div>
      <div class="row m-5">
        <label for="camp_address" class="col-md-2 control-label">Camp Address<br><small>(If different from the branch address)</small></label>
        <div class="col-md-4">
            <textarea name="camp_address" class="form-control" id="camp_address" rows="4"><?php echo ($this->input->post('camp_address') ? $this->input->post('camp_address') : $camp_detail['camp_address']); ?></textarea>
        </div>
    </div>
    </div>
<div class="form-group">
    <div class="row m-5">
        <label for="description" class="col-md-2 control-label">Status</label>
        <div class="col-md-4">
             <select name="status" class="form-control" id="status" required>
                <option value="">-- Select --</option>
                <option value="true" <?php echo ($this->input->post('status') == 'true' || $camp_detail['status'] === 'true') ? 'selected' : ''; ?>>Active</option>
                <option value="false" <?php echo ($this->input->post('status') == 'false' || $camp_detail['status'] === 'false') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
    </div>
</div>
    <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" id="campSubmit" class="btn btn-success">Save</button>
    </div>
</div>
<?php echo form_close(); ?>
<script>
$('.select_search').select2();
$('.doc_select_search').select2();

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
</script>	
 <!--End of Form to save data//-->
