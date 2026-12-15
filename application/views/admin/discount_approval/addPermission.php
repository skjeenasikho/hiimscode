
<div class="modal-dialog modal-dialog-centered" role="document" style="width: 750px;max-width: 750px;">
    <div class="modal-content" id="discountModalContent">
        <form id="permissionDiscountForm" action="<?= base_url('admin/Discount_approval/addPermission') ?>"  method="post">
            <?php crsfToken();
                if(isset($edit)){
                    echo "<input type='hidden' name='id' value='{$edit->id}' />";
                }
            ?>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle"><?= (isset($edit))?'Edit': 'Add' ?> Permission</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        <div class='form-group'>
                            <label>Branch</label>
                            <select class='form-control select2Permission' id="branchPermission" name="branch_id" required>
                                <option value=''>--Select--</option>
                                <?php 
                                    if($branch){
                                        foreach($branch as $key => $value){
                                            $selected = "";
                                            if(isset($edit) && $edit->branch_id == $value['id'] ){
                                                $selected = "selected";
                                            }
                                            echo "<option {$selected} value='{$value['id']}'>{$value['name']}</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class='form-group'>
                            <label>User</label>
                            <select class='form-control select2Permission' id="pharmacistPermission" name="pharma_id" required>
                                <option value=''>--Select--</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row permissionToContainer">
                    <h6 class='col-md-12' style='text-decoration: underline !important;'>First Permission</h6>
                    <div class="col-6 select2Opt">
                        <div class='form-group'>
                            <label>Permission To</label>
                            <select class='form-control select2Permission permissionTo' name="permission_to" required>
                                <option value=''>--Select--</option>
                            </select>
                        </div>
                    </div>
                    <?php /* <div class="col-6">
                        <div class='form-group'>
                            <label>Mobile No.</label>
                            <div class='mobileContainer d-flex'>
                                <input class='form-control' name="mobile_no" value="<?= $edit->mobile_no; ?>" oninput="onlyNumber(this)" required />
                                <input type='hidden' name="tableName" value="<?= $edit->tableName; ?>" />
                                <!-- <button type="button" class='btn btn-success addMore ml-2'><i class="fa fa-plus text-light" aria-hidden="true"></i></button> -->
                            </div>
                        </div>
                    </div> */ ?>
                    <div class="col-6">
                        <div class='form-group'>
                            <label>Email To</label>
                            <div class='mobileContainer d-flex'>
                                <input class='form-control' type="email_to" name="email_to" value="<?= $edit->email_to; ?>" required />
                                <input type='hidden' name="tableName" value="<?= $edit->tableName; ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row permissionToContainer">
                    <h6 class='col-md-12' style='text-decoration: underline !important;'>Second Permission</h6>
                    <div class="col-md-12">
                        <div class="alert alert-warning">
                            Discount approval will be provided by the consulting doctor or their appointed doctor.
                        </div>
                    </div>
                    <?php /* <div class="col-6 select2Opt">
                        <div class='form-group'>
                            <label>Permission To</label>
                            <select class='form-control select2Permission permissionTo' name="final_permission_to" required>
                                <option value=''>--Select--</option>
                            </select>
                        </div>
                    </div> */ ?>
                    <?php /* <div class="col-6">
                        <div class='form-group'>
                            <label>Mobile No.</label>
                            <div class='mobileContainer d-flex'>
                                <input class='form-control' name="final_mobile_no" value="<?= $edit->final_mobile_no; ?>" oninput="onlyNumber(this)" required />
                                <input type='hidden' name="finalTableName" value="<?= $edit->finalTableName; ?>" />
                            </div>
                        </div>
                    </div> */ ?>
                    <?php /*
                    <div class="col-6">
                        <div class='form-group'>
                            <label>Email To</label>
                            <div class='mobileContainer d-flex'>
                                <input class='form-control' type="email" name="final_email_to" value="<?= $edit->final_email_to; ?>" required />
                                <input type='hidden' name="finalTableName" value="<?= $edit->finalTableName; ?>" />
                            </div>
                        </div>
                    </div> */ ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary text-light" id="submitBtn">Save</button>
            </div>
        </form>
    </div>
</div>
<script>
    $('.select2Permission').select2({
        dropdownParent: $('#discountModalContent')
    });
    $('#branchPermission').on('select2:select', function (e) {
        getPharmacistByBranch(e.params.data.id);
    });

    $('.permissionTo').on('select2:select', function (e) {
        console.log('sdfsdf');
        let selectedOption = $(e.target).find(':selected');
        let phoneAttr = selectedOption.attr('data-email');
        let mobileNo = $(this).closest('.permissionToContainer').find('input[name=email_to]')
        if(!mobileNo.length){
            mobileNo = $(this).closest('.permissionToContainer').find('input[name=final_email_to]')
        }
        mobileNo.val('');
        if(typeof phoneAttr !== 'undefined'){
            mobileNo.val(phoneAttr)            
        }

        if (e.target.name == 'permission_to') {
            if (e.params.data.text.includes("Dr.")) {
                $(this).closest('.permissionToContainer').find('input[name=tableName]').val('doctor');
            } else {
                $(this).closest('.permissionToContainer').find('input[name=tableName]').val('users');
            }    
        } else {
            if (e.params.data.text.includes("Dr.")) {
                $(this).closest('.permissionToContainer').find('input[name=finalTableName]').val('doctor');
            } else {
                $(this).closest('.permissionToContainer').find('input[name=finalTableName]').val('users');
            }
        }
    });

    function getPharmacistByBranch(id, pharmaId = '', permissionId = '', finalPermissionId = ''){
        if (typeof id !== 'undefined') {
            $.ajax({
                url: `<?= base_url('admin/Discount_approval/getPharmacistByBranch') ?>`,
                data: { id: id },
                dataType: 'json',
                error: (_error) => console.log(_error),
                success: (data) => {
                    $('#pharmacistPermission').empty().append(new Option('--Select--', '', false, false)).trigger('change');
                    $('select[name=permission_to]').empty().append(new Option('--Select--', '', false, false)).trigger('change');
                    $('select[name=final_permission_to]').empty().append(new Option('--Select--', '', false, false)).trigger('change');
                    <?php if(!isset($edit)) { ?>
                        $('input[name=email_to]').val("");
                        $('input[name=final_email_to]').val("");
                    <?php } ?>

                    if (data.pharmacist) {
                        data.pharmacist.forEach((element) => {
                            let text = `${element.name} (${element.type})`;
                            let selected = false;
                            if(pharmaId == element.id){
                                selected = true;
                            }
                            let option = new Option(text, element.id, false, selected);
                            
                            $('#pharmacistPermission').append(option);
                        });
                        $('#pharmacistPermission').trigger('change');
                    }

                    // Fill permissionTo select2
                    if (data.permissionTo) {
                        data.permissionTo.forEach((element) => {
                            let text = `${element.name} (${element.type})`;
                            let selected = false;
                            if(permissionId == element.id){
                                selected = true;
                            }
                            let option = new Option(text, element.id, false, selected);
                            option.setAttribute("data-email", element.email);
                            $('select[name=permission_to]').append(option);
                        });
                        $('select[name=permission_to]').trigger('change');
                    }

                    // Fill permissionTo2 select2
                    if (data.permissionTo2) {
                        data.permissionTo2.forEach((element) => {
                            let text = `${element.name} (${element.type})`;
                            let selectedFinal = false;
                            if(finalPermissionId == element.id){
                                selectedFinal = true;
                            }
                            let optionFinal = new Option(text, element.id, false, selectedFinal);
                            optionFinal.setAttribute("data-email", element.email);
                            $('select[name=final_permission_to]').append(optionFinal);
                        });
                        $('select[name=final_permission_to]').trigger('change');
                    }
                }
            });
        }
    }


    // document.addEventListener('click', function (e) {
    //     if(e.target.closest('.addMoressss') || e.target.classList.contains('.addMoresss') ){
    //         console.log(e.target.closest('.addMore'));
    //         let branchSelected = document.querySelector('#branchPermission').value
    //         let btn = e.target.closest('.addMore');
    //         console.log(btn, 'btn');
    //         let htmlClone = btn.closest('.permissionToContainer').cloneNode(true);
    //         console.log(htmlClone, 'htmlClone');
    //         let select2Permission = htmlClone.querySelector('.select2Permission');
    //         if(!branchSelected ){
    //             $.toast({
    //                 heading: 'Error',
    //                 text: `Selected All Fields First`,
    //                 hideAfter: false,
    //                 icon: 'error',
    //                 position: 'top-right',
    //                 hideAfter: 3000
    //             })   
    //             return false;
    //         }
    //         let randomId =  Math.floor(Math.random() * 10000000)
    //         let select = Object.assign(document.createElement('select'), {className: 'form-control select2Permission', id: `permission_${randomId}`, name: 'permission_to[]' });
    //         select.required = true;
    //         select.add(Object.assign(new Option("--Select--", "")))
    //         Array.from(select2Permission.children).forEach((element) => {
    //             if(element.value){
    //                 select.add(Object.assign(new Option(element.text, element.value)));
    //             }
    //         })
    //         htmlClone.querySelector('input[name="mobile_no[]"]').value = '';
    //         htmlClone.querySelector('input[name="mobile_no[]"]').style.border = '1px solid #dbdbdb';
    //         if(htmlClone.querySelectorAll('.error')){
    //             htmlClone.querySelectorAll('.error').forEach(function(el) {
    //                 el.remove();
    //             })
    //         }

    //         htmlClone.querySelector('.select2Permission').closest('.form-group').remove();
    //         let formGroup = Object.assign(document.createElement('div'), {className: 'form-group'});
    //         formGroup.append(Object.assign(document.createElement('label'), {innerText: 'Permission To'}));
    //         formGroup.append(select);
    //         htmlClone.querySelector('.select2Opt').append(formGroup);
    //         btn.closest('.permissionToContainer').after(htmlClone);
    //         $(select).select2({dropdownParent: $('.modal-content')});
    //         setTimeout(() => {
    //             btn.classList.remove('addMore', 'btn-success');
    //             btn.classList.add('deleteMore', 'btn-danger');
    //             btn.innerHTML = '<i class="fa fa-trash-o text-light" aria-hidden="true"></i>';
    //         }, 10);
    //     }

    //     if(e.target.closest('.deleteMore') || e.target.classList.contains('deleteMore')){
    //         e.target.closest('.permissionToContainer').remove();
    //     }

    // })

    document.querySelector('#submitBtn').addEventListener('click', function(e){
        e.preventDefault();
        let validate = formValidate(this.closest('form'));
        if(validate !== true){
            this.closest('form').submit();
        }
    });

    if(typeof window.editDiscountPermission !== 'undefined'){
        getPharmacistByBranch(window.editDiscountPermission, `<?= $edit->pharma_id ?>`, `<?= $edit->permission_to ?>`, `<?= $edit->final_permission_to ?>`)
    }


</script>

