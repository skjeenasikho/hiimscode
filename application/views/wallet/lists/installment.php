<div class="patientDetails mt-4">
    <div class="p-fieldset">
        <fieldset>
            <div class="p-fieldset-content">
                <h6>Payment History</h6>
                <table id="patient-wallent-ins" class="table activate-select dt-responsive ">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Wallet #</th>
                            <th>Deposit</th>
                            <th>Added By</th>
                            <th>Payment Details</th>
                            <th>Remark</th>
                            <th>Payment Image</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($installment as $key => $value){  ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= $value->wallet_id ?></td>
                                    <td><?= india_money_format($value->deposit)  ?></td>
                                    <td><?= ucfirst($value->addedBy)  ?></td>
                                    <td>
                                        <?= payment_details_html(
                                            $value->payment,
                                            $value->payment_method,
                                            $value->transaction,
                                            $value->deposit
                                        ); ?>
                                    </td>
                                    <td><?= $value->remark??'N/A'; ?></td>
                                    <td> 
                                        <?php 
                                            if( $result = isJson($value->payment_image)){
                                                $ul = '<ul>';
                                                foreach($result as $path ){
                                                    $name = basename($path);
                                                    $href = base_url($path);
                                                    $ul .= "<li><a target='_blank' href='{$href}'>{$name}</a></li>";
                                                }
                                                echo $ul .= '</ul>';

                                            }
                                            
                                        ?>
                                    </td>
                                    <td><?= date('d M Y h:i', strtotime($value->created_at))  ?></td>
                                    <td><?php $actionbtn = "<div class='btn-group dropleft'>
                                <button class='btn btn-secondary walletActionellipsis ellipsisButton' type='button' id='dropdownMenuButton' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                    <i class='fa fa-ellipsis-v'></i>
                                </button>
                                <div class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                                    <span>
                                        <form action='" . base_url('wallet/ShuddhiSankalpSinglePayment') . "' method='get' target='_blank'>
                                            <input type='hidden' value='{$value->id}' name='id'>
                                            <a href='javascript:;' class='printPackageSlip dropdown-item'>Print</a>
                                        </form>
                                    </span>
                                </div>
                            </div>";
                            echo $actionbtn;
                            ?></td>
                                </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </fieldset>
    </div>
</div>