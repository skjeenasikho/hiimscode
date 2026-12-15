<a  href="<?php echo site_url('clinic/medicine/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Add Medicine Stock</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/medicine/add_stock/'.$medicine['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
        
    <div class="form-group"> 
          <div class="col-md-8">  <?php echo  $medicine['name']; ?>  </div> 
        </div>

    <div class="form-group"> 
          <label for="Price" class="col-md-4 control-label">Price</label> 
          <div class="col-md-8"> 
           <input type="text" name="price" value="" class="form-control" id="price" required> 
          </div> 
        </div>
    <div class="form-group"> 
          <label for="Quantity" class="col-md-4 control-label">Quantity</label> 
          <div class="col-md-8"> 
           <input type="text" name="quantity" value="" class="form-control" id="quantity" required> 
          </div> 
        </div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
			