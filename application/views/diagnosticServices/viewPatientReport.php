<div class="actionBar d-flex" style="justify-content: space-between;">
    <a  href="<?= $_GET['back']??base_url('/') ?>" id="tbl_medicine_bill" class="btn btn-danger">
        <i class="arrow_left"></i> Back
    </a>
</div>
<div class="patientDetails mt-4">
    <?php $patientSingleDetail = ($orderDetails)? end($orderDetails): [];?>
    <div class="p-fieldset">
        <fieldset>
            <legend><strong>Patient:</strong> <?= ucfirst($patientSingleDetail['patientName']) ?> (<?= $patientSingleDetail['uhid'] ?>)</legend>
            <div class="p-fieldset-content">
                <div class="addLabReport">
                    <div class="card" style="border: 1px solid #d1d5db; -webkit-box-shadow: none; box-shadow: none;">
                      <div class="card-body p-2">
                          <h5 class="card-title">Report List</h5>
                          <table class="table table-bordered">
                                <thead>
                                    <tr>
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
                                        $isCancel = $value['is_cancelled']? " <span class='text-danger'>(cancel)</span>": '';
                                ?>
                                        <tr>
                                            <td><?= $value['diag_service_name'] . " {$isCancel}" ?></td>
                                            <td><?= $value['grpName'] ?></td>
                                            <td><?= $value['subCatName'] ?></td>
                                            <td><?= $value['rate'] ?></td>
                                            <td><?= date('d-m-Y h:i A', strtotime($value['created_at'])) ?></td>
                                        </tr>
                                <?php    
                                    }
                                }
                                ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan='2'></th>
                                        <th>Total Amount</th>
                                        <th><?= array_sum(array_column($orderDetails,'rate')) ?></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                          </table>
                      </div>
                    </div>
                </div>
            </div>
        </fieldset>
    </div>
</div>