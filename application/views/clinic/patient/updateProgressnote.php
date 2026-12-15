    <?php $getId = $this->uri->segment('4'); ?>

<a  href="<?php echo site_url('clinic/patient/progressNote')."/".$getId;  ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Progress Note'); ?></h5>
	<!--Form to save data-->

<?php echo form_open_multipart('clinic/patient/updateProgressnote/'.$getId.'/'.$id,array("class"=>"form-horizontal")); ?>
<?php
 //echo "id is: ".$getId; ?>
<div class="form-group"> 
        <?php
          $branchId=$this->session->userdata('login_branch'); 
          if($branchId==0){
        ?>
          <label for="Branch" class="col-md-4 control-label">Branch</label> 
         <div class="col-md-8"> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($progressNote->branch_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
         </div>
          <?php }else{ ?>
           <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
           <?php } ?>        
           </div>
             
<div class="row">      
  <div class="col-3">
    <!-- Name input -->
    <div data-mdb-input-init class="form-outline">
              <label class="form-label" for="form8Example1">BP</label>

      <input type="text" name="bp" value="<?php echo ($this->input->post('bp') ? $this->input->post('bp') : $progressNote->bp) ?>" class="form-control" id="form8Example1" required> 
    </div>
  </div>
  <div class="col-3">
    <!-- Name input -->
    <div data-mdb-input-init class="form-outline">
        <label class="form-label" for="form8Example2">Pulse</label>
      <input type="text" name="pulse" value="<?php echo ($this->input->post('pulse') ? $this->input->post('pulse') : $progressNote->pulse) ?>" class="form-control" id="form8Example2" required> 
      
    </div>
  </div>
  
  <div class="col-3">
    <!-- Email input -->
    <div data-mdb-input-init class="form-outline">
              <label class="form-label" for="form8Example5">Temprature</label>

         <input type="text" name="temprature" value="<?php echo ($this->input->post('temprature') ? $this->input->post('temprature') : $progressNote->temprature) ?>" class="form-control" id="form8Example5" required> 
    </div>
  </div>
   <div class="col-3">
    <!-- Email input -->
    <div data-mdb-input-init class="form-outline">
              <label class="form-label" for="form8Example5">Pain Scale</label>
         <input type="text" name="pain_scale" value="<?php echo ($this->input->post('pain_scale') ? $this->input->post('pain_scale') : $progressNote->pain_scale) ?>" class="form-control" id="form8Example5" required> 
    </div>
  </div>
</div>

<hr />
<h5>Before Therapy Remarks</h5>
<div class="row">
  <div class="col">
    <!-- Name input -->
    <div data-mdb-input-init class="form-outline">
              <label class="form-label" for="form8Example1">Before Therapy Remark</label>

         <textarea name="before_therapy_remark" rows="5" style="width:100%" id="form8Example1"><?php echo ($this->input->post('before_therapy_remark') ? $this->input->post('before_therapy_remark') : $progressNote->before_therapy_remark); ?></textarea>

    </div>
  </div>

</div>
<hr />
<h5>After Therapy Condition</h5>
<div class="row">
  <div class="col-6">
    <!-- Name input -->
    <div data-mdb-input-init class="form-outline">
        <label for="after_therapy_condition">After Therapy Condition</label> 
         <select name="after_therapy_condition" id="after_therapy_condition" onchange="therapy()"  class="form-control">
    <option value="">Select</option>
    <option value="Vital_Normal" <?php echo ($progressNote->after_therapy_condition == 'Vital_Normal') ? 'selected' : ''; ?>>Vital Normal</option>
    <option value="Gc_stable" <?php echo ($progressNote->after_therapy_condition == 'Gc_stable') ? 'selected' : ''; ?>>Gc Stable</option>
    <option value="No_Complication" <?php echo ($progressNote->after_therapy_condition == 'No_Complication') ? 'selected' : ''; ?>>No Complication</option>
    <option value="No_Added_Complaint" <?php echo ($progressNote->after_therapy_condition == 'No_Added_Complaint') ? 'selected' : ''; ?>>No Added Complaint</option>
    <option value="Other" <?php echo ($progressNote->after_therapy_condition == 'Other') ? 'selected' : ''; ?>>Other</option>

    <!-- Add more options as needed -->
</select>

    </div>
  </div>
  
  <?php 
  
  if($progressNote->after_therapy_condition == 'Other'){
      $class = 'd-block';
  }else{
      $class = 'd-none';
  }
  ?>
  <div class="col-6 <?php echo $class; ?>" id="after_therapy_condition_other">
           <div data-mdb-input-init class="form-outline">
                 <label class="form-label" for="form8Example5">Other</label>
         <input type="text" name="after_therapy_condition_other" value="<?php echo ($this->input->post('after_therapy_condition_other') ? $this->input->post('after_therapy_condition_other') : $progressNote->after_therapy_condition_other) ?>" class="form-control" id="therapy_condition_other" /> 
            </div>
       </div>

</div><br>

<br>

<hr />
<h5>Advice</h5>
<div class="row">
    <div class="col">
    <!-- Email input -->
    <div data-mdb-input-init class="form-outline">

        <textarea name="advice" rows="5" style="width:100%"><?php echo ($this->input->post('advice') ? $this->input->post('advice') : $progressNote->advice); ?></textarea>
      <!--<label class="form-label" for="form8Example2">advice</label>-->
    </div>
</div>
</div>
<br>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($proNote['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<script>
    function therapy() {
        var therapy_condition = document.getElementById("after_therapy_condition");
        var other_id = document.getElementById("after_therapy_condition_other");
            var other_input = document.getElementById("therapy_condition_other");

    
        if (therapy_condition.value === 'Other') {
            other_id.classList.remove("d-none");
            other_input.setAttribute("required", "required");

        } else {
            other_id.classList.remove("d-block");
            other_id.classList.add("d-none"); // Ensure it's hidden when not 'Other'
            other_input.removeAttribute("required");

        }
    }

</script>


