<style>
.bill-alert {border: 1px solid #dee2e6; padding: 10px 8px; background: #fff3cd; display: flex; align-items: center; gap: 8px; animation: pulseBg 2s infinite;}
.bill-text {font-weight: 500;}.go-bill {color: #dc3545;font-weight: 600;text-decoration: underline;}.finger-anim {color: #dc3545;animation: fingerMove 1s infinite;}@keyframes pulseBg {0%   { background-color: #fff3cd; }50%  { background-color: #ffe8a1; }100% { background-color: #fff3cd; }}@keyframes fingerMove {0%{ transform: translateX(0); }50%  { transform: translateX(6px); }100% { transform: translateX(0); }}
</style>
<?php 

$CI = &get_instance();
$labReport = $CI->db->select('patient_id')
    ->where(['patient_id' => segment(4)])
    ->where('order_id IS NULL', null , false )
    ->group_by('patient_id')
    ->get('diagnostic_services_patient')->row();

    if($labReport){ ?>
        <div class="bill-alert" role="alert">
            <span class="bill-text">
                Your lab report bill is pending. Please clear or remove the bill.
            </span>
            <i class="fa fa-hand-o-right finger-anim" aria-hidden="true"></i>
            <a href='<?= base_url("diagnosticServices/addReport/".$labReport->patient_id."?active=". segment(2) ."&back=").backUrl() ?>'
            class="go-bill">
                Go To Bill
            </a>
        </div>
<?php } ?>