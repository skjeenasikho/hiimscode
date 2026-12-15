<a  href="<?php echo site_url('admin/razarpayposmachine/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Add Razarpay Pos Machine</h5>
<!--Form to save data-->
<style>
   .text-danger p{color:#dc3545}sup{color:red}#users span.select2-selection.select2-selection--multiple,input.select2-search__field{width:100%!important}select#user_select{height:33px;width:100%}#users span.selection{display:flex}
</style>
<?php echo form_open_multipart('admin/razarpayposmachine/store', array("class" => "form-horizontal")); ?>
    <div class="card">
       <div class="card-body">
         <div class="row">
            <div class="form-group col-md-6">
               <label for="First Name" class="col-md-4 control-label">Branch <sup>*</sup></label> 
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
                           <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                     <?php 
                        } 
                        ?>
                  </select>
                  <small class="text-danger"><?php echo form_error('branch_id'); ?></small>
               </div>
            </div>
            <div class="form-group col-md-6">
               <label for="group_id" class="col-md-4 control-label">Group <sup>*</sup></label> 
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
                                 <option value="<?=$groupArr[$i]['id']?>"><?=ucfirst($groupArr[$i]['name'])?></option>
                              <?php 
                           } 
                           ?> 			   
                     </select>
                  <small class="text-danger"><?php echo form_error('group_id'); ?></small>

               </div>
            </div>
         </div>

         <div class="row">
            <div class="form-group col-md-6" id="users">
               <label for="user_select" id="assign_user" class="col-md-4 control-label">Assign User <sup>*</sup></label> 
               <div class="col-md-8"> 
                  <select name="user_select" id="user_select" class="form-select"  disabled required>
                     <option value="">Please select branch and group first</option>
                  </select>
               </div>
            </div>
            
            <div class="form-group col-md-6">
               <label for="razarpayUsername" class="col-md-4 control-label">Razarpay Username <sup>*</sup></label> 
               <div class="col-md-8"> 
                  <input type="text" name="razarpayUsername" value="<?= set_value('razarpayUsername'); ?>" class="form-control" id="razarpayUsername" required /> 
                  <small class="text-danger"><?php echo form_error('razarpayUsername'); ?></small>
               </div>
            </div>
         </div>

         <div class="row">
           <div class="form-group col-md-6">
             <label for="razarpayPassword" class="col-md-4 control-label">Razarpay Password <sup>*</sup></label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayPassword" value="<?= set_value('razarpayPassword'); ?>" class="form-control" id="razarpayPassword" required /> 
                <small class="text-danger"><?php echo form_error('razarpayPassword'); ?></small>
             </div>
          </div>

          <div class="form-group col-md-6">
             <label for="razarpayTid" class="col-md-4 control-label">Razarpay Tid <sup>*</sup></label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayTid" value="<?= set_value('razarpayTid'); ?>" class="form-control" id="razarpayTid" required /> 
                <small class="text-danger"><?php echo form_error('razarpayTid'); ?></small>
             </div>
          </div>
         </div>
         <div class="row">
          <div class="form-group col-md-6">
             <label for="razarpayDeviceId" class="col-md-4 control-label">Razarpay DeviceId <sup>*</sup></label> 
             <div class="col-md-8"> 
                <input type="text" name="razarpayDeviceId" value="<?= set_value('razarpayDeviceId'); ?>" class="form-control" id="razarpayDeviceId" required /> 
                <small class="text-danger"><?php echo form_error('razarpayDeviceId'); ?></small>
             </div>
          </div>

          <div class="form-group col-md-6">
             <label for="Status" class="col-md-4 control-label">Status <sup>*</sup></label> 
             <div class="col-md-8">
                <select name="status" id="status" class="form-control">
                   <option value="active">Active</option>
                   <option value="inactive">Inactive</option>
                </select>
              <small class="text-danger"><?php echo form_error('status'); ?></small>

             </div>
          </div>
         </div>
       </div>
    </div>
    <div class="form-group">
       <div class="col-sm-offset-4 col-sm-8">
          <button type="submit" class="btn btn-success">Save</button>
       </div>
    </div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>

   $('.select_search').select2();

   $(document).delegate('#user_group_id', "change", function () {
      var branch_id = $("#branch_id").val();
      var group_id = $(this).val();

      if (branch_id && group_id) {
         $.ajax({
               url: "<?php echo base_url('admin/ajaxdata/get_user_by_branch') ?>",
               type: "get",
               data: {
                  'group_id': group_id,
                  "ci_csrf_token": "", 
                  "branch_id": branch_id,
               },
               success: function (response) {
                  var users = typeof response === 'string' ? JSON.parse(response) : response;
                  if (users && users.data && users.data.length > 0) {
                     var isMultiple = users.data.length > 1;

                     var $userSelect = $("#user_select");
                    
                     $userSelect.empty(); 
                     $userSelect.prop('disabled',false);
                     var label             = users.data && users.data.length > 1 ? 'Assign Users' : 'Assign User';
                     var optionSelect      = users.data && users.data.length > 1 ? 'Select Users' : 'Select User';
                     $("#assign_user").text(label);

                     if (isMultiple) {
                        $userSelect.attr("multiple", "multiple").attr("name", "user_select[]");
                     }else{
                        $userSelect.attr("multiple", "multiple").attr("name", "user_select[]");
                     }
                     $userSelect.append(`<option value="" disabled>-- Select ${label} --</option>`);
                     users.data.forEach(function (user) {
                        $userSelect.append(`<option value="${user.id}">${user.name}</option>`);
                     });
                     $userSelect.select2({
                        placeholder: optionSelect,
                        allowClear: true,
                        width: '100%',
                        dropdownCssClass: 'assign-dropdown-user', 
                        containerCssClass: 'assign-container-user' // Class for container

                    });

                  } else {
                     // Reset the select box if no branch or group is selected
                     $("#user_select").empty().append(`<option value="" disabled>Select User</option>`).prop("disabled", true);
                     $("#assign_user").text('Assign User');
                  }
               },
               error: function (jqXHR, textStatus, errorThrown) {
                  console.error("AJAX Error: " + textStatus + ": " + errorThrown);
               }
         });
      } 
   });

  

</script>  			