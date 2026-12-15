<div class='row'>
    <div class="col-md-12">
        <form action='<?= base_url("diagnosticServices/createReportOrder") ?>' method="POST" id="createReportOrder" target="_blank">
            <input type="hidden" name='patient_id' value='<?= segment(3) ?>' />
            <input type="hidden" name='uhid' value='<?= $patient->uhid ?>' />
            <table class='table table-bordered'>
                <thead class="table-active">
                    <th>Diagnostic</th>
                    <th>Group</th>
                    <th>Sub Category Name</th>
                    <th>Price</th>
                    <th>Added Date</th>
                </thead>
                <tbody>
                <?php 
                    foreach($patientReport as $key => $value){ ?>
                    <tr>
                    <td><?= $value->itemName ?></td>
                    <td><?= $value->grpName ?></td>
                    <td><?= $value->subCatName ?></td>
                    <td><?= $value->dspRate ?></td>
                    <td class="d-flex" style='justify-content: space-between;'>
                        <div><?= date('Y-m-d h:i A', strtotime($value->created_at)) ?></div>
                        <button style='padding: 5px; !important;' data-url='<?= base_url("diagnosticServices/removeAddedReport?id=").base64_encode($value->dspId) ?>' type='submit' class='btn btn-danger text-light btn-sm cursor-pointer areYouSure'><i class='fa fa-trash'></i></button>
                    </td>
                    </tr>
                <?php } ?>
                </tbody>
                <tfoot>
                <tr>
                    <th colspan="3" style='text-align: end;'>Total Amount (₹)</th>
                    <th colspan="2">
                        <?= $totalAmount = array_sum(array_column($patientReport, 'dspRate')); ?>
                        <input type='hidden' name='recieved_amount' value='<?= $totalAmount??0 ?>' />
                    </th>
                </tr>
                <?php $this->load->view('blocks/paymentTrRow', ['layout'=>'patientDiagnostic']); ?>
                </tfoot>
            </table>
        </form>
    </div>
</div>