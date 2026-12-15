<!--<a  href="<?php echo site_url('doctor/patient/discharge'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>-->
<?php if($patient['status']=='completed'){ ?>
<div class="padding_10 float_right">
<a  href="<?php echo site_url('doctor/patient/export_summary/'.$patient['patient_id']); ?>" class="btn btn-info" target="_blank"><i class="align-right"></i> Print Summary</a>
</div>
<?php } ?>
<h5 class="font-20 mt-15 mb-1">Dischage Summary</h5>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['registration_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['registration_date'])); ?></span>
</div>
<style>
   .form-group label {
    font-size: 1rem;
    font-weight: 600;
    padding-left: 0px;
}
.background-design{
      background: #fbfbfb;
    padding: 20px;
    box-shadow: 1px 0px 4px 0px #a1a1a1;
    margin-bottom: 20px;
}

</style>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/patient/discharge_summary/'.$patient['patient_id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="uhid" value="<?= $patientArr['uhid'] ?>" >   
<input type="hidden" name="name" value="<?= $patientArr['patient'] ?>" >   
<input type="hidden" name="doctor_name" value="<?= _allSession('name') ?>" >
<div class="card">
   <div class="card-body">    
        <div class="form-group background-design"> 
         <label for="chief_complaint" class="col-md-8 control-label">CHIEF COMPLAINT AND HISTORY (मुख्य शिकायत और इतिहास)</label> 
          <div class="col-md-8"> 
           <textarea required name="chief_complaint" class="form-control" id="chief_complaint"><?php echo ($this->input->post('chief_complaint') ? $this->input->post('chief_complaint') : $patient['chief_complaint']); ?></textarea>
          </div>
        </div>

         <div class="form-group background-design"> 
         <label for="past_medical_history" class="col-md-8 control-label">PAST MEDICAL HISTORY (पिछला मेडिकल इतिहास)</label> 
          <div class="col-md-8"> 
           <textarea required name="past_medical_history" class="form-control" id="past_medical_history"><?php echo ($this->input->post('past_medical_history') ? $this->input->post('past_medical_history') : $patient['past_medical_history']); ?></textarea>
          </div>
        </div>

        <div class="form-group background-design"> 
         <label for="family_history" class="col-md-8 control-label">FAMILY HISTORY (परिवार के इतिहास)</label> 
          <div class="col-md-8"> 
           <textarea required name="family_history" class="form-control" id="family_history"><?php echo ($this->input->post('family_history') ? $this->input->post('family_history') : $patient['family_history']); ?></textarea>
          </div>
        </div>

        <div class="form-group background-design"> 
        <div class="row">
          <div class="col-md-6">
          <label for="starting_scale" class="col-md-8 control-label">Starting Pain Scale-</label> 
           <textarea required name="starting_scale" class="form-control" id="starting_scale"><?php echo ($this->input->post('starting_scale') ? $this->input->post('starting_scale') : $patient['starting_scale']); ?></textarea>
          </div>
          <div class="col-md-6">
          <label for="discharge_scale" class="col-md-8 control-label">Discharge Time Pain Scale-</label> 
           <textarea required name="discharge_scale" class="form-control" id="discharge_scale"><?php echo ($this->input->post('discharge_scale') ? $this->input->post('discharge_scale') : $patient['discharge_scale']); ?></textarea>
          </div>
         </div>
        </div>

         <div class="background-design"> 
            <div class="container">
                <div class="row">
                  <div class="col-md-4">
                     <b class="text-center">-VITAL PARAMETERS</b>
                     <?php
                     $vitalinName = array("B.P", "P/R", "SUGAR", "WEIGHT", "HEIGHT", "MENSTRUAL HISTORY");
                     if(!empty($patient['vitals_parameters'])) {
                           $cadinfo=unserialize($patient['vitals_parameters']);
                     } else {
                           $cadinfo=array("","","","","","");
                     }
                     
                     $vitalData = array_combine($vitalinName,$cadinfo);
                     // print_r($vitalData);
                           
                        foreach($vitalData as $key => $cadinfo1){ ?>
                      <table>
                         <tr><th style="width: 90px; height: 30px;"><?php echo $key; ?></th><td><input type="text" required name="vitals_parameters[]" value="<?php echo $cadinfo1; ?>"></td></tr>
                      </table>
                     <?php } ?>
                  </div>
                  <div class="col-md-8">
                     <div class="row">
                     </div>                                                             
                     <div class="row">
                        <div class="col-md-6 text-center ">
                           <b>-ASTHA STHANA PARIKSHA</b>
                           <?php
                     $dischargeName = array("NADI","MALA", "MUTRA", "JIWHA", "SHABDA", "SPARSHA", "AKRUTI", "DRIKA");
                     if(!empty($patient['discharge_time_pain'])) {
                           $cadinfo1=unserialize($patient['discharge_time_pain']);
                     } else {
                           $cadinfo1=array("","","","","","","","");
                     }
                     $dischargeData = array_combine($dischargeName,$cadinfo1);
                          
                        foreach($dischargeData as $key => $cadinfo2){ ?>
                     <table>
                     <tr><th style="width: 80px; height:30px;"><?php echo $key; ?></th><td><input type="text" required name="discharge_time_pain[]" value="<?php echo $cadinfo2; ?>"></td></tr>
                     </table>
                     <?php } ?> 
                        </div>
                        <div class="col-md-6 text-center">
                           <b>-DASH VIDHA PARIKSHA</b>
                           <?php
                     $dashVidhaName = array("PRAKRUTI", "VIKRUTI", "SARA", "SAMHANA", "PRAMANA", "SATMYA", "SATVA", "AGNI", "VAYA", "VYAYAM SHAKTI");
                     if(!empty($patient['dash_vidha_pariksha'])) {
                           $cadinfo2=unserialize($patient['dash_vidha_pariksha']);
                     } else {
                           $cadinfo2=array("","","","","","","","","","");
                     }
                     $dashVidhaData = array_combine($dashVidhaName,$cadinfo2);                     
                         
                        foreach($dashVidhaData as $key => $cadinfo3){ ?>
                           <table>
                              <tr><th style="width: 90px; height:30px;"><?php echo $key; ?></th><td><input type="text" required  name="dash_vidha_pariksha[]" value="<?php echo $cadinfo3; ?>"></td></tr>
                           </table>
                     <?php } ?> 
                        </div>
                     </div>
                  </div>
                </div>
             </div>
          </div>

        <div class="form-group background-design"> 
         <label for="investigation" class="col-md-8 control-label">INVESTIGATION</label> 
          <div class="col-md-8"> 
           <textarea required name="investigation" class="form-control" id="investigation"><?php echo ($this->input->post('investigation') ? $this->input->post('investigation') : $patient['investigation']); ?></textarea>
          </div>
        </div>

        <div class="form-group background-design"> 
         <label for="investigation" class="col-md-8 control-label">PANCHKARMA PROCEDURE:</label> 
          <div class="col-md-8"> 
           <textarea required name="panchkarma_procedure" class="form-control" id="panchkarma_procedure"><?php echo ($this->input->post('panchkarma_procedure') ? $this->input->post('panchkarma_procedure') : $patient['panchkarma_procedure']); ?></textarea>
          </div>
        </div>

      <div class="form-group background-design"> 
        <label for="investigation" class="col-md-8 control-label">DIAGNOSIS AND TREATMENT SUMMARY:</label> 
          <div class="col-md-8"> 
           <textarea required name="diagnose_treatment" class="form-control" id="diagnose_treatment"><?php echo ($this->input->post('diagnose_treatment') ? $this->input->post('diagnose_treatment') : $patient['diagnose_treatment']); ?></textarea>
          </div>
        </div>

         <div class="form-group background-design"> 
         <label for="diet_advise" class="col-md-8 control-label">DIET ADVISE ON DISCHARGE (आहार निर्देश):</label> 
          <div class="col-md-8"> 
           <textarea required name="diet_advise" class="form-control" id="diet_advise"><?php echo ($this->input->post('diet_advise') ? $this->input->post('diet_advise') : $patient['diet_advise']); ?></textarea>
          </div>
        </div>

        <div class="form-group background-design"> 
         <label for="condition_at_the_time" class="col-md-8 control-label">CONDITION AT THE TIME OF DISCHARGE:</label> 
          <div class="col-md-8"> 
          <textarea required name="condition_disharge_text" class="form-control" id="condition_disharge_text"><?php echo ($this->input->post('condition_disharge_text') ? $this->input->post('condition_disharge_text') : $patient['condition_disharge_text']); ?></textarea>
                        </div><br>
                        <div class="col-md-12"> 
                             <?php
                     $conditionName = array("Home", "Dead", "Referred", "Lama");
                     if(!empty($patient['condition_at_the_time'])) {
                           $cadinfo3=unserialize($patient['condition_at_the_time']);
                     } else {
                           $cadinfo3=array("","","","");
                     }
                     $conditionData = array_combine($conditionName,$cadinfo3);                     
                            
                        foreach($conditionData as $key => $cadinfo4){ ?>
                    <?php echo $key; ?> <input type="text" required name="condition_at_the_time[]" value="<?php echo $cadinfo4; ?>">
                     <?php } ?> 
          </div>
        </div>

        <div class="form-group background-design"> 
         <label for="diet_advise" class="col-md-8 control-label">DIET ADVISE ON DISCHARGE (आहार निर्देश):</label> 
          <div class="col-md-8"> 
           <textarea required name="diet_advise" class="form-control" id="diet_advise"><?php echo ($this->input->post('diet_advise') ? $this->input->post('diet_advise') : $patient['diet_advise']); ?></textarea>
          </div>
        </div>

        <div class="form-group background-design"> 
         <label for="diet_advise" class="col-md-8 control-label">Follow Up</label> 
          <div class="col-md-8"> 
           <textarea required name="follow_up" class="form-control" id="follow_up"><?php echo ($this->input->post('follow_up') ? $this->input->post('follow_up') : $patient['follow_up']); ?></textarea>
          </div>
        </div>

      <div class="form-group background-design"> 
         <label for="emergency_call" class="col-md-8 control-label">WHEN TO OBTAIN EMERGENCY CALL (आपातकालीन समस्या में सम्पर्क)  PH No.</label> 
          <div class="col-md-8"> 
           <textarea required name="emergency_call" class="form-control" id="emergency_call"><?php echo ($this->input->post('emergency_call') ? $this->input->post('emergency_call') : $patient['emergency_call']); ?></textarea>
          </div><br>
          <div class="col-md-6"> 
         A) <textarea required name="emergency_callA" class="form-control" id="emergency_callA"><?php echo ($this->input->post('emergency_callA') ? $this->input->post('emergency_callA') : $patient['emergency_callA']); ?></textarea>
         </div>
          <div class="col-md-6"> 
         B) <textarea required name="emergency_callB" class="form-control" id="emergency_callB"><?php echo ($this->input->post('emergency_callB') ? $this->input->post('emergency_callB') : $patient['emergency_callB']); ?></textarea>
          </div>
         </div>
      
      <div class="form-group background-design"> 
         <label for="family_history" class="col-md-8 control-label">DISCHARGE DATE:</label> 
            <div class="col-md-8">
               <input class='form-control' type="" required id="discharge_date" name="discharge_date" value="<?php echo ($this->input->post('discharge_date') ? $this->input->post('discharge_date') : date('d-m-Y', strtotime($patient['discharge_date']))); ?>" required>
            </div>
      </div>

      <div class="form-group background-design"> 
         <label for="medicine_after_discharge" class="col-md-8 control-label">Medicine After Discharge (औषधि छुट्टी के बाद ):</label> 
          <div class="col-md-8"> 
           <textarea required name="medicine_after_discharge" class="form-control" id="medicine_after_discharge"><?php echo ($this->input->post('medicine_after_discharge') ? $this->input->post('medicine_after_discharge') : $patient['medicine_after_discharge']); ?></textarea>
          </div>
          <p style="font-size: 12px; padding-left:20px; color:red;">NOTE: Press enter to add a new medicine in new row.</p>
        </div>

       <div class="form-group">
        <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($patient['id'])){?>Save<?php }else{?>Update<?php } ?></button>
        </div>
       </div>
      </div>
     </div>
    </div>
    <?php section('script') ?>
      <script>
            var dischargeDate = $('input[name="discharge_date"]').val();
            $(function() {
               $('input[name="discharge_date"]').daterangepicker({
                  singleDatePicker: true,
                  showDropdowns: true,
                  autoApply: true,
                  minDate: moment(),
                  startDate: dischargeDate ? moment(dischargeDate, 'DD-MM-YYYY') : moment(),
                  locale: {
                        format: 'DD-MM-YYYY'
                  }
               }, function(start, end, label) {
                  
               });
            });
      </script>
    <?php end_section() ?>