<style>
    table.dataTable th {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
    }

    table.dataTable td {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
        text-align: center;
        height: 25px;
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

    #opdDatatable_filter {
        display: none !important;
    }

    .table thead th {
        vertical-align: top !important;
    }

    .grievance-overdue td {
        background: #ffe5e5 !important;
    }

    .grievance-overdue:hover td {
        background: #ffd6d6 !important;
    }
</style>
<?php
$branch_login = (!getBranch());
?>

<div class="row">
    <div class="col-md-12">
        <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Grievance Resolution'); ?></h5>
    </div>

    <div class="col-md-12">
        <div class='pt-4 pb-4'>
            <div class="row">

                <div class="col-md-4">
                    <label>Search</label>
                    <input type="text" id="grievance_globalSearch" class="form-control" placeholder="Search <?php if ($branch_login) { echo "Branch,";} ?> UHID/Emp ID, Name, concerned person...">
                </div>

                <div class="col-md-4">
                    <div class="selectBranch">
                        <label>Date</label>
                        <input type="text" id="grievance_filterDate" class="form-control" />
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success text-light" id="grievance_resetFilters">Reset <i class="fa fa-refresh"></i></button>
                    <button class="btn btn-success text-light" id="grievance_export">Export <i class="fa fa-file-excel-o"></i></button>
                    <a class="btn btn-info text-light" href="<?= base_url('admin/kra/add_grievance') ?>">Add <i class="fa fa-plus"></i></a>
                </div>

            </div>
        </div>
    </div>
</div>



<!--End of Action//-->
<div style="clear:both;"></div>

<table id="grievanceDatatable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <?php if ($branch_login) { ?>
                <th>Branch</th>
            <?php } ?>
            <th>Patient/Employee Name</th>
            <th>UHID/Employee Id</th>
            <th>Added By</th>
            <th>Concerned Person</th>
            <th>Complaint Date & Time</th>
            <th>To Be Resolved</th>
            <th>Resolution Date & Time</th>
            <th width="9.3%">Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<div style="clear:both;"></div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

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

            $('#grievance_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#grievance_filterDate').daterangepicker({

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

        table = $('#grievanceDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/kra/grievance_listDatatable') ?>",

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

        // search
        $('#grievance_globalSearch').on('keyup', function () {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }

        });

        // reset
        $('#grievance_resetFilters').click(function() {

            $('#grievance_globalSearch').val('');

            start = moment();
            end = moment();

            cb(start, end);
        });

        $('#grievance_export').click(function () {

            let date = $('#grievance_filterDate').val();

            let search_text = $('#grievance_globalSearch').val();

            let url =
                "<?= base_url('admin/kra/grievance_export') ?>?"
                + $.param({
                    date: date,
                    search_text: search_text
                });

            window.location.href = url;
        });

    });
</script>