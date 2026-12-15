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

<div class="row">
    <div class="col-md-12">
        <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Licenses / NOC Types'); ?></h5>
    </div>

    <div class="col-md-12">
        <div class='pt-4 pb-4'>
            <div class="row">

                <div class="col-md-4">
                    <label>Search</label>
                    <input type="text" id="licenses_noc_globalSearch" class="form-control" placeholder="Search text...">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success text-light" id="licenses_noc_resetFilters">Reset <i class="fa fa-refresh"></i></button>
                    <a class="btn btn-info text-light" href="<?= base_url('admin/kra/add_licenses_noc_types') ?>">Add <i class="fa fa-plus"></i></a>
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
            <th>Title</th>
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

        table = $('#licenses_nocDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/kra/licenses_noc_types_listDatatable') ?>",

                type: "GET",

                data: function(d) {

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
                }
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

        });

    });
</script>