<style>
  .p-fieldset fieldset{border:1px solid #d1d5db;border-radius:10px;padding:1.5rem;margin:20px 0;background:#fff}.p-fieldset legend{padding:6px 14px;font-weight:600;background:#fff;border:1px solid #d1d5db;border-radius:6px;font-size:13px;width:auto!important}.p-fieldset-content{line-height:1.6;font-size:15px;color:#4b5563}
  .swal2-popup .swal2-styled.swal2-confirm{
    color: white !important;
    font-size: 14px;
  }
</style>
<?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($patient->branch_id)) {
    $branch = $CI->Branch_model->get_branch($patient->branch_id);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}
$CI =& get_instance();
$group_id = $CI->session->userdata('group_id');
$paymentTypeMap = [
    5 => 'medicine_order_fee',
    7 => 'service_order_fee',
    8 => 'consultancy_fee',
];
$paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';
?>
<script>
    var UHID          = "<?php echo $patient->uhid; ?>";
    var patientName   = "<?php echo addslashes($patient->patient); ?>";
    var patientPhone  = "<?php echo $patient->contact_number; ?>";
   // var payableAmount = "<?php //echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $patient->id; ?>";
    var reference_type          	= "lab";

</script>
<div class="actionBar d-flex" style="justify-content: space-between;">
    <a  href="<?= $_GET['back']??base_url('/') ?>" id="tbl_medicine_bill" class="btn btn-danger">
        <i class="arrow_left"></i> Back
    </a>
</div>
<div class="patientDetails mt-4">
    <div class="p-fieldset">
        <fieldset>
            <legend><strong>Patient:</strong> <?= ucfirst($patient->patient) ?> (<?= $patient->uhid ?>)</legend>
            <div class="p-fieldset-content">
                <div class="addLabReport">
                    <div class="card" style="border: 1px solid #d1d5db; -webkit-box-shadow: none; box-shadow: none;">
                      <div class="card-body p-2">
                          <h5 class="card-title">Report</h5>
                          <?php include APPPATH . "views/diagnosticServices/selectedPatientReportForm.php" ?>
                      </div>
                    </div>
                </div>
                <?php if($patientReport){ ?>
                  <div class="addedReport">
                      <div class="card" style="border: 1px solid #d1d5db; -webkit-box-shadow: none; box-shadow: none;">
                        <div class="card-body p-2">
                            <h5 class="card-title">Patient Report</h5>
                            <?php include APPPATH . "views/diagnosticServices/addedPatientReportForm.php" ?>
                        </div>
                      </div>
                  </div>
                <?php } ?>
                <?php if($reportInvoice){ ?>
                  <div class="reportInvoice">
                      <div class="card" style="border: 1px solid #d1d5db; -webkit-box-shadow: none; box-shadow: none;">
                        <div class="card-body p-2">
                            <h5 class="card-title">Report Details and Invoices</h5>
                            <?php include APPPATH . "views/diagnosticServices/reportDetailsAndInvoices.php" ?>
                        </div>
                      </div>
                  </div>
                <?php } ?>
            </div>
        </fieldset>
    </div>
</div>
<?php section('script') ?>
<script>
    $('#parentLabTestReport').select2();
    //var hiimsServices = <?= $hiimsServices ?>;
    var hiimsServices = <?= json_encode([1]) ?>;

    $(document).on('select2:select', 'select[name="report[]"]', function (e) {
        let currentSelect = $(this);
        let selectedValue = e.params.data.id;
        let alreadySelected = false;
        let fibroScanReport = false;
        let isSelectedJSLL = hiimsServices.includes(selectedValue);
        let hasAnyJSLL = false;
        let hasAnyNormal = false;
        $('select[name="report[]"]').each(function (i,v) {
            if(this === currentSelect[0]) {
                return true; 
            }
            if($(this).val() == selectedValue) {
                alreadySelected = true;
                return false;
            }
            if (hiimsServices.includes($(this).val())) {
                hasAnyJSLL = true;
            } else {
                hasAnyNormal = true;
            }

            if (isSelectedJSLL && hasAnyNormal) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "JSLL services cannot be mixed with other services.",
                });
                currentSelect.val(null).trigger('change');
                currentSelect.closest('tr').remove();
                return false;
            }

            if (!isSelectedJSLL && hasAnyJSLL) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Other services cannot be mixed with JSLL services.",
                });
                currentSelect.val(null).trigger('change');
                currentSelect.closest('tr').remove();
                return false;
            }
        });

        if (alreadySelected) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "This report already added. Please try another",
            });
            currentSelect.val(null).trigger('change');
            return false;
        }
        let tr = currentSelect.closest('tr');
        tr.find('.grpName, .subCatName, .rate').text('N/A');
        let option = e.params.data.element;
        let { grpname, subcatname, rate } = $(option).data();
        tr.find('.grpName').text(grpname ?? 'N/A');
        tr.find('.subCatName').text(subcatname ?? 'N/A');
        tr.find('.rate').text(rate ?? 'N/A');

    });

    $(document).on('click', '.trDelete', function(){
        $(this).closest('tr').remove();
    })

    $(document).on('click', '.addMore', function () {
        let form = $(this).closest('form');
        let tbody = form.find('table tbody');
        let firstTr = tbody.find('tr').eq(0);
        let firstSelect2 = firstTr.find('.labTestReport');
        firstSelect2.select2('destroy');
        let tr = firstTr.clone(false);
        tr.find('.select2').remove();
        tr.find('.labTestReport').removeAttr('data-select2-id').removeClass('select2-hidden-accessible');

        tr.find('.grpName, .subCatName, .rate').text('N/A');
        let deleteBtn = tr.find('.trDeleteAccess');
        deleteBtn.removeClass('d-none');
        deleteBtn.addClass('trDelete');

        let original = firstTr.find('.labTestReport');

        let id = 'labTestReport' + Date.now();

        let select = $('<select/>', { id: id, class: 'labTestReport' + id, name: 'report[]' });
        select.append(new Option('--Select--', ''));

        original.find('option').each(function () {
        if ($(this).val()) {
            let opt = $('<option/>', {
                value: $(this).val(),
                text: $(this).text()
            });
            $.each(this.attributes, function () {
                if (this.name.startsWith("data-")) {
                    opt.attr(this.name, this.value);
                }
            });
            select.append(opt);
        }
        });

        tr.find('.reportSelectedTd').html(select);
        tbody.append(tr);
        $(select).select2();
        $(firstSelect2).select2();
    });

    $(document).on('click', '.areYouSure', function(e){
        e.preventDefault();
        let url = $(this).data('url');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, remove it!"
        }).then((result) => {
            if (result.isConfirmed) {
                location.href = url;
            }
        });
    })
</script>
<?php end_section() ?>