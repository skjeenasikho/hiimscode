<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js" integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://admin.hiims.in/public/riktheme/js/default-assets/jquery.datatables.min.js"></script>
<script src="https://admin.hiims.in/public/riktheme/js/default-assets/datatables.bootstrap4.js"></script>
<script src="https://admin.hiims.in/public/riktheme/js/default-assets/datatable-responsive.min.js"></script>



<?php $ci = &get_instance(); ?>
<script>
    const csrfName = `<?= $ci->security->get_csrf_token_name() ?>`;
    const csrfHash = `<?= $ci->security->get_csrf_hash() ?>`;
    const baseUrl = `<?= base_url('/'); ?>`;

    $(document).on('change','#package',function(){
        
        $('.danger.error').remove();
        $('#addDeliveryCharge').parent().show();
        $('.installmentSelection').addClass('d-none');
        $('#installment').prop('required', false)
        $('input[name=pending]').val(0);

        $(this).parent().find('.discountBenefit').remove()
        let { totalamount, discountbenifit, amount, discount, installment, campaign, installment_number, sanklp_type, min, max, benefit } = $("#package option:selected").data();

        $('#totalamount').val(totalamount);
        $('#amount').val(amount);
        if (amount <= 0) { $('.amount-display').hide().text(''); } else { amountInWords(amount, '.amount-display'); }
        $('.amountFirstHalf').val(amount);

        $('#discount').val(benefit);
        $('input[name=sanklp_type]').val(sanklp_type);

        let discount_rs = (totalamount * discount) / 100;
        $('#discount_rs').val(discount_rs.toFixed(2));


        if (discountbenifit !== undefined) {
            console.log(discountbenifit);
            let htmlBenefit = `<p class='discountBenefit alert-warning m-1 p-1'>${discountbenifit}</p>`;
            $(this).parent().append(htmlBenefit);
        }

        $('.campaignField').toggleClass('d-none', !campaign);
        $('#amount').prop('readonly', ( (installment != '1' && sanklp_type != 'advance' ) && (min == 0 && benefit == 0) )?true: false );

        if (sanklp_type == 'mmb' ) {
            $('.cgmInstall').removeClass('d-none');
        } else {
            $('.cgmInstall').addClass('d-none');
        }

        if( sanklp_type == 'advance' ){
            $('#addDeliveryCharge').parent().hide();
        }

    })

    $(document).on('change', '#installment', function(){
        let selectedAmount = $("#package option:selected").data('amount');
        let installment = $(this).children('option:selected').val();
        $('input[name=amount]').val(Math.round(selectedAmount/installment))

    })

    $(document).on('keyup','input[name=amount]',function(){
        $(this).closest('.form-group').find('.danger').remove();
        let amount = $(this).val();
        let selectedAmount = $("#package option:selected").data('amount');
        let installmentNumber = $("#package option:selected").data('installment_number');
        let sanklp_type = $("#package option:selected").data('sanklp_type');
        let discount = $("#package option:selected").data('discount');
        let {min , max , benefit} = $("#package option:selected").data();

        let packageId = $("#package option:selected").val();

        if(benefit !== null){
            let discount_rs = (amount * benefit) / 100;
            $('#discount_rs').val(discount_rs.toFixed(2));
        }


        if( amount > selectedAmount && sanklp_type != 'advance' && min == 0 ){
            $(this).val(selectedAmount);
            amount = selectedAmount;
        }
        let maxAmount = 0;
        let msg = "";
        if( sanklp_type !== 'mmb' && sanklp_type !== 'mmb-non' ){
            if(min > 0){
                var minimumAmount = min;
                maxAmount = max;
                let maxMessage = max
                if(!max){
                    maxMessage = `${minimumAmount} +`;
                }
                msg =  `<span class="danger error">This offer is valid only for payments between Rs.${minimumAmount} and Rs.${maxMessage}.</span>`
            }else{
                var minimumAmount = (selectedAmount * 20)/100;
                if( installmentNumber > 0 ){
                    minimumAmount = (selectedAmount / installmentNumber);
                }
                msg = `<span class="danger error">Minimum Rs.${minimumAmount} Amount Paid.</span>`;
            }
        }else{
            if(sanklp_type == 'mmb'){
                var minimumAmount = `<?= (_allSession('group_id') == VOPDGROUPID)?15000:15000 ?>`;
                msg = `<span class="danger error">Minimum Rs.${minimumAmount} Amount Paid.</span>`;
            }else{
                var minimumAmount = 12000;
                msg = `<span class="danger error">Minimum Rs.${minimumAmount} Amount Paid.</span>`;
            }

        }

        $(this).closest('.form-group').append(msg)
        if(min > 0 ){
            if(amount >= minimumAmount ){
                let totalAmt =   (parseInt(amount)/ (1-discount/100)).toFixed(2);
                $('#totalamount').val(totalAmt);
                if(max > 0 && maxAmount >= amount ){
                    $(this).closest('.form-group').find('.danger').remove();
                }else if(!max){
                    $(this).closest('.form-group').find('.danger').remove();
                }
            }
        }else if( amount >= minimumAmount  ){
            $(this).closest('.form-group').find('.danger').remove();
        }

        if( sanklp_type != 'advance' && min == 0 ){
            $('.installmentOption').removeClass('d-none');
            $('input[name=pending]').val(selectedAmount - amount);
        }

    })

    function validate(evt) {
        var theEvent = evt || window.event;
        if (theEvent.type === 'paste') {
            key = event.clipboardData.getData('text/plain');
        } else {
            var key = theEvent.keyCode || theEvent.which;
            key = String.fromCharCode(key);
        }
        var regex = /[0-9]|\./;
        if( !regex.test(key) ) {
            theEvent.returnValue = false;
            if(theEvent.preventDefault) theEvent.preventDefault();
        }
    }

    $(document).on('change','.payment_method',function(){
        let thisOption = $(this);
        $(this).siblings('.otherContainer').addClass('d-none')
        let inputOther = $(this).siblings('.otherContainer').children('input');
        inputOther.prop('required',false);
        if( $(thisOption).val() == 'Other' ){
            $(this).siblings('.otherContainer').removeClass('d-none')
            inputOther.prop('required',true);
        }
    });

    // $('#patient-wallent-package').DataTable({
    //     "ordering": false,
    //     "dom": 'rtip'
    // });
    $('#patient-wallent-history').DataTable();


    
    const editWalletPackage = (data) => {

        let result = JSON.parse(data);
        $('#walletEditCenter').find('#package').val(result.pwp_id)
        $('#walletEditCenter').find('#discount_rs').val(( result.totalamount - result.amount ))
        $('#walletEditCenter').find('#discount').val(result.discount)
        $('#walletEditCenter').find('#payment_method').val(result.payment_method)
        $('#walletEditCenter').find('#other_payment').val(result?.other_payment)
        $('#walletEditCenter').find('#totalamount').val(result.totalamount)
        $('#walletEditCenter').find('#amount').val(result.amount)
        $('#walletEditCenter').modal('show');
        
        if( result.payment_image ){
            $('#walletEditCenter').find('.picture__image_edit').html(`<img src='<?= base_url('${result.payment_image}') ?>' >`);
        }

        let dateExpire = new Date(result.expire);
        let months = dateExpire.getMonth() + 1;
        let date = dateExpire.getDate();
        if( months < 10 ){
            months = `0${months}`
        }
        if( date < 10 ){
            date = `0${date}`
        }
        let createDate = `${months}/${date}/${dateExpire.getFullYear()}`;
        $("#datepicker").val(createDate);
    }

    $( "#datepicker" ).datepicker()
    
    $(document).on('change','#payment-method', function(){
        let type = $('#payment-method option:selected').val();
        $('.payment-mode').addClass('d-none');
        if( type == 'online' ){
            $('.payment-mode').removeClass('d-none');
        }
        
    })

    $(document).on('change', '#installmentPaid', function(){
        let installment = $(this).val();
        let paidamount            = $('input[name=packamount]').val();
        let installmentNumber     = $('input[name=installment_number]').val();
        let installmentAmount = (paidamount/installmentNumber)
        $('input[name=paidAmount]').val(Math.round(installmentAmount*installment))
    })

    $(document).on('blur', 'input[name=depositAmount]', function () {
        let depositAmount = parseInt($(this).val());
        let { amount, totalInstallment, pending, sanklp_type, totalInstalmentPaid } = JSON.parse($('#jsonData').val());

        if (totalInstallment > 0 ) {
            let colAuto = $(this).closest('.col-auto');
            colAuto.find('input').removeClass('errorInputBorder');
            colAuto.find('.error').remove();
            let minimumAmount = parseInt(amount / totalInstallment);
            if ((minimumAmount > pending && pending > depositAmount && (sanklp_type !== 'mmb' && sanklp_type !== 'mmb-non'  ) ) || (pending != depositAmount &&  totalInstalmentPaid == (totalInstallment - 1) ) ) {
                colAuto.find('input').addClass('errorInputBorder')
                    .end().append(`<label class='error'>Please make the whole pending payment.</label>`);
            } else if (minimumAmount < pending && minimumAmount > depositAmount) {
                if(sanklp_type != 'mmb' && sanklp_type !== 'mmb-non' ){
                    let msg = `<label class='error'>Kindly pay a minimum of Rs. ${minimumAmount}</label>`;
                    colAuto.find('input').addClass('errorInputBorder')
                        .end().append(msg);
                }
            }
        }

        if (depositAmount > pending) {
            $(this).val(pending);
            $('input[name=dueAmount]').val('');
        } else {
            $('input[name=dueAmount]').val(pending - depositAmount);
        }
    });

    $(document).on('click', '#depositSubmitBtn', function(e){
        e.preventDefault();
        if (!$("#depositPendingAmount .error").length) {
            $("#depositPendingAmount").submit();
        }
    });

    $(document).on('click','.customPopup', function(){
        var oldIcon = $(this).html();
        var currentThis = this;
        if( $(this).hasClass('dropdown-item') ){
            oldIcon = '<i class="fa fa-ellipsis-v"></i>';
            currentThis =$(this).closest('.dropdown-menu').siblings('.ellipsisButton');
        }
        
        let loader = `<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>`
        let {url, id, uhid, appointment_id, patient_type} = $(this).data();
        $.ajax({
            url:`<?= base_url('/') ?>${url}`,
            method: 'GET',
            data: { id: id, uhid: uhid, appointment_id: appointment_id, patient_type: patient_type },
            context: currentThis,
            beforeSend: function(){
                $(currentThis).html(loader)
            },
            complete: function(){
                $(currentThis).html(oldIcon)
            },
            error: (error) => console.log( error ),
            success: (html) => {
                $('#bootstrapPopup').html(html);
                $('#bootstrapPopup').modal({
                    backdrop: 'static',
                    keyboard: false
                });
            }

        })
    })
    
    $(document).on('click','.returnByDeveloper', function(){
        var orderId = $(this).attr('orderid');
        Swal.fire({
            title: "Why do you want to return this medicine?",
            input: "text",
            inputAttributes: {
                autocapitalize: "off"
            },
            showCancelButton: true,
            confirmButtonText: "Return",
            showLoaderOnConfirm: true,
            customClass: {
                popup: 'returnByDevelopers'
            },
            preConfirm: async (inputValue) => {
                try {
                    const response = await fetch(`${baseUrl}wallet/returnMedicine`, {
                        method: 'POST',
                        // headers: { 'Content-Type': 'application/json'},
                        body: JSON.stringify({orderId: orderId, remarks: inputValue}),
                    }).then((response) => {
                        return response.json(); 
                    }).then((result) => {
                        if( !result.status && !result.ok ){
                            return Swal.showValidationMessage(`Return Message is Required.`);
                        }else{
                            let swalIcon = "";
                            if( !result.status ){
                                swalIcon = "error";
                            }else{
                                swalIcon = "success";
                            }
                            Swal.fire({
                                position: "center",
                                icon: swalIcon,
                                title: result.msg,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            setTimeout(function(){
                                location.reload();
                            }, 1600);
                        }

                    });
                } catch (error) {
                    Swal.showValidationMessage(`
                        Request failed: ${error}
                    `);
                }
            },
            allowOutsideClick: () => !Swal.isLoading()
            });
    })




    /*  js script for image  */
    
    let inputFile = document.querySelector("#picture__input");
    let pictureImage = document.querySelector(".picture__image");
    let pictureImageTxt = "Choose payment image if used any UPI";
    
    if( pictureImage ){
        pictureImage.innerHTML = pictureImageTxt;
    }

    if( inputFile ){
        inputFile.addEventListener("change", function (e) {
            let inputTarget = e.target.files.length + (e.target.files.length > 1 ? ' images uploded.': ' image uploded.');
            pictureImage.innerHTML = inputTarget;       
        });
    }

    // let inputFile = document.querySelector("#picture__input");
    // let pictureImage = document.querySelector(".picture__image");
    // let pictureImageTxt = "Choose payment image if used any UPI";
    
    // if( pictureImage ){
    //     pictureImage.innerHTML = pictureImageTxt;
    // }

    // if( inputFile ){
    //     inputFile.addEventListener("change", function (e) {
    //         let inputTarget = e.target;
    //         let file = inputTarget.files[0];
    //         if (file) {
    //             let reader = new FileReader();
    //             reader.addEventListener("load", function (e) {
    //                 let readerTarget = e.target;
    //                 let img = document.createElement("img");
    //                 img.src = readerTarget.result;
    //                 img.classList.add("picture__img");
    //                 pictureImage.innerHTML = "";
    //                 pictureImage.appendChild(img);
    //             });

    //             reader.readAsDataURL(file);
    //         } else {
    //             pictureImage.innerHTML = pictureImageTxt;
    //         }
    //     });
    // }


    // let inputFileEdit = document.querySelector("#picture__input_edit");
    // let pictureImageEdit = document.querySelector(".picture__image_edit");
    // let pictureImageTxtEdit = "Choose payment image if used any UPI";
    // if(pictureImageEdit){
    //     pictureImageEdit.innerHTML = pictureImageTxtEdit;
    // }

    // if(inputFileEdit){
    //     inputFileEdit.addEventListener("change", function (e) {
    //         let inputTarget = e.target;
    //         let file = inputTarget.files[0];
    //         if (file) {
    //             let readerEdit = new FileReader();
    //             readerEdit.addEventListener("load", function (e) {
    //                 let readerTarget = e.target;
    //                 let img = document.createElement("img");
    //                 img.src = readerTarget.result;
    //                 img.classList.add("picture__image_edit");
    //                 pictureImageEdit.innerHTML = "";
    //                 pictureImageEdit.appendChild(img);
    //             });
    //             readerEdit.readAsDataURL(file);
    //         } else {
    //             pictureImageEdit.innerHTML = pictureImageTxtEdit;
    //         }
    //     });
    // }


    $("#pin_code").on('keyup', function() {
		var pinCode = $("#pin_code").val();
        if(pinCode.length==6){
            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
                type: "get",
                dataType: "json",
                data: {pinCode:pinCode, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                success: function (response) {
                    if(response){
                        var state=response['area'][0]['state_name'];
                        var district_name=response['area'][0]['districts_name'];
                        var tehsil_name=response['area'][0]['tehsil_name'];
                        $('#patient_state').val(state).prop('selected', true);

                        $("#patient_city").html("<option value=''>--Select--</option>");
                        var arraylen = response['districts'].length;
                        for( var i = 0; i<arraylen; i++){
                            var city_name = response['districts'][i]['name'];
                            var city_id = response['districts'][i]['id'];
                            $("#patient_city").append("<option value='"+city_name+"' data-id='"+city_id+"'>"+city_name+"</option>");
                        }
                        $('#patient_city').val(district_name).prop('selected', true);

                        $("#patient_tehsil").html("<option value=''>--Select--</option>");
                        var arraylen = response['tehsil'].length;
                        for( var i = 0; i<arraylen; i++){
                            var tehName = response['tehsil'][i]['name'];
                            var tehId = response['tehsil'][i]['id'];
                            $("#patient_tehsil").append("<option value='"+tehName+"' data-id='"+tehId+"'>"+tehName+"</option>");
                        }
                        $('#patient_tehsil').val(tehsil_name).prop('selected', true);

                        $("#patient_area").html("<option value=''>--Select--</option>");
                        var arraylen = response['area'].length;
                        for( var i = 0; i<arraylen; i++){
                            var areaName = response['area'][i]['name'];
                            var areaId = response['area'][i]['id'];
                            $("#patient_area").append("<option value='"+areaId+"' data-id='"+areaName+"'>"+areaName+'('+areaId+')'+"</option>");
                        }
                    }else{
                        $('#patient_state').val();
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        }
    });

    $(document).on('change', '.walletPackageCheck', function(){
        $('.walletPackageCheck').prop('checked', false);
        $(this).prop('checked', true);
        $('.walletPackageCheck').closest('tr').css({'background': '#fff'});
        $('.selected-body').html('');
        let id = $(this).val();
        if($(this).is(':checked')){
            $(this).closest('tr').css({'background': '#EFEFEF'});
            $(this).closest('table').siblings('.selected-body').html(`<button type='button' class='btn transparentBtn customPopup' id='walletRefundModal' 
                    data-url='wallet/refundAmountView'  data-id='${id}'>Refund </button>
                    <button type='button' class='btn transparentBtn customPopup' id='walletSelfTransfer' 
                    data-url='wallet/selfTransfer'  data-id='${id}'>Self Transfer </button>
                    <button type='button' class='btn transparentBtn clearChecked'>Clear </button>
            `);
        }
    });

    $(document).on('change', '.orderCheckBox', function(){
        $('.orderCheckBox').prop('checked', false);
        $(this).prop('checked', true);
        $('.orderCheckBox').closest('tr').css({'background': '#fff'});
        $('.selected-body-order').html('');
        let id = $(this).val();
        if($(this).is(':checked')){
            $(this).closest('tr').css({'background': '#EFEFEF'});
            $('.selected-body-order').html(`<button type='button' class='btn transparentBtn returnByDeveloper'>Refund</button>
                    <button type='button' class='btn transparentBtn clearChecked'>Clear</button>
            `);
        }
    });

    
    $(document).on('click', '.clearChecked', function(){
        let checkBox = $(this).closest('.patientDetails').find('input[type=checkbox]');
        checkBox.prop('checked', false);
        checkBox.closest('tr').css({'background': '#fff'});
        $(this).parent('div').html('');
    });

    $(document).on('mouseenter', '.packageRow', function(){
        $('.packageAction').css({'visibility': 'hidden'});
        $(this).find('.packageAction').css({'visibility': 'visible'})
    })

    $(document).on('mouseleave', '.packageRow', function(){
        $('.packageAction').css({'visibility': 'hidden'});
    })
    
    $(document).on('click', '.printPackageSlip', function(){
        $(this).parent('form').submit();
    })



</script>