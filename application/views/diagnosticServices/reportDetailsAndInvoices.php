<table class='table table-bordered'>
        <thead class="table-active">
            <tr>
                <th>#Invoice</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Report Status</th>
                <th>Date</th>
                <th>Chandan Lab Sync Status</th>
                <th>View Report (Chandan Lab)</th>
                <th>Report Status Summary</th>
                <th>Source</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($reportInvoice as $key => $value){
                    $baseEncodeInvoiceId = base64_encode($value['id']);
                    ?>
                    <tr>
                        <td><?= str_pad($value['id'], 6, $pad_string = 0, $pad_type = STR_PAD_LEFT) ?></td>
                        <td><?= $value['final_amount'] ?></td>
                        <td>
                            <span class="<?= ($value['payment_status'] && $value['quantity'] !== $value['totalCancelReport'] )?'text-success': 'text-danger'; ?>" ><?= ($value['payment_status'] && $value['quantity'] !== $value['totalCancelReport'] )?'Paid': 'Refund'; ?></span>
                        </td>
                        <td>
                            <span class="<?= ($value['quantity'] !== $value['totalCancelReport'] )?'text-secondry': 'text-secondry'; ?>" ><?= ($value['quantity'] !== $value['totalCancelReport'] )?'Booked': 'Cancel'; ?></span>
                        </td>
                        <td><?= date('d-m-Y h:i A', strtotime($value['created_at']))  ?></td>
                        <td>
                            <?php 
                                if($value['payment_handler'] && $value['report_url'] && filter_var($value['report_url'], FILTER_VALIDATE_URL) ) {
                                    echo "<a href='javascript:;' class='text-success'><i class='fa fa-check'></i> Sent</a>";
                                }else{
                                    if($value['payment_handler'] && !$value['report_url'] && $value['request_body']){
                                        $link = base_url("diagnosticServices/repushTestToChandanLab/{$baseEncodeInvoiceId}");
                                        echo "<a href='{$link}' class='text-danger'><i class='fa fa-times'></i> Unsent</a>";
                                    }else{
                                        echo "<span href='javascript:;' class='text-sendory'><i class='fa fa-check'></i> Received</span>";
                                    }
                                }
                            ?>
                        </td>
                        <td><span data-url="<?= ($value['report_url'] && filter_var($value['report_url'], FILTER_VALIDATE_URL))? $value['report_url']: '' ?>" class='text-secondry chandanLabReportView cursor-pointer'><i class='zmdi zmdi-eye'></i> View</span></td>
                        <td><ul style="font-size: 11px;">
                            <li>Total: <?= $value['quantity']??0 ?> </li>
                            <li>Active: <?= ($value['quantity'] - $value['totalCancelReport']??0) ?></li>
                            <li>Cancelled: <?= ($value['totalCancelReport']??0) ?></li>
                        </ul></td>
                        <td><?= ($value['payment_handler'])? 'Hospital': 'Chandan Lab' ?></td>
                        <td>
                            <a href='<?= base_url("diagnosticServices/viewPatientReport/{$value['patient_id']}/{$value['id']}") ?>?back=<?= backUrl() ?>' class='action-icon'><i class='zmdi zmdi-eye'></i></a>
                            <a target="_blank" href='<?= base_url("diagnosticServices/invoice/{$baseEncodeInvoiceId}") ?>' class='action-icon'><i class='fa fa-file-pdf-o'></i></a>
                            <?php if($value['payment_handler']){ ?>
                                <a title='Cancel' href='<?= base_url("diagnosticServices/cancelReport/{$baseEncodeInvoiceId}") ?>?back=<?= backUrl() ?>' class='action-icon'><i class="fa fa-retweet" aria-hidden="true"></i></a>
                            <?php } ?>
                        </td>
                    </tr>
            <?php    
                }
            ?>
        </tbody>
    </table>
    <?php section('script') ?>

    <button onclick="openDPR()">Open DPR</button>
        <script>
            $(document).on('click', '.chandanLabReportView', function(){
                let {url} = $(this).data();
                if(url != ''){
                    let w = 1000;
                    let h = 600;
                    let left = (screen.width - w) / 2;
                    let top  = (screen.height - h) / 2;

                    window.open(
                        url,
                        'dprWindow',
                        `width=${w},height=${h},top=${top},left=${left},menubar=no,toolbar=no,location=no,status=no`
                    );
                }
            })
        </script>

    <?php end_section() ?>