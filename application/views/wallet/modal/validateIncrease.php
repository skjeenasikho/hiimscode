
   <style>
      .daterangepicker select {
  pointer-events: auto;
  opacity: 1;
}
   </style>
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Validate Increase</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="<?= base_url('wallet/validateIncrease') ?>" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
            <div class="modal-body">
               <?php crsfToken(); ?>
               <input type="hidden" name="wallet_id" value="<?= $id ?>" />
               <div class="row">
                  <div class="col-md-12">
                     <label>Date (DD-MM-YYYY)</label>
                     <input type="text" class="form-control" name="validate" />
                  </div>
                  <div class="col-md-12">
                     <div id="calendar-container" class="position-relative"></div>
                  </div>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary text-light">Save</button>
               <?php 
                 //echo ($amount - $refund[0]->totalMedicineAmount > 0 ) && '<button type="submit" class="btn btn-primary text-light">Refund</button>';
               
               ?>
               
            </div>
         </form>
      </div>
   </div>
   <script>
    $(function() {
      $('input[name="validate"]').daterangepicker({
        singleDatePicker: true,  // Enable single date picker
        showDropdowns: true,     // Enable dropdowns for month and year
        minYear: <?= date('Y' , strtotime('-1 year')) ?>,           // Minimum year
        maxYear: parseInt(moment().format('YYYY'), 10), // Maximum year
        minDate: moment(), // Minimum selectable date
        maxDate: moment(`<?= date('Y-m-d' , strtotime('+1 year')) ?>`),       // Maximum selectable date (today)
        parentEl: '#calendar-container',
        minDate: moment(),            // Disable past dates
        locale: {
          format: 'DD-MM-YYYY'        // Set custom date format
        },
      });
    });
   </script>