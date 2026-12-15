<?php 
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
if($configArr['report']=='on'){ ?>
<div class="row  mb-5">
  <div class="col-md-2"><h5 class="font-20">Report</h5></div>
    <div class="col-md-3">
           <select name="select_report" id="select_report" class="form-control">
            <option value="">---- Select Report ----</option>
            <option value="Shuddhi_Sankalp_Report" <?php if($report=='Shuddhi_Sankalp_Report') echo "selected";?>>Shuddhi Sankalp Report</option>
            <option value="report_1">Agent Shuddhi Sankalp Report.</option>
            <option value="report_30" <?php if($report=='report_30') echo "selected";?>>IPD Shuddhi Sankalp Report</option>
            <?php if(!in_array(getBranch(), [259]) ){ ?>
              <option value="Madhumeh_Mukt_Bharat_Program_Report" <?php if($report=='Madhumeh_Mukt_Bharat_Program_Report') echo "selected";?>>Madhumeh Mukt Bharat Program Report</option>
              <option value="report_32" <?php if($report=='report_32') echo "selected";?>>IPD/Daycare Day Count Report</option>
            <?php } ?>
          </select>
    </div>
  </div>
	<?php
      }else{
		 echo '<div class="row"><h5 class="font-20">Currently Report off from Admin</h5></div>';
      }
    ?>  
  <style>
.report-col{
  display: inherit;
  margin-bottom: 17px;
  align-items: baseline;
}
.report-col label{
  width:125px;
}
.report-right{
  text-align:end;
}
.card-min-height{
  min-height:215px;
}
</style>

<div class="row">
  <div class="col-md-4" id="report_1" style="display: none;">
    <div class="card px-3" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('team/report/agent_sankalp_report_export/',array("class"=>"form-horizontal")); ?>
         <input type="hidden" name="branch_id" id="report_1_branch">
        <h4 class="mb-4 font-weight-bold text-center">Shuddhi Sankalp Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
              <div class="row ">
               	<div class="col-md-12 report-col mb-3">
						  <?php
  						 	$this->CI->load->model('Branch_model');
  							$branchArr = $this->CI->Branch_model->get_all_branch();
  						  ?>
  						  <label for="branch_id" class="control-label font-16">Branch</label>
  						  <select name="branch_id"  id="branch_id"  class="form-control">
  							<option value="0">All Branch</option>
  							<?php
  							 for($i=0;$i<count($branchArr);$i++)
  							 { if($branchArr[$i]['status'] == "active"){
  							?>
  							<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['branch_user']?></option>
  							<?php
  							 } }
  							?>
  						  </select>
                		</div>
                  	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">Patient</label>
							<select class="form-control mb-3" name="patient_wallet_type" id="patient_wallet_type" >
								<option value="all">All</option>
								<option value="uhid">UHID</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3 d-none" id="patient_wallet_uhid">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>		
            <div class="col-md-12 report-col mb-0">
                <label for="report_date" class="control-label font-16">Date</label>
                <select name="report_date" id="report_date1" onchange="patientReportExportDateChange('report_date1',1)" class="form-control w-100" required>
                  <option value="today">Today</option>
                  <option value="yesterday">Yesterday</option>
                  <option value="date_range">Date Range</option>
                </select>
            </div>
            <div class="col-md-12 report-col report-right">
              <div id="report_date_range1" style="display:none">
                  <input type="text" name="start_date"  id="report_start_date1"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                  <input type="text" name="end_date"  id="report_end_date1"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
              </div>
            </div>
           </div>
            </div>
            <div class="col-md-12">
              <button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>

      </div>
  </div>

    <div class="col-md-4" id="report_30" style="display: none;">
      <div class="card px-3 card-min-height" id="card-box">
        <div class="card-body">
        <?php echo form_open_multipart('walletReport/ipd_package_patient_wallet_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
          <h4 class="mb-4 font-weight-bold text-center">IPD Shuddhi Sankalp Report</h4>
            <div class="row mb-3">
              <div class="card-min-height">
              <div class="row ">
              <div class="col-md-12 report-col mb-3">
                    <?php
                    $this->CI->load->model('Branch_model');
                    $branchArr = $this->CI->Branch_model->get_all_branch();
                    ?>
                    <label for="branch_id" class="control-label font-16">Branch</label>
                    <select name="branch_id"  id="branch_id"  class="form-control select_search">
                    <option value="0">All</option>
                    <?php
                    for($i=0;$i<count($branchArr);$i++)
                    { if($branchArr[$i]['status'] == "active"){
                    ?>
                    <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                    <?php
                    } }
                    ?>
                    </select>
                                
                </div>
                <div class="col-md-12 report-col mb-3">
                  <label for="uhid" class="control-label font-16">Patient</label>
                  <select class="form-control mb-3" name="patient_wallet_type" id="ipd_patient_wallet_type" >
                    <option value="all">All</option>
                    <option value="uhid">UHID</option>
                  </select>
                </div>
                <div class="col-md-12 report-col mb-3 d-none" id="ipd_patient_wallet_uhid">
                  <label for="uhid" class="control-label font-16">UHID</label>
                  <input type="text" class="form-control mb-3" name="uhid" id="uhid">
                </div>
                <div class="col-md-12 report-col mb-3">
                  <label for="export_type" class="control-label font-16">Export File </label>
                  <select name="export_type" class="form-control">
                    <!-- <option value="CSV">CSV</option> -->
                    <option value="EXCEL">EXCEL</option>
                  </select>
                </div>
                <div class="col-md-12 report-col mb-0">
                  <label for="report_date" class="control-label font-16">Date</label>
                    <select name="report_date" id="report_date30" onchange="patientReportExportDateChange('report_date30',30)" class="form-control w-100" required>
                    <option value="today">Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="date_range">Date Range</option>
                    </select>
                </div>
                <div class="col-md-12 report-col report-right">
                <div id="report_date_range30" style="display:none">
                  <input type="text" name="start_date"  id="report_start_date30"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                  <input type="text" name="end_date"  id="report_end_date30"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
                </div>
              </div>
              </div>
              </div>
              <div class="col-md-12">
                <button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
              </div>
            </div>
          <?php echo form_close(); ?>
        </div>
        </div>
    </div>
  <div class="col-md-4" id="report_31" style="display: none;">
    <div class="card px-3 card-min-height" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('admin/report/doctor_visit_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
        <h4 class="mb-4 font-weight-bold text-center">Doctor Visit Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
            <div class="row ">
            <div class="col-md-12 report-col mb-3">
                  <?php
                    $branchId=$this->session->userdata('login_branch');
                                  if($branchId==0 || $branchId==7){
                  $this->CI->load->model('Branch_model');
                  $branchArr = $this->CI->Branch_model->get_all_branch();

                  ?>
                  <label for="branch_id" class="control-label font-16">Branch</label>
                  <select name="branch_id"  id="branch_id"  class="form-control doctorVisitBranch ">
                  <option value="0">All</option>
                    <?php
                  for($i=0;$i<count($branchArr);$i++)
                  { if($branchArr[$i]['status'] == "active"){
                  ?>
                  <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                  <?php
                  } }
                  ?>
                  </select>
                              <?php
                  }else{
                  echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
                  }
                              ?>

                  </select>
                              
              </div>
              <div class="col-md-12 report-col mb-3">
                <label for="doctor" class="control-label font-16">Doctor Wise</label>
                <?php
                  $this->CI->load->model('Doctor_model');
                  $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
                ?>
                <select name="doctor"  id="doctoyVisitdoctor"  class="form-control select_search">
                  <option value="">--Select--</option>
                  <?php
                  for($i=0;$i<count($doctorArr);$i++)
                  {
                  ?>
                  <option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
                  <?php
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-12 report-col mb-3">
                <label for="uhid" class="control-label font-16">UHID</label>
                <input type="text" class="form-control mb-3" name="uhid" id="uhid">
              </div>
              <div class="col-md-12 report-col mb-3">
                <label for="export_type" class="control-label font-16">Export File </label>
                <select name="export_type" class="form-control">
                  <!-- <option value="CSV">CSV</option> -->
                  <option value="EXCEL">EXCEL</option>
                </select>
              </div>
              <div class="col-md-12 report-col mb-0">
                <label for="report_date" class="control-label font-16">Date</label>
                <select name="report_date" id="report_date31" onchange="patientReportExportDateChange('report_date31',31)" class="form-control w-100" required>
                  <option value="today">Today</option>
                  <option value="yesterday">Yesterday</option>
                  <option value="date_range">Date Range</option>
                </select>
              </div>
                <div class="col-md-12 report-col report-right">
                  <div id="report_date_range31" style="display:none">
                    <input type="text" name="start_date"  id="report_start_date31"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                    <input type="text" name="end_date"  id="report_end_date31"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
                  </div>
                </div>
            </div>
            </div>
            <div class="col-md-12">
              <button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>
      </div>
 </div>
    <div class="col-md-4" id="report_32" style="display: none;">
    <div class="card px-3 card-min-height" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('team/report/ipd_daycare_count_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
        <h4 class="mb-4 font-weight-bold text-center">IPD/Daycare Day Count Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
            <div class="row ">
            <div class="col-md-12 report-col mb-3">
                  <?php
                    $branchId=$this->session->userdata('login_branch');
                    if($branchId==0 || $branchId==27){
                    $this->CI->load->model('Branch_model');
                    $branchArr = $this->CI->Branch_model->get_all_branch();
                      ?>
                      <label for="branch_id" class="control-label font-16">Branch</label>
                      <select name="branch_id"  id="branch_id"  class="form-control select_search">
                      <option value="0">All</option>
                        <?php
                      for($i=0;$i<count($branchArr);$i++)
                      { if($branchArr[$i]['status'] == "active"){
                      ?>
                      <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                      <?php
                      } }
                      ?>
                      </select>
                                  <?php
                      }else{
                      echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
                      }
                      ?>

                  </select>
              </div>
              <div class="col-md-12 report-col mb-0">
                <label for="report_date" class="control-label font-16">Date</label>
                <select name="report_date" id="report_date32" onchange="patientReportExportDateChange('report_date32',32)" class="form-control w-100" required>
                  <option value="today">Today</option>
                  <option value="yesterday">Yesterday</option>
                  <option value="date_range">Date Range</option>
                </select>
              </div>
                <div class="col-md-12 report-col report-right">
                  <div id="report_date_range32" style="display:none">
                    <input type="text" name="start_date"  id="report_start_date32"  value="" class="form-control-static  mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                    <input type="text" name="end_date"  id="report_end_date32"  value="" class="form-control-static  w-70 p-1" autocomplete="off" placeholder="End Date">
                  </div>
                </div>
            </div>
            </div>
            <div class="col-md-12">
              <button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>
      </div>
 </div>
<!--End of Action//-->
<?php 
  include(APPPATH.'/views/wallet/report/madhumehMuktBharat.php');
  include(APPPATH.'/views/wallet/report/shudhisanklp.php');
?>

  <script>

    $(document).on('change', '#select_report', function(){
        $('.col-md-4').hide()
        let selectedValue = $(this).val()
        $(`#${selectedValue}`).show();
    })

    $( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: 'https://admin.hiims.in/public/datepicker/images/calendar.gif',
	});

  $(".to_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: 'https://admin.hiims.in/public/datepicker/images/calendar.gif',
	    onSelect: function(endDate, inst){
			let datePicker = $(this).closest('#report_date_range5');
			if (!datePicker.length) {
				datePicker = $(this).closest('.report_date_range_div');
			}
			
			var startDate=$(".datepicker").val();
			if(typeof datePicker != 'undefined' || datePicker != null  ){
				startDate = datePicker.find('.datepicker').val();
			}
			if(new Date(endDate) < new Date(startDate)){
				alert("End Date must be greater then start date");
				$(this).val('');
			}
			var dtrange=new Date(startDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) < new Date(endDate)){
				alert("You can select maximum 30 day date range");
				$(this).val('');
			}
		 }
	});


    $(document).on('change', 'select[name=date_range]', function(){
        let selectedVal = $(this).children('option:selected').val()
        $('.dateRangeContainer').addClass('d-none');
        if( selectedVal == 'date_range'){
          $(this).parent().siblings('.dateRangeContainer').removeClass('d-none');
        }
	  })
  let patientTypeSelector = document.getElementById('patient_wallet_type');

if( patientTypeSelector ){
    patientTypeSelector.addEventListener('change', function() {
    	let patientWalletUhid = document.getElementById('patient_wallet_uhid');
        if( this.value == 'uhid' ){
    		patientWalletUhid.classList.remove('d-none');
    	}else{
    		patientWalletUhid.classList.add('d-none');
    	}
    });    
}

$(document).on('change', 'select[name=date_range]', function(){
    if( $(this).val() == 'date_range' ){
      $('.dateIPDRange').removeClass('d-none');
    }else{
      $('.dateIPDRange').addClass('d-none');
    }
})

    $('#select_report').change(function(){
       getValue = $(this).val();
        if(getValue == "report_1") {
            $('#report_1').show();
        } else if(getValue == "report_30"){
          $('#report_30').show();
        }else if(getValue == "report_32"){
          $('#report_32').show();  
        }else{
          $('#report_1').hide();
          $('#report_30').hide();
        }
    });

    $('#report_date1').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range1').show();

      } else {
         $('#report_date_range1').hide();
      }
    });
    
    $('#report_date30').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range30').show();

      } else {
         $('#report_date_range30').hide();
      }
    });

   /* $( ".datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php //echo base_url(); ?>public/datepicker/images/calendar.gif',
  });
  $(".to_datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php //echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
     {
      var startDate=$(".datepicker").val();
      if(new Date(endDate) <= new Date(startDate))
      {
        alert("End Date must be greater then start date");
        $(".to_datepicker").val('');
      }
      var dtrange=new Date(startDate);
      dtrange.setMonth(dtrange.getMonth() + 1);
      //dtrange.setDate(dtrange.getDate() + 9);
      if(new Date(dtrange) < new Date(endDate))
      {
        alert("You can select maximum 1 month date range");
        $(".to_datepicker").val('');
      }
     }
  });*/

  $( "#report_start_date30" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date30").val('');
		  var endDate=$("#report_end_date30").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date30" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
    {
    var startDate=$("#report_start_date30").val();
      if(new Date(endDate) < new Date(startDate))
      {
        alert("End Date must be greater then start date");
      $('#report_end_date30').val('');
      }
    var dtrange=new Date(startDate);
      dtrange.setMonth(dtrange.getMonth() + 1);
      //dtrange.setDate(dtrange.getDate() + 9);
      if(new Date(dtrange) < new Date(endDate))
      {
        alert("You can select maximum 1 month date range");
      $('#report_end_date30').val('');
      }
    }
  });
  $( "#report_start_date32" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date32").val('');
		  var endDate=$("#report_end_date32").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date32" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
    {
    var startDate=$("#report_start_date32").val();
      if(new Date(endDate) < new Date(startDate))
      {
        alert("End Date must be greater then start date");
      $('#report_end_date32').val('');
      }
    var dtrange=new Date(startDate);
      dtrange.setMonth(dtrange.getMonth() + 1);
      //dtrange.setDate(dtrange.getDate() + 9);
      if(new Date(dtrange) < new Date(endDate))
      {
        alert("You can select maximum 1 month date range");
      $('#report_end_date32').val('');
      }
    }
  });

  $( "#report_start_date1" ).datepicker({
      dateFormat: "yy-mm-dd",
      changeYear: true,
      changeMonth: true,
      showOn: 'button',
      buttonText: 'Show Date',
      buttonImageOnly: true,
      buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(startDate, inst)
      {
        $("#report_end_date1").val('');
        var endDate=$("#report_end_date1").val();

        if(new Date(startDate) > new Date(endDate))
        {
            alert("Start Date must be less then end date");
          $(this).val('');
        }
        }
    });

    $( "#report_end_date1" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
    {
    var startDate=$("#report_start_date1").val();
      if(new Date(endDate) < new Date(startDate))
      {
        alert("End Date must be greater then start date");
      $('#report_end_date1').val('');
      }
    var dtrange=new Date(startDate);
      dtrange.setMonth(dtrange.getMonth() + 1);
      //dtrange.setDate(dtrange.getDate() + 9);
      if(new Date(dtrange) < new Date(endDate))
      {
        alert("You can select maximum 1 month date range");
      $('#report_end_date1').val('');
      }
    }
  });

  $( "#report_start_date33" ).datepicker({
      dateFormat: "yy-mm-dd",
      changeYear: true,
      changeMonth: true,
      showOn: 'button',
      buttonText: 'Show Date',
      buttonImageOnly: true,
      buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(startDate, inst)
      {
        $("#report_end_date33").val('');
        var endDate=$("#report_end_date33").val();

        if(new Date(startDate) > new Date(endDate))
        {
            alert("Start Date must be less then end date");
          $(this).val('');
        }
        }
    });

    $("#report_end_date33").datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
        {
        var startDate=$("#report_start_date33").val();
          if(new Date(endDate) < new Date(startDate))
          {
            alert("End Date must be greater then start date");
            $('#report_end_date33').val('');
          }
          var dtrange=new Date(startDate);
          dtrange.setMonth(dtrange.getMonth() + 1);
          //dtrange.setDate(dtrange.getDate() + 9);
          if(new Date(dtrange) < new Date(endDate))
          {
            alert("You can select maximum 1 month date range");
            $('#report_end_date33').val('');
          }
        }
    });
   
    $( "#report_start_date333" ).datepicker({
      dateFormat: "yy-mm-dd",
      changeYear: true,
      changeMonth: true,
      showOn: 'button',
      buttonText: 'Show Date',
      buttonImageOnly: true,
      buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(startDate, inst)
      {
        $("#report_end_date333").val('');
        var endDate=$("#report_end_date333").val();

        if(new Date(startDate) > new Date(endDate))
        {
            alert("Start Date must be less then end date");
          $(this).val('');
        }
        }
    });

    $("#report_end_date333").datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
        {
        var startDate=$("#report_start_date333").val();
          if(new Date(endDate) < new Date(startDate))
          {
            alert("End Date must be greater then start date");
            $('#report_end_date333').val('');
          }
          var dtrange=new Date(startDate);
          dtrange.setMonth(dtrange.getMonth() + 1);
          //dtrange.setDate(dtrange.getDate() + 9);
          if(new Date(dtrange) < new Date(endDate))
          {
            alert("You can select maximum 1 month date range");
            $('#report_end_date333').val('');
          }
        }
    });
   
   </script>
