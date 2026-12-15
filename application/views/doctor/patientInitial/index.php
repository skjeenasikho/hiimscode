<style>
<?php if ($patientDetails->gender=='Female') {
    $progressWidth=9.09;
}

else {
    $progressWidth=12.5;
}

?> :root {
    --progress-width:
        <?=$progressWidth;
    ?>%;
}

.side-listing {
    background: #f9f9f9;
    color: #000;
    padding: 9px;
    width: 100%;
    display: block;
    margin: 0px;
    font-size: 13px;
    font-weight: 400;
    padding-right: 33px;
}

.fa.fa-chevron-right {
    float: right;
}

.active {
    background: #e3e3e3;
    position: relative;
}

.assessment-sidebar {
    height: 80vh;
    overflow-y: auto;
}

.content-assessment-card {
    height: 80vh;
    overflow-y: auto;
    margin-bottom: 0px;
    border-radius: 0;
    box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px !important;
}

.assessment-steps {
    border-radius: 0;
    box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px !important;
}

.assessmentTab {
    padding-top: 1rem;
}

.investigation-form-group {
    margin-left: 1rem;
}

.investigation-form-group-child {
    margin-left: 1.5rem;
}

.investigation-form-group p {
    margin: 0;
    color: #434343;
}

.investigationList input,
.investigationList label {
    cursor: pointer;
}

.circle {
    position: absolute;
    right: 16px;
    top: 32%;
}

.processBar {
    padding: 10px;
    background: #10163A;
    color: #fff;
}

.processBar a {
    color: #fff;
    font-weight: 800;
}

.progressLine {
    width: 100%;
    background: #fff;
    height: 8px;
    border-radius: 10px;
    margin-top: 15px;
    margin-bottom: 10px;
    position: relative;
}

.progressLine::after {
    content: '';
    height: 8px;
    position: absolute;
    background: linear-gradient(to right, rgb(78, 215, 169), rgb(57, 185, 70));
    width: var(--progress-width);
    border-radius: 10px;
}

.removeClone {
    cursor: pointer;
}

.gray {
    background: #10163A;
    padding: 3px 10px;
    color: #ffffff;
}

.patientDetails {
    background: #10163A;
    color: #fff;
    border-bottom: 1px solid #e3e3e3;
}

.patientDetails p {
    color: #fff;
    text-align: center;
}




:root {
    --whitepink-color: rgb(227, 222, 222);
    --white-color: white;
    --black-color: black;
}


.imageUploadContainer a.button {
    font-family: "Sofia Pro Light";
    background-color: transparent;
    border-radius: 35px;
    padding: 10px 15px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    background: black;
    color: white;
}

/* Screenshoot Upload Box */
.imageUploadContainer .proof {
    border-radius: 15px;
    padding: 12px;
    text-align: center;
    background-color: white;
    width: 330px;
}

.imageUploadContainer .imgArea {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 10px;
    padding: 15px;
    height: 150px;
    width: 300px;
    background-color: rgb(242, 242, 242);
    border-radius: 10px;
}

.imageUploadContainer .imgArea i {
    font-size: 100px;
}

.imageUploadContainer .imgArea h4 {
    font-weight: 900;
}

.imageUploadContainer .imgArea p {
    color: grey;
}

.imageUploadContainer .imgArea p span {
    font-weight: 800;
}

.imageUploadContainer .imgArea img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    border-radius: 10px;
    z-index: 3;
}

.imageUploadContainer .imgArea::before {
    content: attr(data-title);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 4;
    pointer-events: none;
    opacity: 0;
    transition: 0.5s;
}

.imageUploadContainer .imgArea.active:hover::before {
    opacity: 1;
}

.imageUploadContainer .selectImage {
    margin-top: 10px;
    padding: 10px 15px;
    border-radius: 10px;
    width: 100%;
}

.imageUploadContainer .agreement {
    padding: 15px 15px 30px;
    margin: 15px 0 20px;
}


.checkbox-custom, .radio-custom {
    opacity: 0;
    position: absolute;   
}

.checkbox-custom, .checkbox-custom-label, .radio-custom, .radio-custom-label {
    display: inline-block;
    vertical-align: middle;
    margin: 5px;
    cursor: pointer;
}

.checkbox-custom-label, .radio-custom-label {
    position: relative;
}

.checkbox-custom + .checkbox-custom-label:before, .radio-custom + .radio-custom-label:before {
    content: '';
    background: #fff;
    border: 2px solid #ddd;
    display: inline-block;
    vertical-align: middle;
    width: 21px;
    height: 20px;
    padding: 0px;
    margin-right: 10px;
    text-align: center;
}

.checkbox-custom:checked + .checkbox-custom-label:before {
    content: "\f00c";
    font-family: 'FontAwesome';
    background: rebeccapurple;
    color: #fff;
}

.radio-custom + .radio-custom-label:before {
    border-radius: 0%;
}

.radio-custom:checked + .radio-custom-label:before {
    content: "\f00c";
    font-family: 'FontAwesome';
    color: #222;
}

.checkbox-custom:focus + .checkbox-custom-label, .radio-custom:focus + .radio-custom-label {
  outline: 1px solid #ddd; /* focus style */
}

.rotate-down {
    transform: rotate(90deg);
    transition: transform 0.2s ease;
}
</style>

<?php
$sideList = [
    'Nutritional_Assessment_Form' => 'Nutritional Assessment Form',

];
if (_allSession('group_id') != 8 && _allSession('group_id') != 13 ) {
    $sideList = array_merge($sideList, [
        'General_Question' => 'General Question',
        'Tongue_Pulse_Eyes_Nails' => 'Tongue(जीभ) - Pulse(नाडी) - Eyes(आँख) - Nails(नाखून)',
        'Patient_Full_History' => "Patient s Full History",
        'Gastroenterology_Digestion' => 'Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली) <br /> Pulmonary System(फुफ्फुसीय प्रणाली) <br /> Cardiac System (हृदय प्रणाली) <br /> Dermatological Examination (त्वचाविज्ञान परीक्षण) Pulmonary System(फुफ्फुसीय प्रणाली) <br /> Cardiac System (हृदय प्रणाली) <br /> Nervous System Examination (तंत्रिका तंत्र परीक्षा) <br /> Urinary System (मूत्र प्रणाली)',
        'Investigation' => 'Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)',
        'Balance_disorders' => 'Balance disorders (संतुलन विकार) <br /> Coordination (समन्वय) <br /> Pain Scale',
        'Treatment' => 'Treatment (इलाज)',
        'Panchkarma_Therapies' => 'Panchkarma Therapies (पंचकर्म चिकित्सा)',
        'Ayurvedic_Therapies' => 'Ayurvedic Therapies (Panchkarmas & Upkarmas)'
    ]);
    if ($patientDetails->gender == 'Female') {
        $firstArray = array_slice($sideList, 0, 4);
        $firstArray = array_merge($firstArray, ['Garbh_Sanskar_History' => 'Garbh Sanskar History (गर्भ संस्कार इतिहास)']);
        $sideList = array_merge($firstArray, $sideList);
    }
}
$fullFill = array_column($currentDetails, 'header');
$fillUp = array_combine(array_column($currentDetails, 'header'), array_column($currentDetails, 'fillup'));


function visitHistory($agrs)
{
    extract($agrs);
    if (isset($visitHistory) && array_filter($visitHistory)) {
        foreach ($visitHistory as $dietHistoryKey => $dietHistoryValue) {
            if (isset($sort)) {
                uksort($dietHistoryValue, function ($a, $b) use ($sort) {
                    return array_search($a, $sort) - array_search($b, $sort);
                });
            }
            ?>
            <div class="container-initial position-relative w-100"
                style="background-color: rgba(0,0,0,.03); box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px; color: #222;">
                <div class="label-section d-flex" style='margin-left: 5px;'>
                    <label class="w-100 p-1 m-0"><b>Visit <?= $dietHistoryKey ?></b></label>
                    <div class="toggleIcon" style="position: absolute;top: 2px;right: 12px; cursor: pointer;">
                        <i class="fa fa-angle-right " style="font-size: 20px;" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="container d-none toggleContent">
                  <?php if (isset($type)) {
                            if ($type == 'col') { ?>
                                <div class="row m-0 p-1 mb-2">
                                <?php 
                                    if ($dietHistoryValue) {
                                        # 09-05-2026 (Start)
                                        if (isset($treat) && isset($dietHistoryValue['Treatment_Medicine'])) {

                                            $treatmentMedicine = $dietHistoryValue['Treatment_Medicine'];

                                            // Remove rows where medicine name is empty
                                            if (isset($treatmentMedicine['Medicine'])) {

                                                foreach ($treatmentMedicine['Medicine'] as $index => $medicineName) {

                                                    if (trim($medicineName) == '') {

                                                        foreach ($treatmentMedicine as $fieldKey => $fieldValues) {
                                                            unset($treatmentMedicine[$fieldKey][$index]);
                                                        }
                                                    }
                                                }
                                            }

                                            // Set custom key order
                                            $orderedKeys = [
                                                'Medicine',
                                                'qty',
                                                'Frequency',
                                                'Dosage',
                                                'Days',
                                                'Remarks'
                                            ];

                                            $sortedData = [];

                                            foreach ($orderedKeys as $key) {

                                                if (isset($treatmentMedicine[$key])) {

                                                    // Reset array indexes
                                                    $sortedData[$key] = array_values($treatmentMedicine[$key]);
                                                }
                                            }

                                            $dietHistoryValue = $sortedData;
                                        }
                                        # 09-05-2026 (End)
                                        foreach ($dietHistoryValue as $dietHistoryChildKey => $dietHistoryChildValue) { ?>
                                            <div class="col ">
                                                <label><?= ucfirst(str_replace('_', ' ',$dietHistoryChildKey)) ?></label>
                                                <ul>
                                                    <?php
                                                        ksort($dietHistoryChildValue);
                                                        foreach ($dietHistoryChildValue as $key => $subChild) {
                                                            $subChild = ucfirst(preg_replace('/^\d+__/', '', $subChild));
                                                            echo "<li>{$subChild}</li>";
                                                        }
                                                    ?>
                                                </ul>
                                            </div>
                                  <?php }
                                    } ?>
                                    </div>
                            <?php 
                            } elseif ($type == 'table') {
                                if (isset($keyName)) { ?>
                                    <table class='table table-border w-100'>
                                        <?php if ($dietHistoryValue) {
                                                    foreach ($dietHistoryValue as $ChildUlkey => $ChildUlvalue) {
                                                        $dropdown = isset($ChildUlvalue['dropdown']) ? ucfirst($ChildUlvalue['dropdown'] ?? ' ') : '';
                                                        $remark = isset($ChildUlvalue['remark']) ? $ChildUlvalue['remark'] : $ChildUlvalue;
                                                        echo "<tr style='color: #222;'>
                                                                    <td>{$keyName[$ChildUlkey]}</td>
                                                                    <td>{$dropdown}</td>
                                                                    <td>{$remark}</td>
                                                                </tr>";
                                                    }
                                                }
                                        ?>
                                    </table>
                          <?php } else { ?>
                                        <table class='table w-100'>
                                            <?php 
                                                if ($dietHistoryValue) {
                                                    echo "<tr style='color: #222;'>";
                                                    foreach ($dietHistoryValue as $ChildUlkey => $ChildUlvalue) {
                                                        $ChildUlkey = str_replace('_', ' ', ucfirst($ChildUlkey));
                                                        echo "<td>{$ChildUlkey}</td>";
                                                    }
                                                    echo "</tr>";
                                                    echo "<tr style='color: #222;'>";
                                                    foreach ($dietHistoryValue as $ChildUlkey => $ChildUlvalue) {
                                                        $ChildUlvalue = is_array($ChildUlvalue) ? implode(':', $ChildUlvalue) : $ChildUlvalue;
                                                        echo "<td>{$ChildUlvalue}</td>";
                                                    }
                                                    echo "</tr>";
                                                }
                                            ?>
                                        </table>
                         <?php }
                            }
                        } elseif (isset($singleData)) {
                                    echo '<div class="row m-0 p-1 mb-2" >';
                                    foreach ($dietHistoryValue as $key => $value) {
                                        if (isset($sortInSide[$key])) {
                                            uksort($value, function ($a, $b) use ($sortInSide, $key) {
                                                return array_search($a, $sortInSide[$key]) - array_search($b, $sortInSide[$key]);
                                            });
                                        }
                                        if (isset($value['tongue_image']) && $value['tongue_image']) {
                                            $img = base_url($value['tongue_image']);
                                            echo "<a href='{$img}' target='_blank'><img src='{$img}' style='height: 150px; width: 150px'/></a>";
                                        }
                                        $key = str_replace(['List', '_'], ['', ' '], ucfirst($key));
                                        echo "<table class='table table-border'>";
                                        echo "<tr><td><b>{$key}</b></td></tr>";
                                        echo "<tr>";
                                        foreach ($value as $childKey => $childValue) {
                                            if ($childKey == 'tongue_image') {
                                                continue;
                                            }
                                            $childKey = str_replace('_', '', ucfirst($childKey));
                                            echo "<td>{$childKey}</td>";
                                        }
                                        echo "</tr>";
                                        foreach ($value as $childKey => $childValue) {
                                            if ($childKey == 'tongue_image') {
                                                continue;
                                            }
                                            echo "<td>{$childValue}</td>";
                                        }
                                        echo "</tr>";
                                    }
                                    echo '</table>';
                                    echo '</div>';
                                } elseif (isset($allCheckBox)) {
                                    foreach ($allLabels as $key => $value) {
                                        echo "<label><b>{$value['label']}</b></label>";
                                        echo '<div class="row m-0 mb-3 border-bottom">';
                                        $checkname = array_chunk($value['checkNames'], 4, true);
                                        if ($checkname) {
                                            foreach ($checkname as $checkKey => $checkValue) {
                                                echo "<div class='col'>";
                                                if ($checkValue) {
                                                    echo "<ul>";
                                                    foreach ($checkValue as $Nextkey => $NextValue) {
                                                        //pre($NextValue);
                                                        $checkMarks = isset($dietHistoryValue[$key][$Nextkey]) && $dietHistoryValue[$key][$Nextkey] == 'Yes' ? '<span class=""><i class="fa fa-check text-success" aria-hidden="true"></i></span>' : '<span class=""><i class="fa fa-times text-danger" aria-hidden="true"></i></span>';
                                                        echo "<li>{$NextValue} {$checkMarks}</li>";
                                                    }
                                                    echo "</ul>";
                                                }
                                                echo "</div>";
                                            }
                                        }
                                        echo '</div>';
                                    }
                                }
                                ?>
                </div>
            </div>
<?php }
    }
}

?>

<div class="containerAsses">
    <div class="row">
        <div class="col-md-12">
            <div class="title-assessment py-2">
                <a href="<?= $_GET['back'] ?? '' ?>" class="btn btn-success text-light"><i class="fa fa-arrow-left"
                        aria-hidden="true"></i> Back</a>
            </div>
        </div>
        <div class="col-md-3 pr-0">
            <div class="patientDetails py-2">
                <p class="m-0"><b><?= "{$patientDetails->patient} ($patientDetails->uhid)" ?></b></p>
            </div>
            <div class="processBar">
                <a href="javascript:;">Step <span id="steps">1</span> of <?= count($sideList); ?></a>
                <div class="progressLine"></div>
                <input type="hidden" id="listInJson"
                    value="<?= htmlspecialchars(json_encode($sideList), ENT_QUOTES, 'UTF-8') ?>" />
                <input type="hidden" id="fullFill"
                    value="<?= htmlspecialchars(json_encode($fullFill), ENT_QUOTES, 'UTF-8') ?>" />
            </div>
            <div class="assessment-sidebar">
                <ul>
                    <?php foreach ($sideList as $key => $value) {
                        ?>
                    <li class="position-relative"><a href='#<?= $key ?>'
                            class="side-listing <?= ($key == 'Nutritional_Assessment_Form') ? 'active' : '' ?>">
                            <?= $value ?>
                            <div class="circle">
                                <?php
                                    // pre($key);
                                    // pre($fullFill);
                                    // pre($fillUp[$key]);
                                    if (in_array($key, $fullFill) && $fillUp[$key]) {
                                        echo '<i class="fa fa-check text-success" aria-hidden="true"></i>';
                                    } else {
                                        echo '<i class="fa fa-times text-danger" aria-hidden="true"></i>';
                                    }
                                    ?>

                            </div>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="col-md-9 pl-0">
            <div class="card content-assessment-card">
                <div class="card-body pt-0" style='padding-left: 5px; padding-right: 5px;'>
                    <div class="content">
                        <div class="form-group background-design">
                            <input id="formType" type="hidden" value="<?= _allSession('group_id') ?>" />
                            <?php
                            $inc = 0;
                            foreach ($sideList as $key => $value) { ?>
                            <div id="<?= $key ?>" class="assessmentTab pt-0  <?= ($inc) ? 'd-none' : '' ?>">
                                <?php
                                    $fileName = APPPATH . "views/doctor/patientInitial/{$key}.php";
                                    $pastHistory = array_map(function ($metaValue) {
                                        return isJson($metaValue->meta_value);
                                    }, $initialAllDetails[$key] ?? []);
                                    // if($key == 'Treatment') {
                                    //      pre($pastHistory);
                                    // }
                                    if (file_exists($fileName)) {
                                        $details = isJson($currentDetails[$key]->meta_value ?? '') ?? [];
                                        include $fileName;
                                    }
                                    ?>
                            </div>
                            <?php
                                $inc++;
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card assessment-steps">
                <div class="card-body">
                    <div class="float-right">
                        <button class="btn  alert-danger" id="back" data-href="">Back</button>
                        <button class="btn  alert-success" id="saveNdNext" data-href="">Save & Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
$('#paid_medicine_id').select2();
let activeTab = location.hash.split('#');
let assessmentTab = document.querySelectorAll('.assessmentTab');
let sideListing = document.querySelectorAll('.side-listing');
let saveNdNext = document.getElementById('saveNdNext');
let back = document.getElementById('back');
let progressLine = document.querySelector('.progressLine');
let progressWidth = getComputedStyle(progressLine).getPropertyValue('--progress-width');
let stepsName = document.getElementById('listInJson').value;
let fullFill = document.getElementById('fullFill').value;
let steps = document.getElementById('steps');
let formType = document.getElementById('formType');

saveNdNext.addEventListener('click', function() {
    let dataHref = this.getAttribute('data-href');
    if(dataHref == ''){
        dataHref = 'Nutritional_Assessment_Form';
    }else if(dataHref == 'Investigation'){
       var radios = document.querySelectorAll('input[name=radio-invFill]');
        var isChecked = false;
        var cardBody = null;

        radios.forEach(function(radio) {
            if (radio.checked) {
                isChecked = true;
            }
            if (cardBody === null) {
                cardBody = radio.closest('.card-body');
            }
        });
        var errorElement = document.getElementById('invFillRadioError');
        if (errorElement) {
            errorElement.remove();
        }
        if (!isChecked) {
            cardBody.append(Object.assign(document.createElement('span'), {
                id: 'invFillRadioError',
                className: 'c-status ml-3',
                textContent: 'Please select Yes or No to proceed.'
            }));
            return false;
        }
    }else if(dataHref == 'Garbh_Sanskar_History'){
        let isChecked = false;
        let cardBody = null;

        const radios = document.querySelectorAll('input[name=radio-grabhFill]');

        radios.forEach(function(radio) {
            if (radio.checked) {
                isChecked = true;
            }
            if (cardBody === null) {
                cardBody = radio.closest('.card-body');
            }
        });
        var errorElement = document.getElementById('invFillRadioError');
        if (errorElement) {
            errorElement.remove();
        }
        if (!isChecked) {
            cardBody.append(Object.assign(document.createElement('span'), {
                id: 'invGrabhRadioError',
                className: 'c-status ml-3',
                textContent: 'Please select Yes or No to proceed.'
            }));
            return false;
        }
    }
    
    let currentActive = document.getElementById(dataHref);
    let nextTab = null;
    if (currentActive && currentActive.nextElementSibling) {
        nextTab = currentActive.nextElementSibling.getAttribute('id');
    }
    if (typeof nextTab !== 'undefined' || dataHref == 'Ayurvedic_Therapies' || formType.value == 8) {
        let container = document.getElementById(dataHref);
        let inputs = container.querySelectorAll('input');
        let textarea = container.querySelectorAll('textarea');
        let select = container.querySelectorAll('select');
        let fileInputs = container.querySelectorAll('input[type="file"]');
        let error = false;
        let formData = new FormData();
        let valueArray = [];
        inputs.forEach(function(value) {
            if (value.type == 'checkbox' || value.type == 'radio') {
                if (value.checked) {
                    valueArray.push(value.value);
                    formData.append(value.getAttribute('name'), value.value);
                }
            } else if (value.type !== 'file') {
                if (value.value.trim() == '' && value.hasAttribute('required')) {
                    error = true;
                    value.style.border = '1px solid #dc3545';
                } else {
                    formData.append(value.getAttribute('name'), value.value.trim());
                    value.style.border = '1px solid #dbdbdb';
                }
                valueArray.push(value.value);
            }
        })

        textarea.forEach(function(value) {
            valueArray.push(value.value);
            if (value.value.trim() == '' && value.hasAttribute('required')) {
                error = true;
                value.style.border = '1px solid #dc3545';
            } else {
                formData.append(value.getAttribute('name'), value.value.trim());
                value.style.border = '1px solid #dbdbdb';
            }
        })

        select.forEach(function(value) {
            valueArray.push(value.value);
            if (value.value.trim() == '' && value.hasAttribute('required')) {
                error = true;
                value.style.border = '1px solid #dc3545';
            } else {
                formData.append(value.getAttribute('name'), value.value.trim());
                value.style.border = '1px solid #dbdbdb';
            }
        })

        fileInputs.forEach(function(fileInput) {

            if ( fileInput.files.length > 0) {
                fileInput.parentElement.style.border = '1px solid #dbdbdb';
                formData.append(fileInput.getAttribute('name'), fileInput.files[0]);
            } else {
                if(fileInput.hasAttribute('required') && fileInput.getAttribute('data-val') == ''){
                    error = true;
                    fileInput.parentElement.style.border = '1px solid #dc3545';
                }else{
                    formData.append(fileInput.getAttribute('name'), fileInput.getAttribute('data-val'));
                }
            }
        });

        if (error) {
            activeTabContent(assessmentTab, currentActive.id);
            activeList(sideListing, `#${currentActive.id}`);
        }else{

            if(dataHref == 'Treatment'){
                let days       = formData.getAll('Days[]');
                let remarks    = formData.getAll('Remarks[]');
                let medicines  = formData.getAll('Medicine[]');
                let qtys       = formData.getAll('qty[]');
                let freq       = formData.getAll('Frequency[]');
                let dosage     = formData.getAll('Dosage[]');
                let checkMedicine = [];
                for (let i = 0; i < medicines.length; i++) {
                    if(medicines[i] != ''){
                        checkMedicine.push({
                            Days: days[i] ?? '',
                            Remarks: remarks[i] ?? '',
                            Medicine: medicines[i],
                            qty: qtys[i] ?? '',
                            Frequency: freq[i] ?? '',
                            Dosage: dosage[i] ?? ''
                        });
                    }
                }

                let errorMedicine = false;
                if (checkMedicine.length > 0) {
                    for (let i = 0; i < checkMedicine.length; i++) {
                        let item = checkMedicine[i];
                        if (item.Days === '' || item.qty === '' || item.Frequency === '' ||
                            item.Dosage === '' ) {
                            errorMedicine = true;
                            break;
                        }
                    }
                }

                if (errorMedicine) {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Please fill all fields of medicine."
                    });
                    return false;
                }
            }

            if (typeof nextTab !== 'undefined') {
                location.hash = nextTab;
            }
            formData.append('details[header]', dataHref);
            formData.append('details[uhid]', `<?= $_GET['uhid'] ?>`);
            formData.append('details[patient_id]', `<?= $_GET['patient_id'] ?>`);
            formData.append('details[aid]', `<?= $_GET['aid'] ?>`);

            if (!valueArray.filter(value => value.trim() !== "").length) {
                formData.append('details[fillup]', 0);
            }

            fetch(`<?= base_url('doctor/PatientInitialForm/save') ?>`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(resp => resp.json())
                .then(result => {
                    if (!result.status) {
                        Swal.fire({
                            title: "Error for tongue image.",
                            text: result.error,
                            icon: "error"
                        });
                        return false;
                    }
                })
                .catch(error => console.error('Error:', error));

            if (dataHref !== 'Ayurvedic_Therapies') {
                if (typeof nextTab !== 'undefined') {
                    back.setAttribute('data-href', nextTab);
                    this.setAttribute('data-href', nextTab);
                    activeTabContent(assessmentTab, nextTab);
                    activeList(sideListing, `#${nextTab}`);
                }
            }
            if (dataHref == 'Ayurvedic_Therapies' || formType.value == 8) {
                Swal.fire({
                    title: "Success",
                    text: "Initial Assessment Form is successfully submitted.",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        if("<?= _allSession('group_id')?>" == 8){
                             window.location.href = "<?= $_GET['back']; ?>";
                        }else{
                            window.location.href = "<?= $_GET['back']; ?>";
                        }
                    }
                });
                
            }
            if (valueArray.filter(value => value.trim() !== "").length) {
                document.querySelector(`a[href='#${dataHref}']`).lastElementChild.innerHTML =
                    `<i class="fa fa-check text-success" aria-hidden="true"></i>`;
            }

        }
    }
})

back.addEventListener('click', function() {
    let dataHref = this.getAttribute('data-href');
    let currentActive = document.getElementById(dataHref);
    let backTab = null;
    if (currentActive && currentActive.previousElementSibling) {
        backTab = currentActive.previousElementSibling.getAttribute('id');
    }
    if(backTab == 'formType'){
        backTab = 'Nutritional_Assessment_Form';
    }
    if (typeof backTab !== 'undefined') {
        location.hash = backTab;
        this.setAttribute('data-href', backTab);
        saveNdNext.setAttribute('data-href', backTab);
        activeTabContent(assessmentTab, backTab);
        activeList(sideListing, `#${backTab}`);
    }
})

sideListing.forEach(function(value) {
    value.addEventListener('click', function(event) {
        event.preventDefault();
        let hrefId =  event.target.getAttribute('href')
        hrefId = hrefId.replace('#', '')
        activeTabContent(assessmentTab, hrefId);
        activeList(sideListing, event.target.getAttribute('href'));
    })
})

const activeTabContent = (assessmentTab, activeTab) => {
    assessmentTab.forEach(function(value) {
        if (value.getAttribute('id') == activeTab) {
            value.classList.add('d-block');
            value.classList.remove('d-none');
        } else {
            value.classList.add('d-none');
            value.classList.remove('d-block');
        }
    })
}

const activeList = (sideListing, activeTab) => {
    let activeProgress = Object.keys(JSON.parse(stepsName)).indexOf(activeTab.replace('#', ''));
    sideListing.forEach(function(value) {
        if (activeTab == '#Nutritional_Assessment_Form') {
            back.classList.add('d-none');
        } else {
            back.classList.remove('d-none');
        }
        if (value.getAttribute('href') == activeTab) {
            value.classList.add('active');
        } else {
            value.classList.remove('active');
        }
    })
    steps.innerHTML = (activeProgress + 1);
    let wProgress = (`<?= $progressWidth ?>` * (activeProgress + 1));
    progressLine.style.setProperty('--progress-width', wProgress + '%');
}





document.addEventListener('change', function(event) {
    if (event.target.matches('#investigateRequired input[type=checkbox]')) {
        let childClass = event.target.id;
        let childCheckboxes = document.querySelectorAll(`.${childClass}`);

        if (event.target.checked) {
            event.target.setAttribute('checked', 'checked');
            childCheckboxes.forEach(function(child) {
                child.setAttribute('checked', 'checked');
            });
        } else {
            event.target.removeAttribute('checked');
            childCheckboxes.forEach(function(child) {
                child.removeAttribute('checked');
            });
        }
    }
});

let addMoreTr = document.querySelectorAll('.addMoreTr');

if (addMoreTr) {
    addMoreTr.forEach(function(value) {
        value.addEventListener('click', function() {
            let cloning = this.parentElement.firstElementChild;
            let htmlClone = document.importNode(cloning, true);
            let sectionName = null;
            if (this.parentElement) {
                sectionName = this.parentElement.getAttribute('id');
            }
            htmlClone.querySelectorAll('label').forEach(value => value.remove());

            htmlClone.querySelectorAll('input').forEach(value => value.value = '');
            htmlClone.querySelectorAll('textarea').forEach(function(value) {
                value.value = '';
            });
            let number = Math.random() * 10000000;
            
            htmlClone.querySelectorAll('select').forEach(function(select) {
                if (sectionName == 'medicineSection') {
                    if (select.classList.contains('selectToolDropdown')) {
                        let id = 'paid_medicine_id_' + number.toString().replace('.', '_');
                        let createSelectOption = document.createElement('select');
                        createSelectOption.id = id;
                        createSelectOption.classList.add(id, 'initSelect2');
                        createSelectOption.setAttribute('name', 'Medicine[]');
                        createSelectOption.setAttribute('onchange', 'addQtyByProduct(this)');
                        let options = Array.from(select.querySelectorAll("option[value]"));
                        createSelectOption.add(new Option('--Select--'));
                        let groups = {}
                        for (let option of options) {
                            let labelType = option.getAttribute('labeltype')
                            if (labelType !== null) {
                                option.removeAttribute('data-select2-id');
                                if (!groups[labelType]) {
                                    groups[labelType] = document.createElement("optgroup");
                                    groups[labelType].label = labelType;
                                    createSelectOption.appendChild(groups[labelType]);
                                }
                                groups[labelType].appendChild(option);
                            }
                        }
                        let container = select.parentElement;
                        select.parentElement.innerHTML = '';
                        container.append(createSelectOption);
                        $(createSelectOption).select2();
                        container.nextElementSibling.firstElementChild.innerHTML =
                        '<option value="">--Select--</option>';
                    }
                }else if(sectionName == 'panchkarmaSection'){
                    if (select.classList.contains('selectToolDropdown')){
                        let id = 'paid_panchkarma_id_' + number.toString().replace('.', '_');
                        let createSelectOption = document.createElement('select');
                        createSelectOption.id = id;
                        createSelectOption.classList.add(id, 'initTherapySelect2');
                        createSelectOption.setAttribute('name', 'Therapy[]');
                        createSelectOption.setAttribute('onchange', 'checkTherapy(this)');
                        let options = Array.from(select.querySelectorAll("option[value]"));
                        let option = {}
                        for (let option of options) {
                            option.removeAttribute('data-select2-id');
                            createSelectOption.appendChild(option);
                        }
                        let container = select.parentElement;
                        select.parentElement.innerHTML = '';
                        container.append(createSelectOption);
                        $(createSelectOption).val(null).select2();
                    }
                }else {
                    select.selectedIndex = 0
                }
            });

            if (htmlClone.querySelector('.trash-col') == null) {
                let trash = document.createElement('div');
                trash.classList.add('trash-col', 'bg-danger', 'p-1', 'removeClone', 'rounded-right');
                trash.innerHTML = `<i class="fa fa-trash  text-light" aria-hidden="true"></i>`;
                let lastDiv = htmlClone.querySelector('div:last-of-type');
                lastDiv.classList.add('d-flex');
                lastDiv.append(trash);
            }
            this.previousElementSibling.after(htmlClone);
        })
    });
}


document.addEventListener('click', function(event) {
    let removeClone = event.target.closest('.removeClone');
    if (removeClone) {
        removeClone.parentElement.parentElement.remove();
    }
});

const checkTherapy = (event) => {
    let currentId = event.id;
    let selected = event.options.selectedIndex;
    let selectMedicine = event.options[selected].value;
    if (selected > 0) {
        let initSelect2 = document.querySelectorAll('.initTherapySelect2');
        for (let i = 0; i < (initSelect2.length); i++) {
            if (currentId !== initSelect2[i].id && initSelect2[i].value == selectMedicine) {
                $(event).val(null);
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Medicine already exist."
                });
                $(event).val(null).trigger('change');
                return false;
            }
        }
    }
}

const addQtyByProduct = (event) => {
    let currentId = event.id;
    let selected = event.options.selectedIndex;
    let selectMedicine = event.options[selected].value;
    if (selected > 0) {

        let initSelect2 = document.querySelectorAll('.initSelect2');

        for (let i = 0; i < (initSelect2.length); i++) {
            if (currentId !== initSelect2[i].id && initSelect2[i].value == selectMedicine) {
                $(event).val(null);
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Therapy already exist."
                });
                $(event).val(null).trigger('change');
                return false;
            }
        }

        if (typeof event.options[selected] !== 'undefined') {
            let qty = event.options[selected].getAttribute('qty');
            let select = event.parentElement.nextElementSibling.querySelector('select');
            select.innerHTML = '';
            if (qty > 15) {
                qty = 15
            }
            var optSelect = document.createElement('option');
            optSelect.value = '';
            optSelect.innerHTML = '--Select--';
            select.appendChild(optSelect);

            for (let i = 1; i <= qty; i++) {
                var opt = document.createElement('option');
                opt.value = i;
                opt.innerHTML = i;
                select.appendChild(opt);
            }
        }
    }
}

if (typeof activeTab[1] !== 'undefined') {
    saveNdNext.setAttribute('data-href', activeTab[1])
    back.setAttribute('data-href', activeTab[1])
    activeTabContent(assessmentTab, activeTab[1]);
    activeList(sideListing, `#${activeTab[1]}`);
} else {
    var activeNotSavedTab = 'Nutritional_Assessment_Form';
    if (fullFill) {
        let fullvaluekeys = JSON.parse(fullFill);
        let stepsKeys = Object.keys(JSON.parse(stepsName));

        let notSavedTab = stepsKeys.find(value => !fullvaluekeys.includes(value));
        if (notSavedTab) {
            activeNotSavedTab = notSavedTab;
        }
    }
    saveNdNext.setAttribute('data-href', activeNotSavedTab)
    back.setAttribute('data-href', activeNotSavedTab)
    activeTabContent(assessmentTab, activeNotSavedTab);
    activeList(sideListing, `#${activeNotSavedTab}`);
}

function isNumber(evt, lessThen = '') {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    if (lessThen !== '' && lessThen < evt.target.value) {
        evt.target.value = '';
    }
    return true;
}

document.addEventListener('change', function(event) {
    if (event.target.classList.contains('multicheck')) {
        let parent = event.target.closest('.investigation-form-group');
        if (parent) {
            let checkboxes = parent.querySelectorAll(
                '.investigation-form-group-child label input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = event.target.checked;
            });
        }
    }
});


let toggleIcon = document.querySelectorAll('.toggleIcon');
if (toggleIcon) {
    toggleIcon.forEach(function(value) {
        value.addEventListener('click', function() {
            if (value.firstElementChild) {
                value.firstElementChild.classList.toggle('rotate-down');
            }
            let container = value.parentElement.nextElementSibling;
            container.classList.toggle('d-none')
            container.classList.toggle('show')
        })
    })
}

let radioOptions = document.querySelectorAll('.radioOptions');
if (radioOptions) {
    radioOptions.forEach(function(value) {
        value.addEventListener('change', function() {
            if (value.value == 'Other:') {
                value.parentElement.lastElementChild.removeAttribute('readonly');
            } else {
                value.parentElement.lastElementChild.setAttribute('readonly', 'readonly');
            }
        })
    });
}

document.querySelectorAll('.no-paste').forEach(input => {
    input.addEventListener('paste', (event) => {
        event.preventDefault();
    });
});

document.querySelectorAll('input[name=radio-invFill]').forEach(function(radioInvFill) {
  radioInvFill.addEventListener('change', function(e) {
    if (e.target.value === 'yes') {
      document.querySelector('#investigateListRow').classList.remove('d-none');
    } else if (e.target.value === 'no') {
      document.querySelector('#investigateListRow').classList.add('d-none');
    }
    let invFillRadioError = document.querySelector('#invFillRadioError');
    if(invFillRadioError){
        invFillRadioError.remove();
    }
  });
});

document.querySelectorAll('input[name=radio-grabhFill]').forEach(function(radioInvFill) {
  radioInvFill.addEventListener('change', function(e) {
    if (e.target.value === 'yes') {
      document.querySelector('#grabhListRow').classList.remove('d-none');
    } else if (e.target.value === 'no') {
      document.querySelector('#grabhListRow').classList.add('d-none');
    }
    let invFillRadioError = document.querySelector('#invGrabhRadioError');
    if(invFillRadioError){
        invFillRadioError.remove();
    }
  });
});
</script>