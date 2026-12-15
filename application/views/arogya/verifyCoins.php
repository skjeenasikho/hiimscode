<style>
    .otp-input-fields {
        display: flex;
        /* justify-content: center; */
        gap: 4px;
    }

    .otp-input-fields input {
        height: 35px;
        width: 35px;
        background-color: transparent;
        border-radius: 4px;
        border: 1px solid #2f8f1f;
        text-align: center;
        outline: none;
        font-size: 16px;
    }

    /* remove number arrows */
    .otp-input-fields input::-webkit-outer-spin-button,
    .otp-input-fields input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .otp-input-fields input[type=number] {
        -moz-appearance: textfield;
    }

    /* focus */
    .otp-input-fields input:focus {
        border-width: 2px;
        border-color: #277a1a; /* darken(#2f8f1f, 5%) approx */
        font-size: 20px;
    }

    /* Result */
    .result {
        max-width: 400px;
        margin: auto;
        padding: 24px;
        text-align: center;
    }

    .result p {
        font-size: 24px;
        font-family: 'Antonio', sans-serif;
        opacity: 1;
        transition: color 0.5s ease;
    }

    .result p._ok {
        color: green;
    }

    .result p._notok {
        color: red;
        border-radius: 3px;
    }
</style>
<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <form action="<?= base_url('arogya/applyCoins') ?>" method="POST">
            <?= crsfToken(); ?>
            <div class="modal-body">
                <div class="d-flex" >
                    <div style="width: 100%;border-left: 5px solid #1ea97c;color: #1ea97c;background: rgba(228, 248, 240, 0.7);padding: 10px;">
                        <p class="text-success" style="font-size: 12px; margin: 0; margin-left: 5px;">OTP has been sent to patient registered Mobile no/Email address.</p>
                    </div>
                </div>
                <div class="form-group">
                    <input type='hidden' name='contact_number' value="<?= $patient->contact_number??'' ?>" />
                    <input type='hidden' name='uhid' value="<?= $patient->uhid??'' ?>" />
                </div>
                <div class="form-group">
                    <div style="list-style:none; padding:0; margin:0; color: #0c5460; background-color: #d1ecf1; border-color: #bee5eb; border-left: 5px solid #0c5460"> 
                        <div style='padding: 10px;'>
                            <div style="display:flex; justify-content:space-between; padding:1px 0; font-size:13px;"><span>Total Swadeshi Health Points</span><span><?= $arogya['coins']; ?></span></div>
                            <div style="display:flex; justify-content:space-between; padding:1px 0; font-size:13px;"><span>Locked Points</span>
                                <span><?= ($arogya['coins'] > $totalRedeemPoints)? $arogya['coins'] - $totalRedeemPoints: 0; ?></span>
                            </div>
                            <div style="display:flex; justify-content:space-between; padding:1px 0; font-size:13px;"><span>Applicable Points</span><span><?= $totalRedeemPoints; ?></span></div>
                        </div>   
                    </div>
                </div>
                <div class='row'>
                    <div class="form-group col-md-12">
                        <label>Please enter OTP to verify</label>
                        <div class="otp-input-fields">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__1">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__2">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__3">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__4">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__5 ">
                            <input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__6 ">
                        </div>
                    </div>
                    <div class="form-group col-md-12" style='margin-bottom: 6px;'>
                        <label>Apply Swadeshi Health Card</label>
                        <input class='form-control w-50' oninput="onlyNumberWithPoint(this, <?= $totalRedeemPoints ?>)" name="applyArogyaPoints" value="<?= $totalRedeemPoints ?>" />
                    </div>
                </div>
                <div class='error'></div>
            </div>
            <div class="modal-footer" style="padding: 4px;">
                <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
                <button type="submit" class="btn btn-primary text-light checkOtpAndSubmit" >
                    <i class="fa fa-check" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>
</div>
<script>
let checkOtpAndSubmit = document.querySelector('.checkOtpAndSubmit');

if (checkOtpAndSubmit) {
    checkOtpAndSubmit.addEventListener('click', function (e) {
        e.preventDefault();
        let button = this;
        let modalContent = this.closest('.modal-content');
        let otpInput = modalContent.querySelectorAll('input[name="otp[]"]');
        let applyArogyaPoints = modalContent.querySelector('input[name="applyArogyaPoints"]');
        let contact_number = modalContent.querySelector('input[name="contact_number"]').value;



        let val = "";
        otpInput.forEach(element => {
            val += element.value.trim();
        });

        let  errorMsg = (error) => {
            return `<div class="d-flex" >
                        <div style="width: 100%;border-left: 5px solid #721c24;color: #721c24;
                                    background: #f8d7da;padding: 10px;margin-bottom: 5px; margin-top: 10px;">
                            <p class="" style="font-size: 12px; margin: 0; margin-left: 5px; color: #721c24;">${error}</p>
                            
                        </div>
                    </div>`;
        } 

        if (!val || val.length < 6 ) {
            document.querySelector('.error').innerHTML = errorMsg('Please enter 6 digit otp.');
            return;
        }
        let originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = `<i class="fa fa-spinner fa-spin"></i>`;
        fetch('<?= base_url('arogya/verifyOtp') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ otp: val, contact_number: contact_number })
        })
        .then(res => res.json())
        .then(data => {
            if (data?.status) {
                let form = modalContent.querySelector('form');
                if (form) {
                    document.querySelector('.error').innerHTML = "<p class='text-success' style='font-size: 11px;'>OTP verified successfully. Swadeshi Health Card points applied after OTP submission.</p>";
                    form.submit();
                }
            } else {
                document.querySelector('.error').innerHTML = errorMsg('Invalid OTP, please try again.');
            }
        })
        .catch(() => {
            alert("Something went wrong, please try again.");
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
    });
}

var otp_inputs = document.querySelectorAll(".otp__digit")
var mykey = "0123456789".split("")
otp_inputs.forEach((_)=>{
  _.addEventListener("keyup", handle_next_input)
})
function handle_next_input(event){
  let current = event.target
  let index = parseInt(current.classList[1].split("__")[2])
  current.value = event.key
  
  if(event.keyCode == 8 && index > 1){
    current.previousElementSibling.focus()
  }
  if(index < 6 && mykey.indexOf(""+event.key+"") != -1){
    var next = current.nextElementSibling;
    next.focus()
  }
}
</script>
