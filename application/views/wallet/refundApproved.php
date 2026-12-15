<div class="form-group">
   <div class="row">
      <div class="col-md-12"> 
         <table class="table table-striped table-bordered">
            <tr>
               <th>Patient Name</th>
               <th>Patient Uhid</th>
               <th>Refund Amount</th>
               <th>Reason</th>
               <th>Request By</th>
               <th>Approved By</th>
               <th>Status</th>
               <th>Remark</th>
               <th>Action</th>
            </tr>
            <?php 
                if( $list ){
                    foreach($list as $key => $value){
                        ?>
                        <tr class="alert alert-<?= $value->color ?>">
                            <td><?= $value->patient_name ?></td>
                            <td><?= $value->patient_id ?></td>
                            <td><?= india_money_format($value->refund_amount) ?></td>
                            <td><?= $value->reason ?></td>
                            <td><?= $value->requestBy."<br />($value->requestEmail)" ?></td>
                            <td><?= ($value->approvedBy)? $value->approvedBy."<br />($value->approvedEmail)":'N/A' ?></td>
                            <td><?= $value->status ?></td>
                            <td><?= ($value->remark )?$value->remark:'N/A'; ?></td>
                            <td><a href="javascript:;" class="action-icon <?= ($value->status !== 'Paid' )?'editRefundStatus':'' ?> " refundid="<?= $value->id ?>" title="view"><i class="zmdi zmdi-edit"></i></a></td>
                        </tr>
                    <?php }
                }
            ?>
         </table>
      </div>   
   </div>	
</div>

<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog " role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Refund Amount</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
        <form class="form" action="<?= base_url('wallet/refundStatus') ?>" method="POST">
            <?= crsfToken(); ?> 
            <div class="modal-body">
              
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary text-light">Save changes</button>
            </div>
        </form>
    </div>
  </div>
</div>

<script>
    $(document).on('click','.editRefundStatus', function(){
        let refundid = $(this).attr('refundid');
        $.ajax({
            url:`<?= base_url('wallet/refundSingleDetails') ?>`,
            method:'GET',
            data: {id: refundid, account: 'no'},
            error:(error) => console.log( error ),
            success: (result) => {

                $('#exampleModalCenter').find('.modal-body').html(result);
                $('#exampleModalCenter').modal('show');
            }
        })
    })
</script>