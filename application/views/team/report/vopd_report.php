<?php 
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
if($configArr['report']=='on'){ ?>
<div class="row  mb-5">
    <div class="col-md-2"><h5 class="font-20">Report</h5></div>
    <div class="col-md-3">
           <select name="select_report" id="select_report" class="form-control">
            <option value="">---- Select Report ----</option>
            <option value="report_1">Video Consultation Status Report.</option>
            <option value="report_2">Video Consultation Tally Report</option>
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
      <?php echo form_open_multipart('team/report/vopd_export/',array("class"=>"form-horizontal")); ?>
         <input type="hidden" name="branch_id" id="report_1_branch">
        <h4 class="mb-4 font-weight-bold text-center">Video Consultation Status Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
              <div class="row ">
                <div class="col-md-12 report-col">
                  <label for="export_type" class="control-label font-16">Export File</label>
                  <select name="export_type" class="form-control">
                    <!-- <option value="CSV">CSV</option> -->
                    <option value="EXCEL">EXCEL</option>
                    <option value="PDF">PDF</option>
                  </select>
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

              <div class="col-md-12 report-col mb-0">
                <label for="status" class="control-label font-16">Status</label>
                  <select name="report_status" id="report_status" class="form-control w-100">
                  <option value="">-- Select Status --</option>
                  <option value="closed">closed</option>
                  <option value="assigned">assigned</option>
                  <option value="open">open</option>
                  <option value="inprogress">inprogress</option>
                  </select>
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

  <div class="col-md-4" id="report_2" style="display: none;">
    <div class="card px-3" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('team/report/vopd_telly_export/',array("class"=>"form-horizontal")); ?>
         <input type="hidden" name="branch_id" id="report_1_branch">
        <h4 class="mb-4 font-weight-bold text-center">Video Consultation Tally Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
              <div class="row ">
                <div class="col-md-12 report-col">
                  <label for="export_type" class="control-label font-16">Export File</label>
                  <select name="export_type" class="form-control">
                    <!-- <option value="CSV">CSV</option> -->
                    <option value="EXCEL">EXCEL</option>
                    <option value="PDF">PDF</option>
                  </select>
                </div>
                <div class="col-md-12 report-col mb-0">
                <label for="report_date" class="control-label font-16">Date</label>
                  <select name="report_date" id="report_date2" onchange="patientReportExportDateChange('report_date2',2)" class="form-control w-100" required>
                  <option value="today">Today</option>
                  <option value="yesterday">Yesterday</option>
                  <option value="date_range">Date Range</option>
                  </select>
              </div>
              <div class="col-md-12 report-col report-right">
              <div id="report_date_range2" style="display:none">
                <input type="text" name="start_date"  id="report_start_date2"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                <input type="text" name="end_date"  id="report_end_date2"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
  <script>
    $('#select_report').change(function(){
       getValue = $(this).val();
        if(getValue == "report_1") {
            $('#report_1').show();
            $('#report_2').hide();
        } else if (getValue == "report_2"){
            $('#report_1').hide();
            $('#report_2').show();
        }else{
             $('#report_1').hide();
            $('#report_2').hide();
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

     $('#report_date2').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range2').show();

      } else {
         $('#report_date_range2').hide();
      }
    });

    $( ".datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  });
  $(".to_datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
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
  });

  
  </script>
