<a  href="<?php echo site_url('admin/razarpayposmachine/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Edit Paytm Pos Machine</h5>
<!--Form to save data-->
<style>
   .text-danger p{color:#dc3545}sup{color:red}#users span.select2-selection.select2-selection--multiple,input.select2-search__field{width:100%!important}select#user_select{height:33px;width:100%}#users span.selection{display:flex}
</style>
<?php echo form_open_multipart('admin/razarpayposmachine/update/'.$machine['id'], array("class" => "form-horizontal")); ?>
    <div class="card">
        
        <?php 
             $this->CI->load->model('Razarpay_pos_machine_model'); 
             $username             = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['username'],'hiims_username_2024#'); 
             $password             = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['password'],'hiims_password_2025#'); 
             $razarpayTid          = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['razarpayTid'],'hiims_tid_2025@'); 
             $razarpayDeviceId     = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['deviceId'],'hiims_deviceId_2025@'); 
             $selectedusers        = $this->CI->Razarpay_pos_machine_model->get_machine_users_with_details($machine['id']); 
             $users                = $this->CI->Razarpay_pos_machine_model->get_users_by_group_and_branch($machine['branch_id'],$machine['group_id']); 
            $machine_user_ids = array_map(function ($user) {
               return $user['m_uid'];
           }, $selectedusers);

         ?>
       <div class="card-body">
       <div class="row">
            <div class="form-group col-md-6">
               <label for="First Name" class="col-md-4 control-label">Branch</label> 
               <div class="col-md-8">
                  <?php 
                     $this->CI->load->model('Branch_model'); 
                     $branchArr = $this->CI->Branch_model->get_all_branch(); 
                     ?> 
                  <select name="branch_id"  id="branch_id"  class="form-control select_search" required>
                     <option value="">--Select--</option>
                     <?php 
                        for($i=0;$i<count($branchArr);$i++) 
                        {  
                        ?> 
                           <option value="<?=$branchArr[$i]['id']?>" 
                              <?= ($machine['branch_id'] == $branchArr[$i]['id']) ? 'selected' : '' ?>>
                              <?=$branchArr[$i]['name']?>
                           </option>
                     <?php 
                        } 
                        ?>
                  </select>
                  <small class="text-danger"><?php echo form_error('branch_id'); ?></small>
               </div>
            </div>
            <div class="form-group col-md-6">
               <label for="group_id" class="col-md-4 control-label">Group</label> 
               <div class="col-md-8">
                  <?php 
                     $this->CI->load->model('Groups_model'); 
                     $groupArr = $this->CI->Groups_model->get_razarpay_pos_machine_group(); 
                     ?>
                  <select name="group_id" id="user_group_id" class="form-control" required>
                     <option value=''>---- Select ----</option>
                     <?php  
                        for($i=0;$i<count($groupArr);$i++) 
                        {  
                        ?> 
                              <option value="<?=$groupArr[$i]['id']?>" <?= ($machine['group_id'] == $groupArr[$i]['id']) ? 'selected' : '' ?>><?=ucfirst($groupArr[$i]['name'])?></option>
                           <?php 
                        } 
                        ?> 			   
                  </select>
                  <small class="text-danger"><?php echo form_error('group_id'); ?></small>

               </div>
            </div>
         </div>
         <div class="row">
          <div class="form-group <?php if($users) { ?> d-block <?php } else { ?>d-none <?php } ?> col-md-6" id="users">
            <label for="user_select" class="col-md-4 control-label" id="assign_user" >Assign Users</label> 
            <div class="col-md-8">
               <select name ="user_select[]" id="user_select" class="form-select select_search" multiple required>
                  <option value="">--Select--</option>
                  <?php 
                     foreach($users as $user) 
                     {  
                        if(in_array($user['id'], $machine_user_ids)){
                           $selected ='selected';  
                        }else{
                           $selected = '';
                        }
                    ?> 
                       <option value="<?php echo $user['id'];?>" <?php echo $selected; ?>><?php echo ucfirst($user['name']);?></option>
                     <?php 
                     } 
                    ?> 
               </select>
            </div>
          </div>
         
         
          <div class="form-group col-md-6">
             <label for="razarpayUsername" class="col-md-4 control-label">Razarpay Username</label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayUsername" value="<?= $username; ?>" class="form-control" id="razarpayUsername" required /> 
                <small class="text-danger"><?php echo form_error('razarpayUsername'); ?></small>

             </div>
          </div>
      </div>

      <div class="row">
           <div class="form-group col-md-6">
             <label for="razarpayPassword" class="col-md-4 control-label">Razarpay Password</label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayPassword" value="<?= $password; ?>" class="form-control" id="razarpayPassword" required /> 
                <small class="text-danger"><?php echo form_error('razarpayPassword'); ?></small>
             </div>
          </div>

          <div class="form-group col-md-6">
             <label for="razarpayTid" class="col-md-4 control-label">Razarpay Tid</label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayTid" value="<?= $razarpayTid; ?>" class="form-control" id="razarpayTid" required /> 
                <small class="text-danger"><?php echo form_error('razarpayTid'); ?></small>
             </div>
          </div>
      </div>
      <div class="row">
         <div class="form-group col-md-6">
            <label for="razarpayDeviceId" class="col-md-4 control-label">Razarpay Device Id <sup>*</sup></label> 
            <div class="col-md-8"> 
               <input type="text" name="razarpayDeviceId" value="<?= $razarpayDeviceId; ?>" class="form-control" id="razarpayDeviceId" required /> 
               <small class="text-danger"><?php echo form_error('razarpayDeviceId'); ?></small>
            </div>
         </div>
         <div class="form-group col-md-6">
            <label for="Status" class="col-md-4 control-label">Status</label> 
            <div class="col-md-8">
               <select name="status" id="status" class="form-control">
                  <option value="active" <?= ($machine['status'] == 'active') ? 'selected' : '' ?>>Active</option>
                  <option value="inactive" <?= ($machine['status'] == 'inactive') ? 'selected' : '' ?>>Inactive</option>
               </select>
            <small class="text-danger"><?php echo form_error('status'); ?></small>
            </div>
      </div>
          </div>
       </div>
    </div>
    <div class="form-group">
       <div class="col-sm-offset-4 col-sm-8">
          <button type="submit" class="btn btn-success">Update</button>
       </div>
    </div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>

$('.select_search').select2();

</script>  			