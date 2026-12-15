
<div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Doctor Change</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="<?= base_url('admin/appointment/doctorExchange') ?>" class="form-horizontal" method="post" accept-charset="utf-8">
            <div class="modal-body">
                <?php crsfToken(); ?>
                <div class="row">
                  <div class="col-md-12">
                        <input type="hidden" name="appointment_id" value="<?= $_GET['id'] ?>" >
                        <div class="form-group">
                            <input value="<?= $current->doctorName ?>" name="old" class="form-control" readonly>
                            <input value="<?= $current->doctor_id ?>" readonly  type="hidden">
                            <input value="<?= $current->uhid ?>" readonly  type="hidden" name="uhid">
                        </div>
                        <div class="form-group"><p>To</p></div>
                        <div class="form-group">
                             <select class="form-control selecttool" name="new" required>
                                <option value="" >--Select--</option>
                                <?php 
                                     if($doctors){
                                         foreach($doctors as $key => $value){
                                             echo "<option value='{$value->id}'>{$value->name}</option>";
                                         }
                                     }
                                ?>
                            </select> 
                            <?php /* <select name="doctor_id"  id="doctor_id"  class="form-control" required>
                                <option value="">--Select--</option>
                                <?php
                               // for($i=0;$i<count($doctors);$i++)
                               // {
                                ?>
                                <option value="<?=$doctors[$i]['id']?>" ><?=$doctors[$i]['name']?></option>
                                <?php
                                //}
                                ?>
                            </select> */ ?>
                        </div>
                        
                  </div>
                </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary text-light">Change</button>
            </div>
         </form>
      </div>
   </div>