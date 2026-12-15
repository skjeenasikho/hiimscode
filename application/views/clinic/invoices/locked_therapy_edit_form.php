<h5 class="font-20 mt-15 mb-1">Update Invoice Therapy</h5>

<!--Form to save data-->
<?php echo form_open_multipart('clinic/invoice/locked_therapy_edit/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
<div class="form-group"> 
         <label for="amount_with_tax" class="col-md-4 control-label">Therapy</label> 
          <div class="col-md-4"> 
            <select name="therapy_id"  id="therapy_id"  class="form-control select_search select2-selection__rendered" required>
          <?php $this->CI->load->model('Therapy_model');
		        $therapyData=$this->CI->Therapy_model->get_all_therapy();  
				foreach($therapyData as $thpy){
				 if($therapy['therapy_category']==$thpy['category']){ ?>
				  <option value="<?=$thpy['id']?>" <?php if($therapy['therapy_id']==$thpy['id']) echo "selected"; ?>><?=$thpy['medicine_name']?></option> 	
				<?php  }				
				}
				?>
          </select> 
         </div> 
       </div>		   
<div class="form-group mt-5"> 
          <label for="remark" class="col-md-2 control-label"><b>Price</b></label> 
          <?php echo $therapy['therapy_price']; ?>
       </div>
<div class="form-group"> 
          <label for="remark" class="col-md-2 control-label"><b>Product Code</b></label> 
          <?php echo $therapy['prodcode']; ?>
       </div>
<div class="form-group">
              <div class="row mt-5">
                <div class="col-md-3"><label for="reistration_date" class="control-label">Therapy date and Created Date<span class="text-danger">*</span></label></div>
             <div class="col-md-8"><input type="text" name="therapy_date"  id="therapy_date"  value="<?php echo date("Y-m-d", strtotime($therapy['therapy_date'])); ?>" class="form-control-static datepicker" required readonly>  </div>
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
<script>
$(".datepicker" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});

$('.select_search').select2();
</script>	
 				
 			