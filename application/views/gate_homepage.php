<?php $loginUser=$this->session->userdata; ?>

<div class="form_wrapper">
    <div class="container form-card">
        <img src="https://hiims.in/legal-aid/wp-content/uploads/2025/06/Untitled-3-1.png" alt="Logo" />
        <!--form-->
        <?php echo form_open_multipart('gate/gate/index/',array("class"=>"form-horizontal", "id"=>"gate")); ?>
            
            <?= form_error('patient', '<span class="text-danger">', '</span>') ?>
            <div class="form-row">
                <div class="col">
                    <label class="radio-option">
                    <span>New Patient</span>
                    <input type="radio" name="patient"  value="patient" />
                    </label>
                </div>
            </div>
            <div class="form-row">
                <div class="col">
                    <label class="radio-option">
                    <span>Revisit Patient</span>
                    <input type="radio" name="patient" value="oldpatient" />
                    </label>
                </div>
                <div class="col">
                    <label class="radio-option">
                    <span>Patient Visitor</span>
                    <input type="radio" name="patient" value="patientvisitor" />
                    </label>
                </div>
            </div>
            <div class="form-row">
                <div class="col">
                    <label class="radio-option">
                    <span>IPD Visitor</span>
                    <input type="radio" name="patient" value="ipdpatient" />
                    </label>
                </div>
                <div class="col">
                    <label class="radio-option">
                    <span>Other</span>
                    <input type="radio" name="patient" value="otherpatient" />
                    </label>
                </div>
            </div>
            
            <!--div class="form-row">
                <div class="col">
                    <label for="vehiclePhoto" class="photo-box">
                    <span>Take Photo Vehicle Number</span>
                    <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" id="vehiclePhoto" name="vehiclePhoto" accept="image/*" capture="environment" />
                </div>
            </div>
            <div class="form-row">
                <div class="col">
                    <label for="aadharPhoto" class="photo-box">
                    <span>Take Photo Aadhar Card</span>
                    <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" id="aadharPhoto" name="aadharPhoto" accept="image/*" capture="environment" />
                </div>
            </div-->
            <button type="submit" class="btn submit-btn btn-block mt-3" id="gateopenpopup">Submit</button>
        <!--/form-->
        <?php echo form_close(); ?>
    </div>
    <a href="<?php echo base_url('gate/gate/gateLisiting?tab=linked') ?>" class="view_reports">View Daily Reports</a>
</div>

<?php //include('gate/gate_patient_form.php'); ?>
<?php //include('gate/exist_patient_modal.php'); ?>

<!--div class="row card-box-main">
    <div class="col-12 col-sm-12 col-md-12 col-xl-12">

	    <div class="card" id="card-box">
			<div class="card-body">
			    <div class="row">
			        <div class="col-sm-10">
				        <h1 class="card-title">Welcome</h1>
				        <div class="overlay"></div>	
				        <div class="d-flex justify-content-between align-items-center">
				            <h2 class="text-dark font-14 mb-0"><?php echo $loginUser['name']; ?></h2>
			            </div>				
			        </div>
		        </div>
		    </div>
		</div>
		
        <div class="row">
			<div class="col-sm-6 text-center">
                
                <div class="card">
                    <div class="card-body">

                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="radio" name="patient" id="patients" value="patient"> Patient
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="radio" name="patient" id="oldpatient" value="oldpatient"> Old Patient
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="radio" name="patient" id="ipdpatient" value="ipdpatient"> IPD Patient
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="radio" name="patient" id="patientvisitor" value="patientvisitor"> Patient Visitor
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="radio" name="patient" id="otherpatient" value="otherpatient"> Other
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="text" name="vehicle_number" id="vehicle_number" value="" placeholder="Vehicle Number">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-8">
                                <input type="text" name="aadharcard_number" id="aadharcard_number" value="" placeholder="Aadharcard Number">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-offset-4 col-sm-8">
                                <button type="submit" class="btn btn-success" id="gateopenpopup">
                                    Submit
                                </button>
                            </div>
                        </div>

                    </div>
                </div>          

                <?php //include('gate/gate_patient_form.php'); ?>
                <?php //include('gate/exist_patient_modal.php'); ?>

			</div>
		</div-->





<script>
<?php if ($this->session->flashdata('success')): ?>
    Toastify({
        text: "<?php echo $this->session->flashdata('success'); ?>",
        duration: 10000,
        gravity: "top",
        position: "center",
        close: true,
        style: {
            background: "#28a745",
            textAlign: "center",
            left: "0%",
            transform: "translateX(-0%)"
        }
    }).showToast();
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    Toastify({
        text: "<?php echo $this->session->flashdata('error'); ?>",
        duration: 3000,
        gravity: "top",
        position: "center",
        close: true,
        style: {
            background: "#dc3545",
            textAlign: "center",
            left: "0%",
            transform: "translateX(-0%)"
        }
    }).showToast();
<?php endif; ?>
</script>


<script>
$(document).ready(function() {
    $('#gateopenpopup').click(function() {
        var radioselected = $('input[name="patient"]:checked').val();
        console.log("Selected:", radioselected);

        if (radioselected === 'patient') {
            $('#patient').modal();
        }
    });

    $("#register_contact_number").on('keyup', function() {
        var checkContactNo = $('#checkContactNo').val();
        if(checkContactNo != "") {
            var contactValue = $("#register_contact_number").val();
            if(contactValue.length > 9 && contactValue.length < 11){

                $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/check_register_patient_exist') ?>",
                    type: "get",
                    dataType: "json",
                    data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        if(response.length>0){
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            $("#existRegistration table tr:nth-child(2)").remove();
                            var arraylen = response.length;
                                for( var i = 0; i<arraylen; i++ ){
                                    var pid = response[i]['pid'];
                                    var uhid = response[i]['uhid'];
                                    var name = response[i]['patient'];
                                    var branch_name = response[i]['branch_name'];
                                    var created_at = response[i]['created_at'];
                                    $("#existRegistration table").append("<tr><td>"+uhid+"</td><td>"+name+"</td><td>"+branch_name+"</td><td><a href=''>revisit</a></td></tr>");
                                }
                            $('#existPatientModal').modal('show');
                            $('#regSubmit').attr('disabled','disabled');
                        }
                        if(response['id']>0){
                            var base_url = '<?php echo base_url();?>';
                            location.href = base_url+'admin/lead/registration/'+response['id'];
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#register_contact_number").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
                
            }
        }
    });
});

function noofvisitor(count) {
    const container = document.getElementById('visitor-fields-container');
    container.innerHTML = '';

    if(count != 0){

        for (let i = 1; i <= count; i++) {
            const fieldHTML = `
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label for="visitor_name_${i}" class="control-label">Visitor Name ${i} <span class="text-danger">*</span></label>
                        <input type="text" name="visitor_name[]" id="visitor_name_${i}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="visitor_aadharcard_no_${i}" class="control-label">Visitor Aadhar Card No. ${i} <span class="text-danger">*</span></label>
                        <input type="text" name="visitor_aadharcard_no[]" id="visitor_aadharcard_no_${i}" class="form-control" required>
                    </div>
                </div>
            </div>`;
            
            container.insertAdjacentHTML('beforeend', fieldHTML);
        }

    }

}
</script>

