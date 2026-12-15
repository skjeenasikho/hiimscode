<style>
    table.dataTable th {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
        white-space: nowrap;
    }

    table.dataTable td {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
        text-align: center;
        height: 25px;
        white-space: nowrap;
    }

    table.dataTable td ul {
        list-style-type: disc; 
        padding-left: 20px;
    }

    table.dataTable td li {
        list-style: unset;
    }

    table.dataTable td.child {
        text-align: justify;
    }

    table.dataTable {
        border-collapse: separate;
        empty-cells: hide;
    }

    .SerachDatatableFilter span {
        position: absolute;
        right: 0;
        z-index: 2;
        top: 0px;
        padding: 7px;
        background: transparent;
        color: black;
        cursor: pointer;

    }

    .SerachDatatableFilter input:focus {
        border: 1px solid #dbdbdb;
    }

    .SerachDatatableFilter input {
        padding-right: 28px;
        padding-left: 5px;

    }

    .form-group.has-search.position-relative.SerachDatatableFilter {
        margin-bottom: 2px;
    }

    .table thead th {
        vertical-align: top !important;
    }

</style>
<?php
$branch_login = (!getBranch());
?>

<div class="row">
    <div class="col-md-12">
        <h5 class="font-20 mt-15 mb-1">Retail Sales Report</h5>
    </div>

    <div class="col-md-12">
        <div class='pt-4 pb-4'>
            <div class="row">

                <?php if($branch_login) { ?>
                <div class="col-md-4">
                    <label>Date</label>
                    <select id="report_branchId" class="form-control selectpicker">
                        <option value="">--Select--</option>
                        <?php foreach($branch as $b): ?>
                            <option value="<?= $b->id ?>"><?= $b->name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php } else { ?>
                <input type="hidden" id="report_branchId" value="<?= getBranch() ?>">
                <?php } ?>

                <div class="col-md-4">
                    <div class="selectBranch">
                        <label>Date</label>
                        <input type="text" id="report_filterDate" class="form-control" />
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success text-light" id="report_resetFilters">Reset <i class="fa fa-refresh"></i></button>
                </div>

            </div>
        </div>
    </div>
</div>

<!--End of Action//-->
<div style="clear:both;"></div>

<table id="reportDatatable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Order Number</th>
            <th>Order Date</th>
            <th>Patient UHID</th>
            <th>Patient Name</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Discount</th>
            <th>Health Points</th>
            <th>Advance Amount</th>
            <th>Order Price</th>
            <th>Received Amount</th>
            <th>Due Amount</th>
            <th>Payment Mode</th>
            <th>Payment Method</th>
            <th>Transaction</th>
            <th>Razorpay RRN</th>
            <th>Razorpay Mode</th>
            <th>Split Amount</th>
            <th>Razorpay</th>
            <th>PayU</th>
            <th>Cash</th>
            <th>Other</th>
            <th>Payment Date</th>
            <th>Doctor Name</th>
            <th>Doctor JS ID</th>
            <th>Order Type</th>
            <th>Delivery Status</th>
            <th>Remarks</th>
            <th>Goods / Service</th>
            <th>Wallet Order</th>
            <th>Outstanding Wallet</th>
            <th>Payment Remark</th>
            <th>Patient Type</th>
            <th>WH Order ID</th>
            <th>Invoice Number</th>
            <th>Contact Number</th>
            <th>OPD Doctor</th>
            <th>OPD Doctor JS ID</th>
            <th>Franchise</th>
            <th>Discount Type</th>
            <th>SF Order ID</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<div style="clear:both;"></div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function() {
        $('.selectpicker').select2();

        let table;

        let start = moment();
        let end = moment();

        function cb(start, end) {

            let days = end.diff(start, 'days');

            if (days > 31) {
                alert('Maximum date range allowed is 31 days');
                return;
            }

            $('#report_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#report_filterDate').daterangepicker({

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

        table = $('#reportDatatable').DataTable({

            responsive: true,
            autoWidth: false,

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/ReportViewer/retail_sales_list') ?>",

                type: "POST",

                data: function(d) {

                    d.date =
                        $('#report_filterDate').val();

                    d.branch =
                        $('#report_branchId').val();

                }
            },

            columns: [
                { data: 0 },  // Order Number
                { data: 1 },  // Order Date
                { data: 2 },  // Patient UHID
                { data: 3 },  // Patient Name
                { data: 4 },  // Qty
                { data: 5 },  // Price
                { data: 6 },  // Discount
                { data: 7 },  // Health Points
                { data: 8 },  // Advance Amount
                { data: 9 },  // Order Price
                { data: 10 }, // Received Amount
                { data: 11 }, // Due Amount
                { data: 12 }, // Payment Mode
                { data: 13 }, // Payment Method
                { data: 14 }, // Transaction
                { data: 15 }, // Razorpay RRN
                { data: 16 }, // Razorpay Mode
                { data: 17 }, // Split Amount
                { data: 18 }, // Razorpay
                { data: 19 }, // PayU
                { data: 20 }, // Cash
                { data: 21 }, // Other
                { data: 22 }, // Payment Date
                { data: 23 }, // Doctor Name
                { data: 24 }, // Doctor JS ID
                { data: 25 }, // Order Type
                { data: 26 }, // Delivery Status
                { data: 27 }, // Remarks
                { data: 28 }, // Goods / Service
                { data: 29 }, // Wallet Order
                { data: 30 }, // Outstanding Wallet
                { data: 31 }, // Payment Remark
                { data: 32 }, // Patient Type
                { data: 33 }, // WH Order ID
                { data: 34 }, // Invoice Number
                { data: 35 }, // Contact Number
                { data: 36 }, // OPD Doctor
                { data: 37 }, // OPD Doctor JS ID
                { data: 38 }, // Franchise
                { data: 39 }, // Discount Type
                { data: 40 }  // SF Order ID
            ]
        });

        // reset
        $('#report_resetFilters').click(function() {

            start = moment();
            end = moment();

            cb(start, end);
        });

        $('#report_branchId').on('change', function() {
            table.ajax.reload();
        });

    });

</script>