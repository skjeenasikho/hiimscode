<div class="patientDetails mt-4">
    <div class="p-fieldset">
        <fieldset>
            <div class="p-fieldset-content">
                <h6>Refund</h6>
                <?php 
                    $header = [ 'Wallet Id#', 'Requested By', 'Approved By', 'Status', 'Refund Amount', 'Reason', 'Method', 'Bank Name', 'Bank Account', 'IFSC Code', 'Date'];
                ?>

                <table class='table table-sm small' style="font-size: 13px;">
                    <thead>
                        <tr>
                            <?php 
                                foreach($header as $value){
                                    echo "<th>{$value}</th>";
                                }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($refundList as $value){
                                echo "<tr>";
                                foreach($value as $key){
                                    echo "<td>{$key}</td>";
                                }
                                echo "</tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </fieldset>
    </div>
</div>