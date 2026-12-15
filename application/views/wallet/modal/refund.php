
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Refund</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <!-- <p class='alert alert-danger'>Please Wait software team working on refund process.</p> -->
         <form action="<?= base_url('wallet/refundToPatient') ?>" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
            <div class="modal-body">
               <?php crsfToken(); ?>
               <input type="hidden" name="uhid" value="<?= $refund->patient_id??''; ?>" />
               <div class="row">
               <div class="col-md-12">
                  <?php 
                     $refundAmount = 0;
                     if( $refund ){
                           ?>
                           <table class="table">
                              <tr>
                                 <td>Package:</td>
                                 <td><?= $refund->type.' Months' ?></td>
                                 <td>Package Discount:</td>
                                 <td><?= $refund->discount. '%' ?></td>
                              </tr>
                              <tr>
                                 <td>Package Status:</td>
                                 <td>Active</td>
                                 <td>Paid Amount:</td>
                                 <td>
                                    <?php 
                                       $amount = $refund->amount;
                                       if( $refund->pending > 0 ){
                                          $amount = $amount - $refund->pending;
                                       }
                                       echo india_money_format($amount) 
                                    ?>
                                 </td>
                              </tr>
                              <tr>
                                 <td>Wallet Balance:</td>
                                 <td><?php echo india_money_format($refund->remaning_amount); ?></td>
                                 <td>Expire:</td>
                                 <td><?= date('d M Y',strtotime($refund->expire)) ?></td>
                              </tr>
                              <tr>
                                 <td></td>
                                 <td></td>
                                 <td>Refund Amount:</td>
                                 <td>
                                    <?php 
                                       $history = isJson($refund->paymentHistory);
                                       $deposit = array_sum(array_column($history, 'deposit'));
                                       $order = isJson($refund->orderHistory);
                                       $notRefundOrder = $refundOrderId = $orderHistory = [] ;
                                       $deductAmount = 0;
                                       if($order){
                                          foreach($order as $key => $value){
                                             if($value['refundStatus']){
                                                $refundOrderId[] = $value['order_id'];
                                             }
                                             $orderHistory[$value['order_id']][] = ['MRP' => $value['MRP'], 'discount' => $value['discount'] ];
                                          }

                                          if($orderHistory){
                                             foreach($orderHistory as $key => $value){
                                                $mrp = array_column($value, 'MRP');
                                                $deductAmount += (count($mrp) == 1) ? reset($value)['discount'] : 0;
                                                if(count(array_unique($mrp)) > 1){
                                                   $deductAmount += ($value[0]['discount'] > $value[1]['discount'] )? (float)$value[0]['discount'] - (float)$value[1]['discount'] : (float)$value[1]['discount'] - (float)$value[0]['discount'] ;
                                                   
                                                }
                                             }
                                          }
                                          $notRefundOrder = array_filter($order, function($value) use($refundOrderId){
                                             return !(in_array($value['order_id'], $refundOrderId) );
                                          });

                                       }
                                       $refundAmount = ($refund->remaning_amount - (($refund->sanklp_type != 'advance' )? $deductAmount: 0) );
                                       $refundAmount = ($refundAmount > 0)?$refundAmount: 0;
                                       if($refund->sanklp_type == 'advance' ){
                                          echo "<input type='hidden' name='actual_amount' value='{$refundAmount}'>";
                                          echo "<input name='refund_amount' value='{$refundAmount}' class='form-control' oninput='onlyNumberWithPoint(this, ".$refundAmount.")'>";
                                       }else{
                                          echo $refundAmount;
                                          echo "<input type='hidden' name='actual_amount' value='{$refundAmount}'>";
                                          echo "<input type='hidden' name='refund_amount' value='{$refundAmount}' >";
                                       }
                                       // if($refund->min > 0){
                                       //    if($notRefundOrder){
                                       //       echo $refundAmount = $deposit - array_sum(array_column($notRefundOrder, 'price'));
                                       //    }else{
                                       //       echo $refundAmount = $deposit;
                                       //    }        
                                       // }else{
                                       //    echo $refundAmount = $refund->remaning_amount - array_sum(array_column($notRefundOrder, 'discount'));
                                       // }
                                    ?>
                                 </td>
                              </tr> 
                           </table>
                           <input type="hidden" name="uhid" value="<?= ($refund->patient_id) ?>" >
                           <input type="hidden" name="patient_wallet_id" value="<?= ($refund->id) ?>" >
                           <input type="hidden" name="remaning_amount" value="<?= $refund->remaning_amount ?>" >
                           
                           <div class="containerRefund">
                              <div class="row">
                                 <div class="col-md-6">
                                       <label>Reason<span class='cred'>*</span></label>
                              <textarea class="form-control"  placeholder="" name="refund_reason" required></textarea>
                           </div>
                           <div class="col-md-6">
                              <label>Payment Method<span class='cred'>*</span></label>
                              <select class="form-control" style="height: 51px;" name="payment_method" required id="payment-method">
                                 <option value="">--Select--</option>
                                 <option value="online">Online</option>
                                 <option value="offline">Offline</option>
                              </select>
                           </div>
                           <div class="col-md-12 mt-3 d-none payment-mode">
                              <div class="row">
                                 <div class="col-md-12 form-group">
                                       <label>Bank Name<span class='cred'>*</span></label>
                                       <select class="form-control selectOptions" name="bank_name" >
                                          <option value="">--Select--</option>
                                          <?php 
                                             foreach(bankNames() as $key => $value){
                                                   echo "<option value='{$value}' >{$value}</option>";
                                             }
                                          ?>
                                       </select>
                                 </div>
                                 <div class="col-md-6 form-group">
                                       <label>Account No.<span class='cred'>*</span></label>
                                       <input  class="form-control" name="bank_account" />
                                 </div>
                                 <div class="col-md-6 form-group">
                                       <label>IFSC Code<span class='cred'>*</span></label>
                                       <input  class="form-control" name="bank_ifsc" />
                                 </div>
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
               <?php }else{
                  echo "<p class='alert alert-danger text-center'>No refund amount in patient wallet.</p>";
               } ?>

               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary text-light">Refund</button>
               <?php 
                 //echo ($amount - $refund->totalMedicineAmount > 0 ) && '<button type="submit" class="btn btn-primary text-light">Refund</button>';
               
               ?>
               
            </div>
         </form>
      </div>
   </div>