<button type="button" class="btn btn-info text-light exampleModalButton">
  Add
</button>
<h5 class="font-20 mt-15 mb-1">
   <?php echo str_replace('_',' ','Refund Approval Configuration'); ?>
</h5>  
<div class="form-group"> 
   <div class="row">
      <div class="col-md-10"> 
         <table class="table table-striped table-bordered">
            <tr>
               <th>Branch</th>
               <th>Username</th>
               <th>Action</th>
            </tr>
            <?php
                if( $list ){
                    foreach($list as $key => $value){ ?>
                        <tr>
                            <td><?= $value->name ?></td>
                            <td><?= $value->username ?></td>
                            <td><button data-toggle="modal" data-id="<?= $value->id ?>" data-branch="<?= $value->branch_id ?>" data-username="<?= $value->username ?>" class="btn btn-info text-light exampleModalButton">Edit</button></td>
                        </tr>       
            <?php   }
                }
            ?>
         </table>
      </div>   
   </div>	
</div>	

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
        <form action="<?= base_url('wallet/refundApprovedByName') ?>" method="Post">
            <?= crsfToken(); ?>
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Refund Configuration</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="id" value="" />
              <div class="form-group">
                <label>Branch</label>
                  <select class="form-control" required name="branch_id">
                      <option value="">--Select--</option>
                      <?php 
                          if( $branch ){
                              foreach($branch as $key => $value ){
                                  echo "<option value='{$value['id']}'>{$value['name']}</option>";
                              }
                          }
                      ?>
                  </select>
              </div>
              <div class="form-group">
                  <label>Configuration refund approval username</label>
                  <input class="form-control" required name="username" type="email">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary text-light">Save</button>
            </div>
        </form>
    </div>
  </div>
</div>

<script>
 $(document).on('click', '.exampleModalButton', function() {
    let id = $(this).attr('data-id');
    let branch = $(this).attr('data-branch');
    let username = $(this).attr('data-username');

    $('#exampleModal').find('.modal-body').find('select[name="branch_id"]').val('');
    $('#exampleModal').find('.modal-body').find('input[name="username"]').val('');
    $('#exampleModal').find('.modal-body').find('input[name="id"]').val(''); // Corrected this line

    if(typeof id !== 'undefined'  ){
      $('#exampleModal').find('.modal-body').find('select[name="branch_id"]').val(branch);
      $('#exampleModal').find('.modal-body').find('input[name="username"]').val(username);
      $('#exampleModal').find('.modal-body').find('input[name="id"]').val(id); // Corrected this line
    }
    $('#exampleModal').modal('show');
});


</script>
