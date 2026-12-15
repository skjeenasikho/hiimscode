<h5 class="font-20 mt-15 mb-1">Update</h5>
<b>UHID: <?php echo $invoice['uhid']; ?></b>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/invoice/discharge_edit/'.$invoice['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    

<div class="form-group"> 
           <label for="amount_with_tax" class="col-md-4 control-label">Total Amount(₹)</label> 
          <div class="col-md-8"> 
           <input  name="amount_with_tax"  id="amount_with_tax"  class="form-control" value="<?php echo $invoice['amount_with_tax']; ?>" disabled> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="discount" class="col-md-4 control-label">Discount Amount(₹)</label> 
          <div class="col-md-8"> 
           <input type="number" name="discount" value="" class="form-control" id="discount" required> 
          </div> 
           </div>
		   
<div class="form-group"> 
          <label for="approver_name" class="col-md-4 control-label">Discount Approver Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="approver_name" value="" class="form-control" id="approver_name" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="approver_mobile" class="col-md-4 control-label">Approver Mobile</label> 
          <div class="col-md-8"> 
           <input type="text" name="approver_mobile" value="" class="form-control" id="approver_mobile" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="approver_role" class="col-md-4 control-label">Approver Role</label> 
          <div class="col-md-8"> 
           <input type="text" name="approver_role" value="" class="form-control" id="approver_role" required> 
          </div> 
           </div>		   
<div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Remark</label> 
          <div class="col-md-8"> 
           <input type="text" name="remark" value="" class="form-control" id="approver_role" required> 
          </div> 
           </div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>		   
   </div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			