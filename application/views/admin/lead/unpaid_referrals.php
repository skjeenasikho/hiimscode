<style media="screen">
  a.cstm-btn {
    color: #fff !important;
  }

  .c-margin-left {
    margin-left: 20px;
  }

  .advance-payment-paid-status {
    background-color: #14b9148c;
    font-weight: 700;
  }

  .advance-payment-unpaid-status {
    background-color: #ff000045;
    font-weight: 700;
  }

  .pending-payment-paid-status {
    background-color: #14b9148c;
    font-weight: 700;
  }

  .pending-payment-unpaid-status {
    background-color: #ff000045;
    font-weight: 700;
  }
</style>
<h5 class="font-20 mt-15 mb-1">Active Request</h5>
<div style="clear:both;"></div>
<!--  -->
<div class="row">
	<div class="col-md-2">
  </div>
	<div class="col-md-10">
	<?php echo form_open_multipart('admin/lead/search_all_unpaid_referral_users/',array("class"=>"form-horizontal","id"=>"")); ?>
    <div class="float_left" style="width:70%">
      <div class="row">
        <div class="col-md-4">
          Date From<br> <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker input-d">
        </div>
        <div class="col-md-4">
          To<br> <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" class="form-control-static datepicker input-d">
        </div>
        <div class="col-md-4">
          UHID<br> <input  class="input-d" name="patient_uhid" type="text" value="<?php echo $this->input->post('patient_uhid'); ?>">
        </div>
      </div>
    </div>
  	<div  class="float_left padding_10">
  	   <button type="submit" class="mr-0 btn btn-sm btn-success float_left mt-2">Search</button>
    </div>
 <?php echo form_close(); ?>
</div>
</div>
<div style="clear:both;"></div>
<!--  -->
<?php
// print('<pre>');
// print_r($unpaid_referrals);
// print('</pre>');
?>
<!--Data display of appointment-->
<?php
// $i=1;
// foreach($unpaid_referrals as $c){
//   $getOrders = $ci->Userlead_model->get_order_patient_uhid($c['uhid']);
//   // $referralId = $c['id']
//   // if(!empty($getOrders['order_price'])) {
//       $uhid[] = $c['uhid'];
//   // }
// }
?>
<?php //echo form_open_multipart('admin/lead/update_total_amount/',array("class"=>"multisteps-form__form my-4")); ?>
        <?php //echo implode(',', $uhid); ?>
        <!-- <input type="text" name="set_uhids" value="<?php //echo implode(',', $uhid); ?>">
        <input type="submit" name="update_referral_amount" value="Update Amount" class="btn btn-success cstm-btn"> -->
<?php //echo form_close(); ?>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
      <th><input type="checkbox" id="select_all"></th>
  	  <th>#</th>
  		<th>UHID</th>
  		<th>Patient</th>
  		<!-- <th>Contact</th> -->
  		<th>Branch</th>
  		<th>Doctor</th>
  		<th>Advance Amount</th>
      <th>Order Amount</th>
      <th>Commission In %</th>
      <th>Commission Amount</th>
      <th>Pending Amount</th>
  		<th>Status</th>
  		<th>Created At</th>
  		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>
	<?php
     $ci =& get_instance();
     $ci->load->database();
     $ci->load->model('Branch_model');

     $sr=1;
	   foreach($unpaid_referrals as $c){
       // $getBranch = $ci->Branch_model->get_branch($c['branch_id']);
       // $getOrders = $ci->Userlead_model->get_order_patient_uhid($c['uhid']);
       if($c['advance_amount_status'] == "paid") {
         $advanceStatusClass = "advance-payment-paid-status";
       } else {
         $advanceStatusClass = "advance-payment-unpaid-status";
       }

       if($c['status'] == "paid") {
         $pendingStatusClass = "pending-payment-paid-status";
       } else {
         $pendingStatusClass = "pending-payment-unpaid-status";
       }

       if(!empty($c['advanced_referral_amount']) && !empty($c['referral_amount_in_percent'])) {
       //echo 'order price: '.$getOrders['order_price'];
       if(!empty($c['order_price'])) {
         $getOrderDate = date("Y-m-d", strtotime($c['order_created_at']));
         $getPatientDate = date("Y-m-d", strtotime($c['patient_created_at']));
         if($getOrderDate >= $getPatientDate && $c['patient_status'] == "active") {
           // echo 'order created at: '.$getOrderDate." patirnt created: ".$getPatientDate." status: ".$c['patient_status']."<br>";
           $getAdvanceAmount = $c['advanced_referral_amount'];
           $commissionInPercent = $c['referral_amount_in_percent'];
           $totalOrderAmount = $c['order_price'];
           $calculateCommissionInPercent = ($commissionInPercent / 100) * $totalOrderAmount;
           $pendingAmount = $getAdvanceAmount - $calculateCommissionInPercent;

           $params = array(
                        'total_order_amount' => $c['order_price'],
                        'commission_amount' => $calculateCommissionInPercent,
                        'pending_amount' => $pendingAmount,
                     );
          $this->db->where('id', $c['id']);
          $status = $this->db->update('doctor_referral_amount_list', $params);
      ?>
          <tr>
            <td><input type="checkbox" class="emp_checkbox" data-emp-id="<?php echo $c["id"]; ?>" data-uhid="<?php echo $c['uhid']; ?>"></td>
        	  <!-- <td><?php //echo $sr; ?></td> -->
            <?php
            if ($sr % 2 == 0) {
                // This block will execute for even numbers
                echo "<td>".$sr."</td>";
            } else {
                // This block will execute for odd numbers
                echo "<td>".$sr."</td>";
            }
            ?>
        		<td><?php echo $c['uhid']; ?></td>
        		<td><?php echo $c['reg_patient_name']; ?></td>
        		<!-- <td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td> -->
        		<td><?php echo $c['branch_name']; ?></td>
        		<td><?php echo $c['get_doctor_name']; ?></td>
            <td class="<?php echo $advanceStatusClass; ?>"><?php echo $c['advanced_referral_amount']; ?></td>
            <td>
              <?php echo $c['order_price']; ?><br>
              <!-- <a href="#" data-referral-id="<?php //echo $c['id']; ?>" data-uhid="<?php //echo $c['uhid']; ?>" class="btn btn-success updateAmount" id="">Update Amount</a> -->
              <!-- <a href="#" data-referral-id="<?php //echo $c['id']; ?>" data-uhid="<?php //echo $c['uhid']; ?>" class="btn btn-outline-warning mb-2 mr-2 updateAmount" id="">
              <i class="fa fa-arrow-circle-right"></i></a> -->
            </td>
            <td><?php echo $c['referral_amount_in_percent']."%"; ?></td>
            <td><?php echo $calculateCommissionInPercent; ?></td>
            <td class="<?php echo $pendingStatusClass; ?>"><?php echo $pendingAmount; ?></td>
        		<td><?php echo $c['status']; ?></td>
        		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
        		<td>
        		  <a href="<?php echo site_url('admin/lead/referral_detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
        			<a href="<?php echo site_url('admin/lead/edit_referral/'.$c['id']); ?>" class="action-icon" title="confirm"> <i class="zmdi zmdi-edit"></i></a>
        	    </td>
          </tr>
          <?php
         }

	 } else { ?>
     <tr>
       <td><input type="checkbox" class="emp_checkbox" data-emp-id="<?php echo $c["id"]; ?>" data-uhid="<?php echo $c['uhid']; ?>"></td>
       <!-- <td><?php //echo $sr; ?></td> -->
       <?php
       if ($sr % 2 == 0) {
           // This block will execute for even numbers
           echo "<td>".$sr."</td>";
       } else {
           // This block will execute for odd numbers
           echo "<td>".$sr."</td>";
       }
       ?>
       <td><?php echo $c['uhid']; ?></td>
       <td><?php echo $c['reg_patient_name']; ?></td>
       <!-- <td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td> -->
       <td><?php echo $c['branch_name']; ?></td>
       <td><?php echo $c['get_doctor_name']; ?></td>
       <td class="<?php echo $advanceStatusClass; ?>"><?php echo $c['advanced_referral_amount']; ?></td>
       <td>
         <?php echo $c['total_order_amount']; ?><br>
         <!-- <a href="#" data-referral-id="<?php //echo $c['id']; ?>" data-uhid="<?php //echo $c['uhid']; ?>" class="btn btn-success updateAmount" id="">Update Amount</a> -->
         <!-- <a href="#" data-referral-id="<?php //echo $c['id']; ?>" data-uhid="<?php //echo $c['uhid']; ?>" class="btn btn-outline-warning mb-2 mr-2 updateAmount" id="">
         <i class="fa fa-arrow-circle-right"></i></a> -->
       </td>
       <td><?php echo $c['referral_amount_in_percent']."%"; ?></td>
       <td><?php echo '0'; ?></td>
       <td class="<?php echo $pendingStatusClass; ?>"><?php echo $c['pending_amount']; ?></td>
       <td><?php echo $c['status']; ?></td>
       <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
       <td>
         <a href="<?php echo site_url('admin/lead/referral_detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
         <a href="<?php echo site_url('admin/lead/edit_referral/'.$c['id']); ?>" class="action-icon" title="confirm"> <i class="zmdi zmdi-edit"></i></a>
         </td>
     </tr>
    <?php
   }
  }
  $sr++;
  } ?>
</tbody>
</table>
<div class="row">
		<div class="col-md-5 well">
			<span class="rows_selected" id="select_count">0 Selected</span>
			<a type="button" id="delete_records" class="btn btn-success c-margin-left cstm-btn">Pay Advance Amount</a>
      <a type="button" id="pay_pending_amount" class="btn btn-success pull-right cstm-btn">Pay Pending Amount</a>
		</div>
	</div>
<!--End of Data display of appointment//-->
<script>
$('document').ready(function() {
	// select all checkbox
	$(document).on('click', '#select_all', function() {
		$(".emp_checkbox").prop("checked", this.checked);
		$("#select_count").html($("input.emp_checkbox:checked").length+" Selected");
	});
	$(document).on('click', '.emp_checkbox', function() {
		if ($('.emp_checkbox:checked').length == $('.emp_checkbox').length) {
			$('#select_all').prop('checked', true);
		} else {
			$('#select_all').prop('checked', false);
		}
		$("#select_count").html($("input.emp_checkbox:checked").length+" Selected");
	});

  jQuery('#delete_records').on('click', function(e) {
		var employee = [];
    var udid = [];
		$(".emp_checkbox:checked").each(function() {
			employee.push($(this).data('emp-id'));
      udid.push($(this).data('uhid'));
		});
		if(employee.length <=0)  {
			alert("Please select records.");
		}
		else {
			WRN_PROFILE_DELETE = "Are you sure you want to Pay "+(employee.length>1?"these":"this")+" row?";
			var checked = confirm(WRN_PROFILE_DELETE);
			if(checked == true) {
				var selected_values = employee.join(",");
        var selected_uhid = udid.join(",");
        $.ajax({
    			url: "<?php echo base_url('admin/ajaxdata/pay_doctor_referrals_ajax'); ?>",
    			type: "POST",
    			dataType: "json",
    			data: {
    				referral_id:selected_values,uhid:selected_uhid,"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
    			},
    			success: function(response) {
    				if (response) {
              location.reload(true);
    					// alert(response);
              // var emp_ids = response.split(",");
              // for (var i=0; i<emp_ids.length; i++ ) {
              // 	$("#"+emp_ids[i]).remove();
              // }
    				} else {
    					// $("#pre_package_perday_amount").html("");
    				}

    			},
    			error: function(jqXHR, textStatus, errorThrown) {
    				console.log(textStatus, errorThrown);
    			}
		    });
			}
		}
	});


  $(document).on('click', '#pay_pending_amount', function() {
    // alert("pending Amount");
    var employee = [];
    var udid = [];
		$(".emp_checkbox:checked").each(function() {
			employee.push($(this).data('emp-id'));
      udid.push($(this).data('uhid'));
		});
		if(employee.length <=0)  {
			alert("Please select records.");
		}
		else {
			WRN_PROFILE_DELETE = "Are you sure you want to Pay "+(employee.length>1?"these":"this")+" row?";
			var checked = confirm(WRN_PROFILE_DELETE);
			if(checked == true) {
				var selected_values = employee.join(",");
        var selected_uhid = udid.join(",");
        $.ajax({
    			url: "<?php echo base_url('admin/ajaxdata/pay_doctor_referrals_pending_amount_ajax'); ?>",
    			type: "POST",
    			dataType: "json",
    			data: {
    				referral_id:selected_values,uhid:selected_uhid,"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
    			},
    			success: function(response) {
    				if (response) {
              location.reload(true);
    					// alert(response);
              // var emp_ids = response.split(",");
              // for (var i=0; i<emp_ids.length; i++ ) {
              // 	$("#"+emp_ids[i]).remove();
              // }
    				} else {
    					// $("#pre_package_perday_amount").html("");
    				}

    			},
    			error: function(jqXHR, textStatus, errorThrown) {
    				console.log(textStatus, errorThrown);
    			}
		    });
			}
		}
  });


  $('.updateAmount').click(function() {
    var getUhid = $(this).data('uhid');
    var getReferralId = $(this).data('referral-id');
    // alert(getReferralId);
    $.ajax({
      url: "<?php echo base_url('admin/ajaxdata/update_total_amount'); ?>",
      type: "POST",
      dataType: "json",
      data: {
        setUhid:getUhid,referral_id:getReferralId,"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
      },
      success: function(response) {
        if (response) {
          // alert(response['total_beds']);
          // var emp_ids = response.split(",");
          // for (var i=0; i<emp_ids.length; i++ ) {
          // 	$("#"+emp_ids[i]).remove();
          // }
        } else {
          // $("#pre_package_perday_amount").html("");
        }

      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
      }
    });
  });
});

$( ".datepicker" ).datepicker({
  dateFormat: "yy-mm-dd",
  changeYear: true,
  changeMonth: true,
  showOn: 'button',
  buttonText: 'Show Date',
  buttonImageOnly: true,
  buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(startDate, inst)
   {
   // $("#toDateMain").show();
   // $('#toDateMain1').hide();
   var newDate = new Date(startDate);
   //newDate.setMonth(newDate.getMonth() - 1);
   var formattedDate =  newDate.getFullYear()+ "-" + newDate.getMonth() + "-" + newDate.getDate();
   // $("#to_date").html(formattedDate);
    }
});
  </script>
