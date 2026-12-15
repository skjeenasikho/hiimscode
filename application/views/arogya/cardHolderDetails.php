<div class="custombox-modal-container container">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {font-family: 'Inter', sans-serif;background-color: #eff3f8;}.card{border:1px solid #e9ecef;border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,.05)}.table-custom{margin-bottom:0}.table-custom th{border-top:none;border-bottom:1px solid #e9ecef;background-color:#f8f9fa;color:#333;font-weight:700;font-size:.875rem;vertical-align:middle;padding:1rem}.table-custom td{vertical-align:middle;padding:.7rem;border-top:1px solid #e9ecef;font-size:.875rem}.product-row{cursor:pointer;transition:background-color .15s ease-in-out}.product-row:hover{background-color:#f8f9fa}.arrow-icon{transition:transform .2s ease;color:#6c757d;font-size:.8rem}.arrow-icon.rotated{transform:rotate(90deg)}.arogya-history-container, .order-history-container{background-color:#fff;padding:1.25rem 2rem;border-bottom:1px solid #e9ecef;box-shadow:inset 0 2px 4px rgba(0,0,0,.02)}.sub-table th{background-color:#f8f9fa;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;padding:.65rem .75rem}.sub-table td{padding:.65rem .75rem;font-size:.8125rem}.img-thumbnail-custom{width:55px;height:40px;object-fit:cover;border-radius:4px;box-shadow:0 1px 2px rgba(0,0,0,.1)}.badge-instock{background-color:#22c55e;color:#fff;font-weight:700;letter-spacing:.5px;padding:.35em .65em}.badge-lowstock{background-color:#f59e0b;color:#fff;font-weight:700;letter-spacing:.5px;padding:.35em .65em}.badge-order-pending{background-color:#f59e0b;color:#fff;font-weight:600}.badge-order-delivered{background-color:#22c55e;color:#fff;font-weight:600}.badge-order-returned{background-color:#3b82f6;color:#fff;font-weight:600}.badge-order-cancelled{background-color:#ef4444;color:#fff;font-weight:600}.rating-stars .fas.fa-star{color:#6366f1}.rating-stars .far.fa-star{color:#d1d5db}.btn-search-icon{background-color:#6366f1;color:#fff;border-radius:4px;padding:.25rem .5rem;font-size:.75rem;border:none}.btn-search-icon:hover{background-color:#4f46e5;color:#fff}.btn-header-control{color:#6366f1;font-weight:600;text-decoration:none!important;font-size:.875rem;background:0 0;border:none;padding:0;cursor:pointer}.btn-header-control:hover{color:#4f46e5}
        .arrow-icon {
            transition: transform 0.2s ease;
        }
        .arrow-icon.rotated {
            transform: rotate(90deg);
        }
    </style>
    <button type="button" class="close" onclick="Custombox.modal.close();">
        <span class='text-light'>&times;</span><span class="sr-only">Close</span>
    </button>
    <div class="p-4">
        <div class="row">
            <div class="col-md-3">
                <?php if(isset($result->card) && $result->card){ 
                    ?>
                    <div class="swdeshiHealth card bg-white">
                        <div class="position-relative" style="display: inline-grid; padding: 20px;">
                            <img src="https://admin.hiims.in/public/HealthCard.jpeg" style="height: 168px;">
                            <span style="position: absolute;bottom: 31px;left: 30px;font-size: 15px;font-weight: 900;letter-spacing: 2px;">
                                <?= $result->card??0 ?>
                            </span>
                        </div>
                        <div style="display: flex;justify-content: space-between;">
                            <table class="table mb-0">
                                <tr>
                                    <td>Name: </td>
                                    <td><?= $result->patient??'' ?></td>
                                </tr>
                                <tr>
                                    <td>UHID: </td>
                                    <td><?= $result->uhid??'' ?></td>
                                </tr>
                                <tr>
                                    <td>Reg Contact No.: </td>
                                    <td><?= '••••••' . substr($result->regContactNumber, 5) ??'' ?></td>
                                </tr>
                                <tr>
                                    <td>Card Contact No.: </td>
                                    <td><?= '••••••' . substr($result->cardPhone, 5) ??'' ?></td>
                                </tr>
                                <tr>
                                    <td class='bg-success text-light'>Points: </td>
                                    <td class='bg-success text-light'><?= $result->coins??'' ?></td>
                                </tr>
                                <tr>
                                    <td>Contact No Status: </td>
                                    <td><?= ($result->regContactNumber == $result->cardPhone )? "<span class='text-success'>Not Changed</span>": "<span class='text-danger'>Changed</span>" ?></td>
                                </tr>
                                <tr>
                                    <td>Card Status: </td>
                                    <td><?= ($result->status)? "<span class='badge badge-success' style='color: #fff; width: 130px; margin-right: 14px;'>Active</span>": "<span class='badge badge-error' style='color: #fff; width: 130px; margin-right: 14px;'>Inactive</span>" ?></td>
                                </tr>
                                <tr>
                                    <td>Registration Date: </td>
                                    <td>
                                        <?= date('Y-m-d H:i:s', strtotime($result->created_at)); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Card assign Date: </td>
                                    <td>
                                        <?= date('Y-m-d H:i:s', strtotime($result->assign_date)); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center"><h6>Refferal Details</h6></td>
                                </tr>
                                <tr>
                                    <td>Source By: </td>
                                    <td><?= ucfirst(str_replace('_', ' ', $result->source)); ?></td>
                                </tr>
                                <tr>
                                    <td>Welcome Points</td>
                                    <td>
                                        <?= 
                                          ($result->referral_uhid && $result->coins && $result->coins > 0  )? '<i class="fa fa-check text-success" aria-hidden="true"></i>': 
                                          "<i class='fa fa-times text-danger cursor-pointer fa-fa-times' 
                                                data-arogya_id = '{$result->arogya_id}' 
                                                data-branch_id = '{$result->branch_id}' 
                                                data-uhid_id = '{$result->uhid}' 
                                                data-reg_id  = '{$result->reg_id}'
                                                data-created_at = '{$result->created_at}'
                                                data-contact_number = '{$result->regContactNumber}'
                                            aria-hidden='true'></i>";  
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Refferal By: </td>
                                    <td>
                                        <?= ($result->referral_uhid)? ($result->referral_name ?? 'N/A') . ' <br /> 
                                            <input type="hidden" value="'.$result->referral_uhid.'" data-refferuhid="'.$result->uhid.'" class="cardNumber" /> 
                                            <span class="cardNumberButton cursor-pointer text-info">(' . ($result->referral_uhid ?? 'N/A') . ')</span>': 'N/A' ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class='text-center'><?php 
                                         if(isset($_GET['back']) && $_GET['back'] ){ ?>
                                            <input type="hidden" value="<?= $_GET['back']??'' ?>" class="cardNumber" /> 
                                            <span class="cardNumberButton cursor-pointer text-info"><i class='fa fa-arrow-left'></i> Back (<?= $_GET['back']??'' ?>)</span>
                                    <?php }
                                    ?></td>
                                </tr>
                                
                            </table>
                        </div>
                    </div>
                <?php }else{ ?>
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
                <?php } ?>
            </div>
            <div class="col-md-9">
                <div class="container-fluid max-w-1200" style="max-width: 1140px;">
                    <div class="card bg-white">    
                        <!-- <div class="card-header bg-white border-bottom-0 d-flex justify-content-end align-items-center py-3 px-4">
                            <button id="expandAll" class="btn-header-control mr-3">
                                <i class="fa fa-plus text-primary"></i> Expand All
                            </button>
                            <button id="collapseAll" class="btn-header-control">
                                <i class="fa fa-minus text-primary"></i> Collapse All
                            </button>
                        </div> -->

                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;" class="text-center"></th>
                                        <th>ID</th>
                                        <th>Branch</th>
                                        <th>Panel</th>
                                        <th>Visit</th>
                                        <th>Status</th>
                                        <th>Created at</th>
                                    </tr>
                                </thead>
<tbody>
    <?php 
        if($history){
            foreach($history as $key => $value){ ?>
                <tr class="product-row">
                    <td class="text-center"><?= (isset($value['order']) && count($value['order']) > 0 )?
                                    '<i class="fa fa-chevron-right arrow-icon toggle-detail"></i>':'' ?>
                    </td>
                    <td class="font-weight-bold text-dark"><?= "#".($value['opdId']??'') ?></td>
                    <td><?= $value['branchName']??'' ?></td>
                    <td><?= $value['patient_panel']??'' ?></td>
                    <td><?= strtoupper(($value['shift']??'')) ?></td>
                    <td>
                        <span class="badge badge-<?= $value['status'] == 'active'? 'success': 'danger'; ?>"><?= strtoupper($value['status']) ?></span>
                    </td>
                    <td><?= $value['opdDate']??'' ?></td>
                </tr>
                <?php if(isset($value['order']) && $value['order'] ){ ?>
                        <tr class="detail-row product-row d-none" >
                            <td colspan="7" class="p-0 border-0">
                                <div class="order-history-container">
                                    <h6 class="font-weight-bold text-dark mb-3">Orders | Services</h6>
                                    <div class="table-responsive border rounded">
                                        <table class="table table-borderless table-hover sub-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 40px;" class="text-center"></th>
                                                    <th>Order | Service  Id</th>
                                                    <th>Sale</th>
                                                    <th>Final Price</th>
                                                    <th>Discount</th>
                                                    <th>Discount Type</th>
                                                    <th style="width: 50px;"></th>
                                                </tr>
                                            </thead>
                                                <?php
                                                foreach($value['order'] as $orderKey => $orderValue){ ?>        
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center"><?= (isset($orderValue['arogya']) && count($orderValue['arogya']) > 0 )?
                                                                    '<i class="fa fa-chevron-right arrow-icon toggle-arogya"></i>':'' ?></td>
                                                            <td class="font-weight-bold text-secondary"><?= $orderValue['orderId'] ?></td>
                                                            <td class="font-weight-bold text-dark"><?= ucfirst($orderValue['sell_type']) ?></td>
                                                            <td class=""><?= $orderValue['finalPrice'] ?></td>
                                                            <td class="font-weight-bold text-dark"><?= $orderValue['orderDiscount'] ?></td>
                                                            <td><span class="badge badge-info"><?= ($orderValue['orderDiscount'])? (($orderValue['arogya_points'])? 'HC Discount': 'Regular Discount'): 'Not Discount'; ?></span></td>
                                                            <td>
                                                                <?php //if(!isset($orderValue['arogya']) || !$orderValue['arogya']){ ?>
                                                                    <button class="btn btn-search-icon text-light assignPoints" data-uhid='<?= $result->uhid??'' ?>' data-orderid= '<?= $orderValue['orderId']??0 ?>' data-saletype='<?= ucfirst(($orderValue['sell_type']??'')) ?>' ><i class="fa fa-exchange" aria-hidden="true"></i></button>
                                                                <?php //} ?>
                                                            </td>
                                                        </tr>
                                                        <?php 
                                                            if(isset($orderValue['arogya']) && $orderValue['arogya'] ){ ?>
                                                                <tr class="detail-row-arogya d-none">
                                                                    <td colspan="7" class="p-0 border-0">
                                                                        <div class="arogya-history-container">
                                                                            <h6 class="font-weight-bold text-dark mb-3">Swdeshi</h6>
                                                                            <div class="table-responsive border rounded">
                                                                                <table class="table table-borderless table-hover sub-table mb-0">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>Reffer</th>
                                                                                            <th>Name</th>
                                                                                            <th>UHID</th>
                                                                                            <th>Points</th>
                                                                                            <th>Category</th>
                                                                                            <th>Transaction</th>
                                                                                            <th>Is Return</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                        <?php 
                                                                                        foreach($orderValue['arogya'] as $arogyaKey => $arogyaValue){ ?>
                                                                                            <tr class='product-row'>
                                                                                                <td class="font-weight-bold text-secondary"><?= $arogyaValue['reff'] ?></td>
                                                                                                <td class="font-weight-bold text-dark"><?= ucfirst($arogyaValue['name']) ?></td>
                                                                                                <td class=""><?= $arogyaValue['uhid'] ?></td>
                                                                                                <td class="font-weight-bold text-dark"><?= $arogyaValue['coins'] ?></td>
                                                                                                <td><span class="badge badge-info"><?= str_replace('_', ' ', $arogyaValue['slug_type']) ?></span></td>
                                                                                                <td><span class="badge badge-<?= $arogyaValue['entry'] == 'credit' ? 'success': 'danger' ?>"><?= ucfirst($arogyaValue['entry']) ?></span></td>
                                                                                                <td><span class="badge badge-<?= $arogyaValue['order_status'] ? 'success': 'danger' ?>"><?= $arogyaValue['order_status'] ? 'Yes': 'No' ?></span></td>
                                                                                            </tr>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                        <?php    
                                                            }
                                                        ?>
                                                    </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </td>
                        </tr>
                <?php } ?>
        <?php    
            }
        }
    
    ?>
    

</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>