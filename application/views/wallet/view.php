
<div class="modal-dialog modal-dialog-centered" role="document">
      <?php //pre($view); ?>
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">View</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <table class="table">
               <tbody>
                  <tr>
                     <td>Name</td>
                     <td>:</td>
                     <td><?= ucfirst($view->patient_name) ?></td>
                     <td>Wallet #</td>
                     <td>:</td>
                     <td><?= $view->id ?></td>
                  </tr>
                  <tr>
                     <td>Package</td>
                     <td>:</td>
                     <td><?= ucfirst($view->type) ?></td>
                     <td>Benefit</td>
                     <td>:</td>
                     <td><?= $view->discountBenefit ?></td>
                  </tr>
                  <tr>
                     <td>Doctor</td>
                     <td>:</td>
                     <td><?= ucfirst($view->drName) ?></td>
                     <td>Added By</td>
                     <td>:</td>
                     <td><?= $view->added_by ?></td>
                  </tr>
                  <tr>
                     <td>Staff Name</td>
                     <td>:</td>
                     <td><?= ucfirst($view->staff_name) ?></td>
                     <td>Staff Employee Code</td>
                     <td>:</td>
                     <td><?= $view->staff_code??'N/A' ?></td>
                  </tr>
                  <tr>
                     <td>Package Amount</td>
                     <td>:</td>
                     <td><?= india_money_format($view->totalamount) ?></td>
                     <td>Discount</td>
                     <td>:</td>
                     <td><?= india_money_format(($view->totalamount * $view->discount)/100) ?></td>
                  </tr>
                  <tr>
                     <td>Remaining</td>
                     <td>:</td>
                     <td><?= india_money_format($view->pwrm) ?></td>
                     <td>Pending</td>
                     <td>:</td>
                     <td><?= india_money_format($view->pending) ?></td>
                  </tr>
                  <tr>
                     <td>Join Date</td>
                     <td>:</td>
                     <td><?= date('d M Y', strtotime($view->pwcreatedat)) ?></td>
                     <td>Expire Date</td>
                     <td>:</td>
                     <td><?= date('d M Y', strtotime($view->expire)) ?></td>
                  </tr>
                  <?php /*
                  <tr>
                     <td>Payment Method </td>
                     <td>:</td>
                     <td><?= $view->payment_method ?></td>
                     <td>Transactions</td>
                     <td>:</td>
                     <td><?= ($view->transaction)?$view->transaction:'N/A'; ?></td>
                  </tr> */ ?>
                  <tr>
                     <td>Camp Offer</td>
                     <td>:</td>
                     <td>
                        <?php 
                           if( $view->pwcampaign == 'yes' ){
                              echo 'Yes';
                           }elseif($view->pwcampaign == 'no'){
                              echo 'No';
                           }else{
                              echo 'N/A';
                           }
                        ?>
                     </td>
                     <td>Status</td>
                     <td>:</td>
                     <td><span class="badge badge-<?= alertColors($view, 'success', 'danger') ?>"><?= alertColors($view, 'Active', 'Inactive') ?></span>
                     </td>
                  </tr>
                  <tr>
                     <td>Payment Details</td>
                     <td>:</td>
                     <td colspan="10">
                        <?= payment_details_html(
									$view->payment,
									$view->payment_method,
									$view->transaction
								); ?>
                     </td>
                  </tr>
                  
                  <?php if( $view->payment_image ){ 
                            $jsonData = isJson($view->payment_image);?>
                           <tr>
                              <td>
                                 <div class="form-group">
                                    <label>Payment Image</label>
                                    <?php if(is_array($jsonData) && $jsonData ){
                                        foreach($jsonData as $value){ ?>
                                            <a target="_blank" href="<?= base_url($value) ?>"><img src="<?= base_url($value) ?>" width="30%" height="100px" ></a>        
                                        <?php }
                                    }else{ ?>
                                        <a target="_blank" href="<?= base_url($view->payment_image) ?>"><img src="<?= base_url($view->payment_image) ?>" width="30%" height="200px" ></a>        
                                    <?php } ?>
                                 </div>
                              </td>
                           </tr>
                  <?php } ?>
                  <?php 
                     if( strtotime($view->expire) < time() ){ ?>
                        <tr>
                           <td colspan="4"><p class="text-<?= alertColors($view, 'success', 'danger') ?>"><?= alertColors($view, '', "Package has been expired on ".date('d M Y', strtotime($view->expire))) ?></p></td>
                        </tr>
                  <?php } ?>
                  <tr>
                     <td>Delivery Charges</td>
                     <td>:</td>
                     <td><?= $view->deliveryCharge ?></td>
                     <td>Remarks</td>
                     <td>:</td>
                     <td><?= $view->remark??'N/A' ?></span>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
         </div>
         </form>
      </div>
   </div>