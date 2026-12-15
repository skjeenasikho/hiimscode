<h5>Non Product Bill Details</h5>
<?php   $segment = segment(2); 
        $type_1 = segment(1);
?>
<div class="row">
    <div class="col-md-12 p-0" style="background: #fff;" >
            <?php echo form_open_multipart("{$type_1}/{$segment}/print_patient_product_bill/".$appointment['id'] ,array("class"=>"form-horizontal formMedicine","target"=>"_blank","id"=>"nonmedicineForm"));  ?>
			<div style="padding:10px">
				<table class="table table-striped table-bordered">
                    <thead>
                        <th>Medicine</th>
                        <th>HSN</th>
                        <th>GST</th>
                        <th>Quantity</th>
                        <th>Unit Price <small>Ind(All tax)</small></th>
                        <th>Discount</th>
                        <th>Amount</th>
                    </thead>
                    <tbody>
                    <?php
                    $productTotalPrice=0;
                    if(!empty($nonProductMedicine)){
                        foreach($nonProductMedicine as $medicine){ 
                            $medicine_priduct_ids[] = $medicine['product_id'];
                            ?>
                            <tr>
                                <td><?php $medicineArr = $this->CI->Medicine_model->get_medicine($medicine['medicine_id']);
                                        echo $medicine['medicine_name']; ?>
                                </td>
                                <td> <?php echo $medicine['hsn_code']; ?> </td>
                                <td> <?php echo $medicine['gst_rate']; ?> </td>
                                <td> <?php echo $medicine['qty']; ?> </td>
                                <td> <?php echo $medicine['price_with_gst']; ?> </td>
                                <td> <?php echo "0%"; ?>  </td>
                                <td>
                                <?php 
                                    echo $withoutGSTotal = $medicine['total_with_gst'];
                                    $productTotalPrice = $productTotalPrice + $withoutGSTotal;
                                ?>
                                </td>
                            </tr>
                        <?php
                        } ?>
                        <tr>
                            <th colspan="6" class="text-right"> Total Amount (₹) </th>
                            <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-right">
                                <?php
                                    $patientTypeDiscount = ($segment == 'patient')?'ipd': 'opd';
                                    $disParams = array('patient_id'=>$appointment['id'],'discount_type'=>'product','patient_type'=> $patientTypeDiscount);
                                    $this->CI->load->model('Patient_model');
                                    $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams);
                                    $discount_percentage=$PatientDiscount['discount_percentage']??'';
                                    $discount_fixed=$PatientDiscount['discount_fixed']??'';
                                    $discount_status=$PatientDiscount['status']??'';
                                
                                    if($productTotalPrice>0) {
                                        if(!empty($discount_status)) {
                                            if($discount_status=='pending' || $discount_status=='cancel'){
                                                echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
                                                if($discount_status == 'pending') {
                                                    echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
                                                }
                                            }else{
                                                echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
                                            }
                                        }else{ 
                                            /*<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" page-type="medicine" data-from="pharma" data-type="product" id="<?=$appointment['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>*/
                                            ?>
                                            <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $appointment['id'], 'patient_discount_type' => 'product', 'total_amount' => $productTotalPrice??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
                                <?php }
                                    }
                                ?>
                            </th>
                            <th colspan="3" class="text-right"> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
                            <td class="discountApply"> <?php 
                                if(!empty($discount_percentage)){  
                                    echo $totalPayable= $productTotalPrice * ($discount_percentage / 100); 
                                }else{ echo $discount_fixed; } ?> 
                            </td>
                        </tr>
                        <tr>
                            <th colspan="6" class="text-right"> Payable Amount (₹)</th>
                            <td id="totalPayable" class="outStanding">
                                <?php 
                                    if($discount_status=='approved') {
                                        if($discount_percentage) {
                                            $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
                                            echo $totalPayable;
                                        }else{
                                            $totalPayable = $productTotalPrice - $discount_fixed;
                                            echo $totalPayable;
                                        }
                                    }else{
                                    $totalPayable = $productTotalPrice;
                                    echo $productTotalPrice;
                                    }
                                ?>
                            </td>
                        </tr>
                            <input type="hidden" name="patient_id" value="<?php echo $appointment['id']; ?>">
                            <tr>
                                <input type="hidden" name="payable_amount"  id="payable_amount"  value="<?=$totalPayable??0;?>" class="form-control">
                                <input type="hidden" name="recieved_amount" id="recieved_amount" value="<?= $totalPayable; ?>" class="form-control" readonly>
                                <input type="hidden" name="isNonMedicine"  id="payable_amount"  value="1" class="form-control">
                            </tr>
                            <tr>
                                <?php 
                                    $this->load->view('blocks/paymentTrRow', ['draftInvoice' => "{$type_1}/{$segment}/draft_invoice_medicine/", 'data' => $appointment, 'discount' => $PatientDiscount,'layout'=>'non_product_medicine' ]);
                                ?>
                        </tr>
                        <?php } ?>
                    </tbody>
				</table>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>