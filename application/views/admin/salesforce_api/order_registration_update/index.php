<style>
    tr.selected td{
        color:#fff;
    }
    tr.selected {
        background: blue;
    }
    a#area_submit {
        color: #fff;
        width: 200px;
        margin-top: 11px;
    }
    div#area_apply_section {
        text-align: center;
    }



</style>
<div class="row" style="padding-bottom:20px;">
   <div class="col align-self-end">
      <a href="<?php echo site_url('admin/SalesForceApi/order_registration_update'); ?>" class="btn btn-success float_right ml-5">Refresh</a>
   </div>
</div>
<div class="row">
   <div class="col-6">
      <h5 class="font-20 mb-1"><?php echo str_replace('_',' ','- Failed Order & Registration Record (Salesforce)'); ?></h5>
   </div>
   <div class="col-6">
     <p class="count float-right">Total Count : <?php echo count($registrations); ?></p>
   </div>
</div>

<?php 
if(count($registrations) > 0){ ?>
    <div class="row">
        <div class="col-12">
            <div class="form-group">
                <label for="registration_id">Select Registration ID</label>
                <select id="registration_id" name="registration_id" class="form-control">
                    <option value="">Select</option>
                    <?php 
                        foreach ($registrations as $key => $registration) {
                           ?>
                                <option value="<?php echo $registration['registration_id']; ?>"><?php echo $registration['registration_id']; ?> </option>
                           <?php
                        }
                    ?>
                </select>
            </div>
        </div>
    </div>
<?php } ?>
<div style="clear:both;"></div>
<div class="output" id="output"></div>
<script>
    $(document).ready(function() {
       $('#registration_id').select2();
       $('#registration_id').on('change', function () {
        var regId = $(this).val();
        if (regId !== '') {
            $.ajax({
                url: '<?= base_url("admin/SalesForceApi/get_registration_detail") ?>',
                type: 'POST',
                data: { registration_id: regId },
                beforeSend: function () {
                    $('#output').html('<div class="alert alert-info">Please wait... Fetching record for selected registration.</div>');
                },
                dataType: 'json',
                success: function (response) {

                    if (response.status && response.data) {
                        var requiredFields = [
                            'id',
                            's_uhid',
                            'uhid',
                            'patient',
                            'contact_number',
                            'pin_code',
                            'address',
                            'area_id',
                            'area',
                            'saleforce_registrationid'
                        ];
                        var data = response.data;
                        var html = '';
                        if (data.response !== undefined) {
                            html += '<div class="row">';
                            html += '<div class="col-md-12">';
                            html += '<table class="table table-bordered table-sm">';
                            html += '<tr><th>Salesforce Response</th><td>' + (data.response || '') + '</td></tr>';
                            html += '</table>';
                            html += '</div>';
                            html += '</div>';
                        }

                        html += '<div class="row">';

                        html += '<div class="col-md-4">';
                        html += '<div class="p-2 border rounded shadow-sm mb-3">';
                        html += '<h5><b>Registration Detail</b></h5>';
                        html += '<table class="table table-bordered table-sm">';
                        for (var i = 0; i < requiredFields.length; i++) {
                            var key = requiredFields[i];
                            if (data.hasOwnProperty(key)) {
                                html += '<tr><th>' + key.replace(/_/g, ' ') + '</th><td>' + (data[key] ?? '') + '</td></tr>';
                            }
                        }
                        html += '</table></div></div>'; 
                        if (Array.isArray(data.orders) && data.orders.length > 0) {
                            html += '<div class="col-md-8">';
                            html += '<div class="p-2 border rounded shadow-sm mb-3">';
                            html += '<h5><b>Order Detail</b></h5>';
                            html += '<table class="table table-bordered table-sm">';
                            html += '<thead><tr><th>ID</th><th>Uhid</th><th>Customer Name</th><th>Contact No.</th><th>SalesForce ID</th><th>Area ID</th><th>Pincode</th><th>Area</th><th>Address</th></tr></thead><tbody>';
                            data.orders.forEach(function (order) {
                                html += '<tr>';
                                html += '<td>' + (order.id ?? '-') + '</td>';
                                html += '<td>' + (order.patient_uhid ?? '-') + '</td>';
                                html += '<td>' + (order.customer_name ?? '-') + '</td>';
                                html += '<td>' + (order.contact_no ?? '-') + '</td>';
                                html += '<td>' + ((order.sf_order_id && order.sf_order_id != 0) ? order.sf_order_id : 'N/A') + '</td>';
                                html += '<td>' + (order.area_id ?? '-') + '</td>';
                                html += '<td>' + (order.pin_code ?? '-') + '</td>';
                                html += '<td>' + (order.area ?? '-') + '</td>';
                                html += '<td>' + (order.address ?? '-') + '</td>';
                                html += '</tr>';
                            });
                            html += '</tbody></table></div></div>'; 
                        }

                        html += '</div>'; 

                        if (Array.isArray(data.area_by_pincode) && data.area_by_pincode.length > 0) {
                            html += '<div class="row">';
                            html += '<div class="col-md-6">';
                            html += '<div class="p-2 border rounded shadow-sm mb-3">';
                            html += '<h5><b>Area Detail (Select One Area)</b></h5>';
                            html += '<table class="table table-bordered table-sm" id="area_list">';
                            html += '<thead><tr><th>Area ID</th><th>Name</th><th>Pincode</th><th>Action</th></tr></thead><tbody>';
                            data.area_by_pincode.forEach(function (area) {
                                html += '<tr>';
                                html += '<td>' + (area.id ?? '-') + '</td>';
                                html += '<td>' + (area.name ?? '-') + '</td>';
                                html += '<td>' + (area.pincode ?? '-') + '</td>';
                                html += '<td><a href="javascript:void(0)" data-registration="'+data.id+'" data-area_id="'+area.id+'" class="btn btn-primary apply_area">Apply</a></td>';
                                html += '</tr>';
                            });
                            html += '</tbody></table></div></div>'; 

                            html += '<div class="col-md-6 d-none" id="area_apply_section">';
                            html += '<div class="p-2 border rounded shadow-sm mb-3">';
                            html += '<div class="form-group"><a class="btn btn-primary" id="area_submit">Save</a></div>';

                            html += '</div></div>'; 
                            html += '</div>'; 
                        }

                        $('#output').html(html);
                    } else {
                        $('#output').html('<div class="alert alert-warning">No data found.</div>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', xhr.responseText);
                    $('#output').html('<div class="alert alert-danger">Error loading data.</div>');
                }
            });
        } else {
            $('#output').empty();
        }
       });

    $( document ).delegate( ".apply_area", "click", function() {
        var reg_id  = $(this).attr('data-registration');
        var area_id = $(this).attr('data-area_id');
        if (reg_id !== '' && area_id !== '') {
            $("#area_list").find("a.apply_area").text("Apply");
            $(this).text('Applied');
            $("#area_list").find("tr").removeClass("selected");
            $("#area_apply_section").removeClass('d-none').addClass('d-block');
            $(this).closest("tr").addClass("selected");
            $("#area_submit").attr('data-regId',reg_id);
            $("#area_submit").attr('data-area_id',area_id);
        }else{
            $("#area_apply_section").removeClass('d-block').addClass('d-none');
            $("#area_submit").removeAttr('data-regId',reg_id);
            $("#area_submit").removeAttr('data-area_id',area_id);
        }
    });



    $(document).on("click", "#area_submit", function () {
        var reg_id  = $(this).attr('data-regid');
        var area_id = $(this).attr('data-area_id');
        var confirmText = "Are you sure you want to apply this area ID?";

        if (confirm(confirmText)) {
            $.ajax({
                type: "POST",
                url: '<?= base_url("admin/SalesForceApi/apply_area_id") ?>',
                data: { registration_id: reg_id, area_id: area_id },
                beforeSend: function () {
                    $('<div id="preloader" class="hiims-loader update-order-reg">Please wait, your request is being processed...</div>').prependTo('body');
                   
                },
                dataType: 'json',

                success: function (response) {
                    if (response.status) {
                        alert(response.message); 
                        location.reload(); 
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function (xhr) {
                    console.error('Error:', xhr.responseText);
                }
            });
        }

        return false;
    });

    

    

    });
</script>

