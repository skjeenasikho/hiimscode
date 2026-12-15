
<?php 

    include(__DIR__.'/assessmentForm/style.php');  
    echo form_open_multipart('doctor/appointment/initial_assessment_submit/'.$id,array("class"=>"form-horizontal", 'Method' => 'POST'));  
?>

<div class="" style="position: fixed;z-index: 1;width: 79.2%;top: 6%;padding: 0px;margin-left: 18px;">
    <div class="card m-0">
        <div class="card-body" style="padding:10px;">
            <div>
                    <a  href="<?php echo base_url(decrypt($_GET['back'])); ?>" class="btn btn-info areYouSureToBack mb-0"><i class="arrow_left"></i> Back</a>
                    <button type="submit" name="submit" class="btn btn-success m-0 text-light float-right" style="right: 20px">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="arrowcontainer">
    <div class="arror-content downArrow">
        <i class="fa fa-chevron-down" aria-hidden="true"></i>
    </div>
</div>

<input type="hidden" name="uhid" value="<?php echo $details['opd_uhid']; ?>">
<input type="hidden" name="patient_id" value="<?php echo $id; ?>">
<input type="hidden" name="doctor" value="<?php echo $details['doctor_id']??0; ?>">
<input type="hidden" name="primary" value="<?= $initialPatientRecord->id??'' ?>">

    

<?php
    $branchId = $this->session->userdata('login_branch');
    if($branchId==0){ ?>
      <label for="Branch" class="col-md-4 control-label">Branch</label>
      <div class="col-md-4">
          <select name="branch_id"  id="branch_id"  class="form-control" >
              <option value="">--Select--</option>
              <?php
                  foreach( $branch as $key => $value ){
                      $select = (($initialPatientRecord->branch_id??'') == $value->id )?'selected':'';
                      echo "<option value = '{$value->id}' {$select}>{$value->name}</option>";
                  }
              ?>
          </select>
      </div>
<?php }else{ ?>
  <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
<?php } ?>
  <div class="mt-4">
        
    <div class="card-body">
        <div class="tab">
          <?php include(__DIR__.'/assessmentForm/forDoctor.php'); ?>
    </div>
</div>
</div>

<div class="arrowcontainer position-relative pb-2 mb-4">
    <div class="arror-content upArrow">
        <i class="fa fa-chevron-up" aria-hidden="true"></i>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php include(__DIR__.'/assessmentForm/script.php'); ?>

