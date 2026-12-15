<style>
.input-group-text.custom-padding {
    padding: 0px 10px;
    font-size: 13px;
    background-color: #d3d3d380;
}

.branch-logo {
  /* width: 86px;
  height: 90px; */
}
</style>
<a href="<?php echo site_url('admin/branch/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List </a>
<h5 class="font-20 mt-15 mb-1"> <?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Branch'); ?> </h5>
<!--Form to save data--> <?php echo form_open_multipart('admin/branch/save/'.$branch['id'],array("class"=>"form-horizontal")); ?> <div class="card">
  <?php
    // print('<pre>');
    // print_r($branch);
    // print('</pre>');
   ?>
  <div class="card-body">
    <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="Name">Name <span class="text-danger">*</span>
          </label>
          <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $branch['name']); ?>" class="form-control" id="name" required>
        </div>
        <div class="col-md-4">
          <label for="Name">Phone Number <span class="text-danger">*</span>
          </label>
          <input type="text" name="phone_number" value="<?php echo ($this->input->post('phone_number') ? $this->input->post('phone_number') : $branch['phone_number']); ?>" class="form-control" id="phone_number" required>
        </div>
        <div class="col-md-4">
        <label for="email_address" class="control-label">Email Address</label>
        <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $branch['email_address']); ?>" class="form-control" id="email_address">
		   </div>
      </div>
    </div>
    <div class="form-group">
      <div class="row">
      <div class="col-md-4">
          <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span>
          </label>
          <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : $branch['pin_code']); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
        </div>
        <div class="col-md-4">
          <label for="state" class="control-label">State <span class="text-danger">*</span>
          </label> <?php  $this->CI->load->model('Registration_model');
               $stateArr = $this->CI->Registration_model->get_all_india_states();
               ?> <select name="state" id="patient_state" class="form-control" required>
            <option value="">--Select--</option> <?php
				 for($i=0;$i<count($stateArr);$i++)
				 {
				?> <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>" <?php if($branch['state']==$stateArr[$i]['name']) echo "selected"; ?>> <?=$stateArr[$i]['name']?> </option> <?php
				 }
				?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="city" class="control-label">District <span class="text-danger">*</span>
          </label>
          <select name="district" id="patient_city" class="form-control" required>
            <option value="<?=$branch['district']?>"> <?=$branch['district']?> </option>
          </select>
        </div>    </div>    </div>
        <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span>
          </label>
          <select name="tehsil" id="patient_tehsil" class="form-control" required>
            <option value="<?=$branch['tehsil']?>"> <?=$branch['tehsil']?> </option>
          </select>
    </div>
        <div class="col-md-4">
          <label for="area_id" class="control-label">Area <span class="text-danger">*</span>
          </label>
          <select name="area_id" id="patient_area" class="form-control" required>

            <?php
			$areaArr = $this->CI->Registration_model->get_area_by_pincode($branch['pin_code']); ?>
           <option value="">--Select--</option>
          <?php for($i=0;$i<count($areaArr);$i++)
				    {
				 ?> <option value="<?=$areaArr[$i]['id']?>" data-id="<?=$areaArr[$i]['id']?>" <?php if($branch['area_id']==$areaArr[$i]['id']) echo "selected"; ?>> <?=$areaArr[$i]['name']?> </option> <?php } ?> </select>
        </div>
        <div class="col-md-4">
          <label for="Address">Address</label>
          <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $branch['address']); ?>" class="form-control" id="address" />
        </div>
        </div>    </div>
        <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="firm_name">Firm Name</label>
          <input type="text" name="firm_name" value="<?php echo ($this->input->post('firm_name') ? $this->input->post('firm_name') : $branch['firm_name']); ?>" class="form-control" id="firm_name" />
        </div>
        <div class="col-md-4">
          <label for="Description">Description</label>
          <input type="text" name="description" value="<?php echo ($this->input->post('description') ? $this->input->post('description') : $branch['description']); ?>" class="form-control" id="description" />
        </div>
        <div class="col-md-4">
          <label for="tin_no">TIN No</label>
          <input type="text" name="tin_no" value="<?php echo ($this->input->post('tin_no') ? $this->input->post('tin_no') : $branch['tin_no']); ?>" class="form-control" id="tin_no" />
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="row">
      <div class="col-md-4">
          <label for="credit_limit">Credit Limit</label>
          <input type="text" name="credit_limit" value="<?php echo ($this->input->post('credit_limit') ? $this->input->post('credit_limit') : $branch['credit_limit']); ?>" class="form-control" id="credit_limit" />
        </div>
        <div class="col-md-4">
          <label for="tat">TAT</label>
          <input type="text" name="tat" value="<?php echo ($this->input->post('tat') ? $this->input->post('tat') : $branch['tat']); ?>" class="form-control" id="tat" />
        </div>
        <div class="col-md-4">
          <label for="cst_no">CST No</label>
          <input type="text" name="cst_no" value="<?php echo ($this->input->post('cst_no') ? $this->input->post('cst_no') : $branch['cst_no']); ?>" class="form-control" id="cst_no" />
        </div>
    </div> </div>
    <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="type">Type</label>
          <select name="type" id="type" class="form-control" />
          <option value="">--Select--</option>
          <option value="clinic" <?php if($branch['type']=='clinic'){ echo "selected";} ?>>Clinic </option>
          <option value="hospital" <?php if($branch['type']=='hospital'){ echo "selected";} ?>>Hospital </option>
          <option value="day_care" <?php if($branch['type']=='day_care'){ echo "selected";} ?>>Day Care </option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="bank_name">Bank Name</label>
          <input type="text" name="bank_name" value="<?php echo ($this->input->post('bank_name') ? $this->input->post('bank_name') : $branch['bank_name']); ?>" class="form-control" id="bank_name" />
        </div>
        <div class="col-md-4">
          <label for="acc_no">Account Number</label>
          <input type="text" name="acc_no" value="<?php echo ($this->input->post('acc_no') ? $this->input->post('acc_no') : $branch['acc_no']); ?>" class="form-control" id="acc_no" />
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="row">

        <div class="col-md-4">
          <label for="ifsc_code">IFSC Code</label>
          <input type="text" name="ifsc_code" value="<?php echo ($this->input->post('ifsc_code') ? $this->input->post('ifsc_code') : $branch['ifsc_code']); ?>" class="form-control" id="ifsc_code" />
        </div>
        <div class="col-md-4">
          <label for="bank_branch_name">Bank Branch Name</label>
          <input type="text" name="bank_branch_name" value="<?php echo ($this->input->post('bank_branch_name') ? $this->input->post('bank_branch_name') : $branch['bank_branch_name']); ?>" class="form-control" id="bank_branch_name" />
        </div>
        <div class="col-md-4">
          <label for="gst_number">GST Number</label>
          <input type="text" name="gst_number" value="<?php echo ($this->input->post('gst_number') ? $this->input->post('gst_number') : $branch['gst_number']); ?>" class="form-control" id="gst_number" />
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="row">
      <div class="col-md-4">
          <label for="pan_no">Pan Card No<span class="text-danger">*</span>
          </label>
          <input type="text" name="pan_no" value="<?php echo ($this->input->post('pan_no') ? $this->input->post('pan_no') : $branch['pan_no']); ?>" class="form-control" id="pan_no">
        </div>
      <div class="col-md-4">
          <label for="stock">Stock %</label>
          <input type="text" name="stock" value="<?php echo ($this->input->post('stock') ? $this->input->post('stock') : $branch['stock']); ?>" class="form-control" id="stock" />
        </div>
        <div class="col-md-4">
          <label for="dp">DP %</label>
          <input type="text" name="dp" value="<?php echo ($this->input->post('dp') ? $this->input->post('dp') : $branch['dp']); ?>" class="form-control" id="dp" />
        </div>
  </div>
</div>
    <div class="form-group">
      <div class="row">
      <div class="col-md-4">
          <label for="warehouse">Warehouse</label>
          <select name="warehouse" id="warehouse" class="form-control" />
          <option value="">--Select--</option>
          <option value="Warehouse1"<?php if($branch['warehouse']=='Warehouse1'){ echo "selected";} ?> >Warehouse1</option>
          <option value="Warehouse2"<?php if($branch['warehouse']=='Warehouse2'){ echo "selected";} ?>>Warehouse2</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="state_code">State Code <span class="text-danger">*</span>
          </label>
          <input type="text" name="state_code" value="<?php echo ($this->input->post('state_code') ? $this->input->post('state_code') : $branch['state_code']); ?>" class="form-control" id="state_code" style="text-transform: uppercase;" onkeypress="return event.charCode != 32" required>
        </div>
        <div class="col-md-4">
          <label for="branch_code">Branch Code <span class="text-danger">*</span>
          </label>
          <input type="text" name="branch_code" value="<?php echo ($this->input->post('branch_code') ? $this->input->post('branch_code') : $branch['branch_code']); ?>" class="form-control" id="branch_code" style="text-transform: uppercase;" onkeypress="return event.charCode != 32" required>
        </div>
        </div>
    </div>
    <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="branch_id">Branch ID <span class="text-danger">*</span>
          </label>
          <input type="text" name="branch_id" value="<?php echo ($this->input->post('branch_id') ? $this->input->post('branch_id') : $branch['branch_id']); ?>" class="form-control" id="branch_id">
        </div>
        <div class="col-md-4">
          <label for="branch_user">Branch User <span class="text-danger">*</span>
          </label>
          <input type="text" name="branch_user" value="<?php echo ($this->input->post('branch_user') ? $this->input->post('branch_user') : $branch['branch_user']); ?>" class="form-control" id="branch_user" autocomplete="new-user">
        </div>
        <div class="col-md-4">
          <label for="user_password	">User Password <span class="text-danger">*</span>
          </label>
          <input type="password" name="user_password" value="<?php echo ($this->input->post('user_password') ? $this->input->post('user_password	') : $branch['user_password']); ?>" class="form-control" id="user_password" autocomplete="new-password">
        </div></div>  </div>
        <div class="form-group">
          <div class="row">
            <div class="col-md-4">
              <label for="sms_type">SMS</label>
              <select name="sms" id="sms" class="form-control" />
                <option value="on"<?php if($branch['sms']=='on'){ echo "selected";} ?>>On</option>
                <option value="off"<?php if($branch['sms']=='off'){ echo "selected";} ?>>Off</option>
              </select>
            </div>

            <div class="col-md-4">
              <label for="sms_type">Advanced Referral Amount</label>
              <div class="input-group mb-2">
                <div class="input-group-prepend">
                  <div class="input-group-text custom-padding">Rs</div>
                </div>
                <input type="text" name="advanced_referral_amount" value="<?php echo ($this->input->post('advanced_referral_amount') ? $this->input->post('advanced_referral_amount') : $branch['advanced_referral_amount']); ?>" class="form-control" id="advancedReferralAmount">
              </div>

            </div>

            <div class="col-md-4">
              <label for="sms_type">Referral Amount In %</label>
              <div class="input-group mb-2">
                <div class="input-group-prepend">
                  <div class="input-group-text custom-padding">%</div>
                </div>
                <input type="text" name="referral_amount_in_percent" value="<?php echo ($this->input->post('referral_amount_in_percent') ? $this->input->post('referral_amount_in_percent') : $branch['referral_amount_in_percent']); ?>" class="form-control" id="referralAmountInPercent">
              </div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <div class="row">
            <div class="col-md-4">
              <label for="sms_type">Shuddhi ID</label>
                <input type="text" name="shuddhi_uuid" value="<?php echo ($this->input->post('shuddhi_uuid') ? $this->input->post('shuddhi_uuid') : $branch['shuddhi_uuid']); ?>" class="form-control" id="shuddhi_uuid">
            </div>
            <div class="col-md-4">
              <label for="maplink">Map link</label>
                <input type="text" name="maplink" value="<?php echo ($this->input->post('maplink') ? $this->input->post('maplink') : $branch['maplink']); ?>" class="form-control" id="maplink">
            </div>
             <div class="col-md-4">
              <label for="branch_name">New Branch Name</label>
                <input type="text" name="branch_name" value="<?php echo ($this->input->post('branch_name') ? $this->input->post('branch_name') : $branch['branch_name']); ?>" class="form-control" id="branch_name">
            </div>
         </div>
        </div>

         <div class="form-group">
          <div class="row">
            <div class="col-md-4">
              <label for="branch_code_new">New Branch Code</label>
                <input type="text" name="branch_code_new" value="<?php echo ($this->input->post('branch_code_new') ? $this->input->post('branch_code_new') : $branch['branch_code_new']); ?>" class="form-control" id="branch_code_new">
            </div>
         <div class="col-md-4">
               <label for="ShowtoAgent" class="control-label">Show to Agent</label>
             <div class="form_checkbox">
              <input name="show_to_agent" id="ShowtoAgent" class="panel" type="checkbox" value="yes"  <?php if($branch['show_to_agent'] == 'yes') echo 'checked'; ?>>  &nbsp;&nbsp; Show to Agent &nbsp;&nbsp;
             </div>   
            </div> 
          </div>
        </div>
            <div class="form-group">
        <label for="panel" class="control-label">Panel</label>
        <?php $ppanelArr=unserialize($branch['panel']);
          $panelArr = $this->CI->Branch_model->get_all_panel(); ?>
        <div class="form_checkbox">
      <?php
      foreach($panelArr as  $panel1Arr){  ?>
          <input name="panel[]" id="panel" class="panel" type="checkbox" value="<?=$panel1Arr['name']; ?>"  <?php if(in_array($panel1Arr['name'] ,$ppanelArr)) echo 'checked'; ?>> <?php echo $panel1Arr['name']; ?> &nbsp;&nbsp;&nbsp;&nbsp;
         <?php }  ?>
         </div>
      </div>
    <div class="form-group">
	 <div class="row">
	<div class="col-md-3">
        <label for="status">Branch Status</label>
        <select name="branch_status" id="branch_status" class="form-control" />
        <option value="active" <?php if($branch['branch_status']=='active'){ echo "selected";} ?>>Active </option>
        <option value="inactive" <?php if($branch['branch_status']=='inactive'){ echo "selected";} ?>>Inactive </option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="status">API Status</label>
        <select name="status" id="status" class="form-control" />
        <option value="">--Select--</option>
        <option value="active" <?php if($branch['status']=='active'){ echo "selected";} ?>>Active </option>
        <option value="inactive" <?php if($branch['status']=='inactive'){ echo "selected";} ?>>Inactive </option>
        </select>
      </div>
       <div class="col-md-3">
        <label for="is_panel">Is Under Panel</label>
        <select name="is_panel" id="is_panel" class="form-control" />
        <option value="no" <?php if($branch['is_panel']=='no'){ echo "selected";} ?>> No </option>
        <option value="yes" <?php if($branch['is_panel']=='yes'){ echo "selected";} ?>> Yes </option>
        </select>
      </div>
      	<div class="col-md-3">
        <label for="status">Is Franchise</label>
        <select name="is_franchise" id="is_franchise" class="form-control" />
        <option value="no" <?php if($branch['is_franchise']=='no'){ echo "selected";} ?>>No </option>
        <option value="yes" <?php if($branch['is_franchise']=='yes'){ echo "selected";} ?>>Yes </option>
        </select>
      </div>
	  </div>
    </div>

    <div class="form-group">
	     <div class="row">
         <?php
          if(!empty($branch['branch_logo'])) {
            ?>
          <div class="col-md-3">
              <img src="<?php echo site_url().'public/'.$branch['branch_logo']; ?>" class="branch-logo mt-20" />
          </div>
         <?php
          }
        ?>
        <div class="col-md-3 mt-30">
          <label for="is_panel">Branch Logo</label>
          <span class="small">(Only jpg, jpeg and png files allowed)</span>
          <input type="file" name="branch_logo" value="<?php echo ($this->input->post('branch_logo') ? $this->input->post('branch_logo') : ''); ?>" class="form-control-file">
        </div>

        <?php
         if(!empty($branch['branch_logo_2'])) {
           ?>
         <div class="col-md-3">
             <img src="<?php echo site_url().'public/'.$branch['branch_logo_2']; ?>" class="branch-logo mt-20" />
         </div>
        <?php
         }
       ?>
       <div class="col-md-3 mt-30">
         <label for="is_panel">Branch Logo 2</label>
         <span class="small">(Only jpg, jpeg and png files allowed)</span>
         <input type="file" name="branch_logo_2" value="<?php echo ($this->input->post('branch_logo_2') ? $this->input->post('branch_logo_2') : ''); ?>" class="form-control-file">
       </div>
       <div class="col-md-3 mt-30">
        <label for="status">WiFi Status</label>
        <select name="wifi_status" id="wifi_status" class="form-control" required>
        <option value=""> Select </option>
        <option value="active" <?php if($branch['wifi_status']=='active'){ echo "selected";} ?>>Active </option>
        <option value="deactive" <?php if($branch['wifi_status']=='deactive'){ echo "selected";} ?>>Deactive </option>
        </select>
      </div>
      </div>
    </div>

  </div>
</div>



<div class='card'>
    <div class='card-header'>
         <h5>Homeopathic</h5>
    </div>
    <div class="card-body">
        <div class="homeopathic_checkbox form_checkbox d-flex">
          <label for='homeopathic_bill' class='cursor-pointer'>Homeopathic Bill</label>
          <input type="checkbox" id="homeopathic_bill" name='homeopathic_status' class='ml-3 cursor-pointer' style='height: 20px;width: 20px;' <?= $branch['homeopathic_status']?'checked':'' ?> />
        </div>
        <div class='row mt-4' style="display: <?= $branch['homeopathic_status']?'block ruby': 'none;' ?> ">
          <div class='col-md-6'>
            <div class='form-group'>
                <input name='homeopathic_doctor' class='form-control' oninput='onlyAlpha(this)' placeholder='Doctor Name' value='<?= $branch['homeopathic_doctor']??'' ?>' />
            </div>
          </div>
          <div class='col-md-6'>
            <div class='form-group'>
                <input name='homeopathic_license' class='form-control' oninput='onlyAlphaAndNumber(this)' placeholder='License No.' value='<?= $branch['homeopathic_license']??'' ?>' />
            </div>
          </div>
        </div>
    </div>
</div>

<!-- end card-body -->
<div class="form-group">
  <div class="col-sm-offset-4 col-sm-8">
    <button type="submit" class="btn btn-success"> <?php if(empty($branch['id'])){?>Save <?php }else{?>Update <?php } ?> </button>
  </div>
</div>
</div>
<!-- end card--> <?php echo form_close(); ?>
<!--End of Form to save data//-->
<script type="text/javascript">

  $(document).on('change', 'input[name=homeopathic_status]', function(){
      let row = $(this).closest('.card-body').find('.row');
      if($(this).prop("checked")) {
          row.show();
          row.find('input').prop('required', true);
      }else{
          row.hide();
          row.find('input').prop('required', false);
      }
  })

$('#ShowtoAgent').click(function() {
  if ($(this).prop('checked')==true){
      // alert("checked");
      $(this).val('yes');
  } else {
      $(this).val('no');
  }
});

if ($('#ShowtoAgent').prop('checked')==true){
    // alert("checked");
    $('#ShowtoAgent').val('yes');
} else {
    // alert("not checked");
    $('#ShowtoAgent').val('no');
}


// Restricts input for each element in the set of matched elements to the given inputFilter.
(function($) {
  $.fn.inputFilter = function(callback, errMsg) {
    return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function(e) {
      if (callback(this.value)) {
        // Accepted value
        if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
          $(this).removeClass("input-error");
          this.setCustomValidity("");
        }
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;
      } else if (this.hasOwnProperty("oldValue")) {
        // Rejected value - restore the previous one
        $(this).addClass("input-error");
        this.setCustomValidity(errMsg);
        this.reportValidity();
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
      } else {
        // Rejected value - nothing to restore
        this.value = "";
      }
    });
  };
}(jQuery));


// Install input filters.
// $("#intTextBox").inputFilter(function(value) {
//   return /^-?\d*$/.test(value); }, "Must be an integer");
// $("#uintTextBox").inputFilter(function(value) {
//   return /^\d*$/.test(value); }, "Must be an unsigned integer");
// $("#intLimitTextBox").inputFilter(function(value) {
//   return /^\d*$/.test(value) && (value === "" || parseInt(value) <= 500); }, "Must be between 0 and 500");
$("#advancedReferralAmount").inputFilter(function(value) {
  return /^-?\d*[.,]?\d*$/.test(value); }, "Must be a number");

$("#referralAmountInPercent").inputFilter(function(value) {
  return /^-?\d*[.,]?\d*$/.test(value); }, "Must be a floating Or Real number");
// $("#currencyTextBox").inputFilter(function(value) {
//   return /^-?\d*[.,]?\d{0,2}$/.test(value); }, "Must be a currency value");
// $("#latinTextBox").inputFilter(function(value) {
//   return /^[a-z]*$/i.test(value); }, "Must use alphabetic latin characters");
// $("#hexTextBox").inputFilter(function(value) {
//   return /^[0-9a-f]*$/i.test(value); }, "Must use hexadecimal characters");
</script>
