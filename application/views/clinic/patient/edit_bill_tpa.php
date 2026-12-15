<a href="<?php echo site_url('clinic/patient/details/' . $patient_invoice['patient_id']); ?>" class="btn btn-info"><i
        class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
    <?php
	$this->CI->load->model('Registration_model');
	$patientArr = $this->CI->Registration_model->get_patient_registration($patient_invoice['patient_id']);
    //echo $patientArr['branch_id'];
	$this->CI->load->model('Configuration_model');
	$configArr = $this->CI->Configuration_model->get_configuration();
	$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
	?>
    <span>
        <b>Patient:</b> <?php echo $patientArr['patient'] . '(' . $patientArr['uhid'] . ')'; ?> 
        <b>Registration Date:</b><?php echo date("d-m-Y h:i A", strtotime($patientArr['created_at'])); ?>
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
			$PatientExtraTherapy = $this->CI->Therapy_model->get_patient_invoice_extra_therapy($patient_invoice['id']);
            $this->CI->load->model('Patient_invoices_model');
			$UserGroupID = $this->session->userdata('group_id');
			if ($UserGroupID != 13) {
				?>
        <?php 
        //if (!empty($PatientExtraTherapy)) { ?>
        <a href="<?php echo site_url('clinic/patient/service_tpa_invoice_list/' . $patient_invoice['id']); ?>"
            class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>
        <?php //} ?>
        <h5>Patient Care </h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th colspan="2">Service Name</th>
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
                    <?php echo $extraTherapy['therapy_name'] . ' (Rs.' . $extraTherapy['therapy_price'] . ')'; ?>
                </td>
                <td><?php echo $extraTherapy['therapy_category']; ?></td>
                <td> <?php echo $extraTherapy['therapy_price'] . " X " . $extraTherapy['total']; ?> </td>
                <td> <?php echo $therapyTotal = $extraTherapy['total'] * $extraTherapy['therapy_price']; ?> </td>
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
            <?php /*
            <tr>
                <th colspan="3" class="text-right">
                    <?php
								$PatientSerDiscountService = $this->CI->Patient_model->get_patient_invoice_service_discount($patient_invoice['id']);
                                $discount_ser_percentage_service = $PatientSerDiscountService['discount_percentage'];
								$discount_ser_fixed_service = $PatientSerDiscountService['discount_fixed'];
								$discount_ser_status_service = $PatientSerDiscountService['status'];
								?>
                    <?php if (!empty($discount_ser_status_service)) {
									if ($discount_ser_status_service == 'pending' || $discount_ser_status_service == 'cancel') {
										echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_ser_status_service) . '</span>';
									} else {
										echo '<span class="text-success">Discount ' . ucfirst($discount_ser_status_service) . '</span>';
									}
								} 
                                $serviceBtn = (!empty($PatientSerDiscountService)) ? 'Edit' : 'Add';
                                
                                //else { 
                                // 
                                // ?>
                                <br/>
                    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"
                        id="<?= $patient_invoice['patient_id'] ?>" data-from="account" data-type="service" data-toggle="modal"
                        data-target="#clickDiscountConfirmModal"><?php echo $serviceBtn; ?> Discount</button>
                    <?php //} ?>
                </th>
                <th class="text-right">
                    <?php $totalPrice = $therapyTotalPrice; ?>
                    Discount <?php if (!empty($discount_ser_percentage_service))
									echo $discount_ser_percentage_service . "%"; ?> (₹)
                </th>
                <td><?php if (!empty($discount_ser_percentage_service)) {
								echo $totalPrice * ($discount_ser_percentage_service / 100);
							} else {
								echo $discount_ser_fixed_service;
							} ?>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="text-right"> Payable Amount (₹)</th>
                <td><?php if ($discount_ser_status_service == 'approved') {
								if ($discount_ser_percentage_service != '') {
									echo $totalPayable = $totalPrice - ($totalPrice * ($discount_ser_percentage_service / 100));
									//echo $totalPayable = $totalPrice - $totalDiscount ;
								}
								if ($discount_ser_fixed_service != '') {
									$totalPayable = $totalPrice - $discount_ser_fixed_service;
									echo $totalPayable;
								}
							} else {
								echo $totalPrice;
							}
							?> </td>
            </tr>
            */ ?>
          
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    <?php //} ?>
    <!--  Pattient service listing end for Panel patient-->
    <!--  Pattient Product listing start for Billing-->
        <div class="col-md-12 mt-5">
            <div class="row">
                <?php include APPPATH . "views/wallet/packageListingOnMedicine.php"; ?>
                <div class="col-md-<?= count($walletPackage) > 1 ? '8' : '12' ?> p-0" style="background: #fff;">
                    <?php
                    $this->CI->load->model('Package_model');
                    //$PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
                    
                    $PatientMedicine = $this->CI->Medicine_model->getPatientInvoiceSelectedMedicine($patient_invoice['id']);
                    $productMedicines = $nonProductMedicine = [];
                    if ($PatientMedicine) {

                        $nonProductMedicine = array_values(array_filter($PatientMedicine, function ($value) {
                            return $value['isNonWallet'];
                        }));

                        $productMedicines = array_values(array_filter($PatientMedicine, function ($value) {
                            return !$value['isNonWallet'];
                        }));
                    }

                    //print_r($PatientMedicine);
                    $this->CI->load->model('Patient_invoices_model');
                    $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient_invoice['patient_id']);
                    if ($nonProductMedicine) {
                        $appointment = $patient;
                        include APPPATH . 'views/blocks/AddNonProduct.php';
                    }

                    ?>
                    <?php 
                    
                   // if (!empty($productMedicines) && empty($productBill)) { ?>
                    <a href="<?php echo site_url('clinic/patient/tpa_invoice_medicine/' . $patient_invoice['id']); ?>"
                        class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Medicine</a>
                    <?php //} ?>
                    <h5>Medicines Charges</h5>
                    <table class="table table-striped table-bordered">
                        <?= form_open_multipart('clinic/patient/print_tpa_patient_product_bill/' . $patient_invoice['patient_id'], array("class" => "form-horizontal", "target" => "_blank", 'id' => 'medicineForm')); ?>
                        <tr>
                            <th>Medicine Name</th>
                            <th>HSN</th>
                            <th>GST</th>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Discount</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        $productTotalPrice = 0;
                        $taxSumArray = [];
                        //print_r($PatientMedicine);
                        if (!empty($productMedicines)) {
                            foreach ($productMedicines as $medicine) {
                                ?>
                        <tr>
                            <td><?php echo $medicine['medicine_name']; ?></td>
                            <td> <?php echo $medicine['hsn_code']; ?> </td>
                            <td> <?php echo $medicine['gst_rate']; ?> </td>
                            <td> <?php echo $medicine['qty']; ?> </td>
                            <td> <?php echo $medicine['price_with_gst']; ?> </td>
                            <td> <?php echo $medicine['medicine_type'] == 'free' ? "100%" : "0%"; ?> </td>
                            <td> <?php
                                    if ($medicine['medicine_type'] == 'free') {
                                        echo $withoutGSTotal = 0;
                                    } else {
                                        echo $withoutGSTotal = $medicine['total_with_gst'];
                                        if (isset($taxSumArray[$medicine['gst_rate']])) {
                                            $taxSumArray[$medicine['gst_rate']] += $withoutGSTotal;
                                        }
                                    }
                                    ?>
                            </td>
                            <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at'])); ?> </td>
                            <td>
                                <form style="display:inline;">
                                <input type="hidden" name="invoice_id" value="<?= $patient_invoice['id']; ?>">
                                <button type="button" 
                                        class="btn btn-sm btn-danger deleteMedicine" 
                                        data-id="<?php echo $medicine['patient_medicine_id']; ?>" 
                                        data-invoice="<?php echo $patient_invoice['id']; ?>" 
                                        title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                            </td>
                        </tr>
                        <?php
                                $orignalAmount = $productTotalPrice = $productTotalPrice + $withoutGSTotal;
                            }
                            ?>
                        <tr>
                            <th colspan="6" class="text-right">Total Amount (₹)</th>
                            <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
                        </tr>
                        <?php $totalTax = 0;
                            foreach ($taxSumArray as $gst => $taxSum) {
                                if ($taxSum > 0) {
                                    $totalGST = $taxSum * ($gst / 100);
                                    $totalTax += $totalGST;
                                    ?>
                        <tr>
                            <td colspan="6" class="text-center"><strong>Output CGST @<?php echo $gst / 2; ?>%</strong></td>
                            <td>
                                <?php $totalCgst = $totalGST / 2;
                                            echo round($totalCgst, 2);
                                            ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" class="text-center"><strong>Output SGST @<?php echo $gst / 2; ?>%</strong></td>
                            <td>
                                <?php $totalSgst = $totalGST / 2;
                                            echo round($totalSgst, 2);
                                            ?>
                            </td>
                        </tr>
                        <?php
                                }
                            }
                            ?>
                        <tr>
                            <th colspan="3" class="text-right">
                                <?php
                                    $disParams = array('invoice_id' => $patient_invoice['id'], 'discount_type' => 'product', 'patient_type' => 'ipd');
                                    $PatientDiscount = $this->CI->Patient_model->get_invoice_medicine_patient_discount($disParams);
                                    $discount_percentage = $PatientDiscount['discount_percentage'] ?? '';
                                    $discount_fixed = $PatientDiscount['discount_fixed'] ?? '';
                                    $discount_status = $PatientDiscount['status'] ?? '';
                                     $medicineBtn = (!empty($PatientDiscount)) ? 'Edit' : 'Add';
                                    ?>
                                <?php if (!empty($discount_status)) {
                                        if ($discount_status == 'pending' || $discount_status == 'cancel') {
                                            echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_status) . '</span>';
                                        } else {
                                            echo '<span class="text-success">Discount ' . ucfirst($discount_status) . '</span>';
                                        }
                                    } 
                                    //else { ?>
                                <?php if (empty($productBill)) { ?>
                                <button type="button" class="btn btn-outline-info btn-sm serviceMedicinePatientDiscount"
                                    data-from="account" data-type="product" id="<?= $patient_invoice['patient_id'] ?>" data-toggle="modal"
                                    data-target="#clickDiscountMedicineConfirmModal"><?php echo $medicineBtn;?> Discount</button>
                                <?php }
                                    //}
                                    ?>
                            </th>
                            <th colspan="3" class="text-right"> Discount
                                <?php if (!empty($discount_percentage))
                                        echo $discount_percentage . "%"; ?> (₹)
                            </th>
                            <td>
                                <?php if (!empty($discount_percentage)) {
                                        echo $_discount = $totalPayable = $productTotalPrice * ($discount_percentage / 100);
                                    } else {
                                        echo $_discount = $discount_fixed;
                                    }
                                    ?>
                            </td>
                        </tr>
                        <tr>
                            <th colspan="6" class="text-right"> Payable Amount (₹)</th>
                            <td><?php if ($discount_status == 'approved') {
                                    if ($discount_percentage != '') {
                                        echo $totalPayableAmt = $totalPayable = $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));

                                        //echo $totalPayable = $productTotalPrice - $totalDiscount ;
                                    }
                                    if ($discount_fixed != '') {
                                        echo $totalPayableAmt = $totalPayable = $productTotalPrice - $discount_fixed;
                                    }
                                } else {
                                    echo $totalPayableAmt = $productTotalPrice;
                                }
                                ?>
                            </td>
                        </tr>
                        
                        <?php
                            
                        } else { ?>
                        <tr>
                            <th colspan="7" class="text-center">Medicine not available for Billing</th>
                        </tr>
                        <?php } ?>
                        </form>
                    </table>
                </div>
                <!--End of No data//-->
                <!--Paid  product invoice listing start//-->
                <?php
                ?>
                <!--  product invoice listing end//-->

            </div>
            
        </div>

        <div class="col-md-12 mt-5">
            <div class="row">
                <div class="col-md-12 p-0" style="background: #fff;">
                    <?php
                        $this->CI->load->model('Lab_test_model');
                        $lab_tests_list = $this->CI->Lab_test_model->get_tpa_bill_invoice_patient_lab_tests($patient_invoice['id']);
                    ?>
                    <?php if (!empty($productMedicines) && empty($productBill)) { ?>
                    <a href="<?php echo site_url('clinic/patient/edit_lab_tpa/' . $patient_invoice['id']); ?>"
                        class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Add Lab Test</a>
                    <?php } ?>
                    <h5>Pathalogy Charges</h5>
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th>Test Name</th>
                            <th>Rate</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        $testTotalPrice = 0;
                        if (!empty($lab_tests_list)) {
                            foreach ($lab_tests_list as $lab) {
                                ?>
                        <tr>
                            <td><?php echo $lab->test_name; ?></td>
                            <td> <?php echo $lab->test_fee ?> </td>
                            <td><?php echo date("d-m-Y h:i A", strtotime($lab->created_at)); ?> </td>
                             <td>
                                <button type="button" 
                                        class="btn btn-sm btn-danger deleteLabTest" 
                                        data-id="<?php echo $lab->id; ?>" 
                                        data-invoice="<?php echo $patient_invoice['id']; ?>" 
                                        title="Delete">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php
                                $orignalAmount = $testTotalPrice = $testTotalPrice + $lab->test_fee;
                            }
                            ?>
                        <tr>
                            <th colspan="2" class="text-right">Total Pathalogy Charges (₹)</th>
                            <td><span id="productTotal"><?php echo $testTotalPrice; ?></span></td>
                        </tr>
                        
                        <?php 
                        }else{ ?>
                        <tr>
                            <th colspan="7" class="text-center">Lab test not available for Billing</th>
                        </tr>
                        <?php } ?>
            <?php if(!empty($lab_tests_list)  || !empty($productMedicines) || !empty($PatientExtraTherapy)) {    ?>
                          <!--Form start to appointment invoice data-->
            <?php echo form_open_multipart('clinic/patient/edit_print_tpa_patient_product_bill/' . $patient_invoice['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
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
            <!--Form closed to appointment invoice data-->
                    </table>
                </div>
                <!--End of No data//-->
                <!--Paid  test invoice listing start//-->
                <!--  test invoice listing end//-->
            </div>
        </div>
    </div>
    <!-- style="border:2px solid; background:#f1f3fa;" -->
    <!--End of Data display of Bill Details//-->
    <?php include('confirm_invoice_modal.php'); ?>
    <?php include('confirm_edit_discount_tpa_modal.php'); ?>
    <?php include('confirm_edit_medicine_discount_tpa_modal.php'); ?>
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
    if(confirm("Are you sure you want to delete this therapy?")){
        $.ajax({
            url: "<?php echo base_url('clinic/patient/delete_tpa_extra_therapy'); ?>", // controller function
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
$(document).on("click", ".deleteLabTest", function(e) {
    e.preventDefault();
    let labId = $(this).data("id");
    let invoiceId = $(this).data("invoice");

    if(confirm("Are you sure you want to delete this lab test?")) {
        $.ajax({
             url: "<?php echo base_url('clinic/patient/delete_tpa_lab_test'); ?>", // controller function
            type: "POST",
            data: { id: labId, invoice_id: invoiceId },
            success: function(response){
                //$("button.deleteLabTest[data-id='" + labId + "']").closest("tr").remove();
                location.reload();
            },
            error: function() {
                alert("Something went wrong, please try again.");
            }
        });
    }
});
$(document).on("click", ".deleteMedicine", function() {
    var medicineId = $(this).data("id");
    var invoiceId = $(this).data("invoice");

    if(confirm("Are you sure you want to delete this medicine?")) {
        $.ajax({
            url: "<?php echo base_url('clinic/patient/delete_tpa_medicine'); ?>", // controller method
            type: "POST",
            data: { id: medicineId, invoice_id: invoiceId },
            success: function(response) {
                // OR reload if you prefer
                location.reload();
            },
            error: function(xhr, status, error) {
                alert("Something went wrong: " + error);
            }
        });
    }
});
$(document).on('click', '.delete-invoice', function() {
    var invoiceId = $(this).data('id');
    var patientId = $(this).data('patient-id');

    if(confirm("Are you sure you want to delete this invoice and all related records?")) {
        $.ajax({
            url: "<?php echo base_url('clinic/patient/delete_invoice'); ?>", // Controller/Method
            type: "POST",
            data: { invoice_id: invoiceId },
            success: function(response) {
                if(response == true || response === "1") {
                    alert("Invoice deleted successfully!");
                    window.location.href = "<?php echo base_url('clinic/patient/details/'); ?>" + patientId;
                    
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