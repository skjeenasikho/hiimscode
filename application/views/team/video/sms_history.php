 <!--Data display of appointment with id-->
 <?php
 // print('<pre>');
 // print_r($registration);
 // print('</pre>');
 // echo "<br><hr><br>";
 // print('<pre>');
 // print_r($patient);
 // print('</pre>');
 $groupID = $this->session->userdata['group_id'];
 ?>
 <style media="screen">
   .no-data-found {
     text-align: center;
     margin-top: 50px;
   }
 </style>
 <div class="row mb-1">
     <div class="col-md-6">
         <h5 class="font-20 "><?php echo str_replace('_', ' ', 'Sms History'); ?></h5>
     </div>
     <div class="col-md-6">
       <?php
       if($groupID == 10) {
         $backUrl = site_url('team/vopd');
       } else if($groupID == 11) {
         $backUrl = site_url('team/vopd');
       } else if($groupID == 19 && $_GET['p']=="paid") {
         $backUrl = site_url('team/vopd/vopd_paymant_paid');
       } else if($groupID == 19) {
         $backUrl = site_url('team/vopd/vopd_paymant_unpaid');
       } else {
         $backUrl = site_url('team/vopd');
       } ?>
         <a href="<?php echo $backUrl; ?>" class="btn btn-success float-right"><i class="arrow_left"></i> Back</a>
     </div>
     <!--Data display of appointment with id-->
 </div>
 <div class="clearfix"></div>
 <div class="form-group">
     <div class="row">
         <div class="col-md-12">
             <!-- <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation History'); ?></h5> -->
             <?php
             $count = 1;
             if($patient) {
             foreach ($patient as $key => $c1) {
               ?>
                 <div class="accordion mb-2" id="accordionExample">
                     <div class="cards">
                         <div class="border card-header p-0 w-15" id="headingOne">
                             <button class="btn w-100" type="button" data-toggle="collapse" data-target="#tag<?= $count ?>" aria-expanded="true" aria-controls="tag<?= $count ?>">
                                 <?php echo  date("M d, Y", strtotime($key)); ?><span> <i class="fa fa-angle-down"></i></span>
                             </button>
                         </div>
                     </div>
                     <div id="tag<?= $count ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">

                         <table class=" table table-striped table-bordered">
                             <thead>
                                 <th>Edited By</th>
                                 <th>Status</th>
                                 <th>Date</th>
                                 <th>Action</th>
                             </thead>
                             <tbody>
                                 <?php
                                 $timeData = [];
                                 foreach (array_reverse($c1) as $c) {

                                     if (isset($timeData[date("H:m", strtotime($c['created_at']))])) {

                                         array_push($timeData[date("H:m", strtotime($c['created_at']))], $c);
                                     } else {

                                         $timeData[date("H:m", strtotime($c['created_at']))] = $c;
                                     }

                                     if(!empty($c['doctor_name'])) {
                                       $userName = $c['doctor_name'];
                                     } else if(empty($c['doctor_name']) && empty($c['name'])) {
                                       $userName = "Patient";
                                     } else {
                                       $userName = $c['name'];
                                     }
                                 ?>
                                     <tr>
                                         <td><?php echo $userName ?? 'Doctor' ?></td>
                                         <td><?php echo $c['title'] ?? '' ?></td>
                                         <td><?php echo !empty($c['created_at']) ? date("d-m-Y H:m a", strtotime($c['created_at'])) : ''  ?></td>
                                         <td>
                                           <a href="#" data-id="<?php echo $c['id']; ?>" class="showSMS" title="View SMS"><i class="zmdi zmdi-eye"></i></a>
                                         </td>
                                     </tr>
                                 <?php  }  ?>
                             </tbody>

                         </table>
                     </div>
                 </div>




             <?php
                 $count++;
             }
           } else {
              echo "<h2 class='no-data-found'>Sorry, No Data Found.</h2>";
           } ?>

         </div>

         <!--Patient payment details end here-->
     </div>
 </div>

<!-- Modal Start Here-->
<div id="showSMSHistoryModal" class="modal fade">
	<div class="modal-dialog modal-lg">
		<div class="modal-content p-5">
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100 pb-1 text-center">Sms History</h5>
				</div>
				<div class="modal-body">
                  <div class="form-group w-100 mt-1">
				  <div class="row" id="existRegistration">
            <div class="col-md-12">
              <textarea name="name" rows="8" cols="80" class="form-control" id="putSms"></textarea>
            </div>
				  </div>
				 </div>
        </div>
		</div>
	</div>
</div>
<!-- Modal Ends Here-->

<script type="text/javascript">
  $(".showSMS").on('click', function(e) {
    e.preventDefault();
    getSmsHistoryId = $(this).data('id');
    // alert(getSmsHistoryId);
    // $('#showSMSHistoryModal').modal('show');
    $.ajax({
 		 url: "<?php echo base_url('team/ajaxdata/get_sms_history_by_id') ?>",
 		 type: "get",
 		 dataType: "json",
 		 data: {sms_history_id:getSmsHistoryId, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
 		 success: function (response) {
         if(response['id'] != ""){
           var getSms = response['text'];
 					 $('#showSMSHistoryModal').modal('show');
           $('#putSms').val(getSms);
 				 }
 			 },
 		 error: function(jqXHR, textStatus, errorThrown) {
 				console.log(textStatus, errorThrown);
 		 }
 	 });
  });
</script>
