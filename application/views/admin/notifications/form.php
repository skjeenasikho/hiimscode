<a href="	<?php echo site_url('admin/notifications/index'); ?>" class="btn btn-info">
  <i class="arrow_left"></i> List </a>
<h5 class="font-20 mt-15 mb-1"> <?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Notifications '); ?> </h5>
<!--Form to save data-->
 <?php echo form_open_multipart('admin/notifications/save/'.$notifications['id'],array("class"=>"form-horizontal")); ?> <div class="card">
  <div class="card-body">
    <div class="form-group">
      <label for="sms_title" class="col-md-4 control-label">Title</label>
      <div class="col-md-8">
        <input type="text" name="title" id="title" value="<?php echo ($this->input->post('title') ? $this->input->post('title') : $notifications['title']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group"> 
    <label for="role_id" class="col-md-4 control-label">Group/Role</label> 
    <div class="col-md-8"> 
      <?php 
        $this->CI->load->model('Groups_model'); 
        $groupArr = $this->CI->Groups_model->get_all_groups();

        // If form is submitted, use POST value; otherwise use DB value
        $selectedRoles = $this->input->post('role_id') 
                          ? $this->input->post('role_id') 
                          : explode(',', $notifications['role_id']); // assuming DB value is comma-separated
      ?>
      <select name="role_id[]" id="user_role_id" class="form-control" multiple required>
        <?php foreach ($groupArr as $group): ?>
          <option value="<?= $group['id'] ?>" 
            <?= in_array($group['id'], $selectedRoles) ? 'selected' : '' ?>>
            <?= ucfirst($group['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div> 
  </div>
    <div class="form-group">
      <label for="message" class="col-md-4 control-label">Message</label>
      <div class="col-md-8">
        <textarea name="message" id="message" class="form-control" required><?php echo ($this->input->post('message') ? $this->input->post('message') : $notifications['message']); ?></textarea>
      </div>
    </div>
    <div class="form-group">
      <label for="start_date" class="col-md-4 control-label">Start Date</label>
      <div class="col-md-8">
        <input type="text" name="start_date" id="start_date" value="<?php echo ($this->input->post('start_date') ? $this->input->post('start_date') : $notifications['start_date']); ?>" autocomplete="off" class="form-control-static datepicker" >
      </div>
    </div>
    <div class="form-group">
      <label for="end_date" class="col-md-4 control-label">End Date</label>
      <div class="col-md-8">
        <input type="text" name="end_date" id="end_date" value="<?php echo ($this->input->post('end_date') ? $this->input->post('end_date') : $notifications['end_date']); ?>"  autocomplete="off" class="form-control-static to_datepicker" >
      </div>
    </div>
    <div class="form-group">
      <label for="X" class="col-md-4 control-label">Status</label>
      <div class="col-md-8">
        <select name="status" id="status" class="form-control" />
        <option value="active" <?php if($notifications['status']=='active'){ echo "selected";} ?>>Active</option>
			<option value="inactive" <?php if($notifications['status']=='inactive'){ echo "selected";} ?>>Inactive</option>
        </select>
      </div>
    </div>
  </div>
</div>
<div class="form-group">
  <div class="col-sm-offset-4 col-sm-8">
    <button type="submit" class="btn btn-success"> <?php if(empty($notifications['id'])){?>Save <?php }else{?>Update <?php } ?> </button>
  </div>
</div>
<script>
$('.select_search').select2();

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
		  var endDate=$(".to_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(".datepicker").val('');
		   }
	    }
	});

	$( ".to_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}

	var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}

	 }
});
</script>