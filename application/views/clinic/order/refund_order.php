<a  href="<?php echo site_url('clinic/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of Order Details--> 
<?php 
	$c = $order;
	$branchId=$this->session->userdata('login_branch');
	$this->CI->load->model('Order_model'); 
	$productArr = $this->CI->Order_model->get_order_product_detail($c['id']);
    if($c['branch_id']!=$branchId){ ?>
    <script>
    $(document).ready(function () {
        $('#branchModal').modal('show');
    });
   </script>
   <?php
      $this->CI->load->model('Branch_model'); 
	  $orderBranchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	  $loginBranchArr = $this->CI->Branch_model->get_branch($branchId);
     } ?>
<div class="row mt-15 mb-1">
    <div class="col-md-12"> 
		<h5>Customer Details</h5>
		<div class="row w-100 mt-3 mb-3">	
			<div class="col-md-2"><b>Order ID:</b> <?php echo $c['id']; ?></div>
			<div class="col-md-2"><b>Customer Name:</b> <?php echo $c['customer_name']; ?></div>
			<div class="col-md-2"><b>Contact:</b> <?php echo $c['contact_no']; ?></div>
			 <?php if($c['branch_id']!=$branchId){ ?>
			<div class="col-md-2"><b class='text-danger'>Order Branch:</b> <?php echo $orderBranchArr['name']; ?></div>
			<div class="col-md-2"><b class='text-danger'>Return Branch:</b> <?php echo $loginBranchArr['name']; ?></div>
			<?php } ?>
		</div>
    	<div class="row w-100 mt-3 mb-3">	
			<div class="col-md-2"><b>State:</b> <?php echo $c['state']; ?></div>
			<div class="col-md-2"><b>District:</b> <?php echo $c['district']; ?></div>
			<div class="col-md-2"><b>Tehsil:</b> <?php echo $c['tehsil']; ?></div>
			<div class="col-md-2"><b>Area:</b> <?php echo $c['area']; ?></div>
			<div class="col-md-4"><b>Address:</b> <?php echo $c['address']; ?></div>
    	</div>		     
	</div>
</div>
<div class="row mb-10"> 
	<div class="col-md-12"> 
		<h5>Order Detail</h5>
  	 	<form method="post" id="createFormRefundOrder" enctype="multipart/form-data" action="<?= base_url('/clinic/orders/refund_order/'). $c['id'] ?>">
   			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name();?>" value="<?php echo $this->security->get_csrf_hash();?>">
   			<input type="hidden" id ="ks_response_id" name="ks_response_id" class="form-control" value="<?php echo $c['response_id']; ?>">
   			<input type="hidden" id ="return_branch_id" name="return_branch_id" class="form-control" value="<?php echo $branchId; ?>">
			<input type="hidden" id ="return_request_id" name="return_request_id" class="form-control" value="<?php echo random_int(1000000000000000, 9999999999999999); ?>">
			<table class="table table-striped table-bordered" id="refundTable">         
				<tr>
					<th>#</th>
					<th>Condition</th>
					<th>Order ID</th>
					<th>Name</th>
					<th>Product ID</th>
					<th>Price</th>
					<th>Quantity</th>
					<th>Discount</th>
					<th>Final Price</th>
					<th>Status</th>
				</tr>
				<?php 
					$i=1;
					foreach($productArr as $product){
						$showstatus = $this->CI->Order_model->refund_product_exist($product['id']);
						if ($product['status'] !="returned") { ?>
							<tr>
							<?php 
								if ($showstatus['order_product_id'] > 0) {
							?>
									<td></td>
									<td><?php echo $showstatus['product_condition']; ?></td>
							<?php
								} else {
							?>
									<td><input type="checkbox" id="prod_id_<?=$i?>"  name="prod_id[]" data-price="<?= ($c['arogya_points'] > 0)? round($product['price'],2):  round($product['final_price'],2); ?>" value="<?php echo $product['id'];  ?>">
									<td><input type="radio" name="condition_<?=$product['id']?>" id="condition_id_<?=$i?>" value="GOOD"> GOOD &nbsp; &nbsp;<input type="radio" name="condition_<?=$product['id']?>" id="condition_id_<?=$i?>" value="DEFECTIVE"> DEFECTIVE</td>
						<?php } ?>
									<td><?php echo $product['order_id']; ?></td>
									<td><?php echo $product['medicine_name']; ?></td>
									<td><?php echo $product['product_id']; ?></td>
									<td><?php echo $product['price']; ?></td>
									<td>1</td>
									<td><?php echo round($product['discount'],2); ?></td>
									<td><?php echo round($product['final_price'],2); ?></td>
									<td>
									<?php 
										if ($showstatus['order_product_id'] > 0) {
											echo "<div class='btn btn-success'> Refunded </div>";
										}
									?>
									</td>
							</tr>
				<?php 
						$i++; 
						} 
					}
				?>
			</table>
			<div class="container-fluid mb-3 bg-light" id="order_medicine"></div>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Remarks</th>
				</tr>
				<tr class="hidden_form">
					<td width="30%">
					<?php 
						$showRefundOrder = $this->CI->Order_model->refund_order_exist($c['id']);
					?>
						<input type="hidden" id ="refund_qty" name="refund_qty" class="form-control" value="<?php echo $showRefundOrder['qty']; ?>">
						<input type="text" name="remarks" id="" value="" class="form-control">
						<?php foreach($productArr as $product){ ?>
							<input type="hidden" value="<?php echo $product['order_id']; ?>" name="order_id">
						<?php } ?>
					</td>
				</tr>
			</table>
			<div class="row w-100 mt-3 mb-3">	
				<div class="col-md-2"><b>Refund Amount: </b></div>
				<div class="col-md-2"><input type="number" id ="refund_pricess" name="refund_price" class="form-control" value=""></div>
			</div>
			<div class="modal fade" id="refundModal" tabindex="-1" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content" style="padding: 20px;">		
						<div class="modal-header">
							<h5 class="modal-title">Refund Details</h5>
						</div>
						<div class="modal-body">
							<div id="refund_modal_content"></div>
						</div>
						<div class="modal-footer">
							<button type="button" class="text-light btn btn-danger" data-dismiss="modal" aria-label="Close">Cancel</button>
							<button type="submit" class="btn btn-success text-light" id="refund_modal_submit">Submit</button>
						</div>
					</div>
				</div>
			</div>
			<input type="button" name="submit" id="refund_submit" class="btn btn-info" value="Submit" id="">	 
		</form>
	</div>
	
	
	<div class="modal fade" id="branchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Branch Mismatch</h5>
            </div>
            <div class="modal-body">
                This order belongs to another branch. Do you want to return it in this branch?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Confirm
                </button>
                <a href="<?= base_url('admin/orders/otherBranchRefundOrder'); ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</div>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 	<script>
		$(document).ready(function(){
			var addprice =0;
			<?php $i = 1; 
				foreach($productArr as $product){ 
			?>
				$('#prod_id_'+'<?= $i; ?> ').click(function(){
					var username<?= $i; ?> = $('#prod_id_'+'<?= $i; ?>').attr('data-price');
					var refund_pricess = $('#refund_pricess').val();
					$('#refund_pricess').val('');
					if ($(this).is(":checked") == true) {
						$("#condition_id_<?= $i; ?>").prop("required", true);
						addprice +=  parseInt(username<?= $i; ?>) ;
						
					} 
					
					if(refund_pricess){
						addprice = +refund_pricess +parseInt(username<?= $i; ?>);
					}
					if ($(this).is(":checked") == false) {
						addprice -=  parseInt(username<?= $i; ?>) ;
						addprice = refund_pricess -parseInt(username<?= $i; ?>);
					}
						$('#refund_pricess').val(addprice);
				});
			<?php $i++; } ?>
		});	
		
 </script>
 <?php section('script') ?>
 <script>
	$(document).on('click', '#refund_submit', function (e) {
    e.preventDefault();
    let submitForm = $('#createFormRefundOrder');
    var selectID = $("#refundTable [type='checkbox']:checked").length;
    if (selectID == 0) {
        Swal.fire({
            icon: "error",
            title: "Quantity",
            text: "Please select atleast one"
        });
        return false;
    }

    var refundPrice = $("#refund_pricess").val();
    if (refundPrice === "" || isNaN(refundPrice)) {
        Swal.fire({
            icon: "error",
            title: "Amount",
            text: "Please enter a valid refund amount."
        });
        $("#refund_pricess").focus();
        return false;
    }

    $.ajax({
        url: '<?= base_url('/') ?>arogya/refundOrder',
        method: 'POST',
        data: {
            refund_price: refundPrice,
            order_id: `<?= $c['id'] ?>`
        },
        error: (error) => console.log(error),
        success: (data) => {
            if (data) {
                let result = JSON.parse(data);
                let swalData = {
                    "Total Order": result?.total_order,
                    "Total Refund Order": result?.refund_order,
                    "Refund In JS Health Points": result?.refund_arogya,
                    "Refund In Wallet": result?.refund_wallet,
                    "Refund In Cash": result?.refund_cash
                };

                let htmlContent = '<div style="font-size:16px;">';
				if(data != 0){
					for (const [label, value] of Object.entries(swalData)) {
						let isBold = label === "Refund In Cash" ? "font-weight:bold; color: red;" : "";
						htmlContent += `
							<div style="display:flex; justify-content:space-between;">
								<span style="${isBold}">${label}</span>
								<span style="${isBold}">${value}</span>
							</div>
						`;
					}
				}else{
					htmlContent += `<p class='text-danger text-center'>Are You Sure. You want to refund this order.</p>`;
				}
                htmlContent += '</div>';
                $("#refund_modal_content").html(htmlContent);
            	$("#refundModal").modal('show');
            }
        }
    });
});
 </script>
 <?php end_section('script') ?>
</div>
