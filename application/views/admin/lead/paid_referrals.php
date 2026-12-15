<style media="screen">
  a.cstm-btn {
    color: #fff !important;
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
<?php
// print('<pre>');
// print_r($paid_referrals);
// print('</pre>');
?>
<!--Data display of appointment-->
<?php
// $i=1;
// foreach($paid_referrals as $c){
// $uhid = $c['uhid'];
// echo $uhid.',';
// $i++;
// }

?>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
      <!-- <th><input type="checkbox" id="select_all"></th> -->
  	  <th>#</th>
  		<th>UHID</th>
  		<th>Patient</th>
  		<th>Contact</th>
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
	   foreach($paid_referrals as $c){
       $getBranch = $ci->Branch_model->get_branch($c['branch_id']);
       // echo "branch Name: ".$getBranch['name']."<br>";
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
		?>
    <tr>
      <!-- <td><input type="checkbox" class="emp_checkbox" data-emp-id="<?php //echo $c["id"]; ?>" data-uhid="<?php //echo $c['uhid']; ?>"></td> -->
  	  <td><?php echo $sr; ?></td>
  		<td><?php echo $c['uhid']; ?></td>
  		<td><?php echo $c['patient_name']; ?></td>
  		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
  		<td><?php echo $getBranch['name']; ?></td>
  		<td><?php echo $c['doctor_name']; ?></td>
      <td class="<?php echo $advanceStatusClass; ?>"><?php echo $c['advance_amount']; ?></td>
      <td>
        <?php echo $c['total_order_amount']; ?>
        <!-- <br><a href="#" data-referral-id="<?php //echo $c['id']; ?>" data-uhid="<?php //echo $c['uhid']; ?>" class="btn btn-success updateAmount" id="">Update Amount</a> -->
      </td>
      <td><?php echo $c['commission_in_percent']."%"; ?></td>
      <td><?php echo $c['commission_amount']; ?></td>
      <td class="<?php echo $pendingStatusClass; ?>"><?php echo $c['pending_amount']; ?></td>
  		<td><?php echo $c['status']; ?></td>
  		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
  		<td>
  		    <a href="<?php echo site_url('admin/lead/referral_detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
  			<a href="<?php echo site_url('admin/lead/edit_referral/'.$c['id']); ?>" class="action-icon" title="confirm"> <i class="zmdi zmdi-edit"></i></a>
  	    </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!-- <div class="row">
		<div class="col-md-2 well">
			<span class="rows_selected" id="select_count">0 Selected</span>
			<a type="button" id="delete_records" class="btn btn-success pull-right cstm-btn">Pay</a>
		</div>
	</div> -->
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
  </script>
