<a  href="<?php echo site_url('admin/therapy/tpa_list'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if(empty($id)){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','TPA Therapy'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/therapy/tpa_save/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <?php 
            $userGroupID=$this->session->userdata('group_id');
			      $branchId=$this->session->userdata('login_branch'); 
			//if($branchId==0){
      $this->CI->load->model('Therapy_model');
      $therapyArr = $this->CI->Therapy_model->get_all_tpa_therapy();
		   ?>
		    <div class="col-md-8"> 			 
		   <!-- <label for="Branch" class="control-label">Branch</label>  -->
          <?php 
           //  $this->CI->load->model('Branch_model'); 
           //  $branchArr = $this->CI->Branch_model->get_all_branch(); 
             //disabled
          ?> 
          <!-- <select name="branch_id"  id="branch_id"  class="form-control" required > 
            <option value="">--Select--</option>  -->
            <?php 
            //  for($i=0;$i<count($branchArr);$i++) 
            //  {  
            ?> 
            <!-- <option value="<? //$branchArr[$i]['id']?>" <?php //if($therapy['branch_id']==$branchArr[$i]['id']){ echo "selected";} ?>><? //$branchArr[$i]['name']?></option>  -->
            <?php 
            //  } 
            ?> 
          <!-- </select> 		     -->
           <!-- </div>  -->
		   <?php //}else{ ?>
	       <!-- <input name="branch_id" type="hidden" value="<?php //echo $branchId;?>"> -->
	       <?php //} ?>
           </div>
<div class="form-group"> 
           <label for="therapy_tpa_id" class="col-md-4 control-label">Therapy</label> 
          <div class="col-md-8"> 
            <!-- <select name="therapy_id"  id="therapy_tpa_id"  class="form-control" required > 
            <option value="">--Select--</option>  
            <?php 
              // for($i=0;$i<count($therapyArr);$i++) 
              // {  
            ?> 
             <option value="<?php //echo $therapyArr[$i]['id']?>" <?php //if($therapy['therapy_id']==$therapyArr[$i]['id']){ echo "selected";} ?>><?php //echo $therapyArr[$i]['medicine_name']?> (₹ <?php //echo $therapyArr[$i]['price']?>)  </option>  
            <?php 
              // }
              // $selection = '';  
              // if(isset($therapy['therapy_id']) && $therapy['therapy_id']==0 ){ $selection = 'selected';} ?>
            ?> 
            <option value="other" <?php //echo $selection; ?> >Other </option>
           </select>  -->
           <?php //dd($therapy['id']); ?>
           <select name="therapy_id" id="therapy_tpa_id" class="form-control" required>
            <option value="">--Select--</option>
            <?php 
            for ($i = 0; $i < count($therapyArr); $i++) {
              $t = $therapyArr[$i];
              $selected = ($therapy['id'] == $t['id']) ? 'selected' : '';
              // escape attributes for safety
              $priceAttr = htmlspecialchars($t['price'], ENT_QUOTES);
              $nameAttr = htmlspecialchars($t['medicine_name'], ENT_QUOTES);
              $productCodeAttr = htmlspecialchars(isset($t['product_code']) ? $t['product_code'] : '', ENT_QUOTES);
              $hsnAttr = htmlspecialchars(isset($t['hsn_code']) ? $t['hsn_code'] : '', ENT_QUOTES);
              $categoryAttr = htmlspecialchars(isset($t['category']) ? $t['category'] : '', ENT_QUOTES);
              $statusAttr = htmlspecialchars(isset($t['status']) ? $t['status'] : '', ENT_QUOTES);
            ?>
              <option value="<?= $t['id'] ?>"
                      <?= $selected ?>
                      data-price="<?= $priceAttr ?>"
                      data-name="<?= $nameAttr ?>"
                      data-product_code="<?= $productCodeAttr ?>"
                      data-category="<?= $categoryAttr ?>"
                      data-status="<?= $statusAttr ?>"
                      data-hsn="<?= $hsnAttr ?>">
                <?= $t['medicine_name'] ?> (₹ <?= $t['price'] ?>)
              </option>
            <?php } ?>

            <?php
            $selection = '';
            if (isset($therapy['id']) && $therapy['id'] == 0) { $selection = 'selected'; }
            ?>
            <option value="other" <?= $selection ?>>Other</option>
          </select>

           <!-- <input  name="medicine_name"  id="medicine_name"  class="form-control" value="<?php //echo ($this->input->post('medicine_name') ? $this->input->post('medicine_name') : $therapy['medicine_name']); ?>" required>  -->
          </div> 
           </div>
<div class="form-group"> 
          <label for="price" class="col-md-4 control-label">Price</label> 
          <div class="col-md-8"> 
           <input type="text" name="price" value="<?php echo ($this->input->post('price') ? $this->input->post('price') : $therapy['price']); ?>" class="form-control" id="price" required> 
          </div> 
           </div>
<?php 
    // $addedClass = 'd-none';
    // if($selection == 'selected'){
    //   $addedClass = 'd-block';
    // }

?>
<!-- class="<?php //echo $addedClass?>" -->
 <!-- id="other-tpa" -->
<div  >           
  <div class="form-group"> 
           <label for="medicine_name" class="col-md-4 control-label">Therapy Name</label> 
          <div class="col-md-8"> 
           <input  name="medicine_name"  id="medicine_name"  class="form-control" id="medicine_name" value="<?php echo set_value('medicine_name', $therapy['medicine_name']); ?>" required> 
          </div> 
     </div>
    <div class="form-group"> 
              <label for="product_code" class="col-md-4 control-label">Product Code</label> 
              <div class="col-md-8"> 
              <input type="text" name="product_code"  class="form-control" id="product_code" value="<?php echo set_value('product_code', $therapy['product_code']); ?>" required> 
              </div> 
    </div> 
    <div class="form-group"> 
              <label for="hsn_code" class="col-md-4 control-label">HSN Code</label> 
              <div class="col-md-8"> 
              <input type="text" name="hsn_code"  class="form-control" id="hsn_code" value="<?php echo set_value('hsn_code', $therapy['hsn_code']); ?>" required> 
              </div> 
    </div>		    
</div>           
<div class="form-group"> 
          <label for="category" class="col-md-4 control-label">Category</label> 
          <div class="col-md-8"> 
		  <select name="category"  id="category"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="consultancy" <?php if($therapy['category']=='consultancy'){ echo "selected";} ?>>Consultancy</option> 
            <option value="panchkarma" <?php if($therapy['category']=='panchkarma'){ echo "selected";} ?>>Panchkarma</option> 
            <option value="room rent" <?php if($therapy['category']=='room rent'){ echo "selected";} ?>>Room rent</option> 
          </select> 
		    </div> 
           </div>
        <?php if($userGroupID=1 || $userGroupID=20 ){ ?>   
        <div class="form-group"> 
          <label for="status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
		  <select name="status"  id="status"  class="form-control" required> 
            <option value="active" <?php if($therapy['status']=='active'){ echo "selected";} ?>>Active</option> 
            <option value="inactive" <?php if($therapy['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select> 
		    </div> 
           </div>
           <?php } ?>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($therapy['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<script>
$(document).ready(function() {

  function applyTherapySelection() {
    var val = $('#therapy_tpa_id').val();

    if (!val || val === 'other') {
      // no selection -> hide other fields, clear fields
      $('#other-tpa').addClass('d-none');
      $('#price').val('');
      $('#medicine_name').val('');
      $('#product_code').val('');
      $('#hsn_code').val('');
      $('#category').val('');
      $('#status').val('');
      return;
    }

    if (val === 'other') {
      // show the custom fields so user can type their own
      $('#other-tpa').removeClass('d-none');
      // optionally clear prefilled values
      // $('#price').val('');
      return;
    }

    // Selected a real therapy option (not 'other'):
    var opt = $('#therapy_tpa_id').find('option[value="' + val + '"]');
    var price = opt.data('price');
    var name = opt.data('name');
    var product_code = opt.data('product_code');
    var hsn = opt.data('hsn');
    var category = opt.data('category');
    var status = opt.data('status');

    // Hide the Other area
    $('#other-tpa').addClass('d-none');

    // Prefill price
    if (typeof price !== 'undefined') {
      $('#price').val(price);
    }

    // Prefill other fields — you may want these readonly if they shouldn't be edited when selecting existing therapy
    if (typeof name !== 'undefined') {
      $('#medicine_name').val(name);
      $('#medicine_name').attr('value',name);
    }
    if (typeof product_code !== 'undefined') {
      $('#product_code').val(product_code);
      $('#product_code').attr('value',product_code);
    }
    if (typeof hsn !== 'undefined') {
      $('#hsn_code').val(hsn);
      $('#hsn_code').attr('value',hsn);
    }
    if (typeof category !== 'undefined') {
      $('#category').val(category);
      $('#category').attr('value',category);
    }
    if (typeof status !== 'undefined') {
      $('#status').val(status);
      $('#status').attr('value',status);
    }
  }

  // run on change
  $('#therapy_tpa_id').on('change', applyTherapySelection);

  // run once on page load to prefill if an option is already selected
  applyTherapySelection();

});
</script>