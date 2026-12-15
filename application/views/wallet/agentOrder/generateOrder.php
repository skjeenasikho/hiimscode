<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

?>
<?php  $this->load->view('wallet/style'); ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<div class='mb-2'>
    <a href="<?= base_url($_GET['back']) ?>" class="btn btn-info badge-info border-less" >
                <i class="arrow_left" aria-hidden="true"></i>  Back
    </a>

    <button class="badge-success border-less btn btn-success float-right changeSelectedPack "> Select Package </button>
</div>

<?php echo form_open_multipart('wallet/createOrderByAgent/',array("class"=>"form-horizontal", 'id' => 'generateOrderForm')); ?>
<input name="backToWallet" type="hidden" value="<?= $_GET['back'] ?>">
<input name="branch_id" type="hidden" value="<?= getBranch()??'' ;?>">
<input name="doctor_name" type="hidden" value="<?= $patientDetail->doctorName??'' ;?>">	 
<input id="remaning_amount" type="hidden" value="<?= $patientDetail->remaning_amount??'' ;?>">	 
<input id="walletPackAmount" type="hidden" value="<?= $patientDetail->amount??'' ;?>">	 
<input id="discount" type="hidden" value="<?= $patientDetail->discount??'' ;?>">	 
<input id="pending" type="hidden" value="<?= $patientDetail->pending??'' ;?>">	 
<input name="patient_uhid" type="hidden" value="<?= decrypt($_GET['uhid']) ??'' ;?>">	 
<input type="hidden" readonly name="order_type" value="prepaid" class="form-control" required >
<input type="hidden" readonly name="wallet_id" value="<?= $patientWalletId ?>" class="form-control" required >
<div class="card">
   <div class="card-body"> 
        <h5>Patient Details</h5>
        <div class="form-group mt-3"> 
            <div class="row mt-3">
	            <div class="col-md-4"> 
                    <label for="Phone" class="control-label">Phone <span class="text-danger">*</span></label> 
                    <input type="text" name="contact_no" value="<?= $patientDetail->contact_number??'' ?>" class="form-control" id="create_order_phone" 
                        oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required > 
                </div>
	            <div class="col-md-4"> 
                    <label for="patient_type" class="control-label">Patient Type <span class="text-danger">*</span></label>         	   
		            <select name="patient_admit_type" class="form-control" id="patient_admit_type" required>
                        <option value="">--- Select Patient Type ---</option>
                        <option value="opd">OPD</option>
                        <option value="ipd">IPD</option>
                        <option value="day_care">Day Care</option>
		            </select>	   
                </div>
	            <div class="col-md-4">
                    <label for="Phone" class="control-label">Alternate Phone Number</label> 
                    <input type="text" name="alternate_no" value="" class="form-control" id="alternate_phone" /> 
                </div> 
		    </div>		   
            <div class="row  mt-3">  
                <div class="col-md-4">
                    <?php 
                        if($patientDetail->patient){
                            $name = explode(" ",$patientDetail->patient);
                            $firstName = $name[0]??'';
                            $lastName = implode(" ", array_slice($name, 1));
                        }
                    ?>
                    <label for="first_name" class="control-label">Patient First Name <span class="text-danger">*</span></label>          
                        <input type="text" name="customer_fname" value="<?= $firstName??'' ?>" class="form-control" id="first_name" required> 
                </div> 
                <div class="col-md-4">
                    <label for="last_name" class="control-label">Patient Last Name</label>          
                    <input type="text" name="customer_lname" value="<?= $lastName??'' ?>" class="form-control" id="last_name" />        
                </div>
                <div class="col-md-4">
                    <label for="Email" class="control-label">Email</label> 
                    <input type="text" name="email_address" value="<?= $patientDetail->email_address??'' ?>" class="form-control" id="email" /> 
                </div> 
            </div>
            <div class="row  mt-3">          
                <div class="col-md-4">
                    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 
                    <select name="gender" class="form-control" id="gender" required>
                        <option value="">--- Select Gender ---</option>
                        <option value="M" <?= ($patientDetails->gender == 'Male')?'selected':''; ?> >Male</option>
                        <option value="F" <?= ($patientDetails->gender == 'Female')?'selected':''; ?> >Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="age" class="control-label">Age (In Years)</label> 
                    <input type="text" name="age" value="<?= $patientDetail->age??'' ?>" maxlength="3" class="form-control" autocomplete="off" id="patient_age" /> 
                </div>
            </div>
        </div>
   </div>
</div>
<div class="card">
    <div class="card-body"> 
        <h5>Address</h5>
        <div class="row  mt-3">   
            <div class="col-md-4"> 
                <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label> 			
                <input type="text" name="pin_code" value="<?= $patientDetail->pin_code??'' ?>" class="form-control" id="pin_code" required>        
		     </div>
		 <div class="col-md-4"> 
		    <label for="country" class="control-label">Country <span class="text-danger">*</span></label> 	
                <select name="country"  id="patient_country"  class="form-control" required> 
                    <option value="">--Select--</option> 
                    <?php 
                        if( $country ){
                            foreach($country as $value){
                                $select = ( $value->country == $patientDetail->country )?'selected':"";
                                echo "<option value='{$value->country}' data-id='{$value->id}' {$select} >{$value->country}</option>";
                            }
                        }
                    ?>
                </select> 
		   </div>	  
		   <div class="col-md-4"> 
		      <label for="state" class="control-label">State <span class="text-danger">*</span></label> 
               <select name="state" selectedData="<?= $patientDetail->state??'' ?>" id="patient_state"  class="form-control" required> 
			  </select> 		
		   </div>	
         </div>  
		 <div class="row  mt-3">  
            <div class="col-md-4"> 
            <label for="district" class="control-label">City <span class="text-danger">*</span></label> 
                <select name="district"  id="patient_city" selectedData="<?= $patientDetail->city??'' ?>"  class="form-control" required> 
                </select>		  
            </div>
            <div class="col-md-4"> 
                <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label> 
                <select name="tehsil"  id="patient_tehsil"  class="form-control" selectedData="<?= $patientDetail->tehsil??'' ?>"  required>
                </select>		   
            </div>
            <div class="col-md-4"> 
            <label for="area" class="control-label">Area <span class="text-danger">*</span></label> 
            <select name="area_id"  id="patient_area"  class="form-control" selectedData="<?= $patientDetail->area_id??'' ?>" required> 
            </select>		 
            </div>		  
	    </div>	   
        <div class="row mt-3">  
            <div class="col-md-4"> 
                <label for="Address" class="control-label">Address <span class="text-danger">*</span></label>       
                <textarea name="address" class="form-control" id="address" required rows="9" ><?= $patientDetail->address??'' ?></textarea>         
            </div> 
            <div class="col-md-4"> 
                <div class="form-group">
                    <label for="landmark" class="control-label">Landmark</label>       
                    <input type="text" name="landmark" value="<?= $patientDetail->landmark??'' ?>" class="form-control" id="landmark" />         
                </div>
                <div class="form-group">
                    <label for="symptoms" class="control-label">Symptoms</label>       
                    <input type="text" name="symptoms" value="<?php echo $patientDetail->symptoms??'' ?>" class="form-control" id="symptoms" />         
                </div>
                <div class="form-group">
                    <label for="remark" class="control-label">General Remark</label>       
                    <input type="text" name="remark" value="<?= $patientDetail->remark??'' ?>" class="form-control" id="remark" />  
                </div>
            </div>
            <div class="col-md-4"> 
                <div class="form-group">
                    <label for="disposition_remark" class="control-label">Disposition Remark</label>       
                    <input type="text" name="disposition_remark" value="<?= $patientDetail->disposition_remark??'' ?>" class="form-control"             id="disposition_remark" />         
                </div>
                <div class="form-group">
                    <label for="problems" class="control-label">Problems</label>       
                    <input type="text" name="problem" value="<?= $patientDetail->problem??'' ?>" class="form-control" id="problems" />         
                </div>
                <div class="form-group">
                    <label for="delivery_charges" class="control-label">Delivery Charges <span class="text-danger">*</span></label>       
                    <input type="text" name="delivery_charges" value="0" class="form-control" id="delivery_charges" />  
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
   <div class="card-body"> 
        <h5>Medicine</h5>
        <table class="table table-striped table-bordered">
            <thead>
                <th width="45%">Add Medicine</th>
                <th width="15%">QTY</th>
                <th width="15%">Per/Item</th>
                <th width="15%">Price</th>
                <th width="10%"></th>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div id="branch_medicine_list">
                            <select name="medicine_id[]" id="order_medicine_id" class="form-control select_search medicines" onchange="medicineCalculate(this)" >
                                <option value="">---- Select ----</option> 
                                <?php 
                                    if( $medicine ){
                                        foreach($medicine as $value ){
                                                
                                            $qty = 10;
                                            if($value->qty < 10){
                                                $qty = $value->qty;
                                            }
                                            
                                            echo "<option value='{$value->id}' qty='{$qty}' price='{$value->price}' >{$value->name}</option>";
                                        }
                                    }
                                ?>		   
                            </select>
                        </div>		
                    </td>
                    <td>
                        <select name="qty[]" id="order_qty" class="form-control qty" style="width:100px;">
                            <option value="">--Select--</option>
                        </select>
                    </td> 
                    <td>
                        <input name="price[]" class="form-control price" readonly >
                    </td> 
                    <td>
                        <input name="total_price[]" class="form-control totalPrice" readonly>
                    </td> 
                    <td><a href="javascript:;" class="btn btn-success text-center" id="AddMoreMedicine"><i class="fa fa-plus" aria-hidden="true"></i></a></td>		
            </tbody>
            </tr>
        </table>
        <table class="table table-striped">
            <thead>
                <th width="70%"></th>
                <th width="5%"> </th>
                <th width="5%"></th>
                <th width="5%"></th>
                <th width="15%"></th>
            </thead>
            <tbody>
                <tr>
                   <td rowspan="5" class="text-center" ><strong>Wallet Balance </strong>: Rs.<?= $patientDetail->remaning_amount ?> ( <?= number_format($patientDetail->remaning_amount / (1-$patientDetail->discount/100)) ?> ) </td>
                   <td colspan="3" ><strong>Amount </strong></td>
                   <td class="text-left"><span>Rs.</span><span class="amountOrder">0.00</span></td>
                </tr>
                <tr>
                   <td colspan="3"><strong>Discount (<?= $patientDetail->discount ?>%)</strong></td>
                   <td> <span>Rs.</span><span class="discountOrder">0.00</span></td>
                </tr>
                <tr>
                   <td colspan="3"><strong>Delivery Charges</strong></td>
                   <td> <span>Rs.</span><span class="deliiveryCharge">0.00</span></td>
                </tr>
                <tr>
                   <td colspan="3"><strong>Total Amount </strong></td>
                   <td><span>Rs.</span><span class="totalAmountOrder">0.00</span></td>
                </tr>
                <tr id='outstanding'>
                   <td colspan="3"><strong class="text-danger">OutSatnding</strong></td>
                   <td class='text-danger'><span>Rs.</span><span class="outStandingAmount ">0.00</span></td>
                </tr>
            </tbody>
        </table>
        
	</div> 
</div>
<div class="card">
   <div class="card-body"> 
        <div class="paymentDetailsBlock"></div>
        <div class="col-sm-offset-12 col-sm-12">
            <button type="submit" class="btn btn-success float-right text-light" id="btn_review_order">Review Order</button>
        </div>
    </div>
</div>

<?php echo form_close(); ?>

<?php $this->load->view('wallet/modal/agentSelectPackage'); ?>

<?php 
    if( !$isSelectedpack ){ ?>
        <script>
            $(document).ready(function(){
                $('#selectedPopupModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#selectedPopupModal').modal('show');
            })
        </script>
<?php } ?>

<?php ob_start(); ?>
<?php include APPPATH . 'views/wallet/agentOrder/paymentInfo.php'; ?>
<?php $content = ob_get_clean(); ?>

<script>

    $(document).on('click', '.changeSelectedPack', function(){
        $('#selectedPopupModal').modal({
                    backdrop: true,
                    keyboard: true
        });
        $('#selectedPopupModal').modal('show');
    })

    $(document).ready(function(){
        let country = $('select[name=country]').children('option:selected').data('id');
        stateByCountry(country);
        
        setTimeout(function(){
            let state = $('select[name=state]').children('option:selected').data('id');
            districtByState(state);
        },1000)
        setTimeout(function(){
            let district = $('select[name=district]').children('option:selected').data('id');
            tehsilByDistrict(district);
        },1200)
        setTimeout(function(){
            let tehsil = $('select[name=tehsil]').children('option:selected').data('id');
            areaByTehsil(tehsil);
        },1400)
        
    })

    $(document).on('change','select[name=country]',function(){
        let country = $(this).children('option:selected').data('data-id');
        stateByCountry(country);
    });

    const stateByCountry = (country) => {
        if( country ){
            let selected = $('select[name=state]').attr('selectedData');
            $.ajax({
                url: `<?= base_url('wallet/stateByCountry') ?>`,
                method: 'GET',
                data: {id: country, selected: selected},
                error: (error) => console.log(error),
                success: (result) => {
                    $('select[name=state]').html(result)
                }
            })
        }
    }

    const districtByState = (id) => {
        if( id ){
            let selected = $('select[name=district]').attr('selectedData');
            console.log(selected);
            $.ajax({
                url: `<?= base_url('wallet/districtByState') ?>`,
                method: 'GET',
                data: {id: id, selected: selected},
                error: (error) => console.log(error),
                success: (result) => {
                    $('select[name=district]').html(result)
                }
            })
        }
    }

    const tehsilByDistrict = (id) => {
        if( id ){
            let selected = $('select[name=tehsil]').attr('selectedData');
            $.ajax({
                url: `<?= base_url('wallet/tehsilByDistrict') ?>`,
                method: 'GET',
                data: {id: id, selected: selected},
                error: (error) => console.log(error),
                success: (result) => {
                    $('select[name=tehsil]').html(result)
                }
            })
        }
    }

    const areaByTehsil = (id) => {
        if( id ){
            let selected = $('select[name=area_id]').attr('selectedData');
            $.ajax({
                url: `<?= base_url('wallet/areaByTehsil') ?>`,
                method: 'GET',
                data: {id: id, selected: selected},
                error: (error) => console.log(error),
                success: (result) => {
                    $('select[name=area_id]').html(result)
                }
            })
        }
    }

    $(document).on('change', '.qty', function(){
        let qty = $(this).children('option:selected').val();
        let siblingTd = $(this).parent('td').siblings('td');
        let price = siblingTd.children('.price').val();
        let totalPrice = qty * price;
        siblingTd.children('.totalPrice').val(totalPrice);
        calculateAmount();
    
    })

    $('.select_search').select2();
    $(document).on('click', '#AddMoreMedicine', function(){
        let htmlClone = $(this).closest('tr').clone();
        htmlClone.find('input').val('');
        htmlClone.find('#AddMoreMedicine').parent().html(`<a href='javascript:;' class='deleteMedicine action-icon'>
        <i class='fa fa-trash' aria-hidden='true'></i></a>`);
        let medicines = $('#order_medicine_id').clone();
        medicines.removeClass('select2-hidden-accessible');

        htmlClone.find('#branch_medicine_list').html('');
        htmlClone.find('#branch_medicine_list').html(medicines);
        $(this).closest('tbody').append(htmlClone);
        medicines.select2();
    })

    const medicineCalculate = (element) => {
        let calculationImplement = true;
        let currentSelection = element
        let optionVal = $(element).children('option:selected').val();
        $('.medicines').each(function(){
            if( this !== currentSelection ){
                if($(this).children('option:selected').val() == optionVal ){
                    Swal.fire("Product already added. Please try anoyher", "", "info");
                    calculationImplement = false;
                }
            }
        })
        if( !calculationImplement ){
            $(element).children('option:selected').prop('selected', false);
            return false;
        }
        let qty = $(element).children('option:selected').attr('qty');
        let price = $(element).children('option:selected').attr('price');
        let option = "<option value=''>--Select--</option>";
        if( qty > 0 ){
            for(let i=1; i <= qty; i++ ){
                option += `<option value='${i}'>${i}</option>`;
            }
        }
        $(element).closest('tr').find('.qty').html(option);
        $(element).closest('tr').find('.price').val(price);
        $(element).closest('tr').find('.totalPrice').val('');
        calculateAmount();
    }



    $(document).on( 'click', '.deleteMedicine', function(){
        $(this).closest('tr').remove();
        calculateAmount();
    })

    const calculateAmount = () => {
        let sum = 0;
        $('.totalPrice').each(function(){
            sum += parseFloat($(this).val()) || 0;
        })
        $('.amountOrder').text(sum.toFixed(2));
        
        // wallet details start
        let pending = $('#pending').val();
        let walletPackAmount = $('#walletPackAmount').val();
        let remaningAmount = $('#remaning_amount').val();
        let discountPercent = $('#discount').val();
        let charges = 0;


        // wallet details end
            
        let discount = (sum * discountPercent/100);
        $('.discountOrder').text(discount.toFixed(2));
        
        if( isNaN(charges) || charges == '' ){
            charges = 0;    
        }
        
        let totalAmount = ( parseFloat(sum - discount) + parseFloat(charges) ).toFixed(2);


        $('.totalAmountOrder').text(totalAmount);
        $('.paymentDetailsBlock').html('');
        $('.outStandingAmount').text((0).toFixed(2));
        if( pending > 0 ){
            let amountHold = ((walletPackAmount * 20/100) * 20/100);
            if( ( parseFloat(remaningAmount) - parseFloat(totalAmount)) < parseFloat(amountHold) ){
                Swal.fire({
                    icon: "error",
                    title: "Order Limit Exceeded",
                    text: `You have insufficient balance in your wallet for this order. Kindly deposit the remaining balance. or you can take the medicine upto Rs.${remaningAmount - amountHold}`,
                    confirmButtonColor: '#DD6B55',

                });
                
                $('#btn_review_order').addClass('d-none');
            }else{
                $('#btn_review_order').removeClass('d-none');
            }
        }else if( parseFloat(totalAmount) > parseFloat(remaningAmount) ){

                let walletWithoutDiscount = remaningAmount/(1 - discountPercent/100 );
                let existDiscount = walletWithoutDiscount - remaningAmount;

                $('.totalAmountOrder').text((sum - existDiscount).toFixed(2));

                $('.outStandingAmount').text((sum - walletWithoutDiscount).toFixed(2));

                
                $('.discountOrder').text(existDiscount.toFixed(2));
                
                $('.paymentDetailsBlock').html(`<?= $content ?>`);
                $('#btn_review_order').removeClass('d-none');
                $("input[name='payment[amount][]']").val((sum - walletWithoutDiscount).toFixed(2));
        }else{
            $('#btn_review_order').removeClass('d-none'); 
        }
    }

    $("#generateOrderForm").validate({
        submitHandler: function(form) {
            $(form).submit();
        }
    });

    // $(document).on('keyup', 'input[name=delivery_charges]', function(){
    //     let charge = parseFloat($(this).val());
    //     if( isNaN(charge) ){
    //         charge = 0;
    //     }
    //     $('.deliiveryCharge').text(charge.toFixed(2));
    //     //calculateAmount()
    // })

</script>
<?php $this->load->view('wallet/script'); ?>
