<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'ICICI Pos Machine List'); ?></h5>
<!--Action-->
<div class="mb-3">
    <div class="float_left padding_10">
        <a href="<?php echo site_url('admin/icicipos/add'); ?>"
            class="btn btn-success">Add</a>
    </div>
</div>
<!--End of Action//-->
<div style="clear:both;"></div>
<?php
$userID = $this->session->userdata('id');
?>
<!--Data display of users-->
<table id="machine-saving-datatable" class="table table-striped activate-select dt-responsive nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>ID</th>
            <th>Branch</th>
            <th>Role Name</th>
            <!-- <th>Username</th>
            <th>Password</th> -->
            <th>Mid</th>
            <th>Tid</th>
            <th>DeviceId</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)) {
            foreach ($data as $key => $machine) {
        ?>
                <tr>
                    <td><?= $key + 1; ?></td>
                    <td><?= $machine['id']; ?></td>
                    <td><?= $machine['branch_name']; ?></td>
                    <td><?= $machine['group_name']; ?></td>
                    <?php /*<td><?= $machine['username'] ?></td>
                    <td><?= $machine['password'] ?></td> */ ?>
                    <td><?= $machine['m_id'] ?></td>
                    <td><?= $machine['t_id'] ?></td>
                    <td><?= $machine['deviceId'] ?></td>
                    <td><?= ($machine['status'] == 1) ? 'Active' : 'Inactive' ?></td>
                    <td><?= date("d-m-Y h:i A", strtotime($machine['created_at'])); ?></td>

                    <td>
                        <a href="javascript:;" class="action-icon customPopup" title="View Users" data-url="admin/icicipos/machine_users" data-id="<?= $machine['id'] ?>"> <i class="zmdi zmdi-eye"></i></a>
                        <?php if ($userID == 509 || $userID == 111) { ?>
                            <a href="<?php echo site_url('admin/icicipos/edit/' . $machine['id']); ?>" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a>
                        <?php } ?>
                    </td>
                </tr>
            <?php
            }
        } else { ?>
            <tr>
                <td colspan="10" align="center">No record found!</td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<!--End of Data display of users//-->
<script>
    $(document).ready(function() {
    
    });
</script>