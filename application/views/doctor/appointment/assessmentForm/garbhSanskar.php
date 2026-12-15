<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<style>
    #GarbhSanskar .modal-dialog.modal-xl.modal-dialog-scrollable{
        min-width: 100%;
        min-height: 100%;
        margin: 0;
        background: #f0ebf8;
    }
    #GarbhSanskar .modal.fade{
        padding: 0 !important;
    }
    
    #GarbhSanskar .modal-body{
        background: #f0ebf8;
    }
    #GarbhSanskar .modal-content{
        border: none !important;
        border-radius: 0 !important;
    }

    #GarbhSanskar .container {
        max-width: 720px !important;
    }

    #GarbhSanskar .modal-header{
        position: fixed !important;
        border: none !important;
        z-index: 100;
    }

    #GarbhSanskar .form-group{
        padding: 24px;
    }

    .error{
        color: rgb(217,48,37);
    }

    #GarbhSanskar .card{
        border-radius: 8px;
    }

    #GarbhSanskar label {
        font-size: 16px;
        letter-spacing: .2px;
        line-height: 24px;
        color: rgb(32,33,36);
        font-weight: 400;
        margin: 0 !important;
    }

    #GarbhSanskar input[type='text'], #GarbhSanskar input[type='date'] {
        border-top: 0 !important;
        border-right: 0 !important;
        border-left: 0 !important;
        width: 45% !important;
        border-radius: 0 !important;
        margin: 0;
        font-size: 16px !important;
        font-weight: 400 !important;
        padding: 3px !important;
    }

    #GarbhSanskar .radio-group {
        padding: 3px;
        padding-left: 8px;
    }

    #GarbhSanskar .clearSection .btn{
        float: right;
        color: #5f6368;
        background: transparent;
        border: none;
    }
    #GarbhSanskar .clearSection .btn:focus{
        float: right;
        color: #5f6368;
        background: transparent;
        border: none;
    }

    #GarbhSanskar .form-control:disabled, .form-control[readonly] {
        background-color: transparent !important;
        opacity: 1;
    }

    #GarbhSanskar .radio-group label {
        margin-left: 10px !important;
    }

    @media (min-width: 576px){
        #GarbhSanskar .modal-dialog-scrollable .modal-content {
            max-height: 100% !important;
        }
    }

</style>


<div class="modal fade" id="GarbhSanskar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="btn btn-primary text-light " id="closeAndClear" >Close & Clear</button>
            <button type="button" class="btn btn-primary text-light" data-dismiss="modal" id='garbhSanskarSubmition'>Save</button>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="card">
                    <div class="form-group">
                        <h3>Garbh Sanskar History </h3>
                        <p class="crud p-0 m-0 error">* Indicates required question</p>
                    </div>
                </div>
                <?php 
                    $fields = [
                        'Agent_Name' => [
                            'type' => 'text', 'label' => 'Agent Name', 'required' => true 
                        ],
                        'Enquiry_No' => [
                            'type' => 'text', 'label' => 'Enquiry No', 'required' => true 
                        ],
                        'Patient_Name' => [
                            'type' => 'text', 'label' => 'Patient Name', 'required' => false 
                        ],
                        'Patient_Age' => [
                            'type' => 'text', 'label' => 'Patient Age', 'required' => false 
                        ],
                        'Weight' => [
                            'type' => 'text', 'label' => 'Weight', 'required' => false 
                        ],
                        'Height' => [
                            'type' => 'text', 'label' => 'Height', 'required' => false  
                        ],
                        'Marital_Status' => [
                            'type' => 'radio', 'label' => 'Marital Status', 'required' => false,
                            'radio_name' => ['Married', 'Unmarried']
                        ],
                        'Duration_of_Marriage' => [
                                'type' => 'text', 'label' => 'Duration of Marriage', 'required' => false
                        ],
                        'Addiction' => [
                            'type' => 'radio', 'label' => 'Addiction', 'required' => false,
                            'radio_name' => ['Tea', 'Coffee', 'Alcohol', 'Tobacco', 'Other:']
                        ],
                        'Menarche_bracketStartMenses_StartbracketClose' => [
                            'type' => 'text', 'label' => 'Menarche (Menses Start)', 'required' => false
                        ],
                        'L_M_P_bracketStartLast_Menses_DatebracketClose' => [
                            'type' => 'date', 'label' => 'L.M.P. (Last Menses Date)', 'required' => false
                        ],
                        'Period_cycle' => [
                            'type' => 'text', 'label' => 'Period cycle', 'required' => false
                        ],
                        'Duration_of_Bleeding' => [
                            'type' => 'text', 'label' => 'Duration of Bleeding', 'required' => false
                        ],
                        'Frequency' => [
                            'type' => 'radio', 'label' => 'Frequency', 'required' => false,
                            'radio_name' => ['Mild', 'Moderate', 'Heavy', 'Very Heavy', 'Clots', 'Other:']
                        ],
                        'Infertility' => [
                            'type' => 'radio', 'label' => 'Infertility', 'required' => false,
                            'radio_name' => ['Primary', 'Secondary', 'Other:']
                        ],
                        'Marital_History' => [
                            'type' => 'text', 'label' => 'Marital History', 'required' => false
                        ],
                        'How_long_couple_trying_for' => [
                            'type' => 'text', 'label' => 'How long couple trying for?', 'required' => false
                        ],
                        'Contraceptive' => [
                            'type' => 'text', 'label' => 'Contraceptive', 'required' => false
                        ],
                        'Sexual_History' => [
                            'type' => 'radio', 'label' => 'Sexual History', 'required' => false,
                            'radio_name' => ['Active', 'Inactive', 'Other:']
                        ],
                        'Physical_bracketStartIntimationfrequencybracketClose' => [
                            'type' => 'text', 'label' => 'Physical Intimation(frequency)', 'required' => false
                        ],
                        'Pain_during_intercourse_bracketStartstart/endbracketClose_Yes/No_with_remarks' => [
                            'type' => 'text', 'label' => 'Pain during intercourse (start/end) Yes/No with remarks', 'required' => false
                        ],
                        'Early_Discharge' => [
                            'type' => 'radio', 'label' => 'Early Discharge', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Partner_satisfaction' => [
                            'type' => 'radio', 'label' => 'Partner satisfaction', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Lubricants' => [
                            'type' => 'radio', 'label' => 'Lubricants', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Burning/Irritation_during' => [
                            'type' => 'radio', 'label' => 'Burning/Irritation during', 'required' => true,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'G-Gravida' => [
                            'type' => 'text', 'label' => 'G-Gravida', 'required' => false, 'p' => 'Ab tak mahila kitni baar pregnant hui'
                        ],
                        'P-Para' => [
                            'type' => 'text', 'label' => 'P-Para', 'required' => false, 'p' => 'Ab tak mahila ne kitni baar 37 week ke baad baby ko janam dia'
                        ],
                        'L-Living_children' => [
                            'type' => 'text', 'label' => 'L-Living children', 'required' => false, 'p' => 'Ab tak mahila ke kitne baby jivit hai is dunia mai'
                        ],
                        'A-Abortion' => [
                            'type' => 'text', 'label' => 'A-Abortion', 'required' => false, 'p' => 'Ab tak kitni baar mahila ko garbhpaat 20 week se pehle ho gaya'
                        ],
                        'Bp/Sugar/f_tube/thryoid/Sexaul_Disease/Others' => [
                            'type' => 'text', 'label' => 'Bp/Sugar/f.tube/thryoid/Sexaul Disease/Others', 'required' => false
                        ],
                        'Past_Surgical_History' => [
                            'type' => 'text', 'label' => 'Past Surgical History', 'required' => false
                        ],
                        'Past_Medicial_History' => [
                            'type' => 'text', 'label' => 'Past Medicial History', 'required' => false
                        ],
                        'Treatment' => [
                            'type' => 'radio', 'label' => 'Treatment', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'IVF' => [
                            'type' => 'radio', 'label' => 'IVF', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'IUI' => [
                            'type' => 'radio', 'label' => 'IUI', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Current_Medication' => [
                            'type' => 'text', 'label' => 'Current Medication', 'required' => false
                        ],
                        'Family_History' => [
                            'type' => 'text', 'label' => 'Family History', 'required' => false
                        ],
                        'Male_History' => [
                            'type' => 'text', 'label' => 'Male History', 'required' => false
                        ],
                        'Name' => [
                            'type' => 'text', 'label' => 'Name', 'required' => false
                        ],
                        'Age' => [
                            'type' => 'text', 'label' => 'Age', 'required' => false
                        ],
                        'Occupation' => [
                            'type' => 'text', 'label' => 'Occupation', 'required' => false
                        ],
                        'Addiction_bracketStartSurgical_HistorybracketClose' => [
                            'type' => 'text', 'label' => 'Addiction (Surgical History)', 'required' => false
                        ],
                        'Past_Medical_History' => [
                            'type' => 'text', 'label' => 'Past Medical History', 'required' => false
                        ],
                        'Family_history' => [
                            'type' => 'text', 'label' => 'Family history', 'required' => false
                        ],
                        'Frequency_Of_Sex' => [
                            'type' => 'text', 'label' => 'Frequency Of Sex', 'required' => false
                        ],
                        'Erection' => [
                            'type' => 'radio', 'label' => 'Erection', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Ejaculation' => [
                            'type' => 'radio', 'label' => 'Ejaculation', 'required' => false,
                            'radio_name' => ['Yes', 'No', 'Other:']
                        ],
                        'Lubrication' => [
                            'type' => 'text', 'label' => 'Lubrication', 'required' => false
                        ],
                        'Male_investigation/Female_investigation' => [
                            'type' => 'text', 'label' => 'Male investigation/Female investigation', 'required' => false
                        ],
                        'Report_Remarks' => [
                            'type' => 'text', 'label' => 'Report Remarks', 'required' => false
                        ],
                        'Agent_Remarks' => [
                            'type' => 'text', 'label' => 'Agent Remarks', 'required' => false
                        ],
                        'Diagnose' => [
                            'type' => 'text', 'label' => 'Diagnose', 'required' => false
                        ],
                        'Line_of_Treatment' => [
                            'type' => 'text', 'label' => 'Line of Treatment', 'required' => false
                        ],
                    ];

                    
                    $garbhSanskar = (isset($initialPatientRecord->garbh_sanskar))?json_decode($initialPatientRecord->garbh_sanskar, true):[];

                    foreach($fields as $fieldKey => $fieldValue){
                        echo "<div class='card'>";
                            echo "<div class='form-group'>";
                                echo "<div class='inputLabel'>";
                                    echo "<label>{$fieldValue['label']}</label>";
                                    if($fieldValue['required']){
                                        echo "<span class='error'>*</span>";
                                    }
                                    if( isset($fieldValue["p"])){
                                        echo "<p>{$fieldValue["p"]}</p>";
                                    }
                                    echo "<div class='inputField'>";
                                        $required = '';
                                        if($fieldValue["required"]){
                                            $required = '';
                                        }
                                        $inputValue = $garbhSanskar[$fieldKey]??'';
                                        if( in_array($fieldValue["type"], ['text','date'])){
                                            echo "<input type='{$fieldValue["type"]}' name='garbh_sanskar[{$fieldKey}]' class='form-control' value='{$inputValue}' {$required}> ";
                                        }
                                        if($fieldValue["type"] == 'radio'){
                                            echo "<div class='radioButton'>";
                                                foreach($fieldValue["radio_name"]??[] as $radioNameoption){
                                                    $forLabel = str_replace(' ','', $radioNameoption);
                                                    $inputName = "garbh_sanskar[{$fieldKey}]";
                                                    $labelM = $dFlex = '';
                                                    if( $radioNameoption == 'Other:' ){
                                                        $dFlex = 'd-flex';
                                                        $inputM = 'margin-top: -6px;';
                                                        $inputML = 'margin-left: 2rem;';
                                                        $inputName = '';
                                                        
                                                    }

                                                    $otherValue = $checked = '';
                                                    if( $inputValue == $radioNameoption ){
                                                        $checked = 'checked';
                                                    }elseif(!empty($inputValue) && !in_array($inputValue,$fieldValue["radio_name"]??[]) && $inputName == ''){
                                                        $checked = 'checked';
                                                        $otherValue = $inputValue;

                                                    }

                                                    echo "<div class='radio-group {$dFlex}'>";
                                                        echo "<input type='{$fieldValue["type"]}' name='{$inputName}' id='{$forLabel}' $checked class='radioOptions' value='{$radioNameoption}' style='{$inputM}'>";
                                                        echo "<label for='{$forLabel}' class='ml-2'>{$radioNameoption}</label>";

                                                        if( $radioNameoption == 'Other:' ){
                                                            echo "<input type='text' class='form-control' value='{$otherValue}' style='{$inputML}' readonly>";
                                                        }

                                                    echo "</div>";

                                                }
                                            echo "</div>";
                                        }
                                    echo "</div>";
                                    if($fieldValue["type"] == 'radio'){
                                        echo "<div class='clearSection'>
                                                <button type='button' class='btn btn-info clearSelection'>Clear Selection</button>
                                        </div>";
                                    }
                                echo "</div>";


                            echo "</div>";



                        echo "</div>";
                    }

                ?>

            </div>    
        </div>
    </div>
  </div>
</div>
<script>
$(document).on('change', '.radioOptions', function() {
    let valueChecked = $(this).val();
    let radioButtonContainer = $(this).parent().parent('.radioButton');
    let textInput = $(this).siblings('input[type=text]');

    if (valueChecked == 'Other:') {
        radioButtonContainer.find('input[type=radio]').prop('checked', false);
        textInput.removeAttr('readonly').attr('name', radioButtonContainer.find('input[type=radio]:first').attr('name'));
        textInput.focus();
        $(this).prop('checked', true);
    } else {
        radioButtonContainer.find('input[type=text]').attr('readonly', 'readonly').removeAttr('name');
        $(this).siblings('input[type=text]').removeAttr('name');
        radioButtonContainer.find('input[type=text]').removeAttr('name');
        radioButtonContainer.find('input[value="Other:"]').prop('checked', false);
    }
});


let clearSelection = document.querySelectorAll('.clearSelection');

if( clearSelection ){
    document.querySelectorAll('.clearSelection').forEach(el => el.addEventListener('click', () => {
        let formGroup = el.closest('.form-group');
        formGroup.querySelectorAll('input[type=radio]').forEach(radio => radio.checked = false);
        formGroup.querySelector('input[type=text]').value = '';
    }));
}

let closeAndClear = document.getElementById('closeAndClear');

if(closeAndClear){
    closeAndClear.addEventListener('click', function(){

        var isFill = false;
        document.querySelectorAll('#GarbhSanskar input').forEach(el => {
            let inputType = el.getAttribute('type');
            if(inputType == 'text' && el.value !== '' ){
                isFill = true;
                return;
            }
            if(inputType == 'radio' && el.checked == true ){
                isFill = true;
                return;
            }
        });

        if( isFill ){
            Swal.fire({
                title: "Are You Sure!",
                text: "You want to go clear all record?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Go Back",
                cancelButtonText: "No, Cancel!",
                reverseButtons: true,
                }).then((result) => {
                if (result.isConfirmed) {
                    document.querySelectorAll('#GarbhSanskar input').forEach(el => {
                        let inputType = el.getAttribute('type');
                        if(inputType == 'text' || inputType == 'date' ){
                            el.value = '';
                        }
                        if(inputType == 'radio' ){
                            el.checked = false;
                        }
                    }); 
                    $('#GarbhSanskar').modal('hide'); 
                }
            });
        }else{
            $('#GarbhSanskar').modal('hide'); 
        }
        

    }); 
}


</script>
