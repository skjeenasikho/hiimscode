<a  href="<?=  urldecode($_GET['back']) ?>" class="btn btn-info text-light">
    <i class="arrow_left"></i> Back
</a>
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
<div class="padding_10 float_right">
    <button type="button" class="btn btn-info text-light customPopup" id="patientUploadHistory" data-url="wallet/patientUploadHistory" data-id="<?= $patientDetails->uhid; ?>">Add File</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
    <span>
        <b>Patient:</b> <?php echo $patientDetails->patient.' ('.$patientDetails->uhid.') '; ?>  
        <!-- <b>Registration Date:</b> <?php //echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?> -->
    </span>
</div>

<div class="row">
    <div class="col-md-12">
	    <h5>Patient Files Details</h5>
        <table class="table table-striped table-bordered">
            <thead>
                <th>S No.</th>
                <th>Uhid</th>
                <th>File Name</th>
                <th>File Type</th>
                <th>File</th>
                <th>Uploaded By</th>
                <th>Added By</th>
                <th>Date</th>
                <th>Action</th>
            </thead>
            <tbody>
                <?php 
                    if( $reports ){ 
                        $i = 1;
                        foreach($reports as $key => $value){ ?>
                            <tr>
                               <td><?= $i ?></td> 
                               <td><?= $value->uhid ?></td> 
                               <td><?= $value->fileName ?></td> 
                               <td><?= $value->fileType ?></td> 
                               <td><?= "<a href='".$value->path."' target='_blank' >View</a>" ?></td> 
                               <td><?= $value->uploadedBy ?></td> 
                               <td><?= ($value->added_by)?$value->added_by: 'N/A'; ?></td> 
                               <td><?= date('d M Y h:i A', strtotime($value->created_at)); ?></td>
                               <td></td> 
                            </tr>    
                <?php $i++;  }
                    } ?>
                
            </tbody>
        </table>
    </div>
</div>


