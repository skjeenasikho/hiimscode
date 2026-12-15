<?php
$branch_login = (!getBranch());
?>

<div class="card shadow">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Discount Approve List</h5>
        <div class="row col-md-8">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" id="discount_globalSearch" style="max-width: 500px;" placeholder="Search UHID, Patient Name, Requester Name">
            </div>
            <div class="col-md-6">
                <input type="text" id="discount_filterDate" class="form-control" />
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="discountDatatable">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <?php if ($branch_login) { ?>
                        <th scope="col">Branch</th>
                    <?php } ?>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Patient UHID</th>
                    <th scope="col">Requester Name</th>
                    <th scope="col">Bill Amount</th>
                    <th scope="col">Discount</th>
                    <th scope="col">Bill Type</th>
                    <th scope="col" style="width: 110px;">Status</th>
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
        let start = moment();
        let end = moment();

        function cb(start, end) {

            let days = end.diff(start, 'days');

            if (days > 31) {
                alert('Maximum date range allowed is 31 days');
                return;
            }

            $('#discount_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#discount_filterDate').daterangepicker({

            autoUpdateInput: false,

            locale: {
                format: 'MMMM D, YYYY'
            },

            startDate: start,
            endDate: end,

            maxSpan: {
                days: 31
            },

            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [
                    moment().subtract(1, 'days'),
                    moment().subtract(1, 'days')
                ],
                'Last 7 Days': [
                    moment().subtract(6, 'days'),
                    moment()
                ],
                'Last 30 Days': [
                    moment().subtract(29, 'days'),
                    moment()
                ],
                'This Month': [
                    moment().startOf('month'),
                    moment().endOf('month')
                ],
                'Last Month': [
                    moment().subtract(1, 'month').startOf('month'),
                    moment().subtract(1, 'month').endOf('month')
                ]
            }

        }, cb);

        // default value set
        cb(start, end);

        table = $('#discountDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('Discount_approval/discountApproveByAdminList') ?>",

                type: "GET",

                data: function(d) {

                    d.date =
                        $('#discount_filterDate').val();

                    d.search_text =
                        $('#discount_globalSearch').val();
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
                <?php if ($branch_login) { ?>,
                    {
                        data: 10
                    }
                <?php } ?>
            ]
        });

        // search
        $('#discount_globalSearch').on('keyup', function() {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }
        });
    });
</script>