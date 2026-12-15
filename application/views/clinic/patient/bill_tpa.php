<a href="<?php echo site_url('clinic/patient/details/' . $patient['id']); ?>" class="btn btn-info"><i
        class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
    <?php
	$this->CI->load->model('Registration_model');
	$patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
	//echo $patientArr['branch_id'];
	
	$this->CI->load->model('Configuration_model');
	$configArr = $this->CI->Configuration_model->get_configuration();
	$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
	?>
    <span><b>Patient:</b> <?php echo $patientArr['patient'] . '(' . $patientArr['uhid'] . ')'; ?> <b>Registration
            Date:</b>
        <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->

<!--Data display of branch-->
<div class="row">
    <!--  Pattient service listing start for Panel patient-->
      <!-- style="border:2px solid; background:#f1f3fa;" -->
    
    <?php 
    if($walletPackage){
        $walletPackage = array_filter($walletPackage, function($value){
            return $value->sanklp_type == 'advance';
        });
        include APPPATH . "views/wallet/packageListingOnMedicine.php"; 
    } ?>
    <div class="col-md-12 mt-5" >
        <?php
			$this->CI->load->model('Therapy_model');
			$PatientExtraTherapy = $this->CI->Therapy_model->get_patient_extra_therapy($patient['id']);
            $this->CI->load->model('Patient_invoices_model');
			$serviceBill = $this->CI->Patient_invoices_model->get_patient_tpa_services_invoices($patient['id']);
            $UserGroupID = $this->session->userdata('group_id');
			if ($UserGroupID != 13) {
				?>
        <?php //if (!empty($PatientExtraTherapy)) { ?>
        <a href="<?php echo site_url('clinic/patient/service_tpa_list/' . $patient['id']); ?>"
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
            </tr>
            <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
						}
						?>
            <tr>
                <th colspan="4" class="text-right"> Total Amount (₹)</th>
                <td colspan="2"><span id="serviceTotal"><?php echo $therapyTotalPrice; ?></span></td>
            </tr>
            <tr>
                <th colspan="3" class="text-right">
                    <?php
								$dissParamsservice = array('patient_id' => $patient['id'], 'discount_type' => 'service', 'patient_type' => 'ipd');
								$PatientSerDiscountService = $this->CI->Patient_model->get_patient_discount($dissParamsservice);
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
								} else { ?>
                    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"
                        id="<?= $patient['id'] ?>" data-from="account" data-type="service" data-toggle="modal"
                        data-target="#clickDiscountConfirmModal">Add Discount</button>
                    <?php } ?>
                </th>
                <th class="text-right">
                    <?php $totalPrice = $therapyTotalPrice; ?>
                    Discount/Insurance Discount <?php if (!empty($discount_ser_percentage_service))
									echo $discount_ser_percentage_service . "%"; ?> (₹)
                </th>
                <td colspan="2"><?php if (!empty($discount_ser_percentage_service)) {
								echo $totalPrice * ($discount_ser_percentage_service / 100);
							} else {
								echo $discount_ser_fixed_service;
							} ?>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="text-right"> Payable Amount (₹)</th>
                <td colspan='2'><?php if ($discount_ser_status_service == 'approved') {
								if ($discount_ser_percentage_service != '') {
									echo $totalPayableAmt = $totalPayable = $totalPrice - ($totalPrice * ($discount_ser_percentage_service / 100));
									//echo $totalPayable = $totalPrice - $totalDiscount ;
								}
								if ($discount_ser_fixed_service != '') {
									$totalPayable = $totalPrice - $discount_ser_fixed_service;
									echo $totalPayableAmt = $totalPayable;
								}
							} else {
								echo $totalPayableAmt = $totalPrice;
							}
                            $isServices = true;
							?> </td>
            </tr>
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
        <!--Paid  product invoice listing start//-->
        
        <!--  product invoice listing end//-->
    
    <?php //} ?>
    <!--  Pattient service listing end for Panel patient-->
    <!--  Pattient Product listing start for Billing-->
      <!-- style="border:2px solid; background:#f1f3fa;"  pt-1 -->
    
        <div class="col-md-12 mt-3">
            <div class="row">
                
                <div class="col-md-<?= count($walletPackage) > 0 ? '12' : '12' ?> p-0" style="background: #fff;">
                    <?php
                    $this->CI->load->model('Package_model');
                    //$PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
                    
                    $PatientMedicine = $this->CI->Medicine_model->getPatientSelectedMedicine($patient['id']);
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
                    $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']);
                    if ($nonProductMedicine) {
                        $appointment = $patient;
                        include APPPATH . 'views/blocks/AddNonProduct.php';
                    }

                    ?>
                    <?php 
                    
                    if (!empty($productMedicines) && empty($productBill)) { ?>
                    <a href="<?php echo site_url('clinic/patient/medicine/' . $patient['id']); ?>"
                        class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Medicine</a>
                    <h5>Medicines Charges</h5>
                    <table class="table table-striped table-bordered">
                        <?= form_open_multipart('clinic/patient/print_tpa_patient_product_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank", 'id' => 'medicineForm')); ?>
                        <tr>
                            <th>Medicine Name</th>
                            <th>HSN</th>
                            <th>GST</th>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Discount</th>
                            <th>Amount</th>
                            <th>Date</th>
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
                                <?php /*
                                    $disParams = array('patient_id' => $patient['id'], 'discount_type' => 'product', 'patient_type' => 'ipd');
                                    $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams);
                                    $discount_percentage = $PatientDiscount['discount_percentage'] ?? '';
                                    $discount_fixed = $PatientDiscount['discount_fixed'] ?? '';
                                    $discount_status = $PatientDiscount['status'] ?? '';
                                    ?>
                                <?php if (!empty($discount_status)) {
                                        if ($discount_status == 'pending' || $discount_status == 'cancel') {
                                            echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_status) . '</span>';
                                        } else {
                                            echo '<span class="text-success">Discount ' . ucfirst($discount_status) . '</span>';
                                        }
                                    } else { ?>
                                <?php  if (empty($productBill)) { ?>
                                <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"
                                    data-from="account" data-type="product" id="<?= $patient['id'] ?>" data-toggle="modal"
                                    data-target="#clickDiscountConfirmModal">Add Discount</button>
                                <?php } 
                                    }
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
                                } */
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
                    <?php } ?>
                </div>
                <!--End of No data//-->
                <!--Paid  product invoice listing start//-->
                <?php
                ?>
                <!--  product invoice listing end//-->

            </div>
            
        </div>

        <div class="col-md-12 mt-3">
            <div class="row">
                <div class="col-md-12 p-0" style="background: #fff;">
                    <?php
                    $this->CI->load->model('Lab_test_model');
                    $lab_tests_list = $this->CI->Lab_test_model->get_tpa_bill_patient_lab_tests($patient['id']);
                    
                    ?>
                    <?php if (!empty($lab_tests_list)){ ?>
                    <a href="<?php echo site_url('clinic/patient/lab_tpa/' . $patient['id']); ?>"
                        class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Add Lab Test</a>
                   
                    <h5>Pathalogy Charges</h5>
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th>Test Name</th>
                            <th>Rate</th>
                            <th>Date</th>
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
                        } else { ?>
                        <tr>
                            <th colspan="7" class="text-center">Lab test not available for Billing</th>
                        </tr>
                        <?php } ?>
            <!--Form closed to appointment invoice data-->
                    </table>
                     <?php } ?>
                </div>
                 <?php if(!empty($lab_tests_list)  || !empty($productMedicines) || !empty($PatientExtraTherapy)) {    ?>
                          <!--Form start to appointment invoice data-->
            <?php echo form_open_multipart('clinic/patient/print_tpa_patient_product_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
             <div class="col-md-12"  style="float: right;">
            <div class="row" style="float: right;">
              <table class="table table-striped table-bordered"  style="float: right;">
                <tr>
                    <?php include APPPATH."views/wallet/calculationForPurchase.php"; ?>
                </tr>
             <tr>
                <td colspan='2'>
                    <label for="insurance_company" class="control-label">Remarks</label><br>
                    <textarea name="remarks" id="remarks" class="form-control mt-2" rows="3"></textarea>
                 </td>
                 <td>
                 <label for="invoice_date" class="control-label">Select Insurance Company <span class="text-danger">*</span></label>
                 <select name="insurance_company" id="insurance_company" class="form-control  mb-3" required>
                      <option value="">-- Select --</option>
                      <option value="Acko">Acko</option>
                      <option value="Aditya Birla">Aditya Birla</option>
                      <option value="Bajaj Health Insurance">Bajaj Health Insurance</option>
                      <option value="Care Health">Care Health</option>
                      <option value="Cholamandalam">Cholamandalam</option>
                      <option value="FHPL TPA">FHPL TPA</option>
                      <option value="Future Generali">Future Generali</option>
                      <option value="Galaxy">Galaxy</option>
                      <option value="GIC">GIC</option>
                      <option value="Go Digit">Go Digit</option>
                      <option value="HDFC Ergo">HDFC Ergo</option>
                      <option value="Heritage TPA">Heritage TPA</option>
                      <option value="Hi TPA">Hi TPA</option>
                      <option value="ICICI Lombard">ICICI Lombard</option>
                      <option value="Iffco Tokio">Iffco Tokio</option>
                      <option value="Kotak">Kotak</option>
                      <option value="Liberty">Liberty</option>
                      <option value="Link TPA">Link TPA</option>
                      <option value="Magma General Insurance">Magma General Insurance</option>
                      <option value="Manipal Cigna">Manipal Cigna</option>
                      <option value="Medsave TPA">Medsave TPA</option>
                      <option value="National">National</option>
                      <option value="Niva Bupa">Niva Bupa</option>
                      <option value="Oriental">Oriental</option>
                      <option value="Reliance Insurance">Reliance Insurance</option>
                      <option value="Royal Sundaram">Royal Sundaram</option>
                      <option value="Safeway TPA">Safeway TPA</option>
                      <option value="SBI">SBI</option>
                      <option value="Star Health">Star Health</option>
                      <option value="Tata AIG">Tata AIG</option>
                      <option value="The New India">The New India</option>
                      <option value="United">United</option>
                      <option value="Universal Sompo">Universal Sompo</option>
                      <option value="other">Other</option>
                   </select>
                   
              <input type="text" name="insurance_company_other" id="insurance_company_other" class="form-control mt-2" placeholder="Enter insurance company name" style="display:none;">
             </td>
                 <td>
                    <label for="invoice_date" class="control-label">Invoice Date<span
                            class="text-danger">*</span></label><br>
                    <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>"
                        class="form-control-static datepicker mb-3" id="invoice_date" readonly required>
                 </td>
                 <td colspan='2' class="ml-2">     
                    <input type="submit" name="submitInvoice" class="btn btn-info mt-3" value="Create & Print Invoice"
                        id="create_invoice_link" onclick="return confirm('Are you sure?')">
                 </td>
            </tr>
             </table>
             </div>
             </div>
            <?php echo form_close(); ?>
            <?php } ?>
                <!--End of No data//-->
                <!--Paid  test invoice listing start//-->
                <!--  test invoice listing end//-->
            </div>
        </div>
    </div>
    <!-- style="border:2px solid; background:#f1f3fa;" -->
    <div class="col-md-12 mt-5 pt-1" >
                    <?php
			if (!empty($serviceBill)) { 
                $isDelete = $this->CI->Patient_model->is_tpa_invoice_softdeleted($c['id']);
                
                ?>
        <h5>Service Invoice Details</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <!-- <input type="checkbox" id="chkAll" /> -->
                <th>UHID</th>
                <th>Amount(₹)</th>
                <th>Invoice Id</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php //echo form_open_multipart('clinic/patient/print_all_service_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <?php
				foreach ($serviceBill as $key => $c) { ?>
            <tr>
                <td><?php echo $c['uhid']; ?></td>
                <td><?php echo $c['amount_with_tax']; ?></td>
                <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                <td>
                    <?php if ($c['status'] == 'cancelled') {
									echo '<span class="text-danger">Cancelled</span>';
								} else { 
                          if(isset($c['order_id']) && !empty($c['order_id'])){?>      
                    <a href="<?php echo site_url('clinic/invoice/service_export/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                       <?php }else{
                        if (!$isDelete) {
                       ?>
                        <a href="<?php echo site_url('clinic/invoice/tpa_service_export/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                    <?php }
                           
                       } 
    
                    } ?>
                      <a href="<?php echo site_url('clinic/patient/edit_bill_tpa/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
                </td>
            </tr>
            <?php if ($c['discount_amount']) { ?>
            <tr>
                <td colspan="5">
                    <h5>Invoice Dicount Details</h5>
            </tr>
            <tr>
                <th>Amount(₹)</th>
                <th>approver_name</th>
                <th>approver_mobile</th>
                <th>approver_role</th>
                <th colspan="2">Remark</th>
            </tr>
            <tr>
                <td><?php echo $c['discount_amount']; ?></td>
                <td><?php echo $c['approver_name']; ?></td>
                <td><?php echo $c['approver_mobile']; ?></td>
                <td><?php echo $c['approver_role']; ?></td>
                <td colspan="2"><?php echo $c['remark']; ?></td>
            </tr>
            <?php } ?>
            <?php } ?>
            <!-- <tr>
                <td><input type="submit" class="btn btn-info" value="Print All"
                        onClick="return patientAllInvoiceConfirm()"></td>
            </tr> -->
            <?php //echo form_close(); ?>
        </table>
        <?php } ?>

        </div>
    <!--End of Data display of Bill Details//-->

    <?php include('confirm_invoice_modal.php'); ?>
    <?php include('confirm_discount_tpa_modal.php'); ?>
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
    
  $('#insurance_company').on('change', function () {
    if ($(this).val() === 'other') {
      $('#insurance_company_other').show().prop('required', true).focus();
    } else {
      $('#insurance_company_other').hide().prop('required', false).val('');
    }
  });


    $('.select_search').select2();
    </script>