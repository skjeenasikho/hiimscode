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

</style>
<?php
$branch_login = (!getBranch());
?>

<div class="row">
    <div class="col-md-12">
        <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Licenses / NOC'); ?></h5>
    </div>

    <div class="col-md-12">
        <div class='pt-4 pb-4'>
            <div class="row">

                <div class="col-md-4">
                    <label>Search</label>
                    <input type="text" id="licenses_noc_globalSearch" class="form-control" placeholder="Search <?php if ($branch_login) { echo "branch,";} ?> license type, number, expiry...">
                </div>

                <div class="col-md-4">
                    <div class="selectBranch">
                        <label>Date</label>
                        <input type="text" id="licenses_noc_filterDate" class="form-control" />
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success text-light" id="licenses_noc_resetFilters">Reset <i class="fa fa-refresh"></i></button>
                    <button class="btn btn-success text-light" id="licenses_noc_export">Export <i class="fa fa-file-excel-o"></i></button>
                    <a class="btn btn-info text-light" href="<?= base_url('admin/kra/add_licenses_noc') ?>">Add <i class="fa fa-plus"></i></a>
                </div>

            </div>
        </div>
    </div>
</div>

<!--End of Action//-->
<div style="clear:both;"></div>

<table id="licenses_nocDatatable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <?php if ($branch_login) { ?>
                <th>Branch</th>
            <?php } ?>
            <th>License Type</th>
            <th>License Number</th>
            <th>Issued Authority</th>
            <th>Expiry Date</th>
            <th>Status</th>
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

            $('#licenses_noc_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#licenses_noc_filterDate').daterangepicker({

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

        table = $('#licenses_nocDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/kra/licenses_noc_listDatatable') ?>",

                type: "GET",

                data: function(d) {

                    d.date =
                        $('#licenses_noc_filterDate').val();

                    d.search_text =
                        $('#licenses_noc_globalSearch').val();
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
                }
                <?php if ($branch_login) { ?>,
                    {
                        data: 7
                    }
                <?php } ?>
            ]
        });

        // search
        $('#licenses_noc_globalSearch').on('keyup', function () {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }

        });

        // reset
        $('#licenses_noc_resetFilters').click(function() {

            $('#licenses_noc_globalSearch').val('');

            start = moment();
            end = moment();

            cb(start, end);
        });

        $('#licenses_noc_export').click(function() {

            let date = $('#licenses_noc_filterDate').val();

            let search_text = $('#licenses_noc_globalSearch').val();

            let url =
                "<?= base_url('admin/kra/licenses_noc_export') ?>?" +
                $.param({
                    date: date,
                    search_text: search_text
                });

            window.location.href = url;
        });

    });

    $(document).on('click', '.view_image', function() {
        let url = $(this).data('url');

        $('#modalImage')
            .off('error')
            .on('error', function () {
                $(this).attr(
                    'src',
                    '<?= base_url('public/uploads/no_image.jpg') ?>'
                );
            })
            .attr('src', url);

        $('#imageModal')
            .css('display', 'flex') // important for centering
            .hide()
            .fadeIn();
    });

    // close button
    $(document).on('click', '.close-btn', function() {
        $('#imageModal').fadeOut();
    });

    // close on outside click
    $(document).on('click', '#imageModal', function(e) {
        if (e.target.id === 'imageModal') {
            $(this).fadeOut();
        }
    });
</script>