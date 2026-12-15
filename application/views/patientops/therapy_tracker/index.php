<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/custombox/4.0.3/custombox.min.css" integrity="sha512-PM9ifWpnonqOGgdRGVGrqhgE8+tca/Rbgpx9VtNNR8BGCsWfT89Ccf1ooVNzQo7JDsIsZYp2SnXH+dSvuQdbrA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet"/>
<style>

    .table td, .table th{
        line-height: 20px;
    }

    .scrollerContainer {
        overflow: auto;
        max-height: 200px;
    }

    /* Chrome, Edge, Safari */
    .scrollerContainer::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .scrollerContainer::-webkit-scrollbar-track {
        background: transparent;
    }

    .scrollerContainer::-webkit-scrollbar-thumb {
        background: #999;
        border-radius: 10px;
    }

    .scrollerContainer::-webkit-scrollbar-button {
        display: none;
        width: 0;
        height: 0;
    }

    /* Sirf Firefox ke liye */
    @supports not selector(::-webkit-scrollbar) {
        .scrollerContainer {
            scrollbar-width: thin;
            scrollbar-color: #999 transparent;
        }
    }



    .daterangepicker.time-only .drp-calendar .calendar-table {
        display: none;
    }
    .daterangepicker.time-only .drp-calendar {
        max-width: none;
        padding: 8px;
    }
    .daterangepicker.time-only .calendar-time {
        margin: 0;
    }
    .daterangepicker.time-only .drp-calendar.left {
        border: 0 !important;
    }
    .daterangepicker.time-only:before,
    .daterangepicker.time-only:after {
        display: none;
    }
    .daterangepicker {
        z-index: 999999 !important;
    }
    .select2-container--open { z-index: 999999 !important; }
    .select2-dropdown { z-index: 999999 !important; }
    #therapyTrackerDatatable_wrapper {
        color: #6c757d;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
    }
    .card-container {
        font-family: 'DM Sans', sans-serif;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        margin: 0 auto;
        padding: 15px;
        box-sizing: border-box;
        overflow-x: auto;
    }
    #therapyTrackerDatatable_wrapper .dataTables_filter,
    #therapyTrackerDatatable_wrapper .dt-search {
        display: block !important;
        float: none;
        text-align: left;
        width: 100%;
    }
    #therapyTrackerDatatable_wrapper .dataTables_filter > label,
    #therapyTrackerDatatable_wrapper .dt-search > label {
        display: none !important;
    }
    .therapy_tracker {
        width: 100%;
        margin-bottom: 0 !important;
        color: #6c757d;
    }
    
    table.dataTable.nowrap td, table.dataTable.nowrap th {
        white-space: nowrap;
        vertical-align: unset !important;
    }

    .therapy_tracker thead th {
        color: #6c757d;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e2e8f0 !important;
        font-size: 0.8125rem;
        font-weight: 600;
        padding: 0.75rem;
    }
    .therapy_tracker tbody td {
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem;
    }
    .therapy_tracker tbody tr:last-child td {
        border-bottom: 0;
    }
    .therapy_tracker tbody tr:hover {
        background-color: #f8f9fa;
    }
    #therapyTrackerDatatable_wrapper .dataTables_length,
    #therapyTrackerDatatable_wrapper .dataTables_info,
    #therapyTrackerDatatable_wrapper .dt-length,
    #therapyTrackerDatatable_wrapper .dt-info {
        color: #6c757d;
    }
    #therapyTrackerDatatable_wrapper .dataTables_length label,
    #therapyTrackerDatatable_wrapper .dt-length label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0;
    }
    #therapyTrackerDatatable_wrapper .custom-select,
    #therapyTrackerDatatable_wrapper .form-control {
        border-color: #dee2e6;
        border-radius: 0.25rem;
        box-shadow: none;
    }
    #therapyTrackerDatatable_wrapper .custom-select:focus,
    #therapyTrackerDatatable_wrapper .form-control:focus {
        border-color: #a79cf0;
        box-shadow: 0 0 0 0.15rem rgba(102, 88, 221, 0.15);
    }
    #therapyTrackerDatatable_wrapper .dataTables_paginate,
    #therapyTrackerDatatable_wrapper .dt-paging {
        margin-top: 0.5rem;
    }
    #therapyTrackerDatatable_wrapper .pagination {
        margin-bottom: 0;
    }
    #therapyTrackerDatatable_wrapper .pagination .page-link {
        color: #000;
        border-color: #dee2e6;
        box-shadow: none;
    }
    #therapyTrackerDatatable_wrapper .pagination .page-link:hover {
        color: #000;
        background-color: #f2f0ff;
        border-color: #dee2e6;
    }
    #therapyTrackerDatatable_wrapper .pagination .page-item.active .page-link {
        color: #ffffff !important;
        background-color: #111639 !important;
        border-color: #111639 !important;
    }

    #therapyTrackerDatatable_wrapper .pagination .page-item.disabled .page-link {
        color: #98a6ad;
        background-color: #ffffff;
        border-color: #dee2e6;
    }
    
    #therapyTrackerDatatable_wrapper .form-group {
        margin-bottom: .5rem !important;
    }
    #therapyTrackerDatatable_filter > .col-md-12,
    #therapyTrackerDatatable_wrapper .dt-search > .col-md-12 {
        padding-left: 0;
        padding-right: 0;
    }
    table.dataTable.nowrap td, table.dataTable.nowrap th {
        white-space: nowrap;
        vertical-align: middle;
    }
    table{
        border-collapse: collapse;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button{
        font: inherit;
        margin: 0px 2px;
    }
    .page-link{
        padding: .3rem .6rem;
        border-radius: 5px;
    }
    .therapyErrorBox{

    }
</style>
<div class="card-container">
    <input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
    <?php if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } 
    
        $header = [
            [ 'name' => '#' ],
            [ 'name' => 'Branch', 'style' => 'width: 150px; margin-right: 10px;'  ],
            [ 'name' => 'UHID', 'style' => 'width: 150px; margin-right: 10px;'],
            [ 'name' => 'PT Name' ],
            [ 'name' => 'Gender' ],
            [ 'name' => 'Type' ],
            [ 'name' => 'Status' ],
            [ 'name' => 'Therapy Date' ],
            [ 'name' => '' ]
            //[ 'name' => 'Action' ]
        ];
        echo renderDatatable(['headers' => $header, 'id' => 'therapyTrackerDatatable', 'class' => 'therapy_tracker table dt-responsive nowrap w-100 table-bordered','skalton' => 6 ]);
    ?>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/custombox/4.0.3/custombox.min.js" integrity="sha512-gVIaVnvXgOhn93qR/PhWTnwwftSFUcIgZ0KdkuvrFiN4fDct6oQv/6KcoWoi00TKL/b9S3AI8WNTb+3dlpEq3w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<?php section('script') ?>
<script>
    let therapyTrackerModal = null;

    $(document).on('click', '.addTherapyPopUp', function () {
        let data = $(this).data();
        let baseUrl = `<?= base_url('/') ?>`;
        let url = `${baseUrl}patientops/tracker/addTherapyTraker?${$.param(data)}`;
        therapyTrackerModal = new Custombox.modal({
            content: {
                target: url,
                effect: 'fadein',
                onComplete: function(){
                    initTherapySelect2();
                    initTherapistSelect2();
                    initTherapyTime();
                }
            },
            overlay: {
                color: '#000',
                opacity: 0.5
            }
        });
        therapyTrackerModal.open();
    });

    function initTherapySelect2() {
        var select = $('#bootstrapPopup .select2Therapy');
        if (!select.length) return;
        if (select.hasClass('select2-hidden-accessible')) {
            select.select2('destroy');
        }
        select.select2({
            dropdownParent: select.closest('.modal-content'),
            width: '100%'
        });
    }

    function initTherapistSelect2() {
        var select = $('#bootstrapPopup .therapistList');
        if (!select.length) return;
        if (select.hasClass('select2-hidden-accessible')) {
            select.select2('destroy');
        }
        select.select2({
            dropdownParent: select.closest('.modal-content'),
            width: '100%'
        });
    }

    function initTherapyTime() {
        let startInput = $('#bootstrapPopup input[name="start_time"], #bootstrapPopup input[name="start_time[]"]');
        if (!startInput.length) return;

        startInput.each(function () {
            if ($(this).data('daterangepicker')) {
                $(this).data('daterangepicker').remove();
            }
        });
        startInput.off('apply.daterangepicker');

        startInput.daterangepicker({
            singleDatePicker: true,
            timePicker: true,
            timePicker24Hour: false,
            timePickerSeconds: false,
            timePickerIncrement: 5,
            startDate: moment().startOf('day'),
            autoUpdateInput: false,
            locale: { format: 'hh:mm A' },
            parentEl: '#bootstrapPopup .modal-content',
            drops: 'down',
            opens: 'left'
        });

        // Sirf time dikhane ke liye class lagao
        startInput.each(function () {
            $(this).data('daterangepicker').container.addClass('time-only');

            let startTime = $(this).val();
            let end = $(this).closest('.therapy-entry-row').find('select[name="end_time"], select[name="end_time[]"]');
            let currentDuration = parseInt(end.val(), 10) || parseInt($(this).attr('end_time'), 10) || 0;
            if (currentDuration) {
                $(this).attr('end_time', currentDuration);
            }

            if (!startTime) return;

            let startDate = moment(startTime, 'hh:mm A');
            let availableDurations = [];
            end.empty().append(new Option('--Select--', ''));
            for (let i = 10; i <= 60; i += 5) {
                availableDurations.push(i);
                let endTime = startDate.clone().add(i, 'minutes').format('hh:mm A');
                end.append(new Option(`${i} Min (${endTime})`, i));
            }
            if (currentDuration && !availableDurations.includes(currentDuration)) {
                availableDurations.push(currentDuration);
                let endTime = startDate.clone().add(currentDuration, 'minutes').format('hh:mm A');
                end.append(new Option(`${currentDuration} Min (${endTime})`, currentDuration));
            }
            if (currentDuration) {
                end.val(String(currentDuration));
            }
        });

        startInput.on('apply.daterangepicker', function (ev, picker) {
            $(this).closest('[class*="col"]').find('.field-error').remove();
            $(this).removeClass('is-invalid');
            let end = $(this).closest('.therapy-entry-row').find('select[name="end_time"], select[name="end_time[]"]');
            let endTime = parseInt(end.val(), 10) || parseInt($(this).attr('end_time'), 10) || 0;
            $(this).val(picker.startDate.format('hh:mm A'));

            end.empty().append(new Option('--Select--', ''));
            for (let i = 10; i <= 60; i += 5) {
                let timeMin = moment(picker.startDate).add(i, 'minutes').format('hh:mm A');
                end.append(new Option(`${i} Min (${timeMin})`, i));
            }
            if (endTime) {
                end.val(String(endTime));
                $(this).attr('end_time', endTime);
            } else {
                $(this).removeAttr('end_time');
            }
        });

        $(document).off('change.therapyDuration', '#therapyForm select[name="end_time"], #therapyForm select[name="end_time[]"]');
        $(document).on('change.therapyDuration', '#therapyForm select[name="end_time"], #therapyForm select[name="end_time[]"]', function () {
            let duration = parseInt($(this).val(), 10) || 0;
            let input = $(this).closest('.therapy-entry-row').find('input[name="start_time"], input[name="start_time[]"]');
            if (duration) {
                input.attr('end_time', duration);
            } else {
                input.removeAttr('end_time');
            }
        });
    }

    $(document).on('click', '#addTherapyRow', function () {
        var rows = $('#therapyForm .therapy-entry-row');
        var template = rows.length ? rows.first() : $('#therapyForm').data('therapyRowTemplate');
        if (!template || !template.length) return;

        $('#bootstrapPopup .select2Therapy, #bootstrapPopup .therapistList').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
        $('#bootstrapPopup input[name="start_time"], #bootstrapPopup input[name="start_time[]"]').each(function () {
            if ($(this).data('daterangepicker')) {
                $(this).data('daterangepicker').remove();
            }
        });

        var clone = template.clone(false).addClass('therapy-entry-row-added');
        clone.find('input[type="hidden"][name="therapy_id[]"], input[type="hidden"][name="therapist_id[]"], input[type="hidden"][name="start_time[]"], input[type="hidden"][name="end_time[]"]').remove();
        clone.find('select[name="therapy_id[]"], select[name="therapist_id[]"], select[name="end_time[]"], input[name="start_time[]"]').prop('disabled', false);
        clone.find('select').val('');
        clone.find('input[name="patient_service_id[]"]').val('');
        clone.find('input[name="patient_service_list[]"]').val('');
        clone.find('input[name="start_time"], input[name="start_time[]"]').val('').removeAttr('end_time');
        clone.find('select[name="end_time"], select[name="end_time[]"]')
            .empty()
            .append(new Option('--Select--', ''));
        clone.find('.field-error').remove();
        clone.find('.is-invalid').removeClass('is-invalid');
        clone.find('.removeTherapyRow').show();
        if (rows.length) {
            rows.last().after(clone);
        } else {
            $('#therapyForm .therapyContainer').append(clone);
        }

        initTherapySelect2();
        initTherapistSelect2();
        initTherapyTime();
    });

    $(document).on('click', '.removeTherapyRow', function () {
        var row = $(this).closest('.therapy-entry-row');
        row.find('.select2Therapy, .therapistList').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
        row.find('input[name="start_time"], input[name="start_time[]"]').each(function () {
            if ($(this).data('daterangepicker')) {
                $(this).data('daterangepicker').remove();
            }
        });

        var template = row.clone(false);
        template.find('.select2-container').remove();
        template.find('select')
            .prop('disabled', false)
            .removeClass('select2-hidden-accessible')
            .removeAttr('data-select2-id aria-hidden tabindex');
        template.find('option').removeAttr('data-select2-id');
        template.find('input[type="hidden"][name="therapy_id[]"], input[type="hidden"][name="therapist_id[]"], input[type="hidden"][name="start_time[]"], input[type="hidden"][name="end_time[]"]').remove();
        template.find('select').val('');
        template.find('input[name="patient_service_id[]"], input[name="patient_service_list[]"]').val('');
        template.find('input[name="start_time"], input[name="start_time[]"]').val('').removeAttr('end_time');
        template.find('select[name="end_time"], select[name="end_time[]"]')
            .empty()
            .append(new Option('--Select--', ''));
        $('#therapyForm').data('therapyRowTemplate', template);

        row.remove();
        initTherapySelect2();
        initTherapistSelect2();
        initTherapyTime();
    });

    $(document).on('submit', '#therapyForm', function (e) {
        e.preventDefault();
        let form = $(this);
        let btn  = form.find('button[type="submit"]');
        let errorBox = $('#therapyErrorBox');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            beforeSend: function () {
                btn.prop('disabled', true).text('Saving...');
                clearFieldErrors();
                $('#therapysuccess').empty();
            },
            success: function (res) {
                if (res.status) {
                    resetTherapyForm();
                    $('#therapysuccess').html(`<p class='alert alert-success'><i class="fa fa-check" aria-hidden="true"></i> ${res.message}</p>`);
                    setTimeout(() => $('#therapysuccess').html(''), 5000);
                    btn.prop('disabled', false).text('Save');
                    setTimeout(function () {
                        if (therapyTrackerModal) {
                            Custombox.modal.close();
                            therapyTrackerModal = null;
                        }
                        
                    }, 1000);
                    $('#therapyTrackerDatatable').DataTable().ajax.reload(null, false);
                } else {
                    let errorMessages = [];
                    if (typeof res.errors === 'string') {
                        errorMessages.push(res.errors);
                    } else if (res.errors && typeof res.errors === 'object') {
                        $.each(res.errors, function (name, message) {
                            if (message) errorMessages.push(message);
                        });
                    }
                    let errorMessage = errorMessages.length
                        ? errorMessages.join(' ')
                        : (res.message || 'Please check the form and try again.');
                    $('#therapysuccess')
                        .empty()
                        .append($('<p class="alert alert-danger"></p>').text(errorMessage));
                    showFieldErrors(res.errors);
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                alert('Server error, dobara try karo');
            },
            complete: function () {
                btn.prop('disabled', false).text('Save');
            }
        });
    });

    function clearFieldErrors() {
        $('#therapyForm .field-error').remove();
        $('#therapyForm .is-invalid').removeClass('is-invalid');
        $('#therapyForm .select2-container').removeClass('is-invalid');
    }

    function showFieldErrors(errors, row) {
        var scope = row || $('#therapyForm');
        scope.find('.field-error').remove();
        scope.find('.is-invalid').removeClass('is-invalid');

        if (typeof errors !== 'object' || errors === null) {
            $('#therapysuccess').text(errors || 'Please check the form and try again.');
            return;
        }

        $.each(errors, function (name, msg) {
            var rowMatch = name.match(/^(therapy_id|therapist_id|start_time|end_time)_(\d+)$/);
            var fieldName = rowMatch ? rowMatch[1] + '[]' : name;
            var fieldScope = rowMatch
                ? scope.find('.therapy-entry-row').eq(parseInt(rowMatch[2], 10))
                : scope;
            var field = fieldScope.find('[name]').filter(function () {
                return this.name === fieldName || this.name === fieldName.replace(/\[\]$/, '');
            });
            if (!field.length) return;

            // select2 ho to uske container ke baad, warna input ke baad
            let target = field.hasClass('select2-hidden-accessible')
                ? field.next('.select2-container')
                : field;

            field.addClass('is-invalid');
            target.addClass('is-invalid');

            let error = $('<p class="field-error text-danger mb-0"></p>')
                .css({ 'font-family': 'DM Sans, sans-serif', 'font-size': '11px' })
                .append(document.createTextNode(msg));

            error.insertAfter(target);
        });
    }

    // user field badle to us field ka error hat jaye
    $(document).on('input change select', '#therapyForm [name]', function () {
        $(this).closest('[class*="col"]').find('.field-error').remove();
        $(this).removeClass('is-invalid');
        $(this).next('.select2-container').removeClass('is-invalid');
    });

    function resetTherapyForm() {
        let modal = $('#therapyForm');
        modal.find('.therapy-entry-row').not(':first').each(function () {
            var row = $(this);
            row.find('.select2Therapy, .therapistList').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }
            });
            row.find('input[name="start_time"], input[name="start_time[]"]').each(function () {
                if ($(this).data('daterangepicker')) {
                    $(this).data('daterangepicker').remove();
                }
            });
            row.remove();
        });
        modal.find('select[name="therapy_id"], select[name="therapy_id[]"]').val('').trigger('change');
        modal.find('select[name="therapist_id"], select[name="therapist_id[]"]').val('').trigger('change');
        modal.find('select[name="room"]').val('');
        modal.find('input[name="start_time"], input[name="start_time[]"]').val('').attr('end_time', '');
        modal.find('select[name="end_time"], select[name="end_time[]"]')
            .empty()
            .append(new Option('--Select--', ''));
        modal.find('textarea[name="remark"]').val('');
        modal.find('.removeTherapyRow').hide();
        initTherapyTime();
    }

    $(document).on('change', '#therapyForm select[name="therapy_id[]"]', function () {
        let therapyId = $(this).val();
        $(this).closest('.therapy-entry-row')
            .find('.completeValue')
            .val(therapyId);
    });

</script>
<?php end_section() ?>
