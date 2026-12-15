<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
 <style>
	label[for=jshealth_card_no]{display:block ruby; text-align: justify;}input:not(#jshealth_card_no),select{margin:0 0 0 11px}.ui-timepicker-container{z-index:999999!important}#jshealth_card_no_error{width:100%;display:block;text-align:start}.modal-confirm .btn,.modal-confirm .btn:active{min-width:80px;min-height:30px}.switch-title{float:left;margin-right:25px;margin-top:6px}.switch-field{margin-left:12px;margin-right:4px}.switch-field input{position:absolute!important;clip:rect(0,0,0,0);height:1px;width:1px;border:0;overflow:hidden}.switch-field label{float:left;display:inline-block;width:100%;background-color:#e4e4e4;color:rgba(0,0,0,.6);font-size:14px;font-weight:400;text-align:center;text-shadow:none;border:1px solid rgba(0,0,0,.2);-webkit-box-shadow:inset 0 1px 3px rgba(0,0,0,.3),0 1px rgba(255,255,255,.1);box-shadow:inset 0 1px 3px rgba(0,0,0,.3),0 1px rgba(255,255,255,.1);-webkit-transition:.12s ease-in-out;-moz-transition:.12s ease-in-out;-ms-transition:.12s ease-in-out;-o-transition:.12s ease-in-out;transition:.12s ease-in-out}.switch-field label:hover{cursor:pointer}.switch-field input:checked+label{color:#fff;background-color:#555;-webkit-box-shadow:none;box-shadow:none}.switch-field label:first-of-type{border-radius:2px 0 0 2px}.switch-field label:last-of-type{border-radius:0 2px 2px 0}.modal-confirm .btn-secondary{background:#fff!important;border:1px solid #777!important;color:#222!important}.modal-confirm button[type=submit]{background:#555;border-color:#222;color:#fff!important}@media (min-width:992px){.modal-dialog{width:30%;max-width:800px}}@media (min-width:576px){.modal-dialog{width:30%}}
 </style>
<div id="clickPreBookingConfirmModal" class="modal fade ">
    <div class="modal-dialog modal-confirm modal-lg">
        <div class="modal-content px-3">
			<div class="modal-header" style='padding: .5rem .5rem;'>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
            <?php echo form_open_multipart('admin/prebooking/pre_booking_confirm/'.$c['id'],array("class"=>"form-horizontal","id"=>"form_discount")); ?>
				<input value="<?= $c['contact_number']??'' ?>" type='hidden' id="register_contact_number" />
				<input type="hidden" name="booking_id" id="booking_id" class="form-control" value="<?php echo $c['id'];  ?>">
				<input type="hidden" name="patient_uhid" id="patient_uhid" class="form-control" value="<?php echo $c['uhid'];  ?>">
				<div class="flex-column">
					<div class="w-100">
						<i class="fa fa-shield shield-icon"  style="font-size: 18px; color: #000;"></i>
					</div>
					<h5 class="modal-title w-100">Are you sure?</h5>
					<p class="text-center w-100" style='font-size: 12px;'>Please Check and Confirm Booking Details</p>
					<div class="form-group">
						<div class='d-flex justify-content-between align-items-start'>
							<?php healthCardInput($this, 'resistration', $c, ['width' => '100%', 'margin-left' => '15px', 'position' => 'relative']) ?>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between'>
							<label style="width: 60%;text-align: justify;">Doctor<span class="text-danger">*</span></label>
							<?php 
								$this->CI->load->model('Doctor_model');
								$dataArr = (!getBranch())?$this->CI->Doctor_model->get_active_doctor_list(): $this->CI->Doctor_model->get_branch_doctors(getBranch())
							?>
							<select name="doctor_id" id="doctor_id" class="form-control" required>
								<option value="">--Select--</option>
								<?php 
									  for($i=0;$i<count($dataArr);$i++){ ?>
										<option value="<?=$dataArr[$i]['id']?>"
										<?php if($this->input->post('doctor_id')==$dataArr[$i]['id']){ echo "selected";} ?>>
										<?=$dataArr[$i]['name']?></option>
							  	<?php } ?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between'>
							<label style="width: 60%;text-align: justify;">Consultancy Fee</label>
							<?php $constArray = callModel('Therapy_model', 'get_all_consultancy_services'); ?>
							<select name="consultancy_id" id="consultancy_id" class="form-control">
								<option value='0' selected>--Select--</option>
								<?php
									for($i=0;$i<count($constArray);$i++){ 
										if(!in_array($constArray[$i]['price'], [300, 500])){
											continue;
										} ?>
								<option value="<?=$constArray[$i]['id']?>">
									<?=$constArray[$i]['name']?>
								</option>
								<?php
									}
								?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between'>
							<label style="width: 60%;text-align: justify;">Patient Type<span class="text-danger">*</span></label>
							<?php $panelArr = callModel('Branch_model', 'get_all_panel'); ?>
							<select name="patient_type" id="patient_type" class="form-control" required>
								<option value="">--Select--</option>
								<?php for($i=0;$i<count($panelArr);$i++){ ?>
										<option value="<?=$panelArr[$i]['name']?>" <?= ($c['patient_type'] == $panelArr[$i]['name'] )?'selected': '' ?>>
										<?=$panelArr[$i]['name']?></option>
								<?php }	?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between position-relative' id="pre_booking_opd" >
							<label style="width: 60%;text-align: justify;">Appointment Date <span class="text-danger">*</span></label>
							<input name="appointment_date" id="appointment_date" type="text" value="<?= date("Y-m-d"); ?>" class="form-control" />
							<i class="fa fa-calendar" aria-hidden="true" style="position: absolute;right: 8px;font-size: 15px;top: 5px;"></i>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between position-relative' id="pre_booking_opd" >
							<label style="width: 60%;text-align: justify;">Appointment Time <span class="text-danger">*</span></label>
							<input type="text" id="appointment_time" name="appointment_time" class="form-control">
							<i class="fa fa-clock-o" aria-hidden="true" style="position: absolute;right: 8px;font-size: 15px;top: 5px;"></i>
						</div>
					</div>
					<div class="form-group">
						<div class='d-flex justify-content-between'>
							<label style="width: 60%;text-align: justify;">Is Referral</label>
							<div class="switch-field w-100 d-flex">
								<input type="radio" id="switch_left" name="Is_Raferral" value="yes" />
								<label for="switch_left">Yes</label>
								<input type="radio" id="switch_right" name="Is_Raferral" value="no" checked/>
								<label for="switch_right">No</label>
							</div>
						</div>
					</div>
					<div class="isReferralContainer"></div>
				</div>
				<div class="modal-footer pt-3 p-0">
					<button type="button" class="btn btn-secondary " data-dismiss="modal">Cancel</button>
					<button type="submit" id="discountSubmit text-light" class="btn btn-danger">Submit</button>
				</div>
            <?php echo form_close(); ?>
        </div>

    </div>
</div>
<!-- Modal END -->
<!--JQuery-->
<script>
flatpickr("#appointment_time", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",   // e.g. 02:30 PM
    time_24hr: false,
    minuteIncrement: 15,
    defaultDate: new Date()
});
$(function () {
    $('input[name="appointment_date"]').daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoUpdateInput: true,
        minDate: moment(),
		drops: 'up',
        locale: {
            format: 'DD-MM-YYYY'
        }
    });
});

$(document).on('change', 'input[name="Is_Raferral"]', function () {
    $('.isReferralContainer').html('');
    let val = $('input[name="Is_Raferral"]:checked').val();
    if (val === 'yes') {
		$('.isReferralContainer').html(`<div class="form-group">
					<div class='d-flex justify-content-between'>
						<label style="width: 60%;text-align: justify;">Referral Mobile<span class="text-danger">*</span></label>
						<input type="text" name="referral_mobile" value="" class="form-control" id="referral_mobile" oninput="onlyNumber(this); checkIsPatientLoyal(this)">
					</div>
				</div>
				<div class="form-group">
					<div class='d-flex justify-content-between'>
						<label style="width: 60%;text-align: justify;">Referral Name<span class="text-danger">*</span></label>
						<select name="referral_name" value="" class="form-control mt-1" id="referral_name">
							<option>--Referral Name--</option>
						</select>
					</div>
				</div>`);
	}
});

// $(document).ready(function() {
//     $("#booking_type").change(function() {
//         var valueSelected = this.value;
//         if (valueSelected == 'opd') {
//             $("#appointment_date").attr('required', true);
//             $("#appointment_time").attr('required', true);
//             $("#package_id").attr('required', false);
//             $("#package_start_date").attr('required', false);
//             $("#package_end_date").attr('required', false);
//             $('#pre_booking_ipd').hide();
//             $('#pre_booking_opd').show();
//         } else {
//             $("#package_id").attr('required', true);
//             $("#package_start_date").attr('required', true);
//             $("#package_end_date").attr('required', true);
//             $("#appointment_date").attr('required', false);
//             $("#appointment_time").attr('required', false);
//             $('#pre_booking_opd').hide();
//             $('#pre_booking_ipd').show();
//         }
//     });
// });


function toggleAttachmentBox() {
    var selected = $('#patient_type').val().trim().toUpperCase();
    if (selected === 'NORMAL') {
        if ($('.jsHealthCardNotActive').length === 0) {
            $('.jsRequired').html('*');
            $('input[id=jshealth_card_no]').prop('required', true);
            $('input[id=jshealth_card_no]').prop('readonly', false);
        }
        $('#attachment_box').hide();
    } else {
        if (selected !== '') {
            if ($('.jsHealthCardNotActive').length === 0) {
                $('.jsRequired').html('');
                $('input[id=jshealth_card_no]').prop('required', false);
                $('input[id=jshealth_card_no]').prop('readonly', true);
                $('input[id=jshealth_card_no]').val('');
            }
        }
        $('#attachment_box').show();
    }
}

// Initial check on page load
toggleAttachmentBox();

// Trigger on change
$('#patient_type').change(function() {
    toggleAttachmentBox();

});
</script>