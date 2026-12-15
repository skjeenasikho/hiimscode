<div class="actionBar d-flex" style="justify-content: space-between;">
    <a  href="<?= $_GET['back']??base_url('/') ?>" id="tbl_medicine_bill" class="btn btn-danger">
        <i class="arrow_left"></i> Back
    </a>
</div>
<div class="patientDetails mt-4">
    <?php $patientSingleDetail = ($orderDetails)? end($orderDetails): []; ?>
    <div class="p-fieldset">
        <fieldset>
            <legend><strong>Patient:</strong> <?= ucfirst($patientSingleDetail['patientName']) ?> (<?= $patientSingleDetail['uhid'] ?>)</legend>
            <div class="p-fieldset-content">
                <div class="addLabReport">
                    <div class="card" style="border: 1px solid #d1d5db; -webkit-box-shadow: none; box-shadow: none;">
                      <div class="card-body p-2">
                          <div class='reportList'>
                              <h5 class="card-title">Report List</h5>
                              <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><input type='checkbox' class='cursor-pointer ' id="checkAll" name='allCheck' /></th>
                                            <th>Test</th>
                                            <th>Group</th>
                                            <th>Sub Category Name</th>
                                            <th>Amount</th>
                                            <th>Added Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    if($orderDetails){
                                        foreach($orderDetails as $key => $value){
                                    ?>
                                            <tr>
                                                <td><?php if(!$value['is_cancelled']){ ?>
                                                        <input type='checkbox' class='cursor-pointer single-check' name='cancelReportId' value='<?= $value['id']  ?>' />
                                                    <?php }else{
                                                        echo "<span class='text-danger'>Cancelled</span>";
                                                    } ?>
                                                </td>
                                                <td><?= $value['diag_service_name'] ?></td>
                                                <td><?= $value['grpName'] ?></td>
                                                <td><?= $value['subCatName'] ?></td>
                                                <td class='rate'><?= $value['rate'] ?></td>
                                                <td><?= date('d-m-Y h:i A', strtotime($value['created_at'])) ?></td>
                                            </tr>
                                    <?php    
                                        }
                                    }
                                    ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan='3'></th>
                                            <th>Total Amount</th>
                                            <th><?= array_sum(array_column($orderDetails,'rate')) ?></th>
                                            <th></th>
                                        </tr>
                                        <tr class='refundFooter' style='display: none;'>
                                           <th colspan='3'></th>
                                           <th>Refund Amount</th>
                                           <th id='refundAmount'></th> 
                                        </tr>
                                        <tr class='refundFooter' style='display: none;'>
                                           <th colspan='3'></th>
                                           <th>Remark</th>
                                           <th colspan='2' id='refundRemark'><textarea name='remark' oninput='onlyAlphaAndNumber(this)' class='form-control' rows='4' ></textarea></th> 
                                        </tr>
                                        <tr class='refundFooter' style='display: none;'>
                                           <th colspan='6'><button class='btn btn-danger float-right text-light'  id='cancelReportBtn'>Cancel</button></th>
                                        </tr>
                                    </tfoot>
                              </table>
                          </div>
                          <?php if($cancelReport){ ?>
                            <div class='reportListCancelDetails mt-2'>
                                    <h5 class="card-title">Cancel Reports</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Total Cancel Report</th>
                                                <th>Total Amount</th>
                                                <th>Remark</th>
                                                <th>Cancel By</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?= $cancelReport['total_report'] ?></td>
                                                <td><?= $cancelReport['totalAmount'] ?></td>
                                                <td><?= $cancelReport['remark'] ?></td>
                                                <td><?= $cancelReport['cancelByName'] ?></td>
                                                <td><?= date('Y-m-d h:i A', strtotime($cancelReport['created_at'])); ?></td>
                                            </tr>
                                        </tbody>

                                    </table>
                            </div>
                          <?php } ?>
                      </div>
                    </div>
                </div>
            </div>
        </fieldset>
    </div>
</div>
<?php section('script') ?>

<script>

    $(document).on('change', '#checkAll', function () {
        $('.single-check').prop('checked', $(this).is(':checked'));
        refundAmount()
    });
    
    $(document).on('change', '.single-check', function () {
        let total   = $('.single-check').length;
        let checked = $('.single-check' + ':checked').length;
        $('#checkAll').prop('checked', total === checked);
        refundAmount()
    });

    function refundAmount(){
        let checkedRefund = $('.single-check' + ':checked').length;
        $('.refundFooter').css({'display' : 'none'});
        $('#refundAmount').html('');
        if (checkedRefund > 0) {
            let totalRefundAmount = 0;
            $('.refundFooter').show();
            $('.single-check:checked').each(function () {
                let rate = $(this).closest('tr').find('.rate').text();
                totalRefundAmount += parseFloat(rate) || 0;
            });
            $('#refundAmount').html(totalRefundAmount.toFixed(2));
        }
    }

    $(document).on('click', '#cancelReportBtn', function(){
        let cancelReport = [];
        let order_id = `<?= segment(3) ?>`
        $('.single-check:checked').each(function () {
            cancelReport.push($(this).val());
        });
        let remark = $('#refundRemark').find('textarea').val();

        if(remark == ''){
            $('#refundRemark').find('textarea').css({'border' : '1px solid #dc3545'});
            return false;
        }

        if(cancelReport.length > 0 && remark != '' ){
            let ids = cancelReport.join('-');
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able cancel this report!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, cancel it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `<?= base_url('diagnosticServices/cancelReport?') ?>order_id=${order_id}&report=${ids}&remark=` + encodeURIComponent(remark)
                }
            });
        }
    })


</script>

<?php end_section() ?>