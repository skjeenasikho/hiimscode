<style>
    .drop-zone {
        width: 100%;
        height: 250px;
        padding: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-family: "Quicksand", sans-serif;
        font-weight: 500;
        font-size: 20px;
        cursor: pointer;
        color: #cccccc;
        border: 2px dashed #dbdbdb;
        border-radius: 3px;
    }

    .drop-zone--over {
        border-style: solid;
    }

    .drop-zone__input {
        display: none;
    }

    .drop-zone__thumb {
        width: 100%;
        height: 100%;
        border-radius: 10px;
        overflow: hidden;
        background-color: #cccccc;
        background-size: cover;
        position: relative;
    }

.drop-zone__thumb::after {
    content: attr(data-label);
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 5px 0;
    color: #ffffff;
    background: rgba(0, 0, 0, 0.75);
    font-size: 14px;
    text-align: center;
}

.select2_error-border {
  border: 1px solid #dc3545 !important;
}
.jq-toast-wrap.top-right p {
    color: #fff !important;
    font-size: 11px;
}

.loader {
    display: inline-block;
    position: absolute;
    z-index: 1;
    background: #000;
    width: 100%;
    height: 100%;
    opacity: .5;
}
.loader::after,
.loader::before {
  content: '';  
  box-sizing: border-box;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  border: 2px solid #FFF;
  position: absolute;
  left: 40%;
  top: 38%;
  animation: animloader 2s linear infinite;
}
.loader::after {
  animation-delay: 1s;
}

.searchButton{
    cursor: pointer;
}
.errorFound{
    text-align: center;
    font-size: 16px;
    padding: 18px;
    color: #dc3545;
}
.notSearch{
    padding: 26px 13px !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    text-align: center;
}

@keyframes animloader {
  0% {
    transform: scale(0);
    opacity: 1;
  }
  100% {
    transform: scale(1);
    opacity: 0;
  }
}
</style>
<div class='card' style='margin: 0px 10rem;'>
    <div class="card-header">
        <h6>Google Review Gift</h6>
    </div>
    <div class='card-body'>
        <div class='container'>
            <form action='<?= base_url("voucher/assignGiftToUser") ?>' target='_blank' method="POST" id="assignGiftToUser" enctype='multipart/form-data'>
                <?php crsfToken(); ?>
                
                <div class='row'>
                    <div class='col-md-6'>
                        <div class='form-group'>
                            <label>UHID Or Contact Number</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id='searchField' >
                                <div class="input-group-append searchButton">
                                    <span class="input-group-text pb-0 pt-0" id="basic-addon2"><i class='fa fa-search'></i></span>
                                </div>
                            </div>
                            <input type='hidden' name='uhid' >
                            <input type='hidden' name='contact_number' >
                            <input type='hidden' name='patient_type' >
                            <input type='hidden' name='patient_id' >
                        </div>
                        <div class='form-group'>
                            <div class="drop-zone">
                                <span class="drop-zone__prompt">Upload review screen shot</span>
                                <input type="file" name="screen_shot" class="drop-zone__input">
                            </div>
                        </div>
                    </div>
                    <div class='col-md-6 position-relative'>
                        <span class="loader" style='display: none;'></span>
                        <div class='form-group' id='patientDetailContainer'>
                            <table class='table table-bordered' 
                                style='box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;'>
                                    <tbody>
                                        <tr>
                                            <td class='notSearch'>Please enter a UHID or Phone number to start your search.</td>
                                        </tr>
                                    </tbody>
                            </table>
                        </div>
                        <div class='form-group'>
                            <label>Product<span class="text-danger">*</span></label>
                            <select class='globalSelect2 form-control' name='medicine_id'>
                                <option value=''>--Select--</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Staff Name<span class="text-danger">*</span></label>
                            <input name='staff_name' class='form-control' />
                        </div>
                        <div class='form-group'> 
                            <label>
                                <?= ($branch->is_franchise == 'no')?'Staff Emp. Code':'Staff Mobile Number' ?><span class="text-danger">*</span></label>
                                <input name="staff_emp_code" class="form-control" 
                                  oninput="<?= ($branch->is_franchise == 'yes') ? 'this.value = this.value.replace(/[^0-9]/g, \'\');' : '' ?>" />

                        </div>
                        <?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
                            <div class='form-group'>
                                <button class='btn btn-success float-right jeenaBgColor'>Submit</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script>

    $(document).on('click', '.searchButton', function(){
        let searchField = $('#searchField').val();
        if(searchField.length > 6){
            $.ajax({
                url: '<?= base_url("voucher/productByPatientType") ?>',
                method: "POST",
                data: {searchField: searchField},
                beforeSend: () => {
                    $('.loader').show();
                },
                error: (error) => console.log(error),
                success: (result) => {
                    $('.loader').hide();
                    $('select[name=medicine_id]').empty();
                    if(result){
                        let data = JSON.parse(result);
                        if(!data.status){
                            // Swal.fire({
                            //     icon: "error",
                            //     title: "Oops...",
                            //     text: data?.message
                            // });
                            $('#patientDetailContainer').html(`<p class='errorFound'>${data.message}</p>`)    
                            return false;
                        }

                        $('#patientDetailContainer').html(`
                                <table class='table table-bordered' 
                                    style='box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;'>
                                        <tbody>
                                            <tr>
                                                <td>Name</td>
                                                <td>${data?.patientDetail?.patientName}</td>
                                            </tr>
                                            <tr>
                                                <td>Type</td>
                                                <td>${data?.patient_type}</td>
                                            </tr>
                                            <tr>
                                                <td>Address</td>
                                                <td>${data?.patientDetail?.patientAddress}</td>
                                            </tr>
                                        </tbody>
                                </table>`)

                        $('input[name=contact_number]').val(data?.patientDetail?.contact_number);
                        $('input[name=uhid]').val(data?.patientDetail?.uhid);
                        $('select[name=medicine_id]').append(
                                $('<option>', {
                                    value: '',
                                    text: '--Select--'
                                })
                        );
                        $.each(data?.product, function(index, item) {
                            $('select[name=medicine_id]').append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.name
                                })
                            );
                        });
                        $('input[name=patient_type]').val(data?.patient_type);
                        $('input[name=patient_id]').val(data?.patient_id);
                    }
                    console.log(result, 'result');
                }
            })
        }   
    })

    $(document).on('submit', '#assignGiftToUser', function(e){
        e.preventDefault();
        let error       = false;
        let searchField = $('#searchField');
        let screenShot  = document.querySelector('input[name=screen_shot]');
        let fileParentNode   = $('input[name=screen_shot]').parent('.drop-zone');
        let uhidName         = $('input[name=uhid]');
        let contactNumber    = $('input[name=contact_number]');
        let product          = $('select[name=medicine_id]');

        let staff_name       = $('input[name=staff_name]');
        let staff_emp_code   = $('input[name=staff_emp_code]');

        searchField.css({borderColor: '#ced4da'});
        staff_name.css({borderColor: '#ced4da'});
        staff_emp_code.css({borderColor: '#ced4da'});
        product.siblings('.select2.select2-container').removeClass('select2_error-border');
        fileParentNode.css({borderColor: '#ced4da'});

        if( typeof screenShot.files[0] == 'undefined'){
            fileParentNode.css({border: '2px dashed #dc3545'});
            error = true;
        }

        if(searchField.val().trim() == ''){
            searchField.css({border: '1px solid #dc3545'});
            error = true;
        }
        if(staff_name.val().trim() == ''){
            staff_name.css({border: '1px solid #dc3545'});
            error = true;
        }
        if(staff_emp_code.val().trim() == ''){
            staff_emp_code.css({border: '1px solid #dc3545'});
            error = true;
        }

        if(uhidName.val().trim() == ''){
            error = true;
        }

        if(contactNumber.val().trim() == ''){
            error = true;
        }

        if(product.val() == '' || product.val() == null){
            product.siblings('.select2.select2-container').addClass('select2_error-border');
            error = true;
        }

        if(!error){
            setTimeout(() => {
                location.reload();
            }, 2000);
            $(this).submit();
        }
    })
    
    document.querySelectorAll(".drop-zone__input").forEach((inputElement) => {
        const dropZoneElement = inputElement.closest(".drop-zone");

        dropZoneElement.addEventListener("click", (e) => {
            inputElement.click();
        });

        inputElement.addEventListener("change", (e) => {
            if (inputElement.files.length) {
            updateThumbnail(dropZoneElement, inputElement.files[0]);
            }
        });

        dropZoneElement.addEventListener("dragover", (e) => {
            e.preventDefault();
            dropZoneElement.classList.add("drop-zone--over");
        });

        ["dragleave", "dragend"].forEach((type) => {
            dropZoneElement.addEventListener(type, (e) => {
            dropZoneElement.classList.remove("drop-zone--over");
            });
        });

        dropZoneElement.addEventListener("drop", (e) => {
            e.preventDefault();

            if (e.dataTransfer.files.length) {
            inputElement.files = e.dataTransfer.files;
            updateThumbnail(dropZoneElement, e.dataTransfer.files[0]);
            }

            dropZoneElement.classList.remove("drop-zone--over");
        });
    });

    function updateThumbnail(dropZoneElement, file) {
        let thumbnailElement = dropZoneElement.querySelector(".drop-zone__thumb");
        if (dropZoneElement.querySelector(".drop-zone__prompt")) {
            dropZoneElement.querySelector(".drop-zone__prompt").remove();
        }
        if (!thumbnailElement) {
            thumbnailElement = document.createElement("div");
            thumbnailElement.classList.add("drop-zone__thumb");
            dropZoneElement.appendChild(thumbnailElement);
        }
        thumbnailElement.dataset.label = file.name;
        if (file.type.startsWith("image/")) {
            const reader = new FileReader();

            reader.readAsDataURL(file);
            reader.onload = () => {
            thumbnailElement.style.backgroundImage = `url('${reader.result}')`;
            };
        } else {
            thumbnailElement.style.backgroundImage = null;
        }
    }

</script>
