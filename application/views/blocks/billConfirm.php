<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <?php 
            $thead = function($GET){
                $tr = "";
                if($GET['layout_id'] == 'patientDiagnostic'){
                    $tr .= "<th>Diagnostic</th>";
                    $tr .= "<th>Group</th>";
                    $tr .= "<th>Sub Category Name</th>";
                    $tr .= "<th>Price</th>";
                }else{
                    $label = ($GET['layout_id'] == 'patientServices'?'Service': 'Medicine');
                    $tr .= "<th>{$label}</th>";
                    $tr .= "<th>HSN</th>";
                    $tr .= "<th>GST%</th>";
                    $tr .= "<th>Quantity</th>";
                    $tr .= "<th>Unit Price Ind(All tax)</th>";
                    $tr .= "<th>Amount</th>";
                }
                return $tr;
            };
            
            $tbody = function($medicine, $GET){
                $tbodyTr = "";
                if($GET['layout_id'] == 'patientDiagnostic'){
                    foreach($medicine as $key => $value){
                    $tbodyTr .= "
                            <tr>
                                <td>{$value['itemName']}</td>
                                <td>{$value['grpName']}</td>
                                <td>{$value['subCatName']}</td>
                                <td>{$value['rate']}</td>
                            </tr>
                        ";
                    }
                    $totalAmount = array_sum(array_column($medicine, 'rate'));
                    return [ 'tbodyTr' => $tbodyTr, 'totalAmount' => $totalAmount];
                }else{
                    foreach($medicine as $key => $value){
                        $tbodyTr .= "
                            <tr>
                                <td>{$value['medicine_name']}</td>
                                <td>{$value['hsn_code']}</td>
                                <td>{$value['gst_rate']}</td>
                                <td>{$value['qty']}</td>
                                <td>{$value['price_with_gst']}</td>
                                <td>{$value['total_with_gst']}</td>
                            </tr>
                        ";
                    }
                    $totalAmount = array_sum(array_column($medicine, 'total_with_gst'));
                    return [ 'tbodyTr' => $tbodyTr, 'totalAmount' => $totalAmount];
                }
            }
        ?>
        <table class='table table-bordered'>
            <thead>
                <?= $thead($GET); ?>
            </thead>
            <tbody>
            <?php 
                if($medicine){
                    $body = $tbody($medicine, $GET);
                    if($body){
                        extract($body);
                        echo $tbodyTr;
                        $final = $totalAmount - $GET['discount'] - $GET['jsHealthPoints'];
                        // if($discount_approved) {
                        //     $final = $totalAmount - $GET['discount'] - $GET['jsHealthPoints'];
                        // } else {
                        //     $final = $totalAmount - $GET['jsHealthPoints'];
                        // }
                        echo "<tr>
                            <td colspan='5' class='text-right'>Total Amount₹</td>
                            <td>{$totalAmount}</td>
                        </tr>";
                        echo "<tr>
                            <td colspan='5' class='text-right'>Discount₹</td>
                            <td>{$GET['discount']}</td>
                        </tr>";
                        echo "<tr>
                            <td colspan='5' class='text-right'>Swadeshi Health Points</td>
                            <td>{$GET['jsHealthPoints']}</td>
                        </tr>";
                        echo "<tr>
                            <td colspan='5' class='text-right'>Final Amount₹</td>
                            <td>{$final}</td>
                        </tr>";
                    }
                }
            ?>
            </tbody>
        </table>
        <p class='text-danger'>Note : Kindly discuss the details of Bill with patient first to avoid Order Cancellation & proceed for the final print.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary text-light" id='confirm'>Confirm</button>
      </div>
    </div>
  </div>
  <script>
        document.querySelector('#confirm').addEventListener('click', function(e) {
            let paymentMethod = `<?= $GET['payment_method'] ?>`;
            let formId = `<?= $GET['formId'] ?>`;
            let table = $(formId).closest('table');
            if (!table.length) {
                table = $(formId).find('table');
                console.log(table.length);

            }

            if (paymentMethod !== 'razarpay_pos_mancine') { 
                table.find('input[name=pushOrder]').css({ display: 'block' });
            } else {
                table.find('#Razarpaybtn_<?= $GET['layout_id'] ?>').css({ display: 'block' });
                table.find('.razorpayAncher').css({ display: 'block' });
            }
            table.find('input[name=confirmOrder]').css({ display: 'none' });
            $(this).closest('.modal').modal('hide');
        });
  </script>