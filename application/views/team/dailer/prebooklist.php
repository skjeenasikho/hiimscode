
<div class='' style="margin-bottom: 10px;">
    <div class="" style="display: flex;justify-content: end;">
        <input type="hidden" id="loginBranchId" value='<?= getBranch(); ?>'>
        <div class="selectBranch" style="width: 30%; margin-right: 10px;">
            <input name="dates" class="form-control" placeholder="Date Filter Start to End" />
        </div>
        <button class="btn btn-success text-light" id="resetOpdDatatable">Reset</button>
    </div>
</div>
<table id="preBookingDatatable" class="table activate-select dt-responsive table-bordered">
<thead>
    <tr>
        <th>#</th>
        <th>Patient</th>
        <th style="width: 16% !important;">Contact Number</th>
        <th>Branch</th>
        <th>Doctor</th>
        <th>Gender</th>
        <th>Created at</th>
    </tr>
</thead>
<tbody>
</tbody>
</table>
<?= tableSkalton(7, 9) ?>