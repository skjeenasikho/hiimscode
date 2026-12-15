<?php
// print('<pre>');
// print_r($prebooking);
// print('</pre>');
 ?>
 <style media="screen">
   .custom-search {
     position: relative;
     top: 28px;
   }
 </style>
 <?php
 $status='';
 if(isset($_GET['status'])){
 	$status='?status='.$_GET['status'];
 }

 // print('<pre>');
 // print_r($prebooking);
 // print('</pre>');
 ?>
 <div class="">
 	<a href="<?php echo site_url('doctor/vopd'.$status); ?>" class="btn btn-success float_right mb-2">Refresh</a>
 </div>
 <h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'Consultation List'); ?></h5>
 <!--Action-->
 <div class="form-group">
   <?php echo form_open('doctor/vopd/confirmed_vopds', array("class" => "form-horizontal")); ?>
   <div class="row">
     <div class="col-md-3">
       <label for="parent_name" class="control-label">Phone Number</label>
       <input type="hidden" id="is_visible" value="<?php if ($UserGroupID != 10) {
                               echo true;
                             } ?>">
       <input type="text" name="phone_no" value="" class="form-control searchFields" id="searchByPhone" required>
     </div>
     <div class="col-md-3">
       <label for="parent_name" class="control-label">Start Date</label>
       <input type="text" name="datepicker" value="" class="form-control searchFields" id="datepicker" >
       <input type="hidden" name="start_date" value="" class="form-control searchFields" id="start_date" >
     </div>
     <div class="col-md-3">
       <label for="parent_name" class="control-label">End Date</label>
       <input type="text" name="to_datepicker" value="" class="form-control searchFields" id="to_datepicker" >
       <input type="hidden" name="end_date" value="" class="form-control searchFields" id="end_date" >
     </div>
     <div class="col-md-3">
       <input type="submit" name="submit" value="Search" class="btn btn-success custom-search">
     </div>
   </div>
   <?php echo form_close(); ?>
 </div>
 <!--End of Action//-->
 <div style="clear:both;"></div>
 <!--Data display of appointment-->
 <table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">

 	<thead>
 		<tr>
 			<th>#</th>
 			<th>Id</th>
 			<th>Name</th>
 			<th>Contact</th>
 			<th>Diagnosis</th>
 			<th>Preferred Date/Time</th>
 			<th>Expert Name</th>
 			<th>Report</th>
 			<th>Status</th>
      <th>Sub Status</th>
 			<th>Created At</th>
 			<th>Created By</th>
 			<th>Amount</th>
 			<th>Payment Status</th>
 			<th>Gender</th>
 			<th data-orderable="false">Actions</th>
 		</tr>
 	</thead>
 	<tbody>
    <?php
      if(isset($prebooking)) {
        $i=1;
        foreach ($prebooking as $key => $value) {
        ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $value['id']; ?></td>
            <td><?php echo $value['patient']; ?></td>
            <td><?php echo  "XXXXX" . substr($value['contact_number'], 5, 12); ?></td>
            <td><?php echo $value['diagnosis']; ?></td>
            <td><?php echo $value['date_app']." ".$value['time_slot']; ?></td>
            <td><?php echo $value['doctor_name']; ?></td>
            <td><?php if (!empty(json_decode($value['patient_report']))) {
              foreach (json_decode($value['patient_report']) as $key1 => $val) { ?>
                  <a href="<?php echo base_url() . 'public/' . $val; ?>" target="blank" width="70" height="50">File<?= ++$key1 ?></a>
                <?php } ?>
            <?php } else { ?>

            <?php }  ?></td>
            <td><span class="label label-default text-white" style="background-color: #49be25;"><?php echo $value['video_status']; ?></span></td>
            <td><?php echo $value['video_sub_status']; ?></td>
            <td><?php echo $value['created_at']; ?></td>
            <td><?php echo $value['added_by_user']; ?></td>
            <td><?php echo $value['Price']; ?></td>
            <td><?php echo $value['payment_status']; ?></td>
            <td><?php echo $value['gender']; ?></td>
            <td>
              <a href="<?php echo site_url('doctor/vopd/video_detail/'.$value['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
              <a href="<?php echo site_url('doctor/vopd/history/'.$value['id']); ?>" class="action-icon" title="view"> <i class="fa fa-history" aria-hidden="true"></i>
							</a>
            </td>
          </tr>
        <?php
        $i++;
        }
      }
    ?>
 	</tbody>
 </table>
 <!--End of Data display of appointment//-->
 <script>
 	$("#datepicker").datepicker({
 		dateFormat: "yy-mm-dd",
 		changeYear: true,
 		changeMonth: true,
 		onSelect: function(startDate, inst) {
 			var endDate = $("#to_datepicker").val();
 			if (new Date(startDate) > new Date(endDate)) {
 				alert("Start Date must be less then end date");
 				$("#datepicker").val('');
 			}
 			$("#start_date").val(startDate);
 			$(this).change();
 		}
 	});

 	$("#to_datepicker").datepicker({
 		dateFormat: "yy-mm-dd",
 		changeYear: true,
 		changeMonth: true,
 		onSelect: function(endDate, inst) {
 			var startDate = $("#datepicker").val();
 			if (new Date(endDate) < new Date(startDate)) {
 				alert("End Date must be greater then start date");
 				$("#to_datepicker").val('');
 			}
 			$("#end_date").val(endDate);
 			$(this).change();
 		}
 	});
 </script>
