<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<a href="<?php echo site_url('clinic/patient/bill_tpa/' . $patient['id']); ?>" class="btn btn-info mb-10"><i
        class="arrow_left"></i>Back to Bill</a>
<div class="clearfix"></div>        
<a href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to detail</a>        

<div class="padding_10">
    <span><b>Patient:</b> <?php echo $patient['patient'] . ' (' . $patient['uhid'] . ')'; ?> </span>
    <span><b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!-- Button to show the add form -->
<div class="padding_10 float_right">
    <button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Lab Test</button>
</div>
<div class="clearfix"></div>
<!-- Add Lab Test Form -->
<div class="hidden_form" style="display: none;">
    <?php echo form_open('clinic/patient/lab_tpa/'.$patient['id'], ['class' => 'form-horizontal']); ?>
    <input type="hidden" name="alreadyAddedTests" value="<?= count($lab_tests_list) ?>" />
    <div class="card">
        <div class="card-body">
            <h5 class="font-20 mt-15 mb-1">Add Lab Tests</h5>
            <table id="addLabTest" class="table table-bordered">
                <tr>
                    <th>Test Name</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
                <tr class="lab_test_row">
                    <td>
                        <select name="test_id[]" class="form-control select_search" required>
                            <option value="">--Select Test--</option>
                            <?php 
                            if (isset($available_tests) && !empty($available_tests)) {
                                foreach ($available_tests as $test): ?>
                                    <option value="<?= $test->id ?>"><?= $test->test_name ?> (<?= number_format($test->test_fee, 2) ?>)</option>
                                <?php endforeach; 
                            }
                            ?>
                        </select>
                    </td>
                    <td>
                        <select name="status[]" class="form-control" required>
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                        </select>
                    </td>
                    <td>
                        <textarea name="test_result[]" class="form-control" rows="1"></textarea>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger remove_lab_test">Remove</button>
                    </td>
                </tr>
            </table>
            <button type="button" class="btn btn-link text-info add_lab_test">+ Add More</button>
            <button type="submit" class="btn btn-success float-right">Save Lab Tests</button>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<?php if(isset($lab_tests_list) && !empty($lab_tests_list)){?>
<!-- Existing Lab Tests List -->
<table class="table table-striped table-bordered">
    <tr>
        <th>#</th>
        <th>Test Name</th>
        <th>Test Fee</th>
        <th>Remarks</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php 
        
        foreach($lab_tests_list as $index => $lab): ?>
    <tr>
        <td><?= $index + 1 ?></td>
        <td><?= $lab->test_name ?></td>
        <td><?= $lab->test_fee ?></td>
        <td><?= nl2br($lab->test_result) ?></td>
        <td><?= ucfirst($lab->status) ?></td>
        <td><?= date("d-m-Y h:i A", strtotime($lab->created_at)) ?></td>
        <td>
            <?php /*<a href="<?= site_url('clinic/patient/lab_test_export/'.$lab->id) ?>"  class="btn btn-sm btn-info" title="Print Lab Test">
                <i class="fa fa-print"></i>
            </a> */?>
            <button type="button"
                    class="btn btn-sm btn-primary edit_lab_test_btn"
                    data-id="<?= $lab->id ?>"
                    data-toggle="modal"
                    data-target="#labTestEditModal">
                <i class="fa fa-edit"></i>
            </button>
            <button type="button"
                    class="btn btn-sm btn-danger delete_lab_test_btn"
                    data-id="<?= $lab->id ?>"
                    data-patient="<?= $patient['id'] ?>">
                <i class="fa fa-trash"></i>
            </button>
            <!-- Delete button stays the same -->
            <!-- <a href="<?php //site_url('clinic/patient/lab_test_delete/'.$lab->id) ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                Delete
            </a> -->
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php } ?>
<!-- Edit Modal -->
<div class="modal fade" id="labTestEditModal" tabindex="-1" role="dialog" aria-labelledby="labTestEditModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <?php echo form_open('clinic/patient/lab_test_update', ['id' => 'labTestEditForm', 'class' => 'form-horizontal']); ?>
    <input type="hidden" name="id" id="edit_test_id" />
    <input type="hidden" name="patient_id" value="<?= $patient['id'] ?>" />
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="labTestEditModalLabel">Edit Lab Test</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="form-group">
              <label>Test</label>
              <select name="test_id" id="edit_test_select" class="form-control select_search" required>
                <option value="">--Select Test--</option>
                <?php if (isset($available_tests) && !empty($available_tests)): ?>
                  <?php foreach ($available_tests as $t): ?>
                    <option value="<?= $t->id ?>"><?= $t->test_name ?> (<?= number_format($t->test_fee,2) ?>)</option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
          </div>
          <div class="form-group">
              <label>Status</label>
              <select name="status" id="edit_status" class="form-control" required>
                  <option value="completed">Completed</option>
                  <option value="pending">Pending</option>
              </select>
          </div>
          <div class="form-group">
              <label>Remarks / Result</label>
              <textarea name="test_result" id="edit_test_result" class="form-control" rows="3"></textarea>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save changes</button>
      </div>
    </div>
    <?php echo form_close(); ?>
  </div>
</div>
<script>
    var existingTests = <?= isset($lab_tests_list) && !empty($lab_tests_list) ? json_encode(array_map(function($t){ return (int)$t->test_id; }, $lab_tests_list)) : '[]' ?>;
</script>
<script>
$(function() {
    // convert existing tests to a lookup
    var used = {};
    existingTests.forEach(function(id){ used[id] = true; });

    // Helper to init select2; dropdownParent for modal
    function initSelect2($select, dropdownParent) {
        var opts = {
            placeholder: "Select an option",
            allowClear: true,
            width: '100%'
        };
        if (dropdownParent) opts.dropdownParent = dropdownParent;
        // safely destroy existing select2 instance if present, then init
        if ($select.data('select2')) {
            $select.select2('destroy');
        }
        $select.select2(opts);
    }

    // initialize existing page selects + modal select
    initSelect2($('.select_search'));
    initSelect2($('#edit_test_select'), $('#labTestEditModal'));

    // refresh disabled state of options across all relevant selects
    function refreshOptions() {
        // collect current selections in the add form
        var selectedNow = {};
        $('select[name="test_id[]"]').each(function(){
            var v = $(this).val();
            if (v) selectedNow[v] = true;
        });

        // combined blocked = used from server + selectedNow
        var blocked = $.extend({}, used, selectedNow);

        // For each select in the form, disable options that are blocked unless that option is the select's current value
        $('select[name="test_id[]"], #edit_test_select').each(function(){
            var $s = $(this);
            var cur = $s.val();
            $s.find('option').each(function(){
                var val = $(this).attr('value');
                if (!val) return;
                if (blocked[val] && String(val) !== String(cur)) {
                    $(this).prop('disabled', true);
                } else {
                    $(this).prop('disabled', false);
                }
            });
            // refresh select2 view
            if ($s.data('select2')) $s.trigger('change.select2');
        });
    }

    refreshOptions();

    // Show/hide form
    $('#show_hidden_form').on('click', function() {
    //    $('.hidden_form').toggle();
    });

    // Add new row — delegated to guard against duplicate event handlers
    $(document).on('click', '.add_lab_test', function() {
        var $first = $(".lab_test_row:first");
        var $cloned = $first.clone(false, false);

        // Remove select2 artifacts from cloned select (if any)
        $cloned.find('select').each(function(){
            if ($(this).next('.select2-container').length) {
                $(this).next('.select2-container').remove();
            }
            // reset value
            $(this).val('');
        });

        // reset textarea
        $cloned.find('textarea').val('');
        // append cloned row
        $("#addLabTest").append($cloned);

        // init select2 on the new row's select and refresh options
        initSelect2($cloned.find('select.select_search'));
        refreshOptions();
    });

    // Remove row (delegated)
    $(document).on('click', '.remove_lab_test', function() {
        if ($(".lab_test_row").length > 1) {
            $(this).closest('tr').remove();
            refreshOptions();
        } else {
            alert('At least one test must be present.');
        }
    });

    // When a select in the add form changes — prevent duplicates
    $(document).on('change', 'select[name="test_id[]"]', function() {
        var val = $(this).val();
        if (!val) { refreshOptions(); return; }

        // count occurrences of this value among selects
        var cnt = 0;
        $('select[name="test_id[]"]').each(function(){
            if ($(this).val() == val) cnt++;
        });

        if (used[val]) {
            alert('This test was already added previously. Please select a different test.');
            $(this).val('').trigger('change');
            return;
        }

        if (cnt > 1) {
            alert('This test is already selected in the form. Choose another test.');
            $(this).val('').trigger('change');
            return;
        }

        refreshOptions();
    });

    // Edit modal logic (fetch and populate)
    $(document).on('click', '.edit_lab_test_btn', function() {
        var id = $(this).data('id');

        // clear
        $('#edit_test_id').val('');
        $('#edit_test_select').val('').trigger('change');
        $('#edit_status').val('pending');
        $('#edit_test_result').val('');

        $.ajax({
            url: '<?= site_url('clinic/patient/get_lab_test_json') ?>/' + id,
            method: 'GET',
            dataType: 'json',
            success: function(resp) {
                if (resp && resp.id) {
                    $('#edit_test_id').val(resp.id);
                    $('#edit_test_select').val(resp.test_id).trigger('change');
                    $('#edit_status').val(resp.status);
                    $('#edit_test_result').val(resp.test_result);
                    $('#labTestEditModal').modal('show');
                } else {
                    alert('Record not found.');
                }
            },
            error: function() {
                alert('Error fetching record.');
            }
        });
    });

    // When modal select changes, prevent choosing server-used ones (unless it's the same record — server must check)
    $('#edit_test_select').on('change', function(){
        var v = $(this).val();
        if (!v) return;
        if (used[v]) {
            alert('This test is already added for this patient. If you intended to edit that existing entry, use the appropriate record.');
            $(this).val('').trigger('change');
        }
    });

    // Delete via AJAX — update used[] on success if server returns deleted_test_id
    $(document).on('click', '.delete_lab_test_btn', function() {
        var id = $(this).data('id');
        var patientId = $(this).data('patient');
        if (!confirm('Are you sure you want to delete this lab test?')) return;

        $.ajax({
            url: '<?= site_url('clinic/patient/delete_lab_test') ?>/' + id,
            type: 'POST',
            data: { patient_id: patientId },
            success: function(resp) {
                try {
                    var res = JSON.parse(resp);
                    if (res.success) {
                        if (res.deleted_test_id) {
                            delete used[res.deleted_test_id];
                        }
                        alert('Deleted successfully.');
                        location.reload();
                    } else {
                        alert(res.message || 'Unable to delete.');
                    }
                } catch (e) {
                    alert('Unexpected server response.');
                }
            },
            error: function() {
                alert('Error deleting lab test.');
            }
        });
    });

    // Final client-side duplicate check on submit
    $(document).on('submit', 'form', function(e){
        var arr = [];
        var ok = true;
        $('select[name="test_id[]"]').each(function(){
            var v = $(this).val();
            if (v) {
                if (arr.indexOf(v) !== -1) ok = false;
                arr.push(v);
            }
        });
        // check against server used list
        for (var i=0; i<arr.length; i++){
            if (used[arr[i]]) ok = false;
        }
        if (!ok) {
            alert('Duplicate or already-added test detected. Remove duplicates before submitting.');
            e.preventDefault();
            return false;
        }
        // otherwise allow submit; server must revalidate too
    });

});
</script>
<?php /*
<script>
$(document).ready(function() {
    // Initialize Select2 for existing selects
    $('.select_search').select2({
        placeholder: "Select an option",
        allowClear: true,
        width: '100%'
    });
    // Toggle the add form
    $('#show_hidden_form').click(function() {
        $('.hidden_form').show();
    });

    // Add new row
    $(".add_lab_test").click(function() {
        var newRow = $(".lab_test_row:first").clone();
        newRow.find("select, textarea").val('');
        
        // Remove any previous Select2 instances to prevent duplicates
        newRow.find('select.select_search').removeClass("select2-hidden-accessible").next('.select2-container').remove();
        
        $("#addLabTest").append(newRow);

        // Initialize Select2 only on the new row
        newRow.find('select.select_search').select2({
            placeholder: "Select an option",
            allowClear: true,
            width: '100%'
        });
    });

    // Remove row
    $(document).on("click", ".remove_lab_test", function() {
        if ($(".lab_test_row").length > 1) {
            $(this).closest("tr").remove();
        } else {
            alert("At least one test must be added.");
        }
    });
});

</script>
<script>
$(document).ready(function() {
    // ensure Select2 for modal element too
    $('#edit_test_select').select2({
        placeholder: "Select an option",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#labTestEditModal') // important so dropdown shows inside modal
    });

    // When clicking edit button, fetch record and populate modal
    $(document).on('click', '.edit_lab_test_btn', function() {
        var id = $(this).data('id');
        // clear previous values
        $('#edit_test_id').val('');
        $('#edit_test_select').val('').trigger('change');
        $('#edit_status').val('pending');
        $('#edit_test_result').val('');

        // AJAX fetch
        $.ajax({
            url: '<?= site_url('clinic/patient/get_lab_test_json') ?>/' + id,
            method: 'GET',
            dataType: 'json',
            success: function(resp) {
                if (resp && resp.id) {
                    $('#edit_test_id').val(resp.id);
                    $('#edit_test_select').val(resp.test_id).trigger('change');
                    $('#edit_status').val(resp.status);
                    $('#edit_test_result').val(resp.test_result);
                } else {
                    alert('Record not found.');
                    $('#labTestEditModal').modal('hide');
                }
            },
            error: function() {
                alert('Error fetching record.');
                $('#labTestEditModal').modal('hide');
            }
        });
    });

    // Optional: client-side validation / ajax submit could be added. For now, form posts normally.
});
$(document).on('click', '.delete_lab_test_btn', function() {
    var id = $(this).data('id');
    var patientId = $(this).data('patient');

    if (confirm('Are you sure you want to delete this lab test?')) {
        $.ajax({
            url: '<?= site_url('clinic/patient/delete_lab_test') ?>/' + id,
            type: 'POST',
            data: { patient_id: patientId },
            success: function(resp) {
                try {
                    var res = JSON.parse(resp);
                    if (res.success) {
                        alert('Lab test deleted successfully.');
                        location.reload(); // refresh list
                    } else {
                        alert(res.message || 'Unable to delete.');
                    }
                } catch (e) {
                    alert('Unexpected server response.');
                }
            },
            error: function() {
                alert('Error deleting lab test.');
            }
        });
    }
});
</script>
*/ ?>