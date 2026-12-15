<?php $userId = $this->session->userdata('id'); ?>
<style>
.custom-switch .custom-control-label {
    padding-top: 2px;
}

.custom-switch .custom-control-label::before {
    width: 2.5rem;
    height: 1.3rem;
    border-radius: 1rem;
    top: 0.15rem;
    left: -2.75rem;
    background: #ced4da;
    border: 1px solid #adb5bd;
}

.custom-switch .custom-control-label::after {
    width: 0.8rem;
    height: 0.8rem;
    border-radius: 50%;
    top: calc(0.15rem + 4px);
    left: calc(-2.75rem + 4px);
    background: #fff;
    transition: transform .2s ease-in-out;
}

.custom-switch .custom-control-input:checked ~ .custom-control-label::before {
    background-color: #28a745;
    border-color: #28a745;
}

.custom-switch .custom-control-input:checked ~ .custom-control-label::after {
    transform: translateX(1.2rem);
}

.custom-switch .custom-control-input:focus ~ .custom-control-label::before,
.custom-switch .custom-control-input:active ~ .custom-control-label::before {
    box-shadow: none !important;
    outline: none !important;
}
</style>
<div class="modal-dialog modal-dialog-centered <?php if($userId == 509 || $userId == 111) echo 'modal-lg'; ?>" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Machine Users</h5>
            <button type="button" class="close close_btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $key => $user): ?>
                        <tr>
                            <td><?php echo $key + 1; ?></td>
                            <td><?php echo $user['name']; ?></td>
                            <?php if ($userId == 509 || $userId == 111 || $userId == 1094): ?>
                                <td>
                                    <div class="custom-control custom-switch">
                                        <input
                                            type="checkbox"
                                            class="custom-control-input machine-user-status"
                                            id="userStatus<?php echo $user['id']; ?>"
                                            data-user-id="<?php echo $user['id']; ?>"
                                            <?php echo ($user['machine_status'] == '1') ? 'checked' : ''; ?>
                                        >
                                        <label class="custom-control-label" for="userStatus<?php echo $user['id']; ?>"></label>
                                    </div>
                                </td>
                            <?php else: ?>
                                <td>
                                    <?php if ($user['machine_status'] == '1') { ?>
                                        <span class="badge badge-success">Assigned</span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger">Not Assigned</span>
                                    <?php } ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $('.machine-user-status').on('change', function() {
        var userId = $(this).data('user-id');
        var status = $(this).is(':checked') ? '1' : '0';
        var machineId = <?= $machine_id ?>;

        $this = $(this); // Store the reference to the checkbox
        $this.prop('disabled', true); // Disable the checkbox while processing
        $.ajax({
            url: '<?= site_url('admin/icicipos/update_machine_user_status') ?>',
            type: 'POST',
            dataType: 'JSON',
            data: {
                user_id: userId,
                status: status,
                machine_id: machineId
            },
            success: function(response) {
                if(response.success) {
                    $swalGlobal('success', 'Status updated successfully');   
                }
                else {
                    $swalGlobal('error', response.message || 'Something went wrong!');   
                }
                $this.prop('disabled', false); // Re-enable the checkbox after processing
            },
            error: function(xhr, status, error) {
                console.error(error);
                $swalGlobal('error', 'Something went wrong!'); 
                $this.prop('disabled', false); // Re-enable the checkbox after processing  
            }
        });
    });
</script>