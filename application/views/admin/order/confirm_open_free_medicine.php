<h5 class="font-20 mt-15 mb-1">Confirm Retail Order</h5>
<!--Form to save data-->
<?php
$branchId=$this->session->userdata('login_branch');
$this->CI->load->model('Order_model');
$areaDetails=$this->Order_model->get_address_detail_by_areaid($cartOrderDetails['area_id']);
?>
<div class="card">
   <div class="card-body"> 
<table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>QTY</th>
		<th>Tab/Cap QTY</th>
	  </tr>
	   <?php 
	     $this->CI->load->model('Medicine_model');
		 foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetail){ 
		  $medArr = $this->CI->Medicine_model->get_medicine($orderDetail['medicine_id']);
		  echo "<tr>";
          echo "<td>".$medArr['name']."</td>";
          echo "<td>".$orderDetail['quantity']."</td>";
		  echo "<td>".$orderDetail['item_qty']."</td>";
          echo "<td>";
		    if($cartOrderDetails['order_type']=='retail' && $medArr['barcode_applicable']=='Y'){ 
			if(empty($orderDetail['barcode'])){
			$barArr=array('cart_order_id'=>$cart_order_id,'branch_id'=>$cartOrderDetails['branch_id'],'product_id'=>$medArr['product_id'],'qty'=>$orderDetail['quantity'],'medicine_id'=>$medArr['id'],'item_qty'=>$orderDetail['item_qty']); ?>
		    <button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$medArr['id'];?>" data-toggle="modal" data-target="#medicineBarcodeConfirmModal"><i class="ti-shine"></i> Barcode</button>
			<?php	$brcode='yes'; }else{ $brcode='no'; echo $orderDetail['barcode'].' <button type="button" class="btn btn-outline-success"><i class="ti-check"></i> Applied</button>';  }
			}				
		  echo "</td>";
		  echo "</tr>";			
		}
	   ?>	   
</table>
    <div class="row mt-3 bg-light" id="order_medicine"></div>	 
        <div class="form-group mt-5"> 
		<div class="row mt-5"> 
        <div class="col-md-4"><strong>Order Type: </strong><?php echo ucfirst($cartOrderDetails['order_type']);?></div>
	    <div class="col-md-4"><strong>Branch: </strong><?php echo ucfirst($cartOrderDetails['customer_fname']);?></div> 
		<div class="col-md-4"><strong>Phone: </strong><?php echo $cartOrderDetails['contact_no'];?></div> 
        </div>		   
       <div class="row mt-3">  
	     <div class="col-md-12"><strong>Address: </strong><?php echo $cartOrderDetails['address'];?></div>  
        </div>
</div>
<div class="form-group mt-4">
    <div class="col-md-4 p-0">
	<?php echo form_open_multipart("admin/orders/confirm_open_free_medicine/$cart_order_id",array("class"=>"form-horizontal")); ?>
	    <input type="hidden" name="confirm" value="yes">
       <?php if($brcode!='yes'){ ?>		
        <button type="submit" id="confirm_order" class="btn btn-success">Confirm Order</button>
	   <?php }else{ echo "Please add barcode to confirm order"; } ?>
		</a>
	<?php echo form_close(); ?>	
    </div>
</div>
<!--End of Form to save data//-->	
<?php include('confirm_medicine_barcode_modal.php'); ?>
			