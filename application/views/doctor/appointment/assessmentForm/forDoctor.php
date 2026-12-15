
<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);


function singleFields($initialAllRecords, $columnName, $title = ""){

    if( $initialAllRecords ){
        $column = array_column($initialAllRecords,$columnName); 
        $doctorFillup = array_column($initialAllRecords,'doctor_fillup'); 
        $data = [];
        foreach($column as $key =>  $value){
            if( $doctorFillup[$key] ){
                $data['visitTime'][$key] = ($key + 1) . " Visit Detail";
                $data['value'][$key] = (!empty($value))?$value:'N/A';
            }
        }
        if( $data ){
            // <div class='card-title'>{$title}</div>
            $list = "<div class='init-list card mb-0' style='-webkit-box-shadow: none; box-shadow: none;'>
                        
                        <table class='table'>";
                if( $data['visitTime'] ){
                    $list .= "<thead>";
                    foreach($data['visitTime'] as  $valueTh){
                        $list .= "<th>{$valueTh}</th>";
                    }
                    $list .= "</thead>";
                }
                if( $data['value'] ){
                    $list .= "<tbody>";
                    foreach($data['value'] as $valueTd){
                        $valueTd = ucfirst($valueTd);
                        $list .= "<td>{$valueTd}</td>";
                    }
                    $list .= "</tbody>";
                }
            $list .= "</table></div>";
            return $list;
        }
        

    }
    
}

function arrayFields($initialAllRecords, $columnName, $title = "", $isChecked = '' , $recpCheck = 0){
    $list = "";
    if( $initialAllRecords ){
        $column = array_column($initialAllRecords,$columnName); 
        $doctorFillup = array_column($initialAllRecords,'doctor_fillup');
        if( $column ){
            $data = [];
            foreach($column as $key => $value){
                if( $doctorFillup[$key] || $recpCheck ){
                    $visit = $key + 1;
                    $data[$key]['visit'] = "{$visit} Visit Details";
                    if( $value ){
                        $arrayValue = json_decode($value);       
                            if( $arrayValue ){
                                foreach($arrayValue as $arrayKey => $arrayValue){
                                    $arrayKey = ucwords(str_replace('_'," ",$arrayKey));
                                        if( is_array($arrayValue) ){
                                            $arrayValue = implode('<br /> ',$arrayValue);
                                        }
                                        if( $isChecked == 'check' ){
                                            $arrayValue = '<i class="fa fa-check" aria-hidden="true"></i>';
                                        }
                                    $data[$key]['details']['key'][] = $arrayKey;
                                    $data[$key]['details']['value'][] = $arrayValue;
                                }
                             }
                    }
                }
            }
            if( isset($data) && !empty($data) ){
                $multipalStyle = [ 'history_of_illness', 'patient_full_history', 'surgical_procidure_history', 'past_medical_history', 'medication_history', 'previous_hospitalisation'];
                $classes = 'init-list card mb-3';
                if( in_array($columnName, $multipalStyle)){
                    $classes = 'init-list';
                }
                $list = "<div class='{$classes} mt-0' style='box-shadow: rgba(0, 0, 0, 0.15) 0px 2.5px 0px;'>";
                $list .= "<div class='accordion_head parentAccordionHead'>{$title}<span class='plusminus'>+</span></div>";
                $list .= "<div class='accordion_body' style='display: none;'>";
                //$list .= "<div class='card-title'>{$title}</div>";
                foreach($data as $key => $value ){
                    $list .= "<div class='accordion_head childAccordionHead'>{$value['visit']}<span class='plusminus'>+</span></div>";
                    $list .= "<div class='accordion_body pl-2 pr-2' style='display: none;'>";
                    if( $columnName != 'investigation' ){
                        $list .= "<table class='table'>";
                        if( isset($value['details']) && $value['details'] ){
                                if( $value['details']['key'] ){
                                    if(array_filter($value['details']['value'])){
                                        $list .= "<thead>";
                                        foreach( $value['details']['key'] as $keyTr => $valueTr ){
                                            if(ctype_digit($valueTr)){
                                                $valueTr = $valueTr + 1;
                                            }
                                            $list .= "<th>{$valueTr}</th>";
                                        }
                                        $list .= "</thead>";
                                    }else{
                                        $list .= "<thead><th>N/A</th></thead>";
                                    }
                                    
                                }
                                if( $value['details']['value'] ){
                                    $list .= "<tbody>";
                                    if(array_filter($value['details']['value'])){
                                        foreach( $value['details']['key'] as $keyTd => $valueTd ){
                                            $v = (isset($value['details']['value'][$keyTd]) && !empty($value['details']['value'][$keyTd]) )?$value['details']['value'][$keyTd]:'N/A';
                                            if(is_string($v)){
                                                $v = ucfirst(str_replace("_"," ",$v));
                                                $list .= "<td>{$v}</td>";
                                            }
                                        }
                                    }
                                    
                                    $list .= "</tbody>";
                                }
                        }else{
                            $list .= "<thead><th>N/A</th></thead>";
                        }
                    }
                    
                    $list .= "</table>";

                    $list .= investigationRequired($initialAllRecords, $key,$columnName);
                    $list .= "</div>";
                }
                $list .= '</div>';
                $list .= '</div>';
            }
            return $list;
            
        }
        
    }
    
}

function investigationRequired($initialAllRecords, $key, $columnName){
        $html = '';
        if( $columnName == 'investigation' ){
            $investigationRequired = array_column($initialAllRecords,'investigation_required');
            if( isset($investigationRequired[$key]) ){
                $investigationRequired = json_decode($investigationRequired[$key], true);
                if( $investigationRequired ){
                    $investigationRequired = array_chunk($investigationRequired, 5, true);
                    foreach($investigationRequired as $key => $value){
                        $html .= '<table class="table  table-bordered text-on-top">';
                            $html .= '<thead>';
                            foreach(array_keys($value) as $childValue){
                                $html .= "<th style='width:20%;' >".str_replace(['_'],[' '],$childValue)."</th>";
                            }
                            $html .= '</thead>';
                            $html .= '<tbody>';
                                $html .= '<tr>';
                                foreach($value as $childValue){
                                    $html .= '<td><ul>';
                                    foreach($childValue as $subChildKey => $subChildValue){
                                        if( is_array($subChildValue) ){
                                            $subChildKey = str_replace(['_'],[' '],$subChildKey);
                                            $html .= "<li><i class='fa fa-circle '></i>{$subChildKey}";
                                                $html .= "<ul class='ml-4'>";
                                                    if( isset($subChildValue['child']) ){
                                                        foreach($subChildValue['child'] as $lastKey => $lastValue){
                                                            $html .= "<li><i class='fa fa-circle-o'></i>{$lastValue}</li>";
                                                        }
                                                    }
                                                $html .= "</ul>";
                                            $html .=  "</li>";
                                        }else{
                                            $html .= "<li><i class='fa fa-circle'></i>{$subChildValue}</li>";
                                        }
                                    }
                                    $html .= '</ul></td>';
                                }
                            $html .= '</tr>';
                            $html .= '</tbody>';
                        $html .= '</table>';
                    }
                }
            }
        }
        return $html;

    
}

function multipleJsonRecordss($jsonEncode){
    $data = [];
    $jsonDecode = json_decode($jsonEncode);
    if( $jsonDecode ){
        foreach($jsonDecode as $key => $value  ){
            if( is_array($value) ){
                foreach($value as $childKey => $childValue){
                    if( $childValue ){
                        $data[$childKey][$key] =  $childValue;
                    }
                }
            }
        }
        $data = array_filter($data);
    }
    return $data;
}

function isCheckBoxCheckeds($key, $value){
    if( isset($value[$key]) &&  $value[$key] ){
        return 'checked';
    }
}

function inArrayCheckBoxChecked($value, $array){
    if( is_array($array) &&  in_array($value, $array) ){
        return 'checked';
    }
}

function tableThead($thead){
    $tr = '<thead>';
    if( $thead ){
        foreach($thead as $value){
            $tr .= "<th>{$value}</th>";
        }
    }
    return $tr .= '<thead>';
}

$visitDate = array_column($initialAllRecords,'created_at');

?>




<div id="tab1" class="tab active">

    <?php include(__DIR__.'/forReception.php'); 
         if( !in_array($this->session->userdata('group_id'), [8, 13] ) ){ ?>
        <div>
            <?php 
                if( !empty($initialPatientRecord->last_ids) ){
                    $lastIds = json_decode($initialPatientRecord->last_ids);
                    if( isset($lastIds->panchkarmaLastId) && $lastIds->panchkarmaLastId  ){
                        foreach($lastIds->panchkarmaLastId as $value){
                            echo "<input type='hidden' name='panchkarmaLastIds[]' value='{$value}' >";
                        }
                    }
                    if( isset($lastIds->treatmentLastId) && $lastIds->treatmentLastId  ){
                        foreach($lastIds->treatmentLastId as $value){
                            echo "<input type='hidden' name='treatmentLastIds[]' value='{$value}' >";
                        }
                    }
                }
                
            ?>
            <h5>For Doctor</h5>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords,'tongue', 'Tongue(जीभ)') ?>
                <?php $tongue = (isset($initialPatientRecord->tongue))?json_decode($initialPatientRecord->tongue, true):''; ?>
                <div class='p-3'>
                    <label for="tongue" class="control-label">Tongue(जीभ) </label>
                    <div style="margin-bottom: 10px;">
                        <img src='<?= base_url('images/normal-tongue.png') ?>' style='width: 100px;' />
                    </div>
                    <table width="100%" class="table">
                        <?= tableThead(['S.No.', 'Features', "Remarks<span class='text-danger'>*</span>"]) ?>
                        <tbody>
                        <?php 
                            $tongueList = [ 'color_of_coating', 'swelling', 'ulcers', 'coating_thickness', 
                                            'shape',  'texture', 'saliva','sublingual_vein', 'red_dot_tongue' ];
                            foreach($tongueList as $key =>  $value){
                                $saveValues = $tongue[$value]??'';
                                $key = $key + 1;
                                $name = ucwords(str_replace('_', ' ', $value));
                                $tr = "<tr>";
                                $tr .= "<td>{$key}</td>";
                                $tr .= "<td>{$name}</td>";
                                $tr .= "<td><textarea class='form-control' required name='tongue[{$value}]'>{$saveValues}</textarea>  </td>";
                                $tr .= "</tr>";
                                echo $tr;
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'naadi' , 'Naadi(नाडी)'); ?>
                <div class='p-3'>
                    <label for="naadi" class="col-md-8 ">Pulse(नाडी)</label>
                    <table width="100%" class="table">
                        <?= tableThead(["Vaat<span class='text-danger'>*</span>", 'Pitta<span class="text-danger">*</span>', 'Kapha<span class="text-danger">*</span>']) ?>
                        <tbody>
                            <tr>
                                <?php
                                    $naadi = (isset($initialPatientRecord->naadi))?json_decode($initialPatientRecord->naadi):'';
                                ?>
                                <td> 
                                    <input type="text" required name="naadi[vata]" size="15" value="<?= $naadi->vata??'' ?>" class="form-control" >
                                </td>
                                <td> 
                                    <input type="text" required name="naadi[pitta]" size="15" value="<?= $naadi->pitta??'' ?>" class="form-control" >
                                </td>
                                <td> 
                                    <input type="text" required name="naadi[kapha]" size="15" value="<?= $naadi->kapha??'' ?>" class="form-control" >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group background-design">
                <?= singleFields($initialAllRecords,'eye', 'Eyes(आँख)') ?>
                <div class='p-3'>
                    <label for="eyes" class="control-label">Eyes(आँख)<span class="text-danger">*</span></label>
                    <input type="text" required name="eye" size="15" class="form-control" value="<?= $initialPatientRecord->eye??'' ?>" style="width: 50% !important" >
                </div>
            </div>
            <div class="form-group background-design">
            <?= singleFields($initialAllRecords,'nail', 'Nail(नाखून)') ?>
                <div class="p-3">
                    <label for="nail" class="control-label">Nails(नाखून)<span class="text-danger">*</span></label>
                    <input type="text" required name="nail" size="15" class="form-control" value='<?= $initialPatientRecord->nail??'' ?>' style="width: 50% !important"  >
                </div>
            </div>
            <div class="form-group background-design">
                <h5 style="padding: 13px 0px 0px 13px;">Patient's Full History<span class="text-danger">*</span></h5>
                <?= arrayFields($initialAllRecords, 'patient_full_history' , 'Chief Complaints (मुख्य शिकायतें)'); ?>
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2' >
                    <p class='mb-2'>Chief Complaints (मुख्य शिकायतें)<span class="text-danger">*</span></p>
                    <table class='table mb-1'>
                    <?= tableThead(['Symptoms(लक्षण)<span class="text-danger">*</span>', 'Duration(अवधि)<span class="text-danger">*</span>', 'Initial Scoring(प्रारंभिक स्कोरिंग)<span class="text-danger">*</span>', 'Improvement Scoring(सुधार स्कोरिंग)<span class="text-danger">*</span>']) ?>
                        <tbody>
                        <?php 
                            $patient_full_history = (isset($initialPatientRecord->patient_full_history))?multipleJsonRecords($initialPatientRecord->patient_full_history):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td><input type="text" required name="patient_full_history[symptoms][]" class="form-control" id="" value="<?= $patient_full_history[$x]['symptoms']??'' ?>"/></td>
                                    <td><input type="text" required name="patient_full_history[duration][]" class="form-control" id="" value="<?= $patient_full_history[$x]['duration']??'' ?>"/></td>
                                    <td><input type="text" required name="patient_full_history[initial_score][]" class="form-control" id="" value="<?= $patient_full_history[$x]['initial_score']??'' ?>"/></td>                              
                                    <td><input type="text" required name="patient_full_history[improvement][]" class="form-control" id="" value="<?= $patient_full_history[$x]['improvement']??'' ?>"/></td>
                                </tr>
                            <?php
                            $x++;
                            } while ($x < count($patient_full_history)); 
                        ?>     
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>

                <!--  HISTORY OF PAST  -->
                <?= arrayFields($initialAllRecords, 'history_of_illness', 'History of Present illness (वर्तमान बीमारी का इतिहास)'); ?>           
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2' >
                    <p class='mb-2'>History of Present illness (वर्तमान बीमारी का इतिहास)</p>
                    <table class="table mb-1">
                        <thead>
                            <th>Diagnosis(निदान)<span class="text-danger">*</span></th>
                            <th>Disease(बीमारी)<span class="text-danger">*</span></th>
                            <th>Treatment / Pathy / Indication (उपचार / पैथी / संकेत)<span class="text-danger">*</span></th>   
                        </thead>
                        <tbody>
                        <?php 
                            $historyOfIllness = (isset($initialPatientRecord->history_of_illness))?multipleJsonRecords($initialPatientRecord->history_of_illness):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td><input type="text" required name="history_of_illness[diagnosis][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['diagnosis']??'' ?>"/></td>
                                    <td><input type="text" required name="history_of_illness[disease][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['disease']??'' ?>"/></td>
                                    <td><input type="text" required name="history_of_illness[treatment][]" class="form-control" id="" value="<?= $historyOfIllness[$x]['treatment']??'' ?>"/></td>
                                    
                                </tr>
                            <?php
                            $x++;
                            } while ($x < count($historyOfIllness)); 
                        ?>            
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>

                <!-- past medical history -->

                <!-- Past Medical History -->
                <?= arrayFields($initialAllRecords, 'past_medical_history', 'Past Medical History (पिछला मेडिकल इतिहास)'); ?>    
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2' >
                    <p class='mb-2'>Past Medical History (पिछला मेडिकल इतिहास)</p>
                    <table class="table mb-1">
                        <thead>
                            <th>When?<span class="text-danger">*</span></th>
                            <th>What?<span class="text-danger">*</span></th>
                            <th>Medication?<span class="text-danger">*</span></th>
                            <th>Compliance?<span class="text-danger">*</span></th>
                            <th>Controlled?<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                        <?php 
                            $past_medical_history = (isset($initialPatientRecord->past_medical_history))?multipleJsonRecords($initialPatientRecord->past_medical_history):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td><input type="text" required name="past_medical_history[when][]" class="form-control" id="" size="15" value="<?= $past_medical_history[$x]['when']??'' ?>"/></td>

                                    <td><input type="text" required name="past_medical_history[what][]" class="form-control" id="" size="15" value="<?= $past_medical_history[$x]['what']??'' ?>"/></td>

                                    <td><input type="text" required name="past_medical_history[medication][]" class="form-control" id="" value="<?= $past_medical_history[$x]['medication']??'' ?>"/></td>

                                    <td><input type="text" required name="past_medical_history[compliance][]" class="form-control" id="" value="<?= $past_medical_history[$x]['compliance']??'' ?>"/></td>
                                    
                                    <td><input type="text" required name="past_medical_history[controlled][]" class="form-control" id="" value="<?= $past_medical_history[$x]['controlled']??'' ?>"/></td>

                                    
                                </tr>
                            <?php
                            $x++;
                            } while ($x < count($past_medical_history)); 
                        ?>            
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>

                <?= arrayFields($initialAllRecords, 'surgical_procidure_history', 'Surgeries History (सर्जरी का इतिहास)'); ?>
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2'>
                    <p class='mb-2'>Surgeries</p>
                    <table class="table mb-1">
                        <thead>
                            <th>Surgeries<span class="text-danger">*</span></th>
                            <th>When?<span class="text-danger">*</span></th>
                            <th>Why?<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                            <?php 
                                $surgicalProcidureHistory = (isset($initialPatientRecord->surgical_procidure_history))?multipleJsonRecords($initialPatientRecord->surgical_procidure_history, true):[];
                                $x = 0;
                                do { ?>
                                    <tr>
                                        <td><input type="text" required name="surgical_procidure_history[Surgeries][]" value="<?= $surgicalProcidureHistory[$x]['Surgeries']??'' ?>" class="form-control" id="" /></td>
                                        <td><input type="text" required name="surgical_procidure_history[when][]" value="<?= $surgicalProcidureHistory[$x]['when']??'' ?>" class="form-control" id="" /></td>
                                        <td><input type="text" required name="surgical_procidure_history[why][]" value="<?= $surgicalProcidureHistory[$x]['why']??'' ?>" class="form-control" id="" /></td>
                                    </tr> 
                                <?php
                                $x++;
                                } while ($x < count($surgicalProcidureHistory)); ?>
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>

                <?= arrayFields($initialAllRecords, 'allergies_procidure_history', 'Allergies (एलर्जी)'); ?>
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2'>
                    <p class='mb-2'>Allergies</p>
                    <table class="table mb-1">
                        <thead>
                            <th>Allergies<span class="text-danger">*</span></th>
                            <th>When?<span class="text-danger">*</span></th>
                            <th>Why?<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                            <?php 
                                $allergiesProcidureHistory = (isset($initialPatientRecord->allergies_procidure_history))?multipleJsonRecords($initialPatientRecord->allergies_procidure_history, true):[];
                                $x = 0;
                                do { ?>
                                    <tr>
                                        <td><input type="text" required name="allergies_procidure_history[allergies][]" value="<?= $allergiesProcidureHistory[$x]['allergies/Surgeries']??'' ?>" class="form-control" id="" /></td>
                                        <td><input type="text" required name="allergies_procidure_history[when][]" value="<?= $allergiesProcidureHistory[$x]['when']??'' ?>" class="form-control" id="" /></td>
                                        <td><input type="text" required name="allergies_procidure_history[why][]" value="<?= $allergiesProcidureHistory[$x]['why']??'' ?>" class="form-control" id="" /></td>
                                    </tr> 
                                <?php
                                $x++;
                                } while ($x < count($allergiesProcidureHistory)); ?>
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>
                
                <!-- Medication History -->
                <?= arrayFields($initialAllRecords, 'medication_history', 'Medication History (दवा का इतिहास)'); ?>    
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2' >
                    <p class='mb-2'>Medication History (दवा का इतिहास)</p>
                    <table class="table mb-1">
                        <thead>
                            <th>Routine Medication<span class="text-danger">*</span></th>
                            <th>Dosage<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                        <?php 
                            $medication_history = (isset($initialPatientRecord->medication_history))?multipleJsonRecords($initialPatientRecord->medication_history):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td><input type="text" required name="medication_history[Routine_Medication][]" class="form-control" id="" size="15" value="<?= $medication_history[$x]['Routine_Medication']??'' ?>"/></td>
                                    <td><input type="text" required name="medication_history[Dosage][]" class="form-control" id="" size="15" value="<?= $medication_history[$x]['Dosage']??'' ?>"/></td>
                                </tr>
                            <?php
                            $x++;
                            } while ($x < count($medication_history)); 
                        ?>            
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>
                
                <!-- previous hospital -->
                <?= arrayFields($initialAllRecords, 'previous_hospitalisation', 'Previous Hospitalisation (पिछला अस्पताल में भर्ती)'); ?>
                <div style = 'border-bottom: 1px solid #c7c7c7;' class='p-2' >
                    <p class='mb-2'>Previous Hospitalisation (पिछला अस्पताल में भर्ती)</p>
                    <table class="table mb-1">
                        <thead>
                            <th>Any trauma (कोई आघात)<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                            <?php 
                                $previous_hospitalisation = (isset($initialPatientRecord->previous_hospitalisation))?json_decode($initialPatientRecord->previous_hospitalisation):[];
                                $x = 0;
                                do { ?>
                                    <tr>
                                        <td><input type="text" required name="previous_hospitalisation[]" value="<?= $previous_hospitalisation[$x]??'' ?>" class="form-control" id="" /></td>
                                    </tr> 
                                <?php
                                $x++;
                                } while ($x < count($previous_hospitalisation)); ?>
                        </tbody>
                    </table>
                    <input type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>
                

            </div>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords,'dharn', 'धरण/कोडी') ?>
                <?php $dharn = (isset($initialPatientRecord->dharn) && $initialPatientRecord->dharn )?json_decode(($initialPatientRecord->dharn)):''; ?>
                
                <div class="row p-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="col-md-6 control-label">धरण/कोडी:<span class="text-danger">*</span></label>
                            <select required name="dharn[dharn]" id="" class="form-control" >
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($dharn->dharn??'') == 'Yes')? 'selected':'' ?> >Yes</option>
                                <option value="No"  <?= (($dharn->dharn??'') == 'No')? 'selected':'' ?>>No</option>
                                <option value="N/A"  <?= (($dharn->dharn??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="col-md-6 control-label">Duration: </label>
                            <input required name="dharn[Duration]" id="dharnDuration" class="form-control mt-0" value="<?= $dharn->Duration??'' ?>"  />
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'gynaec_history', 'Gynaec/OBS History'); ?>
                <?php 
                    $gynaecHistory = (isset($initialPatientRecord->gynaec_history))?multipleJsonRecords($initialPatientRecord->gynaec_history):[];
                ?>
                <div class='p-3'>
                    <p>Gynaec/OBS History(स्त्री रोग/ओबीएस इतिहास)</p>
                    <table id="gyanaeadd" width="100%" class="table">
                        <thead>
                            <th class='text-center'>Gynaec<span class="text-danger">*</span></th>
                            <th class='text-center'>OBS History<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <table width="50%" class="table table-bordered">
                                        <thead>
                                            <th>Menstruation cycle<span class="text-danger">*</span></th>
                                            <th>Discharge<span class="text-danger">*</span></th>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $x = 0;
                                                do { ?>
                                                    <tr>
                                                        <td>
                                                            <textarea required name="gynaec_history[Menstruation_cycle][]" class="form-control" ><?= $gynaecHistory[$x]['Menstruation_cycle']??'' ?></textarea> 
                                                        </td>
                                                        <td>
                                                            <textarea required name="gynaec_history[Discharge][]" class="form-control" ><?=                                                    $gynaecHistory[$x]['Discharge']??'' ?></textarea>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                $x++;
                                            } while ($x < count($gynaecHistory)); 
                                            ?>
                                        </tbody>
                                    </table>
                                </td>
                                <td>
                                    <table width="50%" class="table table-bordered">
                                        <thead>
                                            <th>Miscarriage<span class="text-danger">*</span></th>
                                            <th>Conception<span class="text-danger">*</span></th>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $x = 0;
                                                do { ?>
                                                    <tr>
                                                        <td>
                                                            <textarea required name="gynaec_history[Miscarriage_][]" class="form-control" ><?= $gynaecHistory[$x]['Miscarriage_']??'' ?></textarea> 
                                                        </td>
                                                        <td>
                                                            <textarea required name="gynaec_history[Conception][]" class="form-control" ><?=                                                    $gynaecHistory[$x]['Conception']??'' ?></textarea>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                $x++;
                                            } while ($x < count($gynaecHistory)); 
                                            ?>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            
                            
                        </tbody>
                    </table>
                    <!-- <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/> -->
                </div>
            </div>

            <div class="form-group background-design">
                <?php 
                    $garbh_sanskar = array_column($initialAllRecords,'garbh_sanskar');
                    
                    if($garbh_sanskar){
                        $list = "<div class='init-list mt-0' style='box-shadow: rgba(0, 0, 0, 0.15) 0px 2.5px 0px;'>";
                        $list .= "<div class='accordion_head parentAccordionHead'>Garbh Sanskar History (गर्भ संस्कार इतिहास)<span class='plusminus'>+</span></div>";
                        $list .= "<div class='accordion_body' style='display: none;'>";
                        foreach ($garbh_sanskar as $key => $sanskar){
                            $sanskar = json_decode($sanskar, true);
                            $visit = ($key + 1) . " Visit (". date('d-m-Y', strtotime($visitDate[$key])) .' )';
                            $list .= "<div class='accordion_head childAccordionHead'>{$visit}<span class='plusminus'>+</span></div>";
                            $list .= "<div class='accordion_body pl-2 pr-2' style='display: none;'>";
                            if( $sanskar ){
                                $totalCol = round(count($sanskar)/25);
                                $list .=  '<div class="table-responsive">';
                                $list .= "<table class='table'>";
                                $arrayFilter = array_filter($sanskar);
                                if( $arrayFilter ){
                                    foreach (array_chunk($sanskar,$totalCol, true) as $key2 => $sanskar2){
                                        $theadArray = array_keys($sanskar2);
                                        $list .= "<tr style='1px solid #000;'>";
                                        foreach ($theadArray as $key2 => $value2){
                                            $keyName = $value2;
                                            $sanskar2[$keyName] = (!empty($sanskar2[$keyName]))?$sanskar2[$keyName]:'';
                                            $value2 = str_replace(['_', 'bracketStart', 'bracketClose'],[' ','(',')'], $value2);
                                            if($sanskar2[$keyName]){
                                                $list .= "<td>{$value2}</td>";
                                                $list .= "<td>:</td>";
                                                $list .= "<td style=''>{$sanskar2[$keyName]}</td>";
                                            }
                                        }
                                        $list .= "</tr>";
                                        
                                    }
                                }else{
                                    $list .= "<tr style='1px solid #000;'>";
                                    $list .= "<td>N/A</td>";
                                    $list .= "</tr>";
                                }
                                $list .= "</table>";
                                $list .= "</div>";
                            }
                            $list .= "</div>";            
                        }
                        $list .= "</div>";
                        
                        echo $list;
                    }

                    
                
                ?>
                <div class="p-2">
                    <label for="Investigation" class="col-md-6 control-label"><b>Garbh Sanskar History (गर्भ संस्कार इतिहास)</b></label>
                    <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#GarbhSanskar">
                        Garbh Sanskar
                    </button>
                </div>
            </div>

            <?php 
                $checkBoxArea = [
                    'gastroenterology' => [
                        'arrayFields' => ['Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)', 
                                            'check' ],
                        'title'       => 'Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)',
                        'checkNames' => [
                            'Hyperacidity', 'Heart burn', 'Ulcer', 'GERD', 'Gastritis', 'IBS', 'Loss of apptite', 'Pain Abdomen Area', 'Nausea', 'Vomiting', 'Bloating', 'Swollen Belly', 'Indigestion', 'Constipation', 'Loose Stool'
                        ],
                        'col' => 3,
                        'remarks' => true
                    ],

                    'pulmonary_system' => [
                        'arrayFields' => ['Pulmonary System (फुफ्फुसीय प्रणाली)','check' ],
                        'title'       => 'Pulmonary System(फुफ्फुसीय प्रणाली)',
                        'col' => 2,
                        'checkNames' => [ 'Shortness of breath', 'Fever', 'Cough', 'Chest Pain Dull', 'Fatigue', 'Asthma', 'Pleural Effusion', 'Crackles', 'Wheeze', 'Rhonchi' ],
                        'remarks' => true
                    ],

                    'cardiac_system' => [
                        'arrayFields' => ['Cardiac System (हृदय प्रणाली)','check' ],
                        'title'       => 'Cardiac System (हृदय प्रणाली)',
                        'col' => 2,
                        'checkNames' => [ 'Murmurs, Gallops, Arrhythmias, Friction Rub Sounds', 'Chest Pain & Discomfort', 'Upper Back Pain & Neck Pain or Stiffness', 'Dizziness', 'Sweating', 'Cyanosis', 'Palpitations' , 'Trouble Breathing' , 'Weakness' ],
                        'remarks' => true
                    ],

                    'dermatological' => [
                        'arrayFields' => ['Dermatological Examination (त्वचाविज्ञान परीक्षण)','check' ],
                        'title'       => 'Dermatological Examination (त्वचाविज्ञान परीक्षण)',
                        'col' => 1,
                        'checkNames' => [ 'Color of skin', 'Itching', 'Discharge', 'Leision' ,'Dry' ,'Rashes','Scales' ,'Peeling Skin'],
                        'remarks' => true
                    ],

                    'nervous_system' => [
                        'arrayFields' => ['Nervous System Examination (तंत्रिका तंत्र परीक्षा)','check' ],
                        'title'       => 'Nervous System Examination (तंत्रिका तंत्र परीक्षा)',
                        'col' => 2,
                        'checkNames' => [ 'Reflexes', 'CN Anomaly', 'Any Hemiparesis', 'Motor Functions' ,'Anxiety' ,'Depression','Headache' ,'Sensory Dysfunction' ,'Conciousness'],
                        'remarks' => true    
                    ],

                    'urinary_system' => [
                        'arrayFields' => ['Urinary System  (मूत्र प्रणाली)','check' ],
                        'title'       => 'Urinary System   (मूत्र प्रणाली)',
                        'col' => 2,
                        'checkNames' => [ 'UTI', 'Burning In Urine', 'Incontinence', 'Urine Output Low Or Nill' ,'Blood in Urine' ,'Lower Abdomen Pain Radiating to back','Edema' ,'Puffy Eyes' ,'Nausea' ,'Anaemia' ,'Forthy Urine'],
                        'remarks' => true    
                    ]
                ];

                foreach($checkBoxArea as $key => $value){
                    $data = (isset($initialPatientRecord->$key))?json_decode  ($initialPatientRecord->$key, true):[]; 
                    echo '<div class="form-group background-design">';
                    echo arrayFields($initialAllRecords, $key, $value['title'], 'check');
                    echo '<div class="p-2">';
                    echo "<label for='gastroenterology' class='col-md-8 control-label'><b>{$value['title']}</b></label>";
                    echo '<div class="row">';
                    $totalNames = round(count($value['checkNames'])/$value['col']);
                    foreach(array_chunk($value['checkNames'], $totalNames) as $childChunkKey => $childChunkValue){
                        $colMD = (12/$value['col']);
                        echo "<div class='col-md-{$colMD}'>";
                        $displayFlex = '';
                        if( $colMD == 12 ){
                            $displayFlex = 'd-flex';
                        }
                        echo "<div class='{$displayFlex}'>";
                        foreach($childChunkValue as $allChecksName){
                            $name = str_replace(' ', '_',$allChecksName);
                            echo "<h6 class='m-0 ml-3'><input id='{$name}' type='checkbox'  name='{$key}[$name]' ". isCheckBoxCheckeds($name, $data)." value='Yes' > <label for='{$name}'>{$allChecksName}</label></h6>";
                        }
                        echo '</div>';
                        echo "</div>";
                    }
                    if( isset($value['remarks']) && $value['remarks'] ){
                        $textarea = $data['remarks'];
                        echo "<div class='col-md-12'>
                            <label>Remarks<span class='text-danger'>*</span></label>
                            <textarea class='form-control' required name='{$key}[remarks]' rows='3' >{$textarea}</textarea>
                        </div>";
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }

            ?>



            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'investigation' , 'Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)'); ?>
                <div class="p-2">
                    <label for="Investigation" class="col-md-6 control-label"><b>Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)</b></label>
                    <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#exampleModal">
                        Investigation Test
                    </button>
                </div>
            </div>
            
            
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'balance_disorders', 'Balance disorders (संतुलन विकार)'); ?>
                <div class="p-2">
                    <label for="balance_disordrs" class="col-md-6 control-label"><b>Balance disorders (संतुलन विकार)</b></label>
                    <?php $balanceDisorders = isset($initialPatientRecord->balance_disorders)?json_decode($initialPatientRecord->balance_disorders, true):[]; ?>
                    <table class='table'>
                        <thead>
                            <th>Sitting<span class="text-danger">*</span></th>
                            <th>Standing<span class="text-danger">*</span></th>
                            <th>Walking<span class="text-danger">*</span></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select required name="balance_disorders[sitting]" class="form-control" >
                                        <option value="">--select--</option>
                                        <option value="normal" <?= ( $balanceDisorders['sitting']??'' == 'normal' )?'selected':''; ?>  >Normal</option>
                                        <option value="good" <?= ( $balanceDisorders['sitting']??'' == 'good' )?'selected':''; ?> >No</option>
                                        <option value="poor" <?= ( $balanceDisorders['sitting']??'' == 'poor' )?'selected':''; ?>>Yes</option>
                                        <option value="not_possible" <?= ( $balanceDisorders['sitting']??'' == 'not_possible' )?'selected':''; ?>>Not possible
                                        </option> 
                                        <option value="N/A"  <?= (($balanceDisorders['sitting']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                    </select>
                                </td>
                                <td>
                                    <select required name="balance_disorders[standing]" class="form-control" >
                                        <option value="">--select--</option>
                                        <option value="normal" <?= ( $balanceDisorders['standing']??'' == 'normal' )?'selected':''; ?>  >Normal</option>
                                        <option value="good" <?= ( $balanceDisorders['standing']??'' == 'good' )?'selected':''; ?> >No</option>
                                        <option value="poor" <?= ( $balanceDisorders['standing']??'' == 'poor' )?'selected':''; ?>>Yes</option>
                                        <option value="not_possible" <?= ( $balanceDisorders['standing']??'' == 'not_possible' )?'selected':''; ?>>Not possible
                                        </option>
                                        <option value="N/A"  <?= (($balanceDisorders['standing']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                    </select>
                                </td>
                                <td>
                                    <select required name="balance_disorders[walking]" class="form-control" >
                                        <option value="">--select--</option>
                                        <option value="normal" <?= ( $balanceDisorders['walking']??'' == 'normal' )?'selected':''; ?>  >Normal</option>
                                        <option value="good" <?= ( $balanceDisorders['walking']??'' == 'good' )?'selected':''; ?> >No</option>
                                        <option value="poor" <?= ( $balanceDisorders['walking']??'' == 'poor' )?'selected':''; ?>>Yes</option>
                                        <option value="not_possible" <?= ( $balanceDisorders['walking']??'' == 'not_possible' )?'selected':''; ?>>Not possible
                                        </option>
                                        <option value="N/A"  <?= (($balanceDisorders['walking']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'coordinatien', 'Coordination (समन्वय)'); ?>
                <div class="p-2">
                    <label for="coordinatien" class="col-md-6 control-label"><b>Coordination (समन्वय)</b></label>
                    <?php $coordinatien = isset($initialPatientRecord->coordinatien)?json_decode($initialPatientRecord->coordinatien, true):[]; ?>
                    <table class='table'>
                        <tr>
                            <thead>
                                <th>UPPER LIMBS:<span class="text-danger">*</span></th>
                                <th>LOWER LIMBS :<span class="text-danger">*</span></th>
                                <th>Comments:<span class="text-danger">*</span></th>
                            </thead>
                            <tbody>
                            <td>
                                Left Side: <span class="text-danger">*</span>
                                <select required name="coordinatien[left_upper_limbs]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="good" <?= ( $coordinatien['left_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                                    <option value="poor" <?= ( $coordinatien['left_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                                    <option value="not_possible" <?= ( $coordinatien['left_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                                    <option value="N/A"  <?= (($coordinatien['left_upper_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                </select>
                                Right Side: <span class="text-danger">*</span>
                                <select required name="coordinatien[right_upper_limbs]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="good" <?= ( $coordinatien['right_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                                    <option value="poor" <?= ( $coordinatien['right_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                                    <option value="not_possible" <?= ( $coordinatien['right_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                                    <option value="N/A"  <?= (($coordinatien['right_upper_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                </select>
                            </td>
                            <td>
                                Left Side:<span class="text-danger">*</span>
                                <select required name="coordinatien[left_lower_limbs]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="good" <?= ( $coordinatien['left_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                                    <option value="poor" <?= ( $coordinatien['left_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                                    <option value="not_possible" <?= ( $coordinatien['left_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                                    <option value="N/A"  <?= (($coordinatien['left_lower_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                </select>
                                Right Side:<span class="text-danger">*</span>
                                <select required name="coordinatien[right_lower_limbs]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="good" <?= ( $coordinatien['right_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                                    <option value="poor" <?= ( $coordinatien['right_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                                    <option value="not_possible" <?= ( $coordinatien['right_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                                    <option value="N/A"  <?= (($coordinatien['right_lower_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                                </select>
                            </td>
                            <td><textarea type="text" required name="coordinatien[comment]"  class="form-control" ><?= $coordinatien['comment']??'' ?></textarea></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'pain_scale', 'Pain Scale'); ?>
                <div class="p-2">
                    <label for="pain_scale" class="col-md-6 control-label"><b>Pain Scale:</b></label>
                    <?php $painScale = isset($initialPatientRecord->pain_scale)?json_decode($initialPatientRecord->pain_scale, true):[]; ?>
                    <table class='table'>
                        <tbody>
                            <tr>
                                <td style="width: 30%;"><b>No Pain (कोई दर्द नहीं)</b></td>
                                <td style="width: 25%;"><span style='font-size:20px;'>&#128522;</span></td>
                                <td style="width: 25%;">0</td>
                                <td style="width: 20%;"><input type="checkbox"  name="pain_scale[no_pain]" <?= isCheckBoxCheckeds('no_pain', $painScale) ?> value="Yes" class="form-control" ></td>
                            </tr>
                            <tr>
                                <td><b>Mild (हल्का)</b></td>
                                <td><span style='font-size:20px;'>&#128522;</span></td>
                                <td>1-3</td>
                                <td><input type="checkbox"  name="pain_scale[mild]" <?= isCheckBoxCheckeds('mild', $painScale) ?> value="Yes" class="form-control" ></td>
                            </tr>
                            <tr>
                                <td><b>Moderate Severe (मध्यम गंभीर)</b></td>
                                <td><span style='font-size:20px;'>&#128528; &#128529;</span></td>
                                <td>4-6</td>
                                <td><input type="checkbox"  name="pain_scale[moderate_severe]" <?= isCheckBoxCheckeds('moderate_severe', $painScale) ?> value="Yes" class="form-control" >
                            </tr>
                            <tr>
                                <td><b>Very Severe (कड़ी से कड़ी)</b></td>
                                <td><span style='font-size:20px;'>&#128530;</span></td>
                                <td>7-9</td>
                                <td><input type="checkbox"  name="pain_scale[very_severe]" <?= isCheckBoxCheckeds('very_severe', $painScale) ?> value="Yes" class="form-control" ></td>
                            </tr>
                            <tr>
                                <td><b>Worst Possible (सबसे ख़राब संभव)</b></td>
                                <td><span style='font-size:20px;'>&#128557;</span></td>
                                <td>10</td>
                                <td><input type="checkbox"  name="pain_scale[worst_possible]" <?= isCheckBoxCheckeds('worst_possible', $painScale) ?> value="Yes" class="form-control" ></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'diagnisis', 'Provisional Diagnosis/Final Diagnosis/Line of Treatment'); ?>
                <div class="p-2">
                    <table class='table'>
                        <tr>
                            <th>Provisional Diagnosis<span class="text-danger">*</span></th>
                            <th>Final Diagnosis<span class="text-danger">*</span></th>
                            <th>Line of Treatment<span class="text-danger">*</span></th>
                        </tr>
                        <?php $diagnisis = isset($initialPatientRecord->diagnisis)?json_decode($initialPatientRecord->diagnisis, true):[]; ?>
                        <tr>
                            <td><input type="text" required name="diagnisis[provisional_Diagnosis]" class="form-control" id="" value="<?= $diagnisis['provisional']??'' ?>"/></td>
                            <td><input type="text" required name="diagnisis[final_Diagnosis]" class="form-control" id="" value="<?= $diagnisis['final']??'' ?>"/></td>
                            <td><textarea required name="diagnisis[line_treatment]" class="form-control" ><?= $diagnisis['line_treatment']??'' ?></textarea></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="form-group background-design">
                <?= arrayFields($initialAllRecords, 'treatment', 'Treatment (इलाज)'); ?>
                <div class="p-2">
                    <div class='Treatment'>
                        <label for="panch_karma" class="col-md-12 control-label"><b>Treatment (इलाज)</b></label>
                        <table class='table' id="addmedicine" class='table wrap mb-0'>
                            <tr>
                                <th>Medicine</th>
                                <th>QTY</th>
                                <th>Frequency</th>
                                <th>Dosage</th>
                                <th style="width: 20%;">Days</th>
                            </tr>
                            <?php $treatment = isset($initialPatientRecord->treatment)?multipleJsonRecords($initialPatientRecord->treatment):[];  
                                $x = 0;
                                do { ?>
                                    <tr class="clonetrmedicine">
                                        <td width='40%'>
                                            <select class="select2 form-control add-medicine-initial" id="paid_medicine_id" name="treatment[Medicine][]">
                                                <option value="">--Select--</option>
                                                <?php 
                                                    if($medicine){
                                                        foreach($medicine as $key => $value){
                                                            $label = str_replace('_',' ',$key);
                                                            echo "<optgroup label='{$label}'>";
                                                            foreach($value as $childKey => $childValue){
                                                                $selected = "";
                                                                if( isset($treatment[$x]['ids']) && $childValue->id == $treatment[$x]['ids'] ){
                                                                    $selected = "selected";
                                                                }
                                                                echo "<option value='{$childValue->id}__{$childValue->name}' qty='{$childValue->remaining_quantity}' {$selected} >{$childValue->name}</option>";
                                                            }
                                                            echo "</optgroup>";
                                                        }
                                                    }
                                                ?>
                                            </select></td>
                                        <td><select name="treatment[Qty][]"  class='form-control medicineQty'>
                                                <?php 
                                                    if( isset($treatment[$x]['Qty']) ){
                                                        echo "<option value='{$treatment[$x]['Qty']}' selected>{$treatment[$x]['Qty']}</option>";
                                                    }
                                                ?>
                                        </select></td>
                                        <td>
                                            <?php $treatDos = [
                                                "1-1-1","1-0-1","1-1-0","0-1-1",
                                                "0-0-1","1-0-0","2-2-2","2-0-2","0-0-2"
                                            ]; ?>
                                            <select name="treatment[Frequency][]" id="frequency" class="form-control">
                                                <option value="">--select--</option>
                                                <?php 
                                                    foreach($treatDos as $value){
                                                        $selected = "";
                                                        if( isset($treatment[$x]['Frequency']) && $value == $treatment[$x]['Frequency'] ){
                                                            $selected = "selected";
                                                        }
                                                        echo "<option {$selected} value='{$value}'>{$value}</option>";
                                                    }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <?php 
                                                $treatFreq = [
                                                    "1/2-Spoon :2.5ml","1-Spoon :5ml","2-Spoon :10ml", "3-Spoon :15ml",
                                                    "4-Spoon :20ml","10-Mg",
                                                    "20-Mg","30-Mg","50-Mg","100-Mg","150-Mg",
                                                    "200-Mg","250-Mg","300-Mg","500-Mg"];

                                                $drop = [];
                                                for($dropI = 1; $dropI <= 20;$dropI++){
                                                    $drop[] = "{$dropI} Drop";
                                                }

                                                $treatFreq = array_merge($treatFreq,$drop);
                                            
                                            ?>
                                            <select name="treatment[Dosage][]" id="dosage" class="form-control" >
                                                <option value="">--select--</option>
                                                <?php 
                                                    foreach($treatFreq as $value){
                                                        $selected = "";
                                                        if( isset($treatment[$x]['Dosage']) && $value == $treatment[$x]['Dosage'] ){
                                                            $selected = "selected";
                                                        }
                                                        echo "<option {$selected} value='{$value}'>{$value}</option>";
                                                    }
                                                ?>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control mt-0" name="treatment[Days][]" value="<?= $treatment[$x]['Days']??'' ?>"  ></td>
                                        <?php 
                                            if( $x > 0 ){
                                                echo "<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class='fa fa-solid fa-trash fa-bounce ' role='button' aria-hidden='true'></i></a></td>";
                                            }
                                        ?>
                                    </tr>
                                <?php
                                $x++;
                                } while ($x < count($treatment)); 
                            ?>
                            
                        </table>
                        <input type="button" class="addmedicine text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                    </div>
                </div>
                <div class='karmasContainer mt-2'>
                    <label class="col-md-12 control-label p-2"><b>Ayurvedic Therapies (Panchkarmas & Upkarmas)</b></label>
                    <div class='pooravKarmaContainer'>
                        <?= arrayFields($initialAllRecords, 'poorav_karma', 'Poorva Karma (पूर्वा कर्म)'); ?>
                        <?php $pooravKarma = isset($initialPatientRecord->poorav_karma)?json_decode($initialPatientRecord->poorav_karma,true):[]; ?>
                        <div class="p-2">
                            <p class="mb-0">Poorva Karma (पूर्वा कर्म)</p>
                            <table class='table' id="addmedicine" class='table wrap mb-0'>
                                <thead>
                                    <th>Poorva Karma</th>
                                    <th>Medicine / Type</th>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>
                                            <select name='poorav_karma[poorva_karma]' class='form-control'>
                                                <option value=''>--Select--</option>
                                                <option value='Deepan' <?= (isset($pooravKarma) && $pooravKarma['poorva_karma'] == 'Deepan' )?'selected':'' ?> >Deepan</option>
                                                <option value='Pachan' <?= (isset($pooravKarma) && $pooravKarma['poorva_karma'] == 'Pachan' )?'selected':'' ?> >Pachan</option>
                                                <option value='Snehan' <?= (isset($pooravKarma) && $pooravKarma['poorva_karma'] == 'Snehan' )?'selected':'' ?> >Snehan</option>
                                                <option value='Svedan' <?= (isset($pooravKarma) && $pooravKarma['poorva_karma'] == 'Svedan' )?'selected':'' ?> >Svedan</option>
                                                <option value='N/A' <?= (isset($pooravKarma) && $pooravKarma['poorva_karma'] == 'N/A' )?'selected':'' ?> >N/A</option>
                                            </select>
                                        </td>
                                        <td>
                                            <textarea type='text' name='poorav_karma[Medicine/Type]' rows="1" class='form-control m-0'><?= $pooravKarma['Medicine/Type']??'' ?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class='pradhanKarmaContainer'>
                        <?= arrayFields($initialAllRecords, 'pradhan_karma', 'Pradhan Karma (प्रधान कर्म)'); ?>
                        <?php $pradhanKarma = isset($initialPatientRecord->pradhan_karma)?json_decode($initialPatientRecord->pradhan_karma,true):[]; ?>
                        <div class="p-2">
                            <p class="mb-0">Pradhan Karma (प्रधान कर्म)</p>
                            <table class='table' id="addmedicine" class='table wrap mb-0'>
                                <thead>
                                    <th>Panchkarma</th>
                                    <th>Remarks</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name='pradhan_karma[pradhan_karma]' class='form-control'>
                                                <option value=''>--Select--</option>
                                                <option value='Vaman'  <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'Vaman' )?'selected':'' ?> >Vaman</option>
                                                <option value='Verechan' <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'Verechan' )?'selected':'' ?> >Verechan</option>
                                                <option value='Nasya' <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'Nasya' )?'selected':'' ?> >Nasya</option>
                                                <option value='Basti' <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'Basti' )?'selected':'' ?> >Basti</option>
                                                <option value='Rakt Mokshan' <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'Rakt Mokshan' )?'selected':'' ?> >Rakt Mokshan</option>
                                                <option value='N/A' <?= (isset($pradhanKarma) && $pradhanKarma['pradhan_karma'] == 'N/A' )?'selected':'' ?> >N/A</option>
                                            </select>
                                        </td>
                                        <td>
                                            <textarea type='text' name='pradhan_karma[Remarks]' rows="1" class='form-control m-0'><?= $pradhanKarma['Remarks']??'' ?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class='paschatKarmaContainer'>
                        <?= arrayFields($initialAllRecords, 'paschat_karma', 'Paschat Karma (पाश्चात् कर्म)'); ?>
                        <?php $paschatKarma = isset($initialPatientRecord->paschat_karma)?json_decode($initialPatientRecord->paschat_karma,true):[]; ?>
                        <div class="p-2">
                            <p class="mb-0">Paschat Karma (पाश्चात् कर्म)</p>
                            <table class='table' id="addmedicine" class='table wrap mb-0'>
                                <thead>
                                    <th>Paschat Karma</th>
                                    <th>Remarks</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name='paschat_karma[paschat_karma]' class='form-control'>
                                                <option value=''>--Select--</option>
                                                <option value='Sansarajan Karma' <?= (isset($paschatKarma) && $paschatKarma['paschat_karma'] == 'Sansarajan Karma' )?'selected':'' ?> >Sansarjan Karma</option>
                                                <option value='Any Other Upkarma' <?= (isset($paschatKarma) && $paschatKarma['paschat_karma'] == 'Any Other Upkarma' )?'selected':'' ?> >Any Other Upkarma</option>
                                                <option value='N/A' <?= (isset($paschatKarma) && $paschatKarma['paschat_karma'] == 'N/A' )?'selected':'' ?> >N/A</option>
                                            </select>
                                        </td>
                                        <td>
                                            <textarea type='text' name='paschat_karma[Remarks]' rows="1" class='form-control m-0'><?= $paschatKarma['Remarks']??'' ?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class='paschatKarmaContainer'>
                        <?= arrayFields($initialAllRecords, 'other_therapies', 'Other Therapies (अन्य उपचार)'); ?>
                        <?php $othertherapies = isset($initialPatientRecord->other_therapies)?json_decode($initialPatientRecord->other_therapies,true):[]; ?>
                        <div class="p-2">
                            <p class="mb-0">Other Therapies</p>
                            <table class='table' id="addmedicine" class='table wrap mb-0'>
                                <thead>
                                    <th>Therepy</th>
                                    <th>Remarks</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <textarea class="form-control m-0"  name="other_therapies[therepy]"><?= $othertherapies['therepy']??'' ?></textarea>
                                        </td>
                                        <td>
                                            <textarea name='other_therapies[Remarks]' class='form-control m-0'><?= $othertherapies['Remarks']??'' ?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>



        </div>
        <?php } ?>
</div>

<?php include(__DIR__.'/garbhSanskar.php'); ?>
<?php include(__DIR__.'/investigationRequired.php'); ?>