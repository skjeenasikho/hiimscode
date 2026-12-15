<div class="row">
    <div class="col-md-3">
        <label>Mode <span class='text-danger'>*</span></label>
        <select name="payment[payment_mode][]"  class="form-control required">
            <option value="">--Select--</option>
            <option value="online">Online</option>
            <option value="offline">Offline(Cash)</option>
        </select>
    </div>
    <div class="col-md-3">
        <label>Method</label>
        <select name="payment[payment_method][]" class="form-control payment_method required">
            <option value="">--Select--</option>
            <option value="Paytm">Paytm</option>
            <option value="Google Pay">Google Pay</option>
            <option value="Phone Pay">Phone Pay</option>
            <option value="Netbanking">Netbanking </option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Debit cards">Debit cards</option>
            <option value="Credit Cards">Credit Cards</option>
            <option value="Save In">Savein</option>
            <option value="Other">Other/Cash</option>
        </select>
    </div>
    <div class="col-md-3">
        <label>Transaction ID</label>
        <input type="text" name="payment[transaction_id][]"  value="" class="form-control">
    </div>
    <div class="col-md-3">
        <label>Amount <span class='text-danger'>*</span></label>
        <input type="text" name="payment[amount][]" value="" class="form-control required amountFirstHalf">
    </div>
    <div class="col-md-3">
        <label>Transaction Date <span class='text-danger'>*</span></label>
        <div class="d-flex orderCalanderIcon position-relative">
            <input type="text" name="payment[transaction_date][]" value="<?= date('d-m-Y')  ?>" class="form-control datepickersPermissionMedicine" onclick="appendDatePick()" required readonly>
            <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
        </div>
    </div>
    <div class="col-md-3">
        <label>Remark</label>
        <input type="text" name="payment[payment_remark][]" class='form-control' />
    </div>
</div>