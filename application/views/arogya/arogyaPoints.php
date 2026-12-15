<div class="patientDetails">
    <div class="p-fieldset">
        <fieldset class='mt-0'>
            <div class="p-fieldset-content">
                <div class="row">
                    <div class="col-md-4">
                    <?php if($arogya){ 
                            foreach($arogya as $value){ ?>
                                <div class='swdeshiHealth'>
                                    <div style="background: #fff; display: flex;justify-content: space-between; margin-bottom: 10px; border-radius: 6px; border: 1px solid #d1d5db; padding: 13px 0px;">
                                        <span style="color: #000;font-size: 16px;font-weight: 800;padding-left: 10px;">Points: 
                                            <?= $value->coins??0 ?><span></span></span>
                                        <div>
                                            <?= ($value->status)? "<span class='badge border-less badge-success' style='width: 80px; margin-right: 14px; font-size: 13px;'>Active</span>": "<span class='badge border-less badge-error' style='width: 80px; margin-right: 14px; font-size: 13px;'>Inactive</span>" ?>
                                        </div>
                                    </div>
                                    <div class='position-relative' style='display: inline-grid;'>
                                        <img src="<?= base_url('public/HealthCard.jpeg') ?>" style="height: 230px;" />
                                        <span style='position: absolute;
                                            bottom: 15px;
                                            left: 5px;
                                            font-size: 19px;
                                            font-weight: 900;
                                            letter-spacing: 5px;' ><?= $value->card ?></span>

                                    </div>
                                </div>
                    <?php
                            }
                        }else{ ?>
                            <div class='swdeshiHealth'>
                                <div class='position-relative' style='display: inline-grid;'>
                                    <img src="<?= base_url('public/HealthCard.jpeg') ?>" style="height: 230px;" />
                                    <span style='position: absolute;
                                            bottom: 22px;
                                            left: 17px;
                                            font-size: 18px;
                                            font-weight: 900;
                                            letter-spacing: 1px;
                                            color: #de2d29;' >Card Not Assign</span>
                                </div>
                            </div>
                    <?php  
                        }
                    ?>
                    </div>
                    <div class='col-md-8'>
                        <?php if($arogyaTransaction){ ?>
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
                        <?php }else{
                            echo '<div class="text-danger" style="width: 100%;margin: auto;display: flex;justify-content: center;">
                                Transaction Not Found
                            </div>';
                        } ?>
                    </div>

                </div>

            </div>
        </fieldset>
    </div>
</div>