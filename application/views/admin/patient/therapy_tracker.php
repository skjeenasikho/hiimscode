<?php
    $userGroupID=$this->session->userdata('group_id');
    $this->CI->load->model('Users_model'); 
    $therapistManagerArr = $this->CI->Users_model->get_users_therapist_manager();
?>
<style>
    .child .dtr-details li{
        display: flex;
        border-bottom: 1px solid #c8c8c8 !important;
    }

    .child .dtr-details{
        width: 100%;
    }

    .child .dtr-details li span.dtr-title{
        min-width : 120px !important;
    }

    .child{
        padding-bottom: 35px;
    }

</style>
<div class='row mb-4'>
    <div class="selectBranch col-md-6">
        <div class='d-flex'>
            <div class='w-100'>
                <label class='mr-3'>Date</label>
                <input name="dates" class="form-control" />
            </div>
            <div class='w-100 ml-5'>
                <?php if(!getBranch()){ ?>
                <label class='mr-3'>Branch</label>
                <select class='form-control' id='branchSelection'>
                    <option value=''>All</option>
                    <?php 
                        if($branch){
                            foreach($branch as $value){
                                $selected = ($_GET['branch_id'] == $value['id'] )?'selected':'';
                                echo "<option {$selected} value='{$value['id']}'>{$value['name']}</option>";
                            }
                        }
                    ?>
                </select>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class='col-md-6 mb-2'>
        <a href='javascript:;' class='btn btn-info customPopup float-right' data-id='' data-url='admin/patient/addTherapyTraker'>Add</a>
    </div>
</div>

<div class='row'>
    <div class='col-md-12'>
        <table class="table table-striped table-bordered dt-responsive nowrap" id="therapyTable" style='margin-top: -1px !important;'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Status</th>
                    <?php 
                        if(!getBranch()){
                            echo '<th>Branch</th>';
                        }
                    ?>
                    <th>UHID</th>
                    <th>Patient Name</th>
                    <th>Gender</th>
                    <th>Type</th>
                    <th>Therapy</th>
                    <th>Therapy Price</th>
                    <th>Therapist</th>		
                    <th>Therapy Room</th>
                    <th>Duration</th>
                    <th>Added By</th>
                    <th>Role</th>
                    <th>Created Date</th>
                    
                </tr>
            </thead>
            <?php 
            $srno=1;
            foreach($service as $key => $c){ ?> 
            <tr>
                <td><?php echo $srno ?></td>
                <td>
                    <div style='width: 110px;'>
                        <span class='text-<?= ($c['status'] == 'completed')?'success':'danger' ?>'><?php echo ucfirst($c['status']); ?></span> 
                        <a href="javascript:;" style='float: inline-end;' class="action-icon  <?= ($c['status'] == 'pending')?'customPopup': '' ?>" data-id='<?= $c['id'] ?>' data-url='admin/patient/addTherapyTraker'><?= ($c['status'] == 'pending')?'<i class="text-danger zmdi zmdi-edit"></i></a>': '<i class="text-success fa fa-check"></i></a>' ?>
                    </div>
                </td>
                <?php 
                    if(!getBranch()){
                        echo "<td>{$c['branchName']}</td>";
                    }
                ?>
                <td><a><?php echo $c['uhid']; ?> </a></td>
                <td><?php echo $c['patient']; ?> </td>
                <td><?php echo $c['gender']; ?> </td>
                <td><?php echo $c['patient_type']; ?> </td>
                <td><?php echo $c['service_name']; ?> </td>
                <td><?php echo $c['service_price']; ?> </td>
                <td><?php echo $c['therapist_name']??'N/A'; ?> </td>
                <td><?php echo $c['room_number']??'N/A'; ?> </td>
                <td>
                    <div>
                        <?php 
                            if (empty($c['time_slot']) || $c['time_slot'] == '0000-00-00 00:00:00') {
                                $c['time_slot'] = $c['created_at'];
                            }
                            $startDate = date('Y-m-d', strtotime($c['time_slot'])); 
                            echo '<div>';
                                echo $startDate;
                            echo '</div>';
                            echo '<div>';
                                echo date('H:i', strtotime($c['time_slot']));
                            echo '</div>';
                            echo '<div>';
                                echo ' to ';
                            echo '</div>';
                            echo '<div>';
                                echo !empty($c['end_time'])? 
                                    date('H:i', strtotime($c['end_time'])) 
                                    : date('H:i', strtotime($c['time_slot'] . " +{$c['duration']} minutes")); 
                            echo '</div>';
                            
                        ?> 
                    </div>
                </td>
                <td><?= $c['addedByName']; ?></td>
                <td><?= $c['groupName']; ?></td>
                <td><?php echo date('Y-m-d', strtotime($c['created_at'])); ?> </td>
                
            </tr>
            <?php $srno++; } ?>
            </table>
    </div>
</div>
<script>
    $('#branchSelection').select2();
    $('#branchSelection').on('select2:select', function (e) {
        let url = new URL(window.location.href);
        let branchId = $(this).val(); 
        url.searchParams.set("branch_id", branchId);
        window.location.href = url.toString();
    });
</script>