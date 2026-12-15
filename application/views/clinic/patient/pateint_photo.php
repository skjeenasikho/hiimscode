<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
<style type="text/css">
        #results { padding:10px; border:1px solid; background:#ccc; }
    </style>
<div class="padding_10 float_left">
<?php 
$this->CI->load->model('Patient_model');
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
if(empty($dischargeArr)){
?>    
<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<button type="button" class="btn btn-info" id="show_hidden_form">Add Photo</button>
<?php 
}else{ ?>
<a  href="<?php echo site_url('clinic/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php } ?>
<?php if(!empty($patient_photo)){ ?>
<a  href="<?php echo site_url('clinic/patient/photo_download/'.$patient['id']); ?>" class="btn btn-info" target="blank"><i class="arrow_down"></i> Download</a>
<?php } ?>
</div>
<div class="clearfix"></div>
<div class="container hidden_form"  style="display:none;">
<?php echo form_open_multipart('clinic/patient/photo/'.$patient['id'],array("class"=>"form-horizontal")); ?>
        <div class="row">
            <div class="col-md-6">
                <div id="my_camera"></div>
                <br/>
                <input type=button value="Take Photo" onClick="take_snapshot()">
                <input type="hidden" name="image" class="image-tag">
            </div>
            <div class="col-md-4">
                <div id="results">Patient Photo will appear here...</div>
            </div>
            <div class="col-md-12 text-left">
                <br/>OR<br/>
                <input type="file" name="patientImage" class="image-tagssss">
            </div>
            <div class="col-md-12 text-left"><br><br>
                Date: <input type="text" name="created_at" class="form-control-static datepicker" value="<?php echo date('Y-m-d'); ?>" autocomplete="off" readonly required>
            </div>
            <div class="col-md-12 text-left mb-5">
                <br/>
                <button class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>
</div>


<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
	    <th>#</th>
		<th>Photo</th>
		<th>UHID</th>
		<th>Patient ID</th>
		<th>Patirnt Type</th>
		<th>Date</th>
		<th></th>
	</tr>
	<?php  
	if(!empty($patient_photo)){
	 $srno=1;
	  foreach($patient_photo as $c){ ?>
    <tr>
	  <td><?php echo $srno; ?> </td>
		<?php if($c['is_aws']=='yes'){ ?>
	    <td><img src="<?php  echo awsBucketUrl.'patient_photo/'.$c['photo']; ?>" style="width:100px;"></td>
	    <?php }else{ ?>
		<td><img src="/public/patientPhoto/<?php  echo $c['photo']; ?>" style="width:100px;"></td>
		<?php } ?>
		<td> <?php  echo $c['uhid']; ?></td>
		<td><?php  echo $c['patient_id']; ?></td>
		<td><?php echo $c['patient_type']; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?> </td>
		<td><a href="<?php echo site_url('clinic/patient/photo_delete/'.$c['id']); ?>" onclick="return confirm('Are you sure you want to delete this photo?');" class="action-icon"> <i class="zmdi zmdi-delete"></i></a></td>
	    </tr>
	<?php  $srno++; } 
	}else{ echo "<tr><td class='text-center' colspan='5'>No data Found</td></tr>";  } ?>
</table>
<!--End of Data display of photo//-->
<!-- Configure a few settings and attach camera -->
<script language="JavaScript">
    Webcam.set({
        width: 300,
        height: 200,
        image_format: 'jpeg',
        jpeg_quality: 90
    });

Webcam.attach( '#my_camera' );

function take_snapshot() {
    Webcam.snap( function(data_uri) {
        $(".image-tag").val(data_uri);
        document.getElementById('results').innerHTML = '<img src="'+data_uri+'"/>';
    });

}


$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	maxDate: '0', 
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});
</script>