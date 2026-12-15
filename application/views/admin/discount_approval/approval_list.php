<div class="card shadow" style="box-shadow:none !important;">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Discount Approve List</h5>
        <div class="d-flex align-items-center col-md-8 justify-content-end px-0">
            <input type="text"
                id="discount_globalSearch"
                class="form-control mr-2 col-md-8"
                placeholder="Search branch, pharmacist, manager, email">

            <button type="button"
                data-url="admin/Discount_approval/addPermission"
                data-id=""
                class="btn btn-info text-light customPopup">
                Add
            </button>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="discountDatatable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Branch</th>
                    <th>Pharmacist</th>
                    <th>Permission To</th>
                    <th>Email To</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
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

                url: "<?= base_url('admin/Discount_approval/discountApprovalList') ?>",

                type: "GET",

                data: function(d) {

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
                }
            ]
        });

        // search
        $('#discount_globalSearch').on('keyup', function() {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }
        });

        $(document).on('click', '.editDiscountPermission', function () {
            window.editDiscountPermission = $(this).data('branch');
        });
    });
</script>