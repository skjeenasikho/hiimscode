<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pateint Details</title>
</head>
<style>
    body {
        background: #10163a;
        color: black;
        font-weight: 700;
    }

    .banner {
        text-align: center;
        margin-bottom: 32px;
    }

    .card {
        background-color: aliceblue;
    }

    #custom-tooltip {
        display: none;
        margin-left: 40px;
        padding: 5px 12px;
        background-color: #000000df;
        border-radius: 4px;
        color: #fff;
    }

    h5.font-30.mb-1.mt-3.text-white.custom-heading {
      font-size: 20px !important;
      margin-top: 0px !important;
      margin-bottom: 20px !important;
      color: #000!important;
    }

    #blah {
      max-width: 180px;
      max-height: 200px;
    }

    #removePreview {
      position: relative;
      margin-top: -36px;
      top: -43px;
      left: -18px;
      background-color: red;
      padding: 0px 4px 2px 4px;
      border-radius: 8px;
      color: #fff;
    }

  .imageThumb {
    max-height: 75px;
    border: 2px solid;
    padding: 1px;
    cursor: pointer;
  }
.pip {
    display: inline-block;
    margin: 10px 10px 15px 0;
  }
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}

.remove-preview {
  position: relative;
    margin-top: -36px;
    top: -43px;
    left: -18px;
    background-color: red;
    padding: 0px 4px 2px 4px;
    border-radius: 8px;
    color: #fff;
}

/* Model box css */
#myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content {
  margin: auto;
  display: block;
  width: 68%;
  max-width: 470px;
}

/* Caption of Modal Image */
#caption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation */
.modal-content, #caption {
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 0.6s;
  animation-name: zoom;
  animation-duration: 0.6s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)}
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)}
  to {transform:scale(1)}
}

/* The Close Button */
.close {
  position: absolute;
  top: 15px;
  right: 35px;
  color: #f1f1f1;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: #bbb;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content {
    width: 100%;
  }
}

@media only screen and (max-width: 600px) {
  .c-margin {
    margin: 20px 0px 0px 0px;
  }
}

.form-control-static:disabled, .form-control-static[readonly] {
    background-color: #e9ecef;
    opacity: 1;
}

.video-link {
  width: 100%;
  display: block;
  text-align: center;
}

.video-title {
  width: 100%;
  text-align: center;
}

img.report-imgs {
    width: 5%;
}

span.delete-report {
  top: -20px;
  position: relative;
  left: -19px;
  background-color: red;
  color: #fff;
  border-radius: 5px;
  padding: 0px 3px 1px 3px;
}

.diet-chart-class {
  margin-left: 15px;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  img.report-imgs {
    width: 22% !important;
  }

  .diet-chart-class {
    margin-left: 0px;
  }
}
</style>

<body>

    <div class="banner">
        <!-- <h5 class="font-30 mb-1 mt-3 text-white text-center">Pateint Details</h5> -->

        <img class="desktop-logo" src="<?php echo base_url(); ?>public/uploads/hiims-Logo.png" alt="Desktop Logo">
    </div>
    <?php

    if ($detail_expired) {
    ?>
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <h5 class="font-10 mb-1 mt-3 text-center bg-danger">Link Expired</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {

    ?>

        <?php
        // print('<pre>');
        // print_r($patient);
        // print('</pre>');
        ?>
        <?php echo form_open_multipart('patient/updateAddress/' . $patient['id'], array("class" => "form-horizontal", "id" => "autoVerified")); ?>
        <div class="card " id="verifyAddressDiv">
            <div class="card-body">
                <div class="form-group">
                  <h5 class="font-30 mb-1 mt-3 text-white text-center custom-heading">Please Verify or update your Address to procced Video Consultation</h5>
                    <div class="row">

                        <div class="col-md-3">
                            <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                            <input type="text" name="pin_code" value="" class="form-control" id="pin_code" required readonly>
                            <input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
                            <input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="country" class="control-label">Country <span class="text-danger">*</span></label>
                            <?php
                            $this->CI->load->model('Registration_model');
                            $countryArr = $this->CI->Registration_model->get_all_country();
                            ?>
                            <select name="country" id="patient_country" class="form-control" required readonly>
                                <option value="">--Select--</option>
                                <?php
                                for ($i = 0; $i < count($countryArr); $i++) {
                                ?>
                                    <option value="<?= $countryArr[$i]['country'] ?>" data-id="<?= $countryArr[$i]['id'] ?>" <?php if ($countryArr[$i]['country'] == 'India') {
                                                                                                                                    echo "selected";
                                                                                                                                } ?>><?= $countryArr[$i]['country'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3" id="patient_state_section">
                            <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                            <?php
                            $stateArr = $this->CI->Registration_model->get_all_india_states();
                            ?>
                            <select name="state" id="patient_state" class="form-control" required readonly>
                                <option value="">--Select--</option>
                                <?php
                                for ($i = 0; $i < count($stateArr); $i++) {
                                ?>
                                    <option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>" <?php if ($stateArr[$i]['name'] == $patient['state']) {
                                                                                                                            echo "selected";
                                                                                                                        } ?>><?= $stateArr[$i]['name'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                            <select name="city" id="patient_city" class="form-control" required readonly>
                                <option value="">--Select--</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
                            <select name="tehsil" id="patient_tehsil" class="form-control" required readonly>
                                <option value="">--Select--</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="area" class="control-label">Area <span class="text-danger">*</span></label>
                            <select name="area" id="patient_area" class="form-control" required readonly>
                                <option value="">--Select--</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" value="<?php echo ($patient['address'] ? $patient['address'] : ''); ?>" class="form-control" id="address" required readonly>
                        </div>
                    </div>
                    <input type="hidden" name="video_id" value="<?php echo $patient['video_id']; ?>">

                    <input type="hidden" name="button_type" id="button_type">
                </div>
                <div class="form-group">
                    <div class="col-sm-offset-4 col-sm-8">
                        <button type="<?= ($patient['address_verified'] == 'verified') ? 'button' : 'submit' ?>" class="btn btn-success check-status" data-id="verified" id="verifiedBtn" <?php if($patient['address_verified'] != 'verified') { echo 'disabled'; } ?>><?= ($patient['address_verified'] == 'verified') ? 'Already Verified' : 'Verify' ?></button>

                        <?php if ($patient['address_verified'] !== 'verified') { ?>
                            <button type="submit" class="btn btn-success  check-status" data-id="update" id="changeAddress" style="display:none;">Edit & Change</button>
                            <button class="btn btn-success" id="enableChangeBtn">Edit & Change</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php echo form_close(); ?>

        <!-- Online ofline payment -->
        <div class="card" id="onlineOfflinePayDiv">
            <div class="card-body">

                <div class="form-group">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label for="contact_number" class="control-label">VOPD Consultant Id </label>
                            <input readOnly value="<?php echo $patient['video_id']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_number" class="control-label">VOPD Consultant Charges </label>
                            <input readOnly value="<?php echo $patient['Price']; ?>" class="form-control">
                        </div>
                        <?php if ((!empty($patient['date_app']) || !empty($patient['time_slot']))) { ?>
                            <div class="col-md-6">
                                <label for="contact_number" class="control-label">Appoinment Date </label>
                                <input readOnly value="<?php echo $patient['date_app']; ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="contact_number" class="control-label">Time Slot</label>
                                <input readOnly value="<?php echo $patient['time_slot']; ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="contact_number" class="control-label">Payment Status</label>
                                <input readOnly value="Paid" class="form-control">
                            </div>
                        <?php } ?>
                        <?php if ($patient['payment_status'] == 'paid') { ?>

                            <div class="col-md-6">
                                <label for="contact_number" class="control-label">Payment Status</label>
                                <input readOnly value="Paid" class="form-control">
                            </div>
                        <?php } ?>
                    </div>
                    <?php if (!empty($patient['diet_chart'])) {
                    ?>
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <label for="contact_number" class="control-label">View Your Diet Chart </label>
                                <?php foreach (json_decode($patient['diet_chart']) as $key => $value) {
                                ?>
                                    <a href="<?= base_url()  . 'public/' . $value ?>" target="_blank">File<?= ++$key ?>
                                    </a><?php      } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if ($patient['payment_status'] != 'paid') { ?>
                        <div class="row mb-2">
                            <div class="col-md-6 mb-2">
                                <a href="<?php echo $patient['payment_url']; ?>" target="_blank"><button class="btn btn-info">Pay Online</button></a>
                            </div>
                            <div class="col-md-6">
                                <div class="btn btn-info manually">Pay Offline</div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
        <!--  -->
        <!--End of Form to save data//-->
        <!--JQuery-->
        <?php

        echo form_open_multipart('patient/upload_slip/' . $patient['id'], array("class" => "form-horizontal"));

        ?>
        <div class="card manual-content" id="uploadPatientPaymentReceipt">
            <div class="card-body">

                <div class="form-group">
                    <span id="custom-tooltip">Copy Bank Detail</span>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <!-- <label for="contact_number" class="control-label">Pay UPI ID</label> -->
                            <!-- <div class="row"> -->
                            <!-- <div class="copy-account">
                                +917783977839
                                <i class="fa fa-files-o font-30" aria-hidden="true"></i>
                                <span style="font-size: 12px;">(&nbsp;<i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;click here to copy)</span>
                            </div> -->
                            <!-- </div> -->
                            <label for="contact_number" class="control-label">Account Number Detail</label>
                            <div class="copy-account">
                                Name: Jeena Sikho Lifecare Pvt Ltd, Bank Name: Axis Bank Current, A/C: 917020046962781, IFSC: UTIB0001629
                                <i class="fa fa-files-o font-30" aria-hidden="true"></i>
                                <span style="font-size: 12px;">(&nbsp;<i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;click here to copy)</span>
                            </div>
                            <br><br>
                            <label for="contact_number" class="control-label custom-margin">Pay Through QR Code Scanner</label>
                            <div class="qr-code">

                                <a href="#" class="" data-toggle="modal" id="myImg" alt="">
                                  <span style="font-size: 15px;">Click here to pay <i class="fa fa-qrcode" aria-hidden="true"></i> via scanner</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="contact_number" class="control-label c-margin">Pay UPI ID</label>
                            <!-- <div class="row"> -->
                            <div class="copy-account">
                                7783977839@okbizaxis
                                <i class="fa fa-files-o font-30" aria-hidden="true"></i>
                                <span style="font-size: 12px;">(&nbsp;<i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;click here to copy)</span>
                            </div>

                            <!-- <div class="col-md-4 click-here-to-copy" style="font-size: 12px; margin: 12px 0 0 -28px;">
                                (&nbsp;<i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;click here to copy)
                              </div> -->
                            <!-- </div> -->

                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <!-- <label for="contact_number" class="control-label">Account Number Detail</label>
                            <div class="copy-account">
                                Name: Jeena Sikho Lifecare Pvt Ltd, Bank Name: Axis Bank Current, A/C: 917020046962781, IFSC: UTIB0001629
                                <i class="fa fa-files-o font-30" aria-hidden="true"></i>
                                <span style="font-size: 12px;">(&nbsp;<i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;click here to copy)</span>
                            </div> -->
                        </div>
                        <div class="col-md-6">
                            <label for="contact_number" class="control-label">Upload the payment receipt to complete the order </label>
                            <input type="file" name="receipt_url" class="form-control" id="uploadImage" accept="image/jpg,image/png,image/jpeg,application/pdf" onchange="readURL(this);" required>
                            <input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
                            <input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
                            <hr />
                            <b>Live Preview</b>
                            <br />
                            <br />
                            <div id="dvPreview">
                              <img id="blah" src="#" alt="your image" />
                              <span class='remove-preview' id="removePreview">x</span>
                            </div>
                            <div id="mydiv">Image Removed Successfully.</div>
                            <?php //echo 'patient receipt: '.$patient['receipt_url']; ?>
                            <?php if (!empty($patient['receipt_url'])) { ?>
                              <a href="<?= base_url()  . 'public/' . $patient['receipt_url'] ?>" target="_blank" id="removeImage"><img src="<?= base_url() . 'public/' . $patient['receipt_url'] ?>" height="auto" width="auto" alt="img" style="max-width:180px; max-height:200px;"></a>
                              <span data-id="<?php echo $patient['id']; ?>" data-vid="<?php echo $patient['video_id']; ?>" data-imagepath="<?php echo base_url().'public/'.$patient['receipt_url']; ?>" id="removeReceipt" class="remove-preview">x</span>
                            <?php } ?>
                        </div>
                        <input type="hidden" name="video_id" value="<?php echo $patient['video_id']; ?>">
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-4 col-sm-8">
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        echo form_close();
        ?>

        <div class="row mb-2">
            <div class="col-md-12" id="uploadMedicalReportDiv">
                <?php echo form_open_multipart('patient/upload_report/' . $patient['id'], array("class" => "form-horizontal")); ?>
                <div class="card ">
                    <div class="card-body">
                        <div class="form-group">
                            <input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
                            <label for="contact_number" class="control-label">Upload Your Medical Report 1</label>
                            <input type="file" name="patient_report[]" required multiple id="" data-myid="aa" class="form-control gallery-photo-add" accept="image/jpg,image/png,image/jpeg,application/pdf">
                            <br>
                            <label for="contact_number" class="control-label">Upload Your Medical Report 2</label>
                            <input type="file" name="patient_report[]" id="" data-myid="bb" class="form-control gallery-photo-add" accept="image/jpg,image/png,image/jpeg,application/pdf">
                            <br>
                            <label for="contact_number" class="control-label">Upload Your Medical Report 3</label>
                            <input type="file" name="patient_report[]" id="" data-myid="cc" class="form-control gallery-photo-add" accept="image/jpg,image/png,image/jpeg,application/pdf">
                            <br>
                            <label for="contact_number" class="control-label">Upload Your Medical Report 4</label>
                            <input type="file" name="patient_report[]" id="" data-myid="dd" class="form-control gallery-photo-add" accept="image/jpg,image/png,image/jpeg,application/pdf">
                            <br>
                            <div class="gallery"></div>
                            <br>
                            <?php
                            if (!empty($patient['patient_report'])) {
                                $i=1;
                                foreach (json_decode($patient['patient_report']) as $key => $value) {
                                  $ext = pathinfo($value, PATHINFO_EXTENSION);
                                  //echo "extension: ".$ext;
                                   ?>
                                  <!-- <a href="<?= base_url()  . 'public/' . $value ?>" target="_blank">File<?= ++$key ?></a> -->


                                  <?php
                                  if($ext == "jpg") {
                                    $imageUrl = 'jpg-icon.png';
                                    $setWidth = '5%';
                                  } else if($ext == "png") {
                                    $imageUrl = 'png_icon.png';
                                    $setWidth = '6%';
                                  } else if($ext == "pdf") {
                                    $imageUrl = 'PDF_file_icon.svg.png';
                                    $setWidth = '4%';
                                  } else {

                                  }
                                  ?>
                                  <a class="diet-chart-class hide-div-<?php echo $i; ?>" href="<?= base_url()  . 'public/' . $value ?>" target="_blank">
                                    <img src="<?= base_url()  . 'public/uploads/' . $imageUrl ?>" class="report-imgs custom-patient-report<?php echo $i; ?>" style="width: <?php echo $setWidth; ?>" />
                                  </a>
                                  <span class="delete-report deleteReport" data-source="<?php echo $value; ?>" data-videoid="<?php echo $patient['video_id']; ?>" data-hideclass="hide-div-<?php echo $i; ?>">x</span>
                                  <?php
                                  $i++;
                                }
                            } ?>


                            <input type="hidden" name="video_id" value="<?php echo $patient['video_id']; ?>">

                            <div class="form-group">
                                <div class="col-sm-offset-4 col-sm-8">
                                  <br>
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
            <!-- Diet Chart Start -->
            <?php
            if(!empty($patient['diet_chart'])) {
            ?>
            <div class="col-md-12" id="dietChart">
                <div class="card ">
                    <div class="card-body">
                        <div class="form-group">
                          <div class="row mb-2">
                            <div class="col-md-6">
                              <label for="contact_number" class="control-label">Recommended Diet Chart by Doctor </label>
                            </div>
                          </div>
                          <div class="row mb-2">
                            <div class="col-md-12">

                            <?php
                              $i=1;
                              foreach (json_decode($patient['diet_chart']) as $key => $value) {
                                $ext1 = pathinfo($value, PATHINFO_EXTENSION);
                               if($ext1 == "jpg") {
                                 $imageUrl = 'jpg-icon.png';
                                 $setWidth = '5%';
                               } else if($ext1 == "png") {
                                 $imageUrl = 'png_icon.png';
                                 $setWidth = '6%';
                               } else {
                                 $imageUrl = 'PDF_file_icon.svg.png';
                                 $setWidth = '4%';
                               }

                            ?>
                                <!-- <a href="<?= base_url()  . 'public/' . $value ?>" target="_blank">Diet<?= ++$key ?>
                                </a> -->
                                <a class="diet-chart-class" href="<?= base_url()  . 'public/' . $value ?>" target="_blank">
                                  <img src="<?= base_url()  . 'public/uploads/' . $imageUrl ?>" class="report-imgs custom-diet-chart<?php echo $i; ?>" style="width: <?php echo $setWidth; ?>" />
                                </a>
                            <?php $i++;
                                } ?>
                            </div>

                          </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            <!-- Diet Chart End -->
            <?php if ($patient['patient_reschdule'] <  3) { ?>
                <div class="col-md-12" id="appointmentDateAndTimeSlotDiv">
                    <?php echo form_open_multipart('patient/upload_report/' . $patient['id'], array("class" => "form-horizontal")); ?>
                    <div class="card ">
                        <div class="card-body">
                            <div class="form-group">
                              <p id="appointDateAndTimeMessage" class="display-none" style="text-align:center;">Please wait for doctor to create meeting after that you will able to change the appointment time</p>
                                <?php
                                $dateApp = $patient['date_app'];
                                $appTime = $patient['time_slot'];
                                $dateClass = "datepicker";
                                $datePickerId = "date_app";
                                if(!empty($dateApp) && !empty($appTime)) {
                                  $dateClass = "";
                                  $datePickerId = "";
                                  $meeting_id = $patient['meeting_id'];
                                  $baseUrl        = $this->config->item('base_url');
                                  $meetingLink = $meeting_id ? $baseUrl . '/meeting/meet?meeting_id=' . $meeting_id : '';
                                ?>
                                  <div class="row mb-2">
                                      <div class="col-md-4">
                                          <span class="text-danger" style="display:none;">Reschedule only 3 times : (<?= $patient['patient_reschdule'] ?>)</span>
                                          <label for="contact_number" class="control-label">Set your appoinment date</label>
                                          <input type="text" name="date_app" id="<?php echo $datePickerId; ?>" value="<?php echo $patient['date_app']; ?>" required class="form-control-static <?php echo $dateClass; ?>" autocomplete="off" style="pointer-events:none;" readonly>
                                      </div>
                                      <div class="col-md-4">
                                          <label for="contact_number" class="control-label">Update your time slot</label>
                                          <input type="text" name="time_slot" id="time_slot" value="<?php echo $patient['time_slot']; ?>" required class="form-control datepicker" style="pointer-events:none;" readonly>
                                      </div>
                                      <div class="col-md-4">
                                          <label for="contact_number" class="control-label video-title">Click here to Start the Video Consultation</label>
                                          <a href="<?php echo $meetingLink; ?>" target="_blank" class="video-link">Click here</a>
                                      </div>

                                      <input type="hidden" name="video_id" value="<?php echo $patient['video_id']; ?>">
                                  </div>
                                  <!-- <div class="form-group">
                                      <div class="col-sm-offset-4 col-sm-8">
                                          <button type="submit" class="btn btn-success">Save</button>
                                      </div>
                                  </div> -->
                                <?php
                                } ?>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            <?php } ?>
        </div>

    <?php } ?>
    <div id="myModal" class="modal">
      <span class="close">&times;</span>
      <img class="modal-content" id="img01">
      <div id="caption"></div>
    </div>
    <script>
        var modal = document.getElementById("myModal");

        // Get the image and insert it inside the modal - use its "alt" text as a caption
        var img = document.getElementById("myImg");
        var modalImg = document.getElementById("img01");
        var captionText = document.getElementById("caption");
        img.onclick = function(){
        modal.style.display = "block";
        modalImg.src = '<?php echo site_url('public/uploads/qrcode_scanner.jpg'); ?>'; //this.src;
        captionText.innerHTML = 'Jeena Sikho Lifecare Ltd';
        }

        var span = document.getElementsByClassName("close")[0];

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
          modal.style.display = "none";
        }


        $(".manual-content").hide();

        $('.manually').click(function() {
            $(".manual-content").toggle(0, function() {
                if ($(this).is(':visible')) {
                    // alert('open');
                } else {
                    // alert('close');
                }
            });

        });
        $('.check-status').click(function() {
            // $("#button_type").val($(this).data('id'));
            verifiedBtn = $("#verifiedBtn").data('id');
            $("#button_type").val(verifiedBtn);
            $('#autoVerified').submit();
        });
        $('.copy-account').click(function() {
            getText = $(this).text().split("(  click here to copy)").join("");
            // alert(getText);
            // navigator.clipboard.writeText($.trim($(this).text()));
            navigator.clipboard.writeText($.trim(getText));
            document.getElementById("custom-tooltip").style.display = "inline";
            document.execCommand("copy");
            setTimeout(function() {
                document.getElementById("custom-tooltip").style.display = "none";
            }, 1000);

        });

        if($('#dvPreview #blah').attr('src') == "#") {
          $('#dvPreview #blah').hide();
          $('#dvPreview #removePreview').hide();
        }

        $('#removePreview').click(function(){
          // alert("fffff");
          $('#uploadImage').val('');
          $('#dvPreview #blah').hide();
          $('#dvPreview #removePreview').hide();
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#dvPreview #blah').show();
                    $('#dvPreview #removePreview').show();
                    $('#dvPreview #blah')
                        .attr('src', e.target.result)
                        .width('auto')
                        .height('auto');
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        $('#patient_country').attr('readonly',true).css('pointer-events','none');
        $('#patient_state').attr('readonly',true).css('pointer-events','none');
        $('#patient_city').attr('readonly',true).css('pointer-events','none');
        $('#patient_tehsil').attr('readonly',true).css('pointer-events','none');
        $('#patient_area').attr('readonly',true).css('pointer-events','none');
        $('#address').attr('readonly',true);

        $('#enableChangeBtn').click(function(eve) {
          eve.preventDefault();
          $('#pin_code').attr('readonly',false);
          $('#patient_country').attr('readonly',false).css('pointer-events','all');
          $('#patient_state').attr('readonly',false).css('pointer-events','all');
          $('#patient_city').attr('readonly',false).css('pointer-events','all');
          $('#patient_tehsil').attr('readonly',false).css('pointer-events','all');
          $('#patient_area').attr('readonly',false).css('pointer-events','all');
          $('#address').attr('readonly',false);

          $('#enableChangeBtn').hide();
          $('#changeAddress').show();
        });

        checkAddressChange = '<?php echo $patient['address_verified']; ?>'
        if(checkAddressChange !== 'verified') {
            // alert('add ch '+checkAddressChange);
            $('#verifiedBtn').attr('disabled',false);
        } else {
            $('#verifiedBtn').attr('disabled',true);
        }

        $('#onlineOfflinePayDiv').show();
        $('#verifyAddressDiv').show();
        $('#uploadMedicalReportDiv').hide();
        $('#appointmentDateAndTimeSlotDiv').hide();
        var checkAddressVerified = '<?php echo $patient['address_verified']; ?>';
        if(checkAddressVerified == "verified") {
            // alert('verified '+' '+checkAddressVerified);
            $('#onlineOfflinePayDiv').show();
            $('#verifyAddressDiv').hide();
            $('#uploadMedicalReportDiv').hide();
            $('#appointmentDateAndTimeSlotDiv').hide();

        }

        uploadPaymentReceipt = '<?php echo $patient['receipt_url']; ?>';
        checkPaymentStatus = '<?php echo $patient['payment_status']; ?>';
        if(uploadPaymentReceipt != "" && checkPaymentStatus == "paid") {
          $('#onlineOfflinePayDiv').hide();
          $('#uploadPatientPaymentReceipt').hide();
          $('#verifyAddressDiv').hide();
          $('#uploadMedicalReportDiv').show();
          $('#appointmentDateAndTimeSlotDiv').hide();
        }

        patientReport = '<?php echo $patient['patient_report']; ?>';
        checkPaymentStatus = '<?php echo $patient['payment_status']; ?>';
        if(patientReport != "" && checkPaymentStatus == "paid") {
          $('#onlineOfflinePayDiv').hide();
          $('#uploadPatientPaymentReceipt').hide();
          $('#verifyAddressDiv').hide();
          $('#uploadMedicalReportDiv').show();
          $('#appointmentDateAndTimeSlotDiv').show();
        }

        var checkAddressVerified = '<?php echo $patient['address_verified']; ?>';
        var uploadPaymentReceipt = '<?php echo $patient['receipt_url']; ?>';
        var checkPaymentStatus = '<?php echo $patient['payment_status']; ?>';
        var patientReport = '<?php echo $patient['patient_report']; ?>';
        if(checkAddressVerified == "verified" && uploadPaymentReceipt != "" && checkPaymentStatus == "paid" && patientReport != "") {
          $('#uploadMedicalReportDiv').show();
          // $('#appointmentDateAndTimeSlotDiv').show();
          // $('#uploadMedicalReportDiv button').hide();
          $('#appointDateAndTimeMessage').show();
        }

        patientReportRequired = '<?php echo $patient['patient_report_required']; ?>';
        if(patientReportRequired == 'required') {
          $('#onlineOfflinePayDiv').hide();
          $('#uploadPatientPaymentReceipt').hide();
          $('#verifyAddressDiv').hide();
          $('#uploadMedicalReportDiv').show();
          $('#appointmentDateAndTimeSlotDiv').show();
        }
        // $(function() {
        //     // Multiple images preview in browser
        //     var imagesPreview = function(input, placeToInsertImagePreview) {
        //
        //         if (input.files) {
        //             var filesAmount = input.files.length;
        //
        //             for (i = 0; i < filesAmount; i++) {
        //                 var reader = new FileReader();
        //
        //                 reader.onload = function(event) {
        //                     $($.parseHTML('<img width="100" height="100">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
        //                 }
        //
        //                 reader.readAsDataURL(input.files[i]);
        //             }
        //         }
        //
        //     };
        //
        //     $('.gallery-photo-add').on('change', function() {
        //         imagesPreview(this, 'div.gallery');
        //     });
        // });
        // $(".remove").click(function(){
        //   alert('aa');
        //   $(this).parent(".pip").remove();
        //   $('.gallery-photo-add').val("");
        // });

        $(document).ready(function() {
          if (window.File && window.FileList && window.FileReader) {
            var dataId=1;
            var myId=0;
            $(".gallery-photo-add").on("change", function(e) {
              // alert(jjjj);
              // $(this).data('myid', jjjj);
              // alert($(this).data('myid'));
              $(this).attr('id', 'newID'+dataId);
              var a = $(this).data('myid'); //getter
              // alert(a);
              $(this).data('myid',dataId); //setter
              // alert($(this).data('myid'));
              var files = e.target.files;
              var extension = files[0].type
              // alert(extension);
                filesLength = files.length;
              for (var i = 0; i < filesLength; i++) {
                var f = files[i];
                var fileReader = new FileReader();
                var h=1;
                fileReader.onload = (function(e) {
                  var file = e.target;
                  // alert(jjjj);
                  // alert(e.target.value);
                  if(extension == 'application/pdf') {
                    $("<span class=\"pip\">" +
                    "<embed src=\"" + e.target.result + "\" type=\"application/pdf\"   height=\"75px\" width=\"40%\" class=\"responsive\">" +
                    "<br/><span data-myid="+dataId+" class=\"remove\" style=\"width:40%\">Remove image</span>" +
                      "</span>").insertAfter(".gallery");
                  } else {
                    $("<span class=\"pip\">" +
                      "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
                      "<br/><span data-myid="+dataId+" class=\"remove\">Remove image</span>" +
                      "</span>").insertAfter(".gallery");
                  }

                  $(".remove").click(function(){
                    $(this).parent(".pip").remove();
                    // $('.gallery-photo-add').val("");
                    getDataId = $(this).data('myid');
                    setDataId = $('.gallery-photo-add').data('myid', getDataId);
                    // alert('#newID'+myId);
                    // alert(myId);
                    // if(getDataId == setDataId) {
                      $('#newID'+myId).val("");
                    // }

                  });
                  h++;
                  // Old code here
                  /*$("<img></img>", {
                    class: "imageThumb",
                    src: e.target.result,
                    title: file.name + " | Click to remove"
                  }).insertAfter("#files").click(function(){$(this).remove();});*/

                });
                dataId++;
                myId++;
                fileReader.readAsDataURL(f);

              }
            });
          } else {
            alert("Your browser doesn't support to File API")
          }
        });
        // $('.click-here-to-copy').click(function(){
        //     navigator.clipboard.writeText($.trim($('.copy-account').text()));
        //     document.getElementById("custom-tooltip").style.display = "inline";
        //     document.execCommand("copy");
        //     setTimeout(function() {
        //         document.getElementById("custom-tooltip").style.display = "none";
        //     }, 1000);
        // });

        $('#time_slot').timepicker({
            timeFormat: 'h:mm p',
            interval: 15,
            minTime: '09:00am',
            maxTime: '05:45pm',
            // startTime: '06:00',
            dropdown: true,
            scrollbar: true,
            onSelect: function(startDate, inst) {
                var endDate = $("#time_slot").val();
                if (new Date(startDate) > new Date(endDate)) {
                    alert("Start Date must be less then end date");
                    $(".datepicker").val('');
                }
            }
        });

        $('#removeReceipt').click(function() {
            event.preventDefault();
            var getPatientId = $(this).data('id');
            var getVideoId = $(this).data('vid');
            var getImagePath = $(this).data('imagepath');
            // alert("p id: "+getPatientId+" v id: "+getVideoId);
            if(getVideoId) {
              $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/remove_patient_payment_receipt_byid') ?>",
                type: "get",
                dataType: "json",
                data: {
                  patient_id: getPatientId,
                  video_id: getVideoId,
                  image_path: getImagePath,
                  "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                },
                success: function(response) {
                  if (response) {
                    // alert(response);
                    console.log(response);
                    $('#removeImage').hide();
                    $('#removeReceipt').hide();
                    $('#mydiv').show();
                    setTimeout(function() {
                        $('#mydiv').fadeOut('slow');
                    }, 2000)
                    // $("#patient_city").html("<option value=''>--Select--</option>");
                    // var arraylen = response.length;
                    // for (var i = 0; i < arraylen; i++) {
                    //   var city_name = response[i]['name'];
                    //   var city_id = response[i]['id'];
                    //   $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
                    // }
                  } else {
                    // $('#patient_city').val();
                    $('#removeImage').show();
                    $('#removeReceipt').show();
                    $('#mydiv').hide();
                  }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                  console.log(textStatus, errorThrown);
                }
              });
            }
        });


        $('.deleteReport').click(function() {
          var videoId = $(this).data('videoid');
          var getImage = $(this).data('source');
          var getHideClass = $(this).data('hideclass');
          $this = $(this);
          // alert("Video id: "+videoId+" image: "+getImage);
          if(videoId) {
            $.ajax({
              url: "<?php echo base_url('admin/ajaxdata/remove_patient_report_byid') ?>",
              type: "get",
              dataType: "json",
              data: {
                video_id: videoId,
                image_path: getImage,
                "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
              },
              success: function(response) {
                if (response) {
                  // alert(response);
                  console.log(response);
                  $('.'+getHideClass).hide();
                  $(this).hide();
                  // $('#removeImage').hide();
                  // $('#removeReceipt').hide();
                  // $('#mydiv').show();
                  // setTimeout(function() {
                  //     $('#mydiv').fadeOut('slow');
                  // }, 2000)

                } else {
                  // $('#removeImage').show();
                  // $('#removeReceipt').show();
                  // $('#mydiv').hide();
                }
              },
              error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
              }
            });
          }
        });


        $("#date_app").datepicker({
            dateFormat: "yy-mm-dd",
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Show Date',
            buttonImageOnly: true,
            minDate: new Date(),
            buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        });
        $('document').ready(function() {
            $('#pin_code').val(<?php echo $patient['pin_code']; ?>);
            var pinCode = "<?php echo $patient['pin_code']; ?>"

            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
                type: "get",
                dataType: "json",
                data: {
                    pinCode: pinCode,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                },
                success: function(response) {
                    if (response) {
                        var state = response['area'][0]['state_name'];
                        var district_name = response['area'][0]['districts_name'];
                        var tehsil_name = response['area'][0]['tehsil_name'];
                        $('#patient_state').val(state).prop('selected', true);

                        $("#patient_city").html("<option value=''>--Select--</option>");
                        var arraylen = response['districts'].length;
                        for (var i = 0; i < arraylen; i++) {
                            var city_name = response['districts'][i]['name'];
                            var city_id = response['districts'][i]['id'];
                            $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
                        }
                        $('#patient_city').val(district_name).prop('selected', true);

                        $("#patient_tehsil").html("<option value=''>--Select--</option>");
                        var arraylen = response['tehsil'].length;
                        for (var i = 0; i < arraylen; i++) {
                            var tehName = response['tehsil'][i]['name'];
                            var tehId = response['tehsil'][i]['id'];
                            $("#patient_tehsil").append("<option value='" + tehName + "' data-id='" + tehId + "'>" + tehName + "</option>");
                        }
                        $('#patient_tehsil').val(tehsil_name).prop('selected', true);

                        $("#patient_area").html("<option value=''>--Select--</option>");
                        var arraylen = response['area'].length;
                        for (var i = 0; i < arraylen; i++) {
                            var areaName = response['area'][i]['name'];
                            var areaId = response['area'][i]['id'];


                            $("#patient_area").append("<option value='" + areaId + "' data-id='" + areaName + "'>" + areaName + "</option>");
                        }
                        var selectedArea = "<?php echo $patient['area_id']; ?>"
                        $('#patient_area option[value="' + selectedArea + '"]').attr('selected', 'selected');
                    } else {
                        $('#patient_state').val();
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });



            $("#patient_state").change(function() {
              var stateValue = $('#patient_state option:selected').data("id");
              if (stateValue) {
                $.ajax({
                  url: "<?php echo base_url('admin/ajaxdata/get_districts_by_state') ?>",
                  type: "get",
                  dataType: "json",
                  data: {
                    state_id: stateValue,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                  },
                  success: function(response) {
                    if (response) {
                      $("#patient_city").html("<option value=''>--Select--</option>");
                      var arraylen = response.length;
                      for (var i = 0; i < arraylen; i++) {
                        var city_name = response[i]['name'];
                        var city_id = response[i]['id'];
                        $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
                      }
                    } else {
                      $('#patient_city').val();
                    }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
                });
              }
            });


            $("#patient_city").change(function() {
              var cityValue = $('#patient_city option:selected').data("id");
              if (cityValue) {
                $.ajax({
                  url: "<?php echo base_url('admin/ajaxdata/get_tehsil_by_district') ?>",
                  type: "get",
                  dataType: "json",
                  data: {
                    city_id: cityValue,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                  },
                  success: function(response) {
                    if (response) {
                      $("#patient_tehsil").html("<option value=''>--Select--</option>");
                      var arraylen = response.length;
                      for (var i = 0; i < arraylen; i++) {
                        var tehsil_name = response[i]['name'];
                        var tehsil_id = response[i]['id'];
                        $("#patient_tehsil").append("<option value='" + tehsil_name + "' data-id='" + tehsil_id + "'>" + tehsil_name + "</option>");
                      }
                    } else {
                      $('#patient_tehsil').val();
                    }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
                });
              }
            });

            $("#patient_tehsil").change(function() {
              var tehsilValue = $('#patient_tehsil option:selected').data("id");
              if (tehsilValue) {
                $.ajax({
                  url: "<?php echo base_url('admin/ajaxdata/get_area_by_tehsil') ?>",
                  type: "get",
                  dataType: "json",
                  data: {
                    tehsil_id: tehsilValue,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                  },
                  success: function(response) {
                    if (response) {
                      $("#patient_area").html("<option value=''>--Select--</option>");
                      var arraylen = response.length;
                      for (var i = 0; i < arraylen; i++) {
                        var area_name = response[i]['name'];
                        var area_id = response[i]['id'];
                        $("#patient_area").append("<option value='" + area_id + "' data-id='" + area_name + "'>" + area_name + "</option>");
                      }
                    } else {
                      $('#patient_area').val();
                    }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
                });
              }
            });


            $("#pin_code").on('keyup', function() {
              var pinCode = $("#pin_code").val();
              if (pinCode.length == 6) {
                $.ajax({
                  url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
                  type: "get",
                  dataType: "json",
                  data: {
                    pinCode: pinCode,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                  },
                  success: function(response) {
                    if (response) {
                      var state = response['area'][0]['state_name'];
                      var district_name = response['area'][0]['districts_name'];
                      var tehsil_name = response['area'][0]['tehsil_name'];
                      $('#patient_state').val(state).prop('selected', true);

                      $("#patient_city").html("<option value=''>--Select--</option>");
                      var arraylen = response['districts'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var city_name = response['districts'][i]['name'];
                        var city_id = response['districts'][i]['id'];
                        $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
                      }
                      $('#patient_city').val(district_name).prop('selected', true);

                      $("#patient_tehsil").html("<option value=''>--Select--</option>");
                      var arraylen = response['tehsil'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var tehName = response['tehsil'][i]['name'];
                        var tehId = response['tehsil'][i]['id'];
                        $("#patient_tehsil").append("<option value='" + tehName + "' data-id='" + tehId + "'>" + tehName + "</option>");
                      }
                      $('#patient_tehsil').val(tehsil_name).prop('selected', true);

                      $("#patient_area").html("<option value=''>--Select--</option>");
                      var arraylen = response['area'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var areaName = response['area'][i]['name'];
                        var areaId = response['area'][i]['id'];
                        $("#patient_area").append("<option value='" + areaId + "' data-id='" + areaName + "'>" + areaName + "</option>");
                      }
                    } else {
                      $('#patient_state').val();
                    }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
                });
              }
            });
        });
    </script>
</body>

</html>
