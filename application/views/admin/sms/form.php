<a href="	<?php echo site_url('admin/sms/index'); ?>" class="btn btn-info">
  <i class="arrow_left"></i> List </a>
<h5 class="font-20 mt-15 mb-1"> <?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','SMS '); ?> </h5>
<!--Form to save data-->
 <?php echo form_open_multipart('admin/sms/save/'.$sms['id'],array("class"=>"form-horizontal")); ?> <div class="card">
  <div class="card-body">
    <div class="form-group">
      <label for="sms_title" class="col-md-4 control-label">SMS Title</label>
      <div class="col-md-8">
        <input type="text" name="sms_title" id="sms_title" value="<?php echo ($this->input->post('sms_title') ? $this->input->post('sms_title') : $sms['sms_title']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label for="sms_title" class="col-md-4 control-label">Branch</label>
      <div class="col-md-8">
        <select name="branch_id"  id="branch_id" class="form-control select_search">
         <option value="">--Select--</option>
         <?php
         $this->CI->load->model('Branch_model');
         $dataArr = $this->CI->Branch_model->get_all_branch();
          for($i=0;$i<count($dataArr);$i++)
          {
         ?>
         <option value="<?=$dataArr[$i]['id']?>" <?php if($sms['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
         <?php
          }
         ?>
       </select>
      </div>
    </div>
    <div class="form-group">
      <label for="header" class="col-md-4 control-label">SMS Header</label>
      <div class="col-md-8">
        <input type="text" name="header" id="header" value="<?php echo ($this->input->post('header') ? $this->input->post('header') : $sms['header']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label for="template_name" class="col-md-4 control-label">Template Name</label>
      <div class="col-md-8">
        <input type="text" name="template_name" id="template_name" value="<?php echo ($this->input->post('template_name') ? $this->input->post('template_name') : $sms['template_name']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label for="template_id" class="col-md-4 control-label">Template ID</label>
      <div class="col-md-8">
        <input type="text" name="template_id" id="template_id" value="<?php echo ($this->input->post('template_id') ? $this->input->post('template_id') : $sms['template_id']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label for="content" class="col-md-4 control-label">Content</label>
      <div class="col-md-8">
        <input type="text" name="content" id="content" value="<?php echo ($this->input->post('content') ? $this->input->post('title') : $sms['content']); ?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label for="sms_type" class="col-md-4 control-label">SMS Type</label>
      <div class="col-md-8">
        <select name="sms_type" id="sms_type" class="form-control" />
        <option value="">--Select--</option>
        <option value="text" <?php if($sms['sms_type']=='text'){ echo "selected";} ?>>Text</option>
        <option value="whatsapp" <?php if($sms['sms_type']=='whatsapp'){ echo "selected";} ?>>Whatsapp</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="X" class="col-md-4 control-label">Status</label>
      <div class="col-md-8">
        <select name="status" id="status" class="form-control" />
        <option value="active" <?php if($sms['status']=='active'){ echo "selected";} ?>>Active</option>
			<option value="inactive" <?php if($sms['status']=='inactive'){ echo "selected";} ?>>Inactive</option>
        </select>
      </div>
    </div>
  </div>
</div>
<div class="form-group">
  <div class="col-sm-offset-4 col-sm-8">
    <button type="submit" class="btn btn-success"> <?php if(empty($sms['id'])){?>Save <?php }else{?>Update <?php } ?> </button>
  </div>
</div>
<script>
$('.select_search').select2();
</script>
