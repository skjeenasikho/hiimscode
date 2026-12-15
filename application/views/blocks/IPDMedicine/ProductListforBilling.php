
<table class="table table-striped table-bordered">
    <tr>
        <th>Medicine</small></th>
        <th>HSN</th>
        <th>GST</th>		
        <th>Quantity</th>	
        <th>Rate</th>	
        <th>Discount</th>	
        <th>Amount</th>
        <th>Date</th>		
    </tr>
    <?php
        $productTotalPrice=0;
        $taxSumArray = [];
        if(!empty($productMedicines)){ ?>
            <?= form_open_multipart('admin/patient/print_patient_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank")); ?>
            <?php 
                foreach($productMedicines as $medicine){ ?>
                <tr>
                    <td><?php echo $medicine['medicine_name']; ?></td>
                    <td> <?php echo $medicine['hsn_code']; ?> </td>
                    <td> <?php echo $medicine['gst_rate']; ?> </td>
                    <td> <?php echo $medicine['qty']; ?> </td>
                    <td> <?php echo $medicine['price_with_gst']; ?> </td>
                    <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
                    <td> <?php 
                        if($medicine['medicine_type']=='free'){
                            echo $withoutGSTotal=0;
                        }else{
                        echo $withoutGSTotal=$medicine['total_with_gst'];
                            if(isset($taxSumArray[$medicine['gst_rate']])){
                                $taxSumArray[$medicine['gst_rate']]+=$withoutGSTotal;
                            }
                        }	  
                        ?> 
                    </td>
                    <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>	
                </tr>
                    <?php $productP = $productTotalPrice = $productTotalPrice + $withoutGSTotal;	 
                } ?>
                <tr>
                    <th colspan="6" class="text-right"> Total Amount (₹)</th>
                    <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
                </tr>
                <?php $totalTax=0;  
                foreach($taxSumArray as $gst=>$taxSum){ 
                    if($taxSum>0){
                        $totalGST= $taxSum * ($gst / 100);
                        $totalTax+=$totalGST; ?> 
                        <tr>
                            <td  colspan="6" class="text-center"><strong>Output CGST @<?php echo $gst/2; ?>%</strong></td>
                            <td>
                            <?php  $totalCgst=$totalGST/2; 
                                echo round($totalCgst, 2);
                            ?>
                            </td>
                        </tr>
                        <tr>
                            <td  colspan="6" class="text-center"><strong>Output SGST @<?php echo $gst/2; ?>%</strong></td>
                            <td>
                            <?php  $totalSgst=$totalGST/2; 
                                echo round($totalSgst, 2);
                            ?>
                            </td>
                        </tr>
                <?php }
                } ?>
                <tr>
                    <th colspan="3" class="text-right"> 
                    <?php 
                        $disParams=array('patient_id'=>$patient['id'],'discount_type'=>'product','patient_type'=>'ipd');
                        $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams); 
                        $discount_percentage=$PatientDiscount['discount_percentage']??'';
                        $discount_fixed=$PatientDiscount['discount_fixed']??'';
                        $discount_status=$PatientDiscount['status']??'';
                    ?>
                    <?php if(!empty($discount_status)) { 
                            if($discount_status=='pending' || $discount_status=='cancel'){ 
                            echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
                            }else{
                            echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
                            } 
                    }else{ ?>
                    <?php if(empty($productBill)){ ?>
                    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" data-from="account" data-type="product" id="<?= $patient['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
                    <?php }
                    } 
                    ?>
                    </th>
                    <th colspan="3" class="text-right"> Discount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?>  (₹)</th>
                    <td>
                    <?php if(!empty($discount_percentage)){ 
                            echo $totalPayable= $productTotalPrice * ($discount_percentage / 100);
                            }else{ echo $totalPayable = $discount_fixed; } 
                        ?> 
                    </td>
                </tr>
                <tr>
                    <th colspan="6" class="text-right"> Recieved Amount (₹)</th>
                    <td>
                        <?php if($discount_status=='approved') {
                            if($discount_percentage!='') {  
                                $totalDiscount=  $productTotalPrice * ($discount_percentage / 100);
                            }
                            if($discount_percentage=='' && $discount_fixed!='') {  
                                $totalDiscount= $discount_fixed; 
                            }
                            }else{
                                $totalDiscount=0;
                            }
                        ?> 
                        <?php if($totalDiscount>0){ $totalPayableAmt= $productTotalPrice - $totalDiscount; }else{ $totalPayableAmt=$productTotalPrice; } ?>
                        <input type="hidden" name="payable_amount"  id="payable_amount_product"  value="<?=$totalPayableAmt;?>" class="form-control">
                        <input type="text" name="recieved_amount"  id="recieved_amount_product"  value="<?=$totalPayableAmt;?>" class="form-control">
                    </td>
                </tr>
                <tr>
                    <?php include APPPATH."views/wallet/calculationForPurchase.php"; ?>
                </tr>
                <?php $this->load->view('blocks/mmbDoctorPitch', ['PatientMedicine' => $PatientMedicine]); ?>
                <tr>
                    <?php if(  !$walletPackage || ($outStanding > 0 && !$pendingAmount ) ){
                        $this->load->view('blocks/paymentTrRow', ['previousEntryPermission'=>$userPreviousEntryPermission,'draftInvoice' => 'admin/patient/draft_invoice_medicine/', 'data' => $appointment ]);
                
                    }else{ ?>
                        <input type="hidden" name="payment[payment_mode][]" value="wallet" />
                        <input type="hidden" name="payment[payment_method][]" value="wallet" />
                        <input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
                        <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
                        <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
                        <td  colspan="8" class="text-right">	 
                        <?php 
                            $provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
                            if(!$provide){ ?>
                                    <input type="submit" name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link" onclick="return confirm('Are you sure?')">		
                            <?php }else{
                                noteForInstallment($provide);
                            } ?>
                        </td>
            <?php } ?>
                </tr>
    <?php }else{ ?>
        <tr>
            <th colspan="7" class="text-center">Medicine not available for Billing</th>
        </tr>
    <?php } ?>
    </form>	
</table>    