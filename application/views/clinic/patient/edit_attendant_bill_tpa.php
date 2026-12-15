<a href="<?php echo site_url('clinic/patient/attendant_bill/' . $patient_invoice['patient_id']); ?>" class="btn btn-info"><i
        class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
    <?php
	$this->CI->load->model('Registration_model');
	$patientArr = $this->CI->Registration_model->get_patient_registration($patient_invoice['patient_id']);
    $this->CI->load->model('Patient_attendant_model');
    $attendantArr = $this->CI->Patient_attendant_model->get_by_patient($patient_invoice['patient_id']);
    $this->CI->load->model('Configuration_model');
	$configArr = $this->CI->Configuration_model->get_configuration();
	$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
	?>
    <span>
        <b>Patient:</b> <?php echo $patientArr['patient'] . '(' . $patientArr['uhid'] . ')'; ?> 
        <b>Registration Date:</b><?php echo date("d-m-Y h:i A", strtotime($patientArr['created_at'])); ?>
    </span><br/>
    <span>
        <b>Attendant:</b> <?php echo $attendantArr['name'] . ' (' . $patientArr['contact_number'] . ')'; ?> 
        <b>Relation:</b><?php echo $attendantArr['relation']; ?>
    </span>
</div>
<!--Data display of branch-->
<div class="row">
    <div class="col-md-12 mt-5" >
        <button class="btn btn-danger delete-invoice" data-patient-id="<?php echo $patient_invoice['patient_id']; ?>" data-id="<?php echo $patient_invoice['id']; ?>">
            <i class="fa fa-trash"></i> Delete Invoice
        </button>
    </div>
</div>
<!--Form to save data-->
<!--Data display of branch-->
<div class="row">
      <!--  Pattient service listing start for Panel patient-->
      <!-- style="border:2px solid; background:#f1f3fa;" -->
    <div class="col-md-12 mt-5" >
        <?php
            $this->CI->load->model('Therapy_model');
			$PatientExtraTherapy = $this->CI->Therapy_model->get_edit_attendant_patient_service($patient_invoice['id']);
            $this->CI->load->model('Patient_invoices_model');
			$UserGroupID = $this->session->userdata('group_id');
			if($UserGroupID != 13){
				?>
        <?php 
        //if (!empty($PatientExtraTherapy)) { ?>
        <a href="<?php echo site_url('clinic/patient/service_attendant_tpa_invoice_list/' . $patient_invoice['id']); ?>"
            class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>
        <?php //} ?>
        <h5>Patient Care </h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th colspan="2">Services</th>
                <th>Category</th>
                <th>QTY/Days</th>
                <th>Total Amount</th>
                <th>Created Date</th>
                <th>Action</th>
            </tr>
            <?php
                    if (!empty($PatientExtraTherapy)) {
						$therapyTotalPrice = 0;
						foreach ($PatientExtraTherapy as $extraTherapy) {
							?>
            <tr>
                <td colspan="2">
                    <?php echo $extraTherapy['service_name'] . ' (Rs.' . $extraTherapy['service_price'] . ')'; ?>
                </td>
                <td><?php echo $extraTherapy['service_category']; ?></td>
                <td> <?php echo $extraTherapy['service_price'] . " X " . $extraTherapy['total']; ?> </td>
                <td> <?php echo $therapyTotal = $extraTherapy['total'] * $extraTherapy['service_price']; ?> </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at'])); ?> </td>
                <td class="text-center">
                    <!-- Delete button -->
                    <a href="javascript:void(0);" 
                       class="btn btn-sm btn-danger deleteTherapy" 
                       data-id="<?php echo $extraTherapy['id']; ?>" 
                       title="Delete">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
						}
						?>
            <tr>
                <th colspan="4" class="text-right"> Total Amount (₹)</th>
                <td><span id="serviceTotal"><?php echo $therapyTotalPrice; ?></span></td>
            </tr>
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
            <?php if(!empty($PatientExtraTherapy)) {  ?>
                          <!--Form start to appointment invoice data-->
            <?php echo form_open_multipart('clinic/patient/print_edit_tpa_attendant_patient_service_bill/' . $patient_invoice['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <tr>
                <td colspan='5'></td>
                <td>
                    <label for="invoice_date" class="control-label">Invoice Date<span
                            class="text-danger">*</span></label><br>
                    <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>"
                        class="form-control-static datepicker mb-3" id="invoice_date" readonly required> <br>
                    <input type="submit" name="submitInvoice" class="btn btn-info" value="Update & Print Invoice"
                        id="create_invoice_link" onclick="return confirm('Are you sure?')">
                </td>
            </tr>
            <?php echo form_close(); ?>
            <?php } ?>
        </table>
        <?php } ?>
    <?php //} ?>
    </div>
    <!-- style="border:2px solid; background:#f1f3fa;" -->
    <?php include('confirm_invoice_modal.php'); ?>
    <!--JQuery-->
    <script>
    $(".datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        maxDate: 0,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    });

    $('#discount_percentage').on('change', function() {
        if (this.value > 0) {
            $("#discount_fixed").val('');
            $("#discount_fixed").attr('disabled', 'disabled');
        } else {
            $("#discount_fixed").removeAttr('disabled');
        }
    });
    $("#chkAll").click(function() {
        $(".printInvoiceMain input[type=checkbox]").prop("checked", this.checked);
    });
    function patientAllInvoiceConfirm() {
        if (!$('.printInvoiceMain input[type=checkbox]:checked').length > 0) {
            alert("Please Check atleast one Invoice");
            return false;
        } else {
            alert("Are you sure want to print all Invoice?");
            return true;
        }

    }
    $(document).on('change', '#selectPatientPackage', function() {
        let val = $(this).children('option:selected').val();
        var baseUrl = window.location.href.split('?')[0];
        var newUrl = baseUrl + '?selectedPack=' + val;
        window.location.href = newUrl;
    })
    $('.select_search').select2();
    </script>
    <script>
$(document).on("click", ".deleteTherapy", function(){
    var therapyId = $(this).data("id");
    if(confirm("Are you sure you want to delete?")){
        $.ajax({
            url: "<?php echo base_url('clinic/ajaxdata/delete_attendant_tpa_extra_therapy'); ?>", // controller function
            type: "POST",
            data: {id: therapyId},
            success: function(response){
                location.reload(); // reload page after delete
            },
            error: function(){
                alert("Failed to delete therapy. Try again.");
            }
        });
    }
});
$(document).on('click', '.delete-invoice', function() {
    var invoiceId = $(this).data('id');
    var patientId = $(this).data('patient-id');

    if(confirm("Are you sure you want to delete this invoice and all related records?")) {
        $.ajax({
            url: "<?php echo base_url('clinic/patient/delete_attendant_invoice'); ?>", // Controller/Method
            type: "POST",
            data: { invoice_id: invoiceId },
            success: function(response) {
                if(response == true || response === "1") {
                    alert("Invoice deleted successfully!");
                    window.location.href = "<?php echo base_url('clinic/patient/attendant_bill/'); ?>" + patientId;
                    
                } else {
                    alert("Failed to delete invoice.");
                }
            },
            error: function() {
                alert("Something went wrong, please try again.");
            }
        });
    }
});
</script>