
<style>

    .diagnosticOrderContainer p{
        margin: 0px;
        padding: 0px 6px; 
        color: #6c757d;
        font-size: 13px;
    }

    .diagnosticOrderContainer .diagnosticListing {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #e1e1e1;
        padding: 5px 0px;
    }

    .diagnosticOrderContainer {
    display: flex;
}

.diagnosticOrderContainer > .col-md-6, .diagnosticOrderContainer > .col-md-4 {
    display: flex;
}

.diagnosticOrderContainer .card {
    width: 100%;
    margin: 0;
}

</style>
<a href='<?= $_GET['back'] ?>' class='btn btn-danger'>Back</a>
<div class="row mt-2 diagnosticOrderContainer">
    <?php 
    
        $colmd6 = [
            'Order_Details' => [
                'Order#' => str_pad($order['id'], 6, 0, STR_PAD_LEFT),
                'Branch' => $order['branchName']??'N/A',
                'Discount' => 00,
                'Final_Amount' => "₹".number_format($order['final_amount'], 2, '.', ','),
                'Status'       => 'Success',
                'Date'         => date('Y-m-d h:i', strtotime($order['created_at']))
            ],
            'Patient_Details' => [
                'Name' => $order['patientName']??'N/A',
                'UHID' => $order['uhid']??'N/A',
                'State' => $order['patientState']??'N/A',
                'City'  => $order['patientCity']??'N/A',
                'Address' => $order['patientAddress']??'N/A',
                'Pincode' => $order['patientPincode']??'N/A'
            ]
        ];

        $dspayDetails = json_decode($order['dspayDetails'], true);

        foreach($colmd6 as $parentKey => $value){
            $parentKey = str_replace('_', ' ', $parentKey);
            echo "<div class='col-md-6' style='padding: 2px;'>
                    <div class='card'>
                        <div class='card-body'>
                            <h4 class='card-title' style='font-size: 15px;'>{$parentKey}</h4>
                            <div class='details' style='width: 100%;'>";
                                foreach($value as $key => $childValue){
                                    $key = str_replace('_', '', $key);
                                    echo "<div class='diagnosticListing'>
                                            <p>{$key}</p>
                                            <p>{$childValue}</p>
                                        </div>";
                                }
                            echo "
                                </div>
                        </div>
                    </div>
                </div>";
                            
        }

        echo "<div class='col-md-6' style='padding: 2px;'>
                <div class='card paymentCard'>
                    <div class='card-body'>
                        <h4 class='card-title' style='font-size: 15px;'>Payment Details</h4>
                        <div class='details' style='width: 100%;'>";
                            foreach($dspayDetails as $parentKey => $value){
                                $i = $parentKey + 1;
                                echo "<div class='diagnosticListing alert alert-dark'>
                                            <p></p>
                                        </div>";
                                foreach($value as $key => $childValue){
                                    $key = ucfirst(str_replace('_', '', $key));
                                    echo "<div class='diagnosticListing'>
                                            <p>{$key}</p>
                                            <p>{$childValue}</p>
                                        </div>";
                                }
                            }
                        echo "
                            </div>
                    </div>
                </div>
            </div>";
                            
    ?>
    <div class="col-md-6" style='padding: 2px;'>
        <div class='card'>
            <div class='card-body'>
                <h4 class='card-title' style='font-size: 15px;'>Order Summary</h4>
                <div class='details' style="width: 100%;">
                    <?php 
                        $dspDetails = $order['dspDetails'];
                        if($dspDetails = json_decode($dspDetails)){ ?>
                            <table class='table'>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Group</th>
                                        <th>Sub Category</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                    foreach($dspDetails as $key => $value){
                                        echo "
                                            <tr>
                                                <td>{$value->diag_service_name}</td>
                                                <td>{$value->grpName}</td>
                                                <td>{$value->subCatName}</td>
                                                <td>{$value->rate}</td>
                                            </tr>
                                        ";    
                                    }
                                ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan='2'></th>
                                        <th>Total Amount</strong></th>
                                        <th><?= array_sum(array_column($dspDetails, 'rate')); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                    <?php 
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-5"></div>