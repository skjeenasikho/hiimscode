<a  href="<?php echo site_url('admin/module_settings/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Edit Module</h5>
<!--Form to save data-->
<style>
   .text-danger p{color:#dc3545}sup{color:red}#users span.select2-selection.select2-selection--multiple,input.select2-search__field{width:100%!important}select#user_select{height:33px;width:100%}#users span.selection{display:flex}
</style>
<?php echo form_open_multipart('admin/module_settings/update/'.$modules['id'], array("class" => "form-horizontal")); ?>
    <div class="card">
       <div class="card-body">
         <div class="row">

            <div class="form-group col-md-6">
               <label for="name" class="col-md-4 control-label">Module Name <sup>*</sup></label> 
               <div class="col-md-8"> 
                  <input type="text" disabled name="name" value="<?= $modules['name']; ?>" class="form-control" id="name" /> 
                  <small class="text-danger"><?php echo form_error('name'); ?></small>
               </div>
            </div>         
            
         </div>

         <div class="row">

            <div class="form-group col-md-12">
               <label for="First Name" class="col-md-4 control-label">Branch <sup>*</sup></label> 
               <div class="col-md-12">
                  <?php 
                     $this->CI->load->model('Branch_model'); 
                     $branchArr = $this->CI->Branch_model->get_all_branch(); 
                  ?> 
                    <select name="branch_id[]"  id="branch_id"  class="form-control select_search"  multiple="multiple" required>
                        <?php 
                        for($i=0;$i<count($branchArr);$i++)
                        {
                            if(in_array($branchArr[$i]['id'], unserialize($modules['module_branch']))){
                                $selected ='selected';  
                            }else{
                                $selected = '';
                            }
                        ?>
                           <option value="<?=$branchArr[$i]['id']?>" <?php echo $selected; ?>><?=$branchArr[$i]['name']?></option>
                        <?php 
                        }
                        ?>
                  </select>
                  <small class="text-danger"><?php echo form_error('branch_id'); ?></small>
                  <button type="button" class="btn btn-success mt-2" id="select-all">Select All</button>
                  <button type="button" class="btn btn-success mt-2" id="clear-all">Clear All</button>
               </div>
            </div>

         </div>


         <div class="row">

            <div class="form-group col-md-12">
               <label for="First Name" class="col-md-4 control-label">Groups <sup>*</sup></label> 
               <div class="col-md-12">
                  <?php 
                     $this->CI->load->model('Groups_model'); 
                     $groups = $this->CI->Groups_model->get_all_groups(); 
                  ?> 
                    <select name="group_id"  id="group_id"  class="form-control select_search" required>
                        <?php 
                        for($i=0;$i<count($groups);$i++)
                        {
                           if($groups[$i]['id'] == $modules['group_id']){
                                $selected ='selected';
                           }else{
                                $selected = '';
                           }
                        ?>
                           <option value="<?=$groups[$i]['id']?>" <?php echo $selected; ?>><?=$groups[$i]['name']?></option>
                        <?php 
                        }
                        ?>
                  </select>
                  <small class="text-danger"><?php echo form_error('group_id'); ?></small>
               </div>
            </div>

         </div>

         <div class="row">

            <div class="form-group col-md-12">
               <label for="First Name" class="col-md-4 control-label">Status <sup>*</sup></label> 
               <div class="col-md-12">
                    <select name="status"  id="status"  class="form-control" required>
                        <option value="0" <?php if($modules['status'] == '0') {echo 'selected';}?>>Active</option>
                        <option value="1" <?php if($modules['status'] == '1') {echo 'selected';}?>>In Active</option>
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
<style>
   .select2-selection__rendered {
      display: flex !important;
      flex-wrap: wrap;
      max-height: auto;
      overflow-y: auto;
      padding: 5px;
      gap: 4px;
   }

   .select2-container--default .select2-selection--multiple {
      border: 1px solid #ccc;
      min-height: 40px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      padding: 4px;
      overflow: hidden;
   }

   .select2-container--default .select2-selection--multiple .select2-selection__choice {
      background-color: #e0e0f5;
      border: 1px solid #aaa;
      border-radius: 3px;
      padding: 2px 6px 2px 22px;
      margin: 2px 2px;
      color: #333;
      font-size: 14px;
      white-space: nowrap;
   }

</style>
<script>

   $(document).ready(function() {

      $('.select_search').select2();

      $('#select-all').on('click', function() {
         let allValues = [];
         $('.select_search option').each(function() {
            allValues.push($(this).val());
         });
         $('.select_search').val(allValues).trigger('change');
      });

      $('#clear-all').on('click', function() {
         $('.select_search').val(null).trigger('change');
      });

   });

</script>  			