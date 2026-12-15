<h5 class="font-20 mb-1"> Add New Doctor Visit Request</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/doctor/branch_visiting',array("class"=>"form-horizontal")); ?>
 <!-- Main Content Area -->
<div class="main-content">
	
	<div class="col-12 col-lg-12">
		<div class="card">
			<div class="card-body">
				<div class="rating-header">
					<h5>Doctor Visit Details</h5>
				</div>
             <div class="row">
			    <div class="col-md-6 mt-3">
				  <label for="branch_id" class="control-label">Branch <span class="text-danger">*</span></label>
				  <?php
				   $this->CI->load->model('Branch_model');
				   $visitingBranchArr = $this->CI->Branch_model->get_all_branch();
				   ?>
				   <select name="branch_id"  id="select_branch_id"  class="form-control select_search" required>
					<option value="">--Select--</option>
					<?php
					 for($i=0;$i<count($visitingBranchArr);$i++)
					 {
					?>
					 <option value="<?=$visitingBranchArr[$i]['id']?>"><?=$visitingBranchArr[$i]['name']?></option>
					<?php
					 }
					?>
				  </select>
			   </div>
			   </div>
			   <div class="row">
					 <div class="col-md-6 mt-3">
						<label for="doctor_id"  class="control-label">Doctor<span class="text-danger">*</span></label>
						<select id="doctor_id" name="doctor_id" class="form-control 	select_search" required>
							<option value="">--Select Doctor--</option>
						</select>
					 </div>
			   </div>
			   <div class="row">
			    <div class="col-md-6 mt-3">
				  <label for="visiting_branch_id" class="control-label">Visiting Branch<span class="text-danger">*</span></label>
				  <?php
				   $this->CI->load->model('Branch_model');
				   $visitingBranchArr = $this->CI->Branch_model->get_all_branch();
				   ?>
				   <select name="visiting_branch_id"  id="visiting_branch_id"  class="form-control select_search" required>
					<option value="">--Select--</option>
					<?php
					 for($i=0;$i<count($visitingBranchArr);$i++)
					 {
					?>
					 <option value="<?=$visitingBranchArr[$i]['id']?>"><?=$visitingBranchArr[$i]['name']?></option>
					<?php
					 }
					?>
				  </select>
			   </div>
			   </div>
			   <div class="row">
			   <div class="col-md-6  mt-3">
                <label for="visit_date" class="control-label">Visit Date <span class="text-danger">*</span></label>
                <input type="text" name="visit_date" value="" class="form-control-static datepicker" autocomplete="off" id="visit_date" readonly required>
              </div>
			</div>
			<div class="row mt-3">
			
		    <div class="col-md-6 mt-3">
		      <label for="remarks" class="control-label">Purpose</label>
              <!-- <input type="text" name="remark" rows="2" value="<?php //echo ($this->input->post('remark') ? $this->input->post('remark') : ''); ?>" class="form-control" id="remark"> </div> -->
							<textarea name="remarks" rows="4" cols="40" class="form-control" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : ''); ?></textarea>
			</div>
			</div>		 
			<div class="row">
			<div class="col-md-6 form-group mt-5">
				<div class="col-sm-offset-4 col-sm-8">
					<button type="submit" id="leadSubmit" class="btn btn-success">Save</button>
				</div>
			</div>
			</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>


$(".datepicker" ).datepicker({
	dateFormat: 'dd-mm-yy',
	changeYear: true,
	//changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});
</script>
