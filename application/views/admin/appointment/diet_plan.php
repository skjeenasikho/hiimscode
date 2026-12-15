<style>
#updateDietForm {
  display: none;
}
</style>
<a  href="<?php echo site_url('admin/appointment/details/'.$appointment_id); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Patient Diet Plan</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">

<?php
// echo 'id is: '.$appointment_id;
               $this->CI->load->model('Appointment_model');
               // $getDiatPlanData = $this->CI->Appointment_model->get_diet_plan_by_id($appointment_id);
               // print('<pre>');
               // print_r($patientArr);
               // print('<pre>');
               //echo $patientArr['patient']; ?>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/appointment/insert_diet_plan/'.$appointment_id,array("class"=>"form-horizontal","id"=>"dietForm")); ?>
<input type="hidden" name="patient_id" value="<?php echo $appointment_id; ?>">
<input type="hidden" name="diet_plan_id" id="getDietPlanId" value="0">
 <div class="card">
  <div class="card-body">
 <h5 class="font-20 mt-15 mb-1">Add Patient Diet Plan</h5>
  <div class="form-group">
   <div class="row">
    	<div class="col-md-4">
    		<label>Dinner time.</label>
            <input type="time" name="dinner_time" class="dinnerTime" required>
    	</div>
        <div class="col-md-4">
            <label>Sleeping time.</label>
            <input type="time" name="sleeping_time" class="sleepingTime" required>
        </div>
         <div class="col-md-4">
            <label>Wake up time.</label>
            <input type="time" name="wakeup_time" class="wakeupTime" required>
        </div>
    </div>
</div>
  <div class="form-group">
    <div class="row">
        <div class="col-md-3">
            <label>Decoction/kshaya/Herbal tea:-</label>
             </div>
         </div>
            <div class="form-group" id="addDecoctionData">
            <input type="text" name="decoction[]" id="decoction" required>
             <input type="text" name="decoction[]" id="decoction" />
              <input type="text" name="decoction[]" id="decoction" /> 
              <input type="text" name="decoction[]" id="decoction" />
              </div>
              <div class="form-group">
                 <div class="row">
                    <div class="col">
                       <label>LITTLE MILLET</label>
                        <select name="little_millet"  id="patient_state"  class="form-control littleMillet" required>
                        <option value="">--Select--</option>
                        <option value="1 day "> 1 day </option>
                        <option value="2 day "> 2 day </option>
                        <option value="3 day "> 3 day </option>
                        <option value="4 day "> 4 day </option>
                        <option value="5 day "> 5 day </option>
                        <option value="6 day "> 6 day </option>
                              </select>
                    </div>
                      <div class="col">
                          <label>BARNYARD MILLET</label>
                          <select name="barnyard_millet"  id="patient_state"  class="form-control barnyardMillet">
                            <option value="">--Select--</option>
                        <option value="1 day "> 1 day </option>
                        <option value="2 day "> 2 day </option>
                        <option value="3 day "> 3 day </option>
                        <option value="4 day "> 4 day </option>
                        <option value="5 day "> 5 day </option>
                        <option value="6 day "> 6 day </option>
                                  </select>
                      </div>
                      <div class="col">
                          <label>KODO MILLET</label>
                          <select name="kodo_millet"  id="patient_state"  class="form-control kodoMillet">
                            <option value="">--Select--</option>
                           <option value="1 day "> 1 day </option>
                        <option value="2 day "> 2 day </option>
                        <option value="3 day "> 3 day </option>
                        <option value="4 day "> 4 day </option>
                        <option value="5 day "> 5 day </option>
                        <option value="6 day "> 6 day </option>
                          </select>
                      </div>
                      <div class="col">
                          <label>FOXTAIL MILLET</label>
                          <select name="foxtail_millet"  id="patient_state"  class="form-control foxtailMillet">
                            <option value="">--Select--</option>
                          <option value="1 day "> 1 day </option>
                        <option value="2 day "> 2 day </option>
                        <option value="3 day "> 3 day </option>
                        <option value="4 day "> 4 day </option>
                        <option value="5 day "> 5 day </option>
                        <option value="6 day "> 6 day </option>
                          </select>
                      </div>
                        <div class="col">
                          <label>BROWNTOP MILLET</label>
                          <select name="browntop_millets"  id="patient_state"  class="form-control brownTopMillet">
                            <option value="">--Select--</option>
                           <option value="1 day "> 1 day </option>
                        <option value="2 day "> 2 day </option>
                        <option value="3 day "> 3 day </option>
                        <option value="4 day "> 4 day </option>
                        <option value="5 day "> 5 day </option>
                        <option value="6 day "> 6 day </option>
                          </select>
                      </div>
              </div>
              </div>
      </div>
  </div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <input type="submit" name="insert_diet_plan" class="btn btn-success" value="Save" id="addDietPlan">
        <!-- <input type="submit" name="update_diet_plan" class="btn btn-success" value="update" id="updateDietPlan"> -->
    </div>
  </div>
</div></div>
<?php echo form_close(); ?>
</div>

<!--Data display of branch-->
<table class="table table-striped table-bordered">
<thead>
    <tr>
        <th>#</th>
        <th>patient</th>
		<th>Dinner time</th>
        <th>Sleeping time</th>
        <th>Wake up time</th>
	    <th>Action</th>
    </tr>

<?php $sr= 1;
        $dietPlan = $this->CI->Appointment_model->get_diet_plan($appointment_id);
		if(!empty($dietPlan)){
         foreach($dietPlan as $c){ ?>
            <tr>
              <td><?php echo $sr; ?></td>
              <td><?php echo $c['patient']; ?></td>
              <td><?php echo $c['dinner_time']; ?></td>
              <td><?php echo $c['sleeping_time']; ?></td>
              <td><?php echo $c['wakeup_time']; ?></td>
               <td>
                <?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
                    <a href="<?php echo site_url('admin/appointment/edit_diet_plan/'.$c['diet_plan_id']); ?>" data-id="<?php echo $c['diet_plan_id']; ?>" class="action-icon openForm<?php echo $sr; ?>"> <i class="zmdi zmdi-edit"></i></a>
              <?php } ?>
              <a href="<?php echo site_url('admin/appointment/print_patient_diet/'.$appointment_id.'/'.$c['diet_plan_id']);?>" id="print_patient_diet" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Print</a>
              </td>
          </tr>
            <script>
              $('.openForm<?php echo $sr; ?>').click(function(event) {
                  event.preventDefault();
                  $this=$(this);
                  getDietPlanID = $this.data('id');
                  getAppointmentID = '<?php echo $appointment_id; ?>';
                  $.ajax({
                  url: "<?php echo base_url('admin/ajaxdata/get_diet_plan_by_id_ajax') ?>",
                  type: "get",
                  dataType: "json",
                  data: {diet_plan_id:getDietPlanID,appointment_id:getAppointmentID, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                  success: function (response) {
                      if(response){
                          if(response['action'] == 'get_by_ajax') {
                            $(".dinnerTime").val(response['dinner_time']);
                            $(".sleepingTime").val(response['sleeping_time']);
                            $("#getDietPlanId").val(response['diet_plan_id']);
                            $(".wakeupTime").val(response['wakeup_time']);
                            $(".littleMillet").val(response['little_millet']);
                            $(".barnyardMillet").val(response['barnyard_millet']);
                            $(".kodoMillet").val(response['kodo_millet']);
                            $(".foxtailMillet").val(response['foxtail_millet']);
                            $(".brownTopMillet").val(response['browntop_millets']);        
                            var getDecoction = response['decoction_parsed'];
                            // alert(getDecoction.length);
                            $("#addDecoctionData").hide();
                            var html = "";
                            for(i=0; i<getDecoction.length; i++) {
                              setDecocation = getDecoction[i];
                              html+='<input type="text" name="decoction[]" id="decoction" value="'+getDecoction[i]+'"/>';
                              // alert(setDecocation);
                            }
                            $("#addDecoctionData").show().html(html);
                            $("#addDietPlan").val("Update");
                            // $("#updateDietPlan").show();
                          } else {
                            $('#dietForm').trigger("reset");
                          }

                      }else{
                      //$("#pre_package_perday_amount").html("");
                      }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
                });
                  $('.hidden_form').show();
                  $('.open_free_medicine_hidden_form').hide();
              });
              </script>
            <?php $sr++;
            } 
		 }
		?>
    </thead>
  </table>
<script>
$('#show_hidden_form').click(function(){
  $('#dietForm').trigger("reset");
  $("#addDietPlan").val("Save");
  // $("#updateDietPlan").hide();
});
</script>
