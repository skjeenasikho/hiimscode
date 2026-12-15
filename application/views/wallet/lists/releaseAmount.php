<div class="patientDetails mt-4">
    <div class="p-fieldset">
        <fieldset>
            <div class="p-fieldset-content">
                <h6>Release History</h6>
                <table id="patient-wallent-ins" class="table activate-select dt-responsive ">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Wallet #</th>
                            <th>Release Amount</th>
                            <th>Release By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($release as $key => $value){  ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= $value->wallet_id ?></td>
                                    <td><?= india_money_format($value->release_amount)  ?></td>
                                    <td><?= ucfirst($value->addedBy). " (". ($value->branchName). ")"  ?></td>
                                    <td><?= date('Y-m-d h:i A', strtotime($value->created_at)) ?></td>
                                </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </fieldset>
    </div>
</div>