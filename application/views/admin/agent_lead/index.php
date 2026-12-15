<div class="padding_10">
    <a href="<?php echo site_url('admin/vopd/index'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Agent Pre Booking'); ?></h5>
<!--Action-->
<div>
    <?php echo form_open_multipart('admin/vopd/index/', array("class" => "form-horizontal")); ?>
    <?php
    $branchId = $this->session->userdata('login_branch');
    if ($branchId == 0) {
    ?>
        <div class="float_left padding_10">
            <?php
            $this->CI->load->model('Branch_model');
            $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
            //print_r($dataArrBracnh);
            ?>
            <select name="branch_id" id="search_branch_id" class="form-control globalSelect2">
                <option value="">--Select Branch--</option>
                <?php
                for ($i = 0; $i < count($dataArrBracnh); $i++) {
                ?>
                    <option value="<?= $dataArrBracnh[$i]['id'] ?>" <?php if ($branch_id == $dataArrBracnh[$i]['id']) {
                                                                        echo "selected";
                                                                    } ?>><?= $dataArrBracnh[$i]['name'] ?></option>
                <?php
                }
                ?>
            </select>
        </div>
    <?php } else { ?>
        <input name="branch_id" type="hidden" value="<?php echo $branchId; ?>">
    <?php } ?>
    <div class="float_left padding_10">
        <ul class="left-side-navbar d-flex align-items-center">
            <li class="mr-15">
                Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker">
            </li>
            <li class="mr-15">
                to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker">
            </li>
            <li>
                Mobile <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static">
            </li>
        </ul>
    </div>
    <div class="float_left padding_10">
        <button type="submit" class="mr-0 btn btn-sm btn-success float_left">Search</button>
    </div>
    <?php echo form_close(); ?>
</div>
<!--End of Action//-->
<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>Booking ID</th>
            <th>Patient</th>
            <th>Contact</th>
            <th>Branch</th>
            <th>Doctor</th>
            <th>Booking Type</th>
            <th>Gender</th>
            <th>City</th>
            <th>State</th>
            <th>Created At</th>
            <th data-orderable="false">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php $sr = 1;
        // echo count($prebooking);
        // print('<pre>');
        // print_r($prebooking);
        // print('</pre>');
        foreach ($prebooking as $c) {
        ?>
            <tr>
                <td><?php echo $sr; ?></td>
                <td><a href="<?php echo site_url('admin/vopd/details/' . $c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
                <td><?php echo $c['prefix']." ".$c['patient']; ?></td>
                <td><?php echo  "XXXXX" . substr($c['contact_number'], 5, 12); ?></td>
                <td><?php echo $c['branch_name']; ?></td>
                <td><?php echo $c['doctor_name'] ? $c['doctor_name'] : 'N\A'; ?></td>
                <td><?php echo ucfirst($c['booking_type']); ?></td>
                <td><?php echo $c['gender']; ?></td>
                <td><?php echo $c['city']; ?></td>
                <td><?php echo $c['state']; ?></td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
                <td>
                    <a href="<?php echo site_url('admin/vopd/details/' . $c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
                </td>
            </tr>
        <?php $sr++;
        } ?>
    </tbody>
</table>
<!--End of Data display of appointment//-->

<!--JQuery-->
<script>
    $(".datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        onSelect: function(startDate, inst) {
            var endDate = $(".to_datepicker").val();
            if (new Date(startDate) > new Date(endDate)) {
                alert("Start Date must be less then end date");
                $(".datepicker").val('');
            }
        }
    });

    $(".to_datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        onSelect: function(endDate, inst) {
            var startDate = $(".datepicker").val();
            if (new Date(endDate) < new Date(startDate)) {
                alert("End Date must be greater then start date");
                $(".to_datepicker").val('');
            }

            var dtrange = new Date(startDate);
            dtrange.setMonth(dtrange.getMonth() + 1);
            if (new Date(dtrange) < new Date(endDate)) {
                alert("You can select maximun 1 month date range");
                $(".to_datepicker").val('');
            }

        }
    });
</script>
