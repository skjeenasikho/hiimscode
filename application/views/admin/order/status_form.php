<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<div class="padding_10">
   <a href="<?php echo site_url('admin/orders/status'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1">Check Order Status</h5>
<!--Form to save data-->
<div class="card">
    <div class="card-body">
     <div class="row">
    <div class="col-md-6"> 
	 <div class="form-group text-danger ml-3 mb-2">
	   <?php 
           if(!empty($order_detail)){	   
		     if(empty($order_detail->data)){
			    echo 'No Order Found';	
			 }
		   }
	    ?>
	   </div>
	  <?php echo form_open_multipart('admin/orders/status/',array("class"=>"form-horizontal")); ?>
      <div class="form-group"> 
          <label for="order_id" class="col-md-4 control-label">Enter Hiims Order ID</label> 
          <div class="col-md-6"> 
           <input type="text" name="order_id" value="<?php echo $this->input->post('order_id'); ?>" class="form-control" id="order_id" /> 
         </div> 
      </div>  
     <div class="form-group">
       <div class="col-md-6 col-sm-6">
        <button type="submit" class="btn btn-success">Submit</button>
       </div>
     </div>
	 <?php echo form_close(); ?>
  </div>
  <div class="col-md-6"> <strong>Warehouse Order Details</strong>
 <table class="table activate-select dt-responsive table-borderless">
    <tbody>
   <?php 
     if(!empty($order_detail)){
       if(!empty($order_detail->data)){
	      foreach($order_detail->data as $key=>$detail){ 
	       if($key=='invoiceURL'){
	        echo '<tr><td>'.strtoupper($key).'</td> <td><a href="'.$detail.'" target="blank">'.$detail.'</a></td></tr>';   
	       }else{   
           echo '<tr><td>'.strtoupper($key).'</td> <td> '.$detail."</td></tr>";
	      }		 
        //print_r($order_detail->data);
        }
	 }
     }
   ?>
    </tbody>
   </table>
  </div>
  </div>
</div>
 </div>
<!--End of Order status data//-->	
			