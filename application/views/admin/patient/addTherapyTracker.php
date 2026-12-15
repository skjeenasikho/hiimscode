<style>
    .daterangepicker .calendar-table {
        display: none !important;
    }
    .bgDisabled{
        background: #ececec;opacity: .5;width: 99%;height: 107%;z-index: 1;margin-left: 4px;
    }
    .btn:focus, input:focus, select:focus, textarea:focus{
        box-shadow: 0 0 0 3px #fff, 0 0 3px 5px #a8a8a8 !important;
        outline: 2px dotted transparent !important;
        outline-offset: 2px !important;
    }
</style>
<?php 
    $isEdit = !empty($edit[0]); 
    $row = $isEdit ? $edit[0] : [];
?>
<div class="modal-dialog modal-dialog-centered modal-lg" role="document" id='addTherapyTraker'>
    <div class="modal-content">
        <form action="<?= base_url("admin/patient/addTherapyTraker") ?>" method="POST">
            <?php crsfToken(); ?>
            <div class="modal-header">
                <h5 class="modal-title"><?= $isEdit ? "Edit Therapy" : "Add Therapy" ?></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class='row'>
                    <div class='col'>
                        <label>Patient UHID<span class="text-danger">*</span></label>
                        <input class="form-control" 
                               name='uhid' 
                               id="patientUhid" 
                               placeholder="Search.." 
                               value="<?= $row['uhid'] ?? '' ?>" 
                               required <?= (isset($row['uhid'])) ? 'readonly':'' ?> >
                        <input type="hidden" id="doctor_id" name="doctor_id" value="<?= $row['doctor_id'] ?? '' ?>">
                        <input type="hidden" id="patient_id" name="patient_id" value="<?= $row['patient_id'] ?? '' ?>">
                        <?php if($isEdit){
                            echo "<input type='hidden' name='id' value='{$row['id']}'>";
                        }
                        ?>
                    </div>
                    <div class='col'>
                        <label>Patient Name<span class="text-danger">*</span></label>
                        <input class="form-control" id="name" readonly value="<?= $row['patient'] ?? '' ?>" required>
                    </div>
                </div>
                <div class='row' id='error'></div>
                <div class='row therapyContainer mt-2 position-relative'>
                    <div id='bgDisabled' class='<?= (!$isEdit)?'bgDisabled':'' ?> position-absolute'></div>
                    <div class='col-md-6'>
                        <label>Therapy<span class="text-danger">*</span></label>
                        <select class='form-control select2Therapy' required name='therapy_id'>
                            <option value=''>--Select--</option>
                            <?php 
                                if($therapy){
                                    foreach($therapy as $key => $value){
                                        $selected = ($row['service_id'] ?? '') == $value['id'] ? "selected" : "";
                                        echo "<option value='{$value['id']}' data-duration='{$value['duration']}' $selected>{$value['name']} (₹{$value['price']})</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class='col-md-6'>
                        <label>Therapist<span class="text-danger">*</span></label>
                        <select class='form-control' required name='therapist_id'>
                            <option value=''>--Select--</option>
                            <?php 
                                if($therapist){
                                    foreach($therapist as $key => $value){
                                        $selected = ($row['therapist_id'] ?? '') == $value['id'] ? "selected" : "";
                                        echo "<option value='{$value['id']}' $selected>{$value['name']}</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class='col-md-6 mt-2'>
                        <label>Start Time<span class="text-danger">*</span></label>
                        <input name='start_time' class='form-control' 
                                value="<?= !empty($row['time_slot']) ? date('h:i A', strtotime($row['time_slot'])) : '' ?>" 
                                end_time="<?= $row['service_id'] ? ($row['duration'] ?? 0) : '' ?>" 
                                required readonly>
                    </div>
                    <div class='col-md-6 mt-2'>
                        <label>End Time<span class="text-danger">*</span></label>
                        <select class='form-control' name='end_time' required>
                            <option value=''>--Select--</option>
                            <?php 
                                
                            ?>
                            <?php if($isEdit){ 
                                    $endTime = !empty($row['end_time'])? 
                                        date('Y-m-d H:i', strtotime($row['end_time'])) 
                                        : date('Y-m-d H:i', strtotime($row['time_slot'] . " +{$row['duration']} minutes"));

                                    $date1 = new DateTime($row['time_slot']);
                                    $date2 = new DateTime($endTime);

                                    $diffInSeconds = $date2->getTimestamp() - $date1->getTimestamp();
                                    $diffInMinutes = floor($diffInSeconds / 60);
                                    

                                    for($i = 10; $i <= 60; $i+=5){
                                        $selected = ($diffInMinutes == $i)?'selected': '';
                                        $timeMin = date('h:i A', strtotime("{$row['time_slot']} +{$i} minutes"));
                                        echo "<option {$selected} value='{$i}'>{$i} Min ($timeMin)</option>";
                                    }

                                ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class='col-md-6 mt-2'>
                        <?php 
                        ?>
                        <label>Therapy Room<span class="text-danger">*</span></label>
                        <select class='form-control' id='therapyRoom' name='room' required <?= ($isEdit && !empty($row['room']))?'onmousedown="return false;" readonly':'' ?> >
                            <?php 
                                if($isEdit){
                                    echo "<option value=''>--Select--</option>";
                                    foreach($room as $value){
                                        $selected = ($value->id == $row['room'])?'selected': '';
                                        echo "<option {$selected} value='{$value->id}'>{$value->room_number}</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <?php if($isEdit){ ?>
                    <div class='col-md-6 mt-2'>
                        <label>Status</label>
                        <select name='status' class='form-control'>
                            <option value='pending'>Pending</option>
                            <option value='completed'>Complete</option>
                        </select>
                    </div>
                    <?php } ?>
                    <div class='col-md-12 mt-2'>
                        <label>Remarks</label>
                        <textarea name='remark' class='form-control' oninput="onlyAlphaAndNumber(this)"><?= $row['doctor_remark'] ?? '' ?></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <?php 
                    if(!$isEdit){
                        echo '<button type="button" class="btn btn-success text-light mr-auto" id="saveAndNext">Save & New</button>';
                    }
                ?>
                <button type="button" class="btn btn-secondary text-light" id='closed'  data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary text-light"><?= $isEdit ? "Update" : "Submit" ?></button>
            </div>
        </form>
    </div>
</div>
<script>

    $(document).ready(function(){
        if(!document.querySelector('[name="id"]')){
            $('.therapyContainer').find('input, select, textarea').attr({ tabindex: -1, disabled: true });
        }
    })

    $('.select2Therapy').select2({
        dropdownParent: $('#bootstrapPopup')
    });
    $(function () {
        let startInput = $('input[name="start_time"]');
        startInput.daterangepicker({
            singleDatePicker: true,
            timePicker: true,
            timePicker24Hour: false,
            timePickerSeconds: false,
            startDate: moment().startOf('day'),
            autoUpdateInput: false,
            locale: {
                format: 'hh:mm A'
            },
            parentEl: '#bootstrapPopup'
        });
        startInput.on('apply.daterangepicker', function (ev, picker) {
            let endTime = parseInt(startInput.attr('end_time')) || 0;
            startInput.val(picker.startDate.format('hh:mm A'));
            $('select[name="end_time"]').html('');

            $('select[name="end_time"]').append(new Option(`--Select--`, ''));
            for(let i =10; i <= 60; i+=5){
                let endMoment = moment(picker.startDate).add(i, 'minutes');
                let timeMin = endMoment.format('hh:mm A');
                $('select[name="end_time"]').append(new Option(`${i} Min (${timeMin})`, i));
            }
            if (endTime) {
                $('select[name="end_time"]').val(endTime);
            }
        });
    });
    document.querySelector('#patientUhid').addEventListener('keyup', function(){
        let val = this.value.trim();
        document.querySelector('#doctor_id').value = "";
        document.querySelector('#patient_id').value = "";
        document.querySelector('#name').value = "";
        if(val.length > 5){
            fetch("<?= base_url('admin/patient/getPatientDetails') ?>?uhid=" + val)
                .then(response => response.json())
                .then(data => {
                    if(data?.patient_detail){
                        document.querySelector('#doctor_id').value = data.patient_detail.doctor_id;
                        document.querySelector('#patient_id').value = data.patient_detail.id;
                        document.querySelector('#name').value = data.patient_detail.patient;
                        let bgDisabled = document.querySelector('#bgDisabled');
                        let error = document.querySelector('#error');
                        bgDisabled.classList.remove('bgDisabled') 
                        error.innerHTML = '';   

                        let therapyRoom = document.querySelector('#therapyRoom');
                        therapyRoom.innerHTML = ''
                        therapyRoom.append(new Option('--Select--', ''));
                        data?.room.forEach((item) =>
                            therapyRoom.append(new Option(item.room_number, item.id))
                        )
                        $('.therapyContainer').find('input, select, textarea').attr({ tabindex: 0, disabled: false });
                    } else {
                        if(!bgDisabled.classList.contains('bgDisabled')){
                            bgDisabled.classList.add('bgDisabled');
                        }
                        error.innerHTML = `<p class='text-danger' style='display: flex;width: 100%;justify-content: center;align-content: center;margin-top: 10px;'>Patient is either not in this branch or not active. Please check patient uhid or patient package.</p>`
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });
    $(document).on('change', '.select2Therapy', function(){
        let duration = $(this).find('option:selected').attr('data-duration');
         $('input[name=start_time]').attr('end_time', duration);
        $('input[name="start_time"]').val('');
        $('select[name="end_time"]').html('');
    })
    // $(document).ready(function(){
    //     let duration = $('.select2Therapy').find('option:selected').attr('data-duration');
    //     if(`<?= $isEdit ?>`){
    //         $('input[name=start_time]').attr('end_time', duration);
    //     }
    // })

    $(document).on('click', '#saveAndNext', function(){
        let btn = $(this);
        btn.prop('disabled', true);
        let oldHtml = btn.html();
        let form = btn.closest('form');
        let data = formValidate(form, true);
        if(data !== true){
            $('.therapyContainer').find('input, select, textarea').val('');
            $('.select2Therapy').val(null).trigger('change');
            $.ajax({
                url: '<?= base_url('admin/patient/addTherapyTraker') ?>',
                method: 'post',
                data: data,
                beforeSend: () => {
                    btn.html('<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>');
                },
                error: (error) => {
                    btn.prop('disabled', false);
                },
                success: (result) => {
                    let data = JSON.parse(result);
                    if(data?.status){
                        /* $('.therapyContainer').find('input, select, textarea').val('');
                        $('.select2Therapy').val(null).trigger('change'); */
                    }
                    $.toast({
                        heading: data?.heading,
                        text: `${data.message}`,
                        icon: data?.icon,
                        hideAfter: 3000,
                        position: 'top-right'
                    });
                    btn.prop('disabled', false);
                },
                complete: () => {
                    btn.html(oldHtml);
                }
            });
        } else {
            btn.prop('disabled', false);
        }
    });
    $(document).on('click', '#closed', function(){
        location.reload();
    })

</script>