<a  href="<?php echo site_url('admin/diet/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Diet'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/diet/save/'.$diet['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 
    <div class="form-group"> 
          <label for="diet" class="col-md-4 control-label">Diet Category</label> 
          <div class="col-md-8">
          <?php 
             $this->CI->load->model('Diet_model'); 
             $categoryArr = $this->CI->Diet_model->get_diet_category_list(); 
			 //echo "<pre>"; print_r($categoryArr);
		  ?> 
		  <select name="category"  id="diet_category"  class="form-control" required> 
            <option value="0">--Select--</option> 
            <?php 
             for($i=0;$i<count($categoryArr);$i++) 
             {  
            ?> 
             <option value="<?=$categoryArr[$i]['id']?>" <?php if($diet['parent_id']==$categoryArr[$i]['id']){ echo "selected";} ?>><?=$categoryArr[$i]['diet']?></option> 
            <?php 
             } 
            ?> 
          </select> 
		  </div> 
       </div>   
    <div class="form-group"> 
          <label for="diet" class="col-md-4 control-label">Diet</label> 
          <div class="col-md-8"> 
           <input  name="diet"  id="diet"  class="form-control" value="<?php echo ($this->input->post('diet') ? $this->input->post('diet') : $diet['diet']); ?>" required> 
          </div> 
        </div>
    <div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Remark</label> 
          <div class="col-md-8"> 
           <input type="text" name="remark" value="<?php echo ($this->input->post('remark') ? $this->input->post('remark') : $diet['remark']); ?>" class="form-control" id="remark" /> 
          </div> 
        </div>

    </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($diet['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			