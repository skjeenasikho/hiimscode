<a href="<?php echo site_url('admin/icicipos/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?= ucfirst($type) ?> ICICI Pos Machine</h5>
<!--Form to save data-->
<style>
    .text-danger p {
        color: #dc3545;
    }

    sup {
        color: red
    }

    #users span.select2-selection.select2-selection--multiple,
    input.select2-search__field {
        width: 100% !important
    }

    select#user_select {
        height: 33px;
        width: 100%;
    }

    #users span.selection {
        display: flex;
    }
</style>
<?php echo form_open_multipart('admin/icicipos/save', array("class" => "form-horizontal")); ?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-6">
                <input type="hidden" name="id" value="<?= $data['id'] ?? 0 ?>">
                <label for="First Name" class="col-md-4 control-label">Branch <sup>*</sup></label>
                <div class="col-md-8">
                    <?php
                    $this->CI->load->model('Branch_model');
                    $branchArr = $this->CI->Branch_model->get_all_branch();
                    ?>
                    <select name="branch_id" id="branch_id" class="form-control select_search" required>
                        <option value="">--Select--</option>
                        <?php foreach ($branchArr as $branch) { ?>
                            <option value="<?= $branch['id'] ?>" <?= ($branch['id'] == ($data['branch_id'] ?? '')) ? 'selected' : set_select('branch_id', $branch['id']); ?>><?= $branch['name'] ?></option>
                        <?php } ?>
                    </select>
                    <small class="text-danger"><?php echo form_error('branch_id'); ?></small>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label for="group_id" class="col-md-4 control-label">Group <sup>*</sup></label>
                <div class="col-md-8">
                    <?php
                    $this->CI->load->model('Groups_model');
                    $groupArr = $this->CI->Groups_model->get_razarpay_pos_machine_group();
                    ?>
                    <select name="group_id" id="user_group_id" class="form-control" required>
                        <option value=''>---- Select ----</option>
                        <?php foreach ($groupArr as $group) { ?>
                            <option value="<?= $group['id'] ?>" <?= ($group['id'] == ($data['group_id'] ?? '')) ? 'selected' : set_select('group_id', $group['id']); ?>><?= ucfirst($group['name']) ?></option>
                        <?php } ?>
                    </select>
                    <small class="text-danger"><?php echo form_error('group_id'); ?></small>
                </div>
            </div>

            <?php if(!isset($data)): ?>
            <div class="form-group col-md-6" id="users">
                <label for="user_select" id="assign_user" class="col-md-4 control-label">Assign User <sup>*</sup></label>
                <div class="col-md-8">
                    <select name="user_select" id="user_select" class="form-select" disabled required>
                        <option value="">Please select branch and group first</option>
                    </select>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-group col-md-6">
                <label for="t_id" class="col-md-4 control-label">Machine Mid <sup>*</sup></label>
                <div class="col-md-8">
                    <input type="text" name="m_id" value="<?= $data['m_id'] ?? set_value('m_id'); ?>" class="form-control" id="m_id" placeholder="Enter Mid" required />
                    <small class="text-danger"><?php echo form_error('m_id'); ?></small>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label for="t_id" class="col-md-4 control-label">Machine Tid <sup>*</sup></label>
                <div class="col-md-8">
                    <input type="text" name="t_id" value="<?= $data['t_id'] ?? set_value('t_id'); ?>" class="form-control" id="t_id" placeholder="Enter Tid" required />
                    <small class="text-danger"><?php echo form_error('t_id'); ?></small>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label for="deviceId" class="col-md-4 control-label">DeviceId <sup>*</sup></label>
                <div class="col-md-8">
                    <input type="text" name="deviceId" value="<?= $data['deviceId'] ?? set_value('deviceId'); ?>" class="form-control" id="deviceId" placeholder="Enter DeviceId" required />
                    <small class="text-danger"><?php echo form_error('deviceId'); ?></small>
                </div>
            </div>

            <?php if(!isset($data)): ?>
            <div class="form-group col-md-6">
                <label for="Status" class="col-md-4 control-label">Status <sup>*</sup></label>
                <div class="col-md-8">
                    <select name="status" id="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                    <small class="text-danger"><?php echo form_error('status'); ?></small>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-group col-md-12">
                <div class="col-sm-offset-4 col-sm-8">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
    $('.select_search').select2();

    <?php if(!isset($data)): ?>
    $(document).delegate('#user_group_id', "change", function() {
        var branch_id = $("#branch_id").val();
        var group_id = $(this).val();

        if (branch_id && group_id) {
            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/get_user_by_branch') ?>",
                type: "get",
                data: {
                    'group_id': group_id,
                    "ci_csrf_token": "",
                    "branch_id": branch_id,
                },
                success: function(response) {
                    var users = typeof response === 'string' ? JSON.parse(response) : response;
                    if (users && users.data && users.data.length > 0) {
                        var isMultiple = users.data.length > 1;

                        var $userSelect = $("#user_select");

                        $userSelect.empty();
                        $userSelect.prop('disabled', false);
                        var label = users.data && users.data.length > 1 ? 'Assign Users' : 'Assign User';
                        var optionSelect = users.data && users.data.length > 1 ? 'Select Users' : 'Select User';
                        $("#assign_user").text(label);

                        if (isMultiple) {
                            $userSelect.attr("multiple", "multiple").attr("name", "user_select[]");
                        } else {
                            $userSelect.attr("multiple", "multiple").attr("name", "user_select[]");
                        }
                        $userSelect.append(`<option value="" disabled>-- Select ${label} --</option>`);
                        users.data.forEach(function(user) {
                            $userSelect.append(`<option value="${user.id}">${user.name}</option>`);
                        });
                        $userSelect.select2({
                            placeholder: optionSelect,
                            allowClear: true,
                            width: '100%',
                            dropdownCssClass: 'assign-dropdown-user',
                            containerCssClass: 'assign-container-user' // Class for container

                        });

                    } else {
                        // Reset the select box if no branch or group is selected
                        $("#user_select").empty().append(`<option value="" disabled>Select User</option>`).prop("disabled", true);
                        $("#assign_user").text('Assign User');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: " + textStatus + ": " + errorThrown);
                }
            });
        }
    });
    <?php endif; ?>
</script>