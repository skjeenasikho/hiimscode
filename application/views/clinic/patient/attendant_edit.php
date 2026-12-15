<div class="container">
    <h4>Edit Attendant</h4>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php echo form_open_multipart('clinic/patient/attendant_edit/'.$attendant['id'], ['class'=>'form-horizontal']); ?>

    <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">

    <div class="form-group">
      <label for="att_name">Name</label>
      <input type="text" name="name" id="att_name" class="form-control" value="<?php echo set_value('name', $attendant['name']); ?>" required>
    </div>

    <div class="form-group">
      <label for="att_age">Age</label>
      <input type="text" name="age" id="att_age" class="form-control" value="<?php echo set_value('age', $attendant['age']); ?>">
    </div>

    <div class="form-group">
      <label for="att_gender">Gender</label>
      <select name="gender" id="att_gender" class="form-control">
        <?php $genders = ['male'=>'Male','female'=>'Female','other'=>'Other']; 
          foreach($genders as $k=>$v){
            $sel = set_value('gender', $attendant['gender']) == $k ? 'selected':'';
            echo "<option value='{$k}' {$sel}>{$v}</option>";
          } ?>
      </select>
    </div>

    <div class="form-group">
      <label for="att_relation">Relation</label>
      <select name="relation" id="att_relation" class="form-control">
        <?php $relations = ['Father','Mother','Spouse','Brother','Sister','Son','Daughter','Relative','Other'];
        foreach ($relations as $r) {
          $sel = set_value('relation', $attendant['relation']) == $r ? 'selected' : '';
          echo "<option value='{$r}' {$sel}>{$r}</option>";
        } ?>
      </select>
    </div>

    <div class="form-group">
      <label for="att_address">Address</label>
      <input type="text" name="address" id="att_address" class="form-control" value="<?php echo set_value('address', $attendant['address']); ?>">
    </div>
    <div class="form-group">
      <label for="att_contact">Phone no</label>
      <input type="text" name="contact_number" id="att_contact" class="form-control" value="<?php echo set_value('contact_number', $attendant['contact_number']); ?>">
    </div>

    <div class="form-group text-right">
      <button type="submit" class="btn btn-success">Update Attendant</button>
      <a href="<?php echo $_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient/attendant_bill/'.$patient_id); ?>" class="btn btn-secondary">Cancel</a>
    </div>

    <?php echo form_close(); ?>
</div>