<?php 
$branch_login = (!getBranch());
?>

<div class="card shadow">
    <div class="card-header">
      <h5 class="mb-0">Discount Approve List</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="discountDatatable">
            <thead>
            <tr>
                <th scope="col">#</th>
                <?php if($branch_login) { ?>
                    <th scope="col">Branch</th>
                <?php } ?>
                <th scope="col">Patient Name</th>
                <th scope="col">Patient UHID</th>
                <th scope="col">Pharmacist Name</th>
                <th scope="col">Bill Amount</th>
                <th scope="col">Discount</th>
                <th scope="col">Bill Type</th>
                <th scope="col">Status</th>
                <th scope="col">Created at</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php /*
                    if($list){
                        foreach($list as $key => $value){
                            echo "<tr>";
                                $i = $key + 1;
                                echo "<td>{$i}</td>";
                                echo "<td>{$value['branchName']}</td>";
                                echo "<td>".(($value['aName'])?$value['aName']:($value['pName']?$value['pName']:''))."</td>";
                                echo "<td>".(($value['aUhid'])?$value['aUhid']:($value['pUhid']?$value['pUhid']:''))."</td>";
                                echo "<td>{$value['pharmaName']}</td>";
                                echo "<td>{$value['total_amount']}</td>";
                                if($value['discount_percentage']){
                                    echo "<td>{$value['discount_percentage']}%</td>";
                                }else{
                                    echo "<td>₹{$value['discount_percentage']}</td>";
                                }
                                echo "<td>{$value['discount_type']}</td>";
                                echo "<td>{$value['created_at']}</td>";
                                echo "<td><a href='javascript:;' class='action-icon customPopup' data-id='{$value['id']}' data-url='admin/Discount_Approval/discountApproveAdminModal' title='edit'> 
                                <i class='zmdi zmdi-edit'></i>
                                </a></td>";
                            echo "</tr>";
                        }
                    } */
                ?>
                
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        let table;

        table = $('#discountDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/Discount_approval/discountApproveByAdminList') ?>",

                type: "GET",

                data: function(d) {

                    d.date =
                        $('#grievance_filterDate').val();

                    d.search_text =
                        $('#grievance_globalSearch').val();
                }
            },

            columns: [{
                    data: 0
                },
                {
                    data: 1
                },
                {
                    data: 2
                },
                {
                    data: 3
                },
                {
                    data: 4
                },
                {
                    data: 5
                },
                {
                    data: 6
                },
                {
                    data: 7
                },
                {
                    data: 8
                },
                {
                    data: 9
                }
                <?php if ($branch_login) { ?>
                ,
                {
                    data: 10
                }
                <?php } ?>
            ]
        });
    });
</script>