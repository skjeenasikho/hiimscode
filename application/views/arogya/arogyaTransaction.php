<div class="card mb-10">
    <div class="card-body">
        <h5>Swadeshi Health Card Transaction</h5>
        <div class="selected-body"></div>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Points</th>
                    <th>Earn By</th>
                    <th>TXN</th>
                    <th>Order ID</th>
                    <th>Order Return</th>
                    <th>Is Expired</th>
                    <th>Availability</th>
                    <th>Created at</th>
                </tr>
            </thead>
            <tbody>
                <tbody>
                <?php 
                    if($arogyaTransaction){
                        foreach($arogyaTransaction as $key =>  $value){
                            $date = date('Y-m-d H:i', strtotime($value->created_at));
                            $lockUntil = strtotime('+48 hours', strtotime($value->created_at));
                            $remaining = $lockUntil - time();

                            $hours = floor($remaining / 3600);
                            $minutes = floor(($remaining % 3600) / 60);
                            $availability = (
                                in_array($value->slug_type, ['product_by', 'service_by']) &&
                                strtotime($date . ' +48 hours') > time()
                            )
                            ? "<span class='badge border-less badge-danger'>Locked for {$hours}h {$minutes}m</span>"
                            : (($value->patient_type != 'NORMAL')?"<span class='badge border-less badge-danger'>Not Available ({$value->patient_type})</span>":  "<span class='badge border-less badge-success'>Available</span>");

                            $_type = $value->slug_type;
                            $_type = substr(strrchr($_type, "_"), 1);
                            $_type = ($_type == 'by')?'(Reffer)': '(Earn)';
                            
                            
                            $slug = ucfirst(strstr($value->slug_type, '_', true));
                            
                            $isRedutrn = ($value->order_status)? 'Yes': 'No';
                            $isExpire = ($value->is_expired || $value->slug_type == 'expired_to' )? 'Yes': 'No';
                            $i = $key + 1;
                            $TXN = ($value->entry == 'debit')?"<span class='badge border-less badge-danger'>Debit</span>":"<span class='badge border-less badge-success'>Credit</span>";

                            $_type = ($value->entry == 'credit')?$_type: '';
                            $availability = ($value->entry != 'debit' )?$availability : '';

                            if($slug == 'Consultant'){
                                $slug = 'Welcome Points';
                            }

                            echo "<tr>
                                <td>{$i}</td>
                                <td>{$value->coins}</td>
                                <td>{$slug} {$_type}</td>
                                <td>{$TXN}</td>
                                <td>{$value->order_id}</td>
                                <td>{$isRedutrn}</td>
                                <td>{$isExpire}</td>
                                <td>{$availability}</td>
                                <td>{$date}</td>
                            </tr>";
                        }
                    }
                ?>
                </tbody>
        </table>
    </div>
</div>