<a  href="<?= $_GET['back'] ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Create Order</h5>
<!--Form to save data-->
<?php 
	$patientDetail = $patientDetail[0]??[];; 
	$nameParts = explode(" ", $patientDetail['patient']);
	$lastName = array_pop($nameParts);
	$firstName = implode(" ", $nameParts);
		
?>
<?php echo form_open_multipart('voucher/confirm_order', ["class"=>"form-horizontal"] ); ?>
	<input type="hidden" name="product_id" value="<?= $_GET['product'] ?>">
	<input type="hidden" name="voucher" value="<?= $_GET['voucher'] ?>">
	<input type="hidden" name="uhid" value="<?= $patientDetail['uhid'] ?>">
    <div class="card">
		
		<div class='card-body'>
			<div class="form-group mt-3">
				<div class="row mt-3"> 
					<div class="col-md-4"> 
						<label for="Phone" class="control-label">Phone <span class="text-danger">*</span></label> 
						<input type="text" name="phone" value="<?= $_GET['phoneNumber']??'' ?>" class="form-control" id="create_order_phone" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required> 
                        <input type="hidden" name="order_type" value="retail" />
					</div>
					<div class="col-md-4">
						<label for="patient_type" class="control-label">Patient Type</label>         	   
						<select name="patient_admit_type" class="form-control" id="patient_admit_type">
						<option value="">--- Select Patient Type ---</option>
						<option value="opd">OPD</option>
						<option value="ipd">IPD</option>
						<option value="day_care">Day Care</option>
						</select>
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="first_name" class="control-label">Patient First Name <span class="text-danger">*</span></label>          
						<input type="text" name="first_name" value="<?= $this->input->post('first_name')??$firstName??''; ?>" class="form-control" id="first_name" required> 
					</div>
					<div class="col-md-4">
						<label for="last_name" class="control-label">Patient Last Name</label>          
						<input type="text" name="last_name" value="<?= $this->input->post('last_name')??$lastName??''; ?>" class="form-control" id="last_name" />        
					</div>
					<div class="col-md-4">
						<label for="Email" class="control-label">Email</label> 
						<input type="text" name="email" value="<?= $this->input->post('email'); ?>" class="form-control" id="email" /> 
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 
						<select name="gender" class="form-control" id="gender" required>
						<option value="">--- Select Gender ---</option>
						<option <?= ($this->input->post('gender') == 'M' || $patientDetail['gender'] == 'Male') ? 'selected' : '' ?> value="M">Male</option>
						<option <?= ($this->input->post('gender') == 'F' || $patientDetail['gender'] == 'Female') ? 'selected' : '' ?> value="F">Female</option>

						</select>
					</div>
					<div class="col-md-4 mt-3">
						<label for="dob" class="control-label  mt-3">DOB</label> 
						<input type="text" name="dob" value="<?= $this->input->post('dob'); ?>" class="form-control-static datepicker" autocomplete="off" id="dob" /> 
					</div>
					<div class="col-md-4">
						<label for="age" class="control-label">Age (In Years)</label> 
						<input type="text" name="age" value="<?= $this->input->post('age')??$patientDetail['age']??''; ?>" maxlength="3" class="form-control" autocomplete="off" id="patient_age" /> 
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4"> 
						<label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label> 			
						<input type="text" name="pin_code" value="<?= $this->input->post('pin_code')??$patientDetail['pin_code']??''; ?>" class="form-control" id="pin_code" required>        
					</div>
					<div class="col-md-4">
						<label for="country" class="control-label">Country <span class="text-danger">*</span></label> 
						<?php 
                            $this->CI->load->model('Registration_model'); 
                            $countryArr = $this->CI->Registration_model->get_all_country();
						?>	
						<select name="country"  id="patient_country"  class="form-control" required>
                            <option value="">--Select--</option>
                            <?php 
								foreach($countryArr as $key => $value){
									$selected = ($value['country'] == 'India' )?'selected': '';
									echo "<option value='{$value['country']}' data-id='{$value['id']}'>{$value['country']}</option>";
								}
							?>
						</select>
					</div>
					<div class="col-md-4">
						<label for="state" class="control-label">State <span class="text-danger">*</span></label> 
						<?php $stateArr = $this->CI->Registration_model->get_all_india_states(); ?>	
						<select name="state"  id="patient_state"  class="form-control" required>
						    <option value="">--Select--</option>
							<?php 
								foreach($stateArr as $key => $value){
									$selected = ($value['name'] == $patientDetail['state']??'' )?'selected': '';
									echo "<option value='{$value['name']}' data-id='{$value['id']}'>{$value['name']}</option>";
								}
							?>
						</select>
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="district" class="control-label">City <span class="text-danger">*</span></label> 
						<select name="district"  id="patient_city"  class="form-control" required>
                            <option value="">--Select--</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label> 
						<select name="tehsil"  id="patient_tehsil"  class="form-control" required>
						    <option value="">--Select--</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="area" class="control-label">Area <span class="text-danger">*</span></label> 
						<select name="area_id"  id="patient_area"  class="form-control" required>
						<option value="">--Select--</option>
						</select>
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-md-12"> 
						<label for="Address" class="control-label">Address <span class="text-danger">*</span></label>       
						<input type="text" name="address" value="<?= $patientDetail['address']??'' ?>" class="form-control" id="address" required>         
					</div>
				</div>
			</div>
		</div>
	</div>
	
<?php if($medicine){ ?>
	<div class="card">
		<div class='card-body'>
			<input type="hidden" name="medicine_id[]" value="<?= $medicine->id??'' ?>" >
			<input type="hidden" name="qty[]" value="<?= 1 ?>" >
			<table class="table table-bordered">
				<thead>
					<th>Medicine</th>
					<th>QTY</th>
					<th>Price</th>
					<th>Status</th>
				</thead>
				<tbody>
					<tr>
						<td><?= $medicine->name??'' ?></td>
						<td><?= '1' ?></td>
						<td><?= $medicine->price??'' ?></td>
						<td><?=  ($medicine->remaining_quantity)?'<div class="text-success">Valid</div>': '<div class="text-danger">Not Valid</div>' ?></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php if(($medicine->remaining_quantity) > 0 ){ ?>
		<div class="card" style="margin-bottom: 5rem;">
			<div class='card-body'>
				<div class="form-group">
					<div class="col-sm-offset-4 col-sm-12 col-md-12">
						<button type="submit" class="btn btn-success float-right text-light" id="btn_review_order">Review Order</button>
					</div>
				</div>
			</div>
		</div>
	<?php } ?>
<?php } ?>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 <!--JQuery-->
 <script>
$('.select_search').select2();
</script>	
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		yearRange: "-80:+0",
		changeMonth: true,
		 maxDate: '0', 
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	
	
	   $(document).ready(function(){
		$('.datepickers').daterangepicker({
			singleDatePicker: true,
			showDropdowns: true,
			minYear: 1940,
			maxYear: parseInt(moment().format('YYYY'),10),
			maxDate: moment(),
			autoApply: true,
			"drops": "up",
			locale: {
        		format: 'DD-MM-YYYY'
      		} 
		});
   })

</script>				