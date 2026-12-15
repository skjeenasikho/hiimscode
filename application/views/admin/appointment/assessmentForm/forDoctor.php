
<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

var_dump($initialAllRecords);


function singleFields($initialAllRecords, $columnName, $title = "", $isShow = 1){
    

    if( $initialAllRecords && $isShow ){
        $column = array_column($initialAllRecords,$columnName); 
        $data = [];
        foreach($column as $key =>  $value){
            $data['visitTime'][$key] = ($key + 1) . " Visit Detail";
            $data['value'][$key] = (!empty($value))?$value:'N/A';
        }
        if( $data ){
            $list = "<div class='init-list card p-3'>
                        <div class='card-title'>{$title}</div>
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

function arrayFields($initialAllRecords, $columnName, $title = "", $isShow = 1, $isChecked = ''){
    if( $initialAllRecords && $isShow ){
        $column = array_column($initialAllRecords,$columnName); 
        if( $column ){
            $data = [];
            foreach($column as $key => $value){
                $visit = $key + 1;
                $data[$key]['visit'] = "{$visit} Visit Details";
                if( $value ){
                    $arrayValue = json_decode($value);       
                        if( $arrayValue ){
                            // $isIndex = false;
                            // if( array_values($arrayValue) === $arrayValue && array_keys($arrayValue) === range(0, count($arrayValue) - 1) ){
                            //     $isIndex = true;
                            // }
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
            $list = "<div class='init-list card p-3'>";
            $list .= "<div class='card-title'>{$title}</div>";
            if( isset($data) ){
                foreach($data as $key => $value ){
                    $list .= "<div class='accordion_head'>{$value['visit']}<span class='plusminus'>+</span></div>";
                    $list .= "<div class='accordion_body' style='display: none;'>";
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
                                        $v = ucfirst(str_replace("_"," ",$v));
                                        $list .= "<td>{$v}</td>";
                                    }
                                }
                                
                                $list .= "</tbody>";
                            }
                    }else{
                        $list .= "<thead><th>N/A</th></thead>";
                    }
                    
                    $list .= "</table>";
                    $list .= "</div>";
                }
            }
            $list .= '</div>';
            return $list;
            
        }
        
    }
    
}

function multipleJsonRecord($jsonEncode){
    $data = [];
    $jsonDecode = json_decode($jsonEncode);
    if( $jsonDecode ){
        foreach($jsonDecode as $key => $value  ){
            foreach($value as $childKey => $childValue){
                if( $childValue ){
                    $data[$childKey][$key] =  $childValue;
                }
            }
        }
        $data = array_filter($data);
    }
    return $data;
}

function isCheckBoxChecked($key, $value){
    if( isset($value[$key]) &&  $value[$key] ){
        return 'checked';
    }
}

?>




<div id="tab1" class="tab active">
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
    <div class="form-group background-design">
        <?= singleFields($initialAllRecords,'tongue', 'Tongue(जीभ)', $initialPatientRecord->doctor_fillup??0) ?>
        <div class="form-group">
            <label for="tongue" class="control-label">Tongue(जीभ)</label>
            <input type="text" name="tongue" size="15" value="<?= $initialPatientRecord->tongue??'' ?>" class="form-control" value="" style="width: 50% !important" >
        </div>
    </div>
    <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'naadi' , 'Naadi(नाडी)', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="naadi" class="col-md-8 ">Naadi(नाडी)</label>
        <div class="row">
            <div class="form-group col-md-12 control-label">
                
                <table width="100%" class="table">
                    <tr>
                        <td>
                            <b>Vata:</b> 
                        </td>
                        <td>
                            <b>Pitta:</b> 
                        </td>
                        <td>
                            <b>Kapha:</b> 
                        </td>
                    </tr>
                    <tr>
                        <?php
                            $naadi = (isset($initialPatientRecord->naadi))?json_decode($initialPatientRecord->naadi):'';
                        ?>
                        <td> 
                            <input type="text" name="naadi[vata]" size="15" value="<?= $naadi->vata??'' ?>" class="form-control" >
                        </td>
                        <td> 
                            <input type="text" name="naadi[pitta]" size="15" value="<?= $naadi->pitta??'' ?>" class="form-control" >
                        </td>
                        <td> 
                            <input type="text" name="naadi[kapha]" size="15" value="<?= $naadi->kapha??'' ?>" class="form-control" >
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= singleFields($initialAllRecords,'eye', 'Eyes(आँख)', $initialPatientRecord->doctor_fillup??0) ?>
        <div class="form-group">
            <label for="eyes" class="control-label">Eyes(आँख)</label>
            <input type="text" name="eye" size="15" class="form-control" value="<?= $initialPatientRecord->eye??'' ?>" style="width: 50% !important" >
        </div>
    </div>
    <div class="form-group background-design">
    <?= singleFields($initialAllRecords,'nail', 'Nail(नाखून)', $initialPatientRecord->doctor_fillup??0) ?>
        <div class="form-group">
            <label for="nail" class="control-label">Nail(नाखून)</label>
            <input type="text" name="nail" size="15" class="form-control" value='<?= $initialPatientRecord->nail??'' ?>' style="width: 50% !important"  >
        </div>
    </div>
    <div class="form-group background-design">
        <?= singleFields($initialAllRecords, 'patient_full_history' , 'Patient Full History', $initialPatientRecord->doctor_fillup??0); ?>
        <div>
            
            <table id="paientfullhis" width="100%">
                <tr class="clonetr8">
                    <th>Patient Full History</th>
                </tr>
                <tr class="clonetr8">
                    <td> <textarea rows='6' name="patient_full_history" class="form-control" ><?= $initialPatientRecord->patient_full_history??'' ?></textarea></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="form-group background-design">
    <?= singleFields($initialAllRecords,'dharn', 'धरण/कोडी', $initialPatientRecord->doctor_fillup??0) ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="chief_complaint" class="col-md-8 control-label">धरण/कोडी:</label>
                    <select name="dharn" id="" class="form-control" >
                        <option value="">--select--</option>
                        <option value="Yes" <?= ($initialPatientRecord->dharn == 'Yes')? 'selected':'' ?> >Yes</option>
                        <option value="No"  <?= (in_array($initialPatientRecord->dharn, ['no','No']))? 'selected':'' ?>>No</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'surgical_procidure_history', 'Surgical Procedure History', $initialPatientRecord->doctor_fillup??0); ?>
        <div>
            <table class="table">
                <thead>
                    <th>Surgical Procedure History</th>
                </thead>
                <tbody>
                    <?php 
                        $surgicalProcidureHistory = (isset($initialPatientRecord->surgical_procidure_history))?json_decode($initialPatientRecord->surgical_procidure_history):[];
                        $x = 0;
                        do { ?>
                            <tr>
                                <td><input type="text" name="surgical_procidure_history[]" value="<?= $surgicalProcidureHistory[$x]??'' ?>" class="form-control" id="" /></td>
                            </tr> 
                        <?php
                        $x++;
                        } while ($x < count($surgicalProcidureHistory)); ?>
                </tbody>
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'chief_complaint' , 'Chief Complaints', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="chief_complaint" class="col-md-6 control-label"><b>Chief Complaints:</b></label>
        <table class='table'>
            <thead>
                <th>Symptoms</th>
                <th>Duration</th>
                <th>Improvement Scoring</th>
                <th>Initial Score</th>
            </thead>
            <tbody>
            <?php 
                $chiefComplaint = (isset($initialPatientRecord->chief_complaint))?multipleJsonRecord($initialPatientRecord->chief_complaint):[];
                $x = 0;
                do { ?>
                    <tr>
                        <td><input type="text" name="chief_complaint[symptoms][]" class="form-control" id="" value="<?= $chiefComplaint[$x]['symptoms']??'' ?>"/></td>
                        <td><input type="text" name="chief_complaint[duration][]" class="form-control" id="" value="<?= $chiefComplaint[$x]['duration']??'' ?>"/></td>
                        <td><input type="text" name="chief_complaint[improvement][]" class="form-control" id="" value="<?= $chiefComplaint[$x]['improvement']??'' ?>"/></td>
                        <td><input type="text" name="chief_complaint[initial_score][]" class="form-control" id="" value="<?= $chiefComplaint[$x]['initial_score']??'' ?>"/></td>                              
                    </tr>
                <?php
                $x++;
                } while ($x < count($chiefComplaint)); 
            ?>
            
                    
            </tbody>
        </table>
        <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'history_of_illness', 'History of Past Illness', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="history_of_illness" class="col-md-8 control-label"><b>History of Past Illness:
        </b></label>
        <div class="row">
            <div class="form-group col-md-12 control-label">
                <table class="table">
                    <thead>
                        <th>Diagnosis</th>
                        <th>Disease</th>
                        <th>Treatment / Pathy / Indication उपचार / पैथी / संकेत</th>
                    </thead>
                    <tbody>
                    <?php 
                        $historyOfIllness = (isset($initialPatientRecord->history_of_illness))?multipleJsonRecord($initialPatientRecord->history_of_illness):[];
                        $x = 0;
                        do { ?>
                            <tr>
                                <td><input type="text" name="history_of_illness[diagnosis][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['diagnosis']??'' ?>"/></td>
                                <td><input type="text" name="history_of_illness[disease][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['disease']??'' ?>"/></td>
                                <td><input type="text" name="history_of_illness[treatment][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['treatment']??'' ?>"/></td>
                            </tr>
                        <?php
                        $x++;
                        } while ($x < count($historyOfIllness)); 
                    ?>
                        
                    </tbody>
                </table>
                <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'gynaec_history', 'Gynaec/OBS History', $initialPatientRecord->doctor_fillup??0); ?>
        <div>
            <table id="gyanaeadd" width="100%" class="table">
                <thead>
                    <th>Gynaec/OBS History</th>
                </thead>
                <tbody>
                <?php 
                    $gynaecHistory = (isset($initialPatientRecord->gynaec_history))?json_decode($initialPatientRecord->gynaec_history):[];
                    $x = 0;
                    do { ?>
                        <tr>
                            <td><input type="text" name="gynaec_history[]" class="form-control" id="" value="<?= $gynaecHistory[$x]??'' ?>" /></td>
                        </tr>
                    <?php
                    $x++;
                    } while ($x < count($gynaecHistory)); 
                ?>
                    
                </tbody>
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'gastroenterology', 'Gastroenterology/Digestion/Excreatory System', $initialPatientRecord->doctor_fillup??0, 'check'); ?>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="gastroenterology" class="col-md-8 control-label"><b>Gastroenterology/Digestion/Excreatory System</b></label>
                    <div class="form_checkbox">
                    <?php $gastroenterology = (isset($initialPatientRecord->gastroenterology))?json_decode($initialPatientRecord->gastroenterology, true):[]; ?>
                        Hyperacidity <input type="checkbox" name="gastroenterology[hyperacidity]" <?= isCheckBoxChecked('hyperacidity', $gastroenterology) ?>  value="Yes" >
                        Heart burn <input type="checkbox" name="gastroenterology[heart_burn]" <?= isCheckBoxChecked('heart_burn', $gastroenterology) ?> value="Yes" >
                        Ulcer <input type="checkbox" name="gastroenterology[ulcer]" <?= isCheckBoxChecked('ulcer', $gastroenterology) ?> value="Yes" >
                        Urine Frequency <input type="checkbox" name="gastroenterology[urine_frequency]" <?= isCheckBoxChecked('urine_frequency', $gastroenterology) ?> value="Yes" >
                        Vaginal <input type="checkbox" name="gastroenterology[vaginal]" <?= isCheckBoxChecked('vaginal', $gastroenterology) ?> value="Yes" >
                        Prostate <input type="checkbox" name="gastroenterology[prostate]" <?= isCheckBoxChecked('prostate', $gastroenterology) ?> value="Yes">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'pulmonary_system', 'Pulmonary System/cardiac System', $initialPatientRecord->doctor_fillup??0, 'check'); ?>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="pulmonary_system" class="col-md-8 control-label"><b>Pulmonary System/cardiac System</b></label>
                    <?php $pulmonarySystem = (isset($initialPatientRecord->pulmonary_system))?json_decode($initialPatientRecord->pulmonary_system, true):[]; ?>
                    <div class="form_checkbox">
                        Sob <input type="checkbox" name="pulmonary_system[sob]" <?= isCheckBoxChecked('sob', $pulmonarySystem) ?> value="Yes" >
                        Cough <input type="checkbox" name="pulmonary_system[cough]" <?= isCheckBoxChecked('cough', $pulmonarySystem) ?> value="Yes" >
                        Chest Pain <input type="checkbox" name="pulmonary_system[chest_pain]" <?= isCheckBoxChecked('chest_pain', $pulmonarySystem) ?> value="Yes" >
                        Palpitation <input type="checkbox" name="pulmonary_system[palpitation]" <?= isCheckBoxChecked('palpitation', $pulmonarySystem) ?> value="Yes" >
                        Murmur <input type="checkbox" name="pulmonary_system[murmur]" <?= isCheckBoxChecked('murmur', $pulmonarySystem) ?> value="Yes" >
                        Others <input type="checkbox" name="pulmonary_system[others]" <?= isCheckBoxChecked('others', $pulmonarySystem) ?> value="Yes" >
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'dermatological', 'Dermatological Examination', $initialPatientRecord->doctor_fillup??0, 'check'); ?>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="dermatological" class="col-md-6 control-label"><b>Dermatological Examination</b></label>
                    <?php $dermatological = isset($initialPatientRecord->dermatological)?json_decode($initialPatientRecord->dermatological, true):[]; ?>
                    <div class="form_checkbox">
                        Color of skin <input type="checkbox" name="dermatological[color_of_skin]" <?= isCheckBoxChecked('color_of_skin', $dermatological) ?> value="Yes">
                        Itching <input type="checkbox" name="dermatological[itching]" <?= isCheckBoxChecked('itching', $dermatological) ?> value="Yes" >
                        Discharge <input type="checkbox" name="dermatological[discharge]" <?= isCheckBoxChecked('discharge', $dermatological) ?> value="Yes" >
                        Leision <input type="checkbox" name="dermatological[leision]" <?= isCheckBoxChecked('leision', $dermatological) ?> value="Yes" >
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'nervous_system', 'Nervous System Examination', $initialPatientRecord->doctor_fillup??0, 'check'); ?>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="nervous_system" class="col-md-8 control-label"><b>Nervous System Examination</b></label>
                    <?php $nervousSystem = isset($initialPatientRecord->nervous_system)?json_decode($initialPatientRecord->nervous_system, true):[]; ?>
                    <div class="form_checkbox">
                        Reflexes <input type="checkbox" name="nervous_system[reflexes]" <?= isCheckBoxChecked('reflexes', $nervousSystem) ?> value="Yes" >
                        Can Anomaly <input type="checkbox" name="nervous_system[can_anomaly]" <?= isCheckBoxChecked('can_anomaly', $nervousSystem) ?> value="Yes" >
                        Any Hemiparesis <input type="checkbox" name="nervous_system[any_hemiparesis]" <?= isCheckBoxChecked('any_hemiparesis', $nervousSystem) ?> value="Yes">
                        Motor Functions <input type="checkbox" name="nervous_system[motor_functions]" <?= isCheckBoxChecked('motor_functions', $nervousSystem) ?> value="Yes" >
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'investigation' , 'Investigation (Blood / Urine Culture)', $initialPatientRecord->doctor_fillup??0); ?>
        <div id="education">
            <label for="Investigation" class="col-md-6 control-label"><b>Investigation (Blood / Urine Culture)</b></label>
            <table width="100%" class='table'>
                <thead>
                    <th>Investigation</th>
                    <th>Visit</th>
                </thead>
                <tbody>
                <?php 
                    $investigation = isset($initialPatientRecord->investigation)?multipleJsonRecord($initialPatientRecord->investigation):[]; 
                    $x = 0;
                    do { ?>
                        <tr>
                            <td><input type="text" name="investigation[investigation][]" class="form-control" id="" value="<?= $investigation[$x]['investigation']??'' ?>"/></td>
                            <td><input type="text" name="investigation[visit][]" class="form-control" id="" value="<?= $investigation[$x]['visit']??'' ?>"/></td>
                        </tr>
                    <?php
                    $x++;
                    } while ($x < count($investigation)); 
                ?>
                    
                </tbody>
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'ragiology_finding' , 'Radiology/Findings', $initialPatientRecord->doctor_fillup??0); ?>
        <div id="ragiology_finding">
            <table id="addragiology" width="100%" class='table'>
                <thead>
                <th>Radiology</th>
                <th>Findings</th>
                </thead>
                <tbody>
                <?php 
                    $ragiologyFinding = isset($initialPatientRecord->ragiology_finding)?multipleJsonRecord($initialPatientRecord->ragiology_finding):[]; 
                    $x = 0;
                    do { ?>
                        <tr>
                            <td><textarea name="ragiology_finding[radiology][]" class="form-control" id="" ><?= $ragiologyFinding[$x]['radiology']??'' ?></textarea></td>
                            <td><textarea name="ragiology_finding[finding][]" class="form-control" id="" ><?= $ragiologyFinding[$x]['finding']??'' ?></textarea></td>
                        </tr>
                        <?php
                    $x++;
                } while ($x < count($ragiologyFinding)); 
                ?>
                </tbody>
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
        </div>
    </div>
    <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'diagnisis', 'Provisional Diagnisis/Final Diagnisis/Line Treatment', $initialPatientRecord->doctor_fillup??0); ?>
        <table class='table'>
            <tr>
                <th>Provisional Diagnisis</th>
                <th>Final Diagnisis</th>
                <th>Line Treatment</th>
            </tr>
            <?php $diagnisis = isset($initialPatientRecord->diagnisis)?json_decode($initialPatientRecord->diagnisis, true):[]; ?>
            <tr>
                <td><input type="text" name="diagnisis[provisional]" class="form-control" id="" value="<?= $diagnisis['provisional']??'' ?>"/></td>
                <td><input type="text" name="diagnisis[final]" class="form-control" id="" value="<?= $diagnisis['final']??'' ?>"/></td>
                <td><input type="text" name="diagnisis[line_treatment]" class="form-control" id="" value="<?= $diagnisis['line_treatment']??'' ?>"/></td>
            </tr>
        </table>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'balance_disorders', 'Balance disorders', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="balance_disordrs" class="col-md-6 control-label"><b>Balance disorders</b></label>
        <?php $balanceDisorders = isset($initialPatientRecord->balance_disorders)?json_decode($initialPatientRecord->balance_disorders, true):[]; ?>
        <table class='table'>
            <tr>
                <th>Sitting:</th>
                <td>
                    <select name="balance_disorders[sitting]" class="form-control" >
                        <option value="">--select--</option>
                        <option value="normal" <?= ( $balanceDisorders['sitting']??'' == 'normal' )?'selected':''; ?>  >Normal</option>
                        <option value="good" <?= ( $balanceDisorders['sitting']??'' == 'good' )?'selected':''; ?> >No</option>
                        <option value="poor" <?= ( $balanceDisorders['sitting']??'' == 'poor' )?'selected':''; ?>>Yes</option>
                        <option value="not_possible" <?= ( $balanceDisorders['sitting']??'' == 'not_possible' )?'selected':''; ?>>Not possible
                        </option>
                    </select>
                </td>
                <th>Standing:</th>
                <td>
                    <select name="balance_disorders[standing]" class="form-control" >
                        <option value="">--select--</option>
                        <option value="normal" <?= ( $balanceDisorders['standing']??'' == 'normal' )?'selected':''; ?>  >Normal</option>
                        <option value="good" <?= ( $balanceDisorders['standing']??'' == 'good' )?'selected':''; ?> >No</option>
                        <option value="poor" <?= ( $balanceDisorders['standing']??'' == 'poor' )?'selected':''; ?>>Yes</option>
                        <option value="not_possible" <?= ( $balanceDisorders['standing']??'' == 'not_possible' )?'selected':''; ?>>Not possible
                        </option>
                        </option>
                    </select>
                </td>
            </tr>
        </table>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'coordinatien', 'Coordination', $initialPatientRecord->doctor_fillup??0); ?>
        <div>
            <label for="coordinatien" class="col-md-6 control-label"><b>Coordination</b></label>
            <?php $coordinatien = isset($initialPatientRecord->coordinatien)?json_decode($initialPatientRecord->coordinatien, true):[]; ?>
            <table class='table'>
                <tr>
                    <thead>
                        <th>UPPER LIMBS:</th>
                        <th>LOWER LIMBS :</th>
                        <th>Comments:</th>
                    </thead>
                    <tbody>
                    <td>
                        Left Side: 
                        <select name="coordinatien[left_upper_limbs]" class="form-control">
                            <option value="">--select--</option>
                            <option value="good" <?= ( $coordinatien['left_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                            <option value="poor" <?= ( $coordinatien['left_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                            <option value="not_possible" <?= ( $coordinatien['left_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        </select>
                        Right Side: 
                        <select name="coordinatien[right_upper_limbs]" class="form-control">
                            <option value="">--select--</option>
                            <option value="good" <?= ( $coordinatien['right_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                            <option value="poor" <?= ( $coordinatien['right_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                            <option value="not_possible" <?= ( $coordinatien['right_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        </select>
                    </td>
                    <td>
                        Left Side:
                        <select name="coordinatien[left_lower_limbs]" class="form-control">
                            <option value="">--select--</option>
                            <option value="good" <?= ( $coordinatien['left_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                            <option value="poor" <?= ( $coordinatien['left_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                            <option value="not_possible" <?= ( $coordinatien['left_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        </select>
                        Right Side:
                        <select name="coordinatien[right_lower_limbs]" class="form-control">
                            <option value="">--select--</option>
                            <option value="good" <?= ( $coordinatien['right_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                            <option value="poor" <?= ( $coordinatien['right_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                            <option value="not_possible" <?= ( $coordinatien['right_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        </select>
                    </td>
                    <td><input type="text" name="coordinatien[comment]"  class="form-control" value="<?= $coordinatien['comment']??'' ?>" ></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'pain_scale', 'Pain Scale', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="pain_scale" class="col-md-6 control-label"><b>Pain Scale:</b></label>
        <?php $painScale = isset($initialPatientRecord->pain_scale)?json_decode($initialPatientRecord->pain_scale, true):[]; ?>
        <table class='table'>
            <tr style="text-align: center;">
                <th>No Pain</th>
                <th>Mild</th>
                <th>Moderate  Severe</th>
                <th>Very Severe</th>
                <th>Worst Possible</th>
            </tr>
            <tr style="text-align: center;">
                <td><span style='font-size:20px;'>&#128522;</span></td>
                <td><span style='font-size:20px;'>&#128522;</span></td>
                <td><span style='font-size:20px;'>&#128528; &#128529;</span></td>
                <td><span style='font-size:20px;'>&#128530;</span></td>
                <td><span style='font-size:20px;'>&#128557;</span></td>
            </tr>
            <tr style="text-align: center;">
                <td>0</td>
                <td>1-3</td>
                <td>4-6</td>
                <td>7-9</td>
                <td>10</td>
            </tr>
            <tr style="text-align: center;">
                <td><input type="checkbox" name="pain_scale[no_pain]" <?= isCheckBoxChecked('no_pain', $painScale) ?> value="Yes" class="form-control" ></td>
                <td><input type="checkbox" name="pain_scale[mild]" <?= isCheckBoxChecked('mild', $painScale) ?> value="Yes" class="form-control" ></td>
                <td><input type="checkbox" name="pain_scale[moderate]" <?= isCheckBoxChecked('moderate', $painScale) ?> value="Yes" class="form-control" > 
                <!-- <input type="checkbox" name="pain_scale[severe]" value="Yes" class="form-control" > -->
                </td>
                <td><input type="checkbox" name="pain_scale[very_sever]" <?= isCheckBoxChecked('very_sever', $painScale) ?> value="Yes" class="form-control" ></td>
                <td><input type="checkbox" name="pain_scale[worst_posible]" <?= isCheckBoxChecked('worst_posible', $painScale) ?> value="Yes" class="form-control" ></td>
            </tr>
        </table>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'poorav_karma', 'Poorva Karma', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="poorav_karma" class="col-md-8 control-label"><b>Poorva Karma</b></label>
        <?php $pooravKarma = isset($initialPatientRecord->poorav_karma)?json_decode($initialPatientRecord->poorav_karma, true):[]; ?>
        <div class="row">
            <div class="form-group col-md-12 control-label">
                <table class='table'>
                    <tr>
                        <th>Days Medicine/Treatment</th>
                        <th>Benefits, Risk</th>
                        <th>Next follow up advice</th>
                        <th>Next follow up date</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="poorav_karma[day_medi]" value="<?= $pooravKarma['day_medi']??'' ?>" class="form-control" ></td>
                        <td><input type="text" name="poorav_karma[benifits]" value="<?= $pooravKarma['benifits']??'' ?>"  class="form-control"></td>
                        <td><input type="text" name="poorav_karma[nest_advice]" value="<?= $pooravKarma['nest_advice']??'' ?>" class="form-control"></td>
                        <td><input type="text" name="poorav_karma[follow_date]" value="<?= $pooravKarma['follow_date']??'' ?>" class="form-control"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'pradhan_karma', 'Pradhan Karma', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="poorav_karma" class="col-md-8 control-label"><b>Pradhan Karma</b></label>
        <?php $pradhanKarma = isset($initialPatientRecord->pradhan_karma)?json_decode($initialPatientRecord->pradhan_karma, true):[]; ?>
        <div class="row">
            <div class="form-group col-md-12 control-label">
                <table class='table'>
                    <tr>
                        <th>Days Medicine/Treatment</th>
                        <th>Benefits, Risk</th>
                        <th>Next follow up advice</th>
                        <th>Next follow up date</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="pradhan_karma[day_medi1]" value="<?= $pradhanKarma['day_medi1']??'' ?>" class="form-control" ></td>
                        <td><input type="text" name="pradhan_karma[benifits1]" value="<?= $pradhanKarma['benifits1']??'' ?>"  class="form-control"></td>
                        <td><input type="text" name="pradhan_karma[nest_advice1]" value="<?= $pradhanKarma['nest_advice1']??'' ?>" class="form-control"></td>
                        <td><input type="text" name="pradhan_karma[follow_date]" value="<?= $pradhanKarma['follow_date']??'' ?>" class="form-control"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'paschat_karma', 'Paschat Karma', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="poorav_karma" class="col-md-8 control-label"><b>Paschat Karma</b></label>
        <?php $paschatKarma = isset($initialPatientRecord->paschat_karma)?json_decode($initialPatientRecord->paschat_karma, true):[]; ?>
        <div class="row">
            <div class="form-group col-md-8 control-label">
                <table class='table'>
                    <tr>
                        <th>Days Medicine/Treatment</th>
                        <th>Benefits, Risk</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="paschat_karma[day_medi]" value="<?= $paschatKarma['day_medi']??'' ?>" class="form-control" ></td>
                        <td><input type="text" name="paschat_karma[benifits]" value="<?= $paschatKarma['benifits']??'' ?>"  class="form-control"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'panchkarma', 'Panch Karma', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="panch_karma" class="col-md-8 control-label"><b>Panch Karma</b></label>
        <div class="row">
            <div class="form-group col-md-8 control-label">
                <table class='table' id="addpanchkarma" class='table'>
                    <tr>
                        <th>Therapy</th>
                        <th>Duration</th>
                        <th>Daily/Alternate/No of days</th>
                        <?php 
                            if( isset($threapistId) && is_array($threapistId) ){
                                echo "<th>Therapist</th>";
                            }
                        ?>
                        
                    </tr>
                    <?php $panchkarmaRecord = isset($initialPatientRecord->panchkarma)?multipleJsonRecord($initialPatientRecord->panchkarma):[]; 
                        $x = 0;
                        do { ?>
                            <tr class="clonetrpanchkarma">
                                <td>
                                    <select class="select2 form-control" name="panchkarma[Therapy][]" >
                                        <option value="">--Select--</option>
                                        <?php 
                                            if($panchKarma){
                                                foreach($panchKarma as $key => $value){
                                                    $selected = "";
                                                    if( isset($panchkarmaRecord[$x]['ids']) && $value->id == $panchkarmaRecord[$x]['ids'] ){
                                                        $selected = "selected";
                                                    }
                                                    echo "<option value='{$value->id}__{$value->name}' {$selected} >{$value->name}</option>";
                                                }
                                            }
                                        ?>
                                    </select></td>
                                <td><input type="text" name="panchkarma[Duration][]" value="<?= $panchkarmaRecord[$x]['Duration']??'' ?>"  class="form-control"></td>
                                <td>
                                    <select name="panchkarma[Daily/Alternate/No_of_days][]" class="form-control" >
                                           <?php 
                                            for($i = 1; $i < 11; $i++){
                                                $select = "";
                                                if( $i == $panchkarmaRecord[$x]['Daily/Alternate/No_of_days'] ){
                                                    $select = "selected";
                                                }
                                                echo "<option {$select} value='{$i}'>{$i}</option>";
                                            }
                                           ?>
                                    </select><!-- 
                                    <input type="text" name="panchkarma[Daily/Alternate/No_of_days][]" value="<?= $panchkarmaRecord[$x]['Daily/Alternate/No_of_days']??'' ?>" class="form-control"> --></td>
                                <?php 
                                    if( $x > 0 ){
                                        echo "<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class='fa fa-solid fa-trash fa-bounce ' role='button' aria-hidden='true'></i></a></td>";
                                    }
                                ?>
                                <?php 
                                    if( isset($threapistId) && is_array($threapistId) ){
                                        $td = "<td><select name='panchkarma[Threapist_Name][]' class='form-control' >";
                                        foreach($threapistId as $key => $value){
                                            $td .= "<option value='{$value->id}__{$value->name}'>{$value->name}</option>"; 
                                        }
                                        $td .= "</select></td>";
                                        echo $td;
                                    }else{
                                        if( !isset($threapistId) ){
                                            $threapistId = "";
                                        }
                                        echo "<input type='hidden' name='panchkarma[Threapist_Name][]' value='{$threapistId}'>";
                                    }
                                ?>

                                
                            </tr>

                        <?php
                        $x++;
                        } while ($x < count($panchkarmaRecord)); 
                    ?>
                    
                </table>
                <input type="button" class="addpanchkarma mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
            </div>
        </div>
    </div>

    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'treatment', 'Treatment', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="panch_karma" class="col-md-8 control-label"><b>Treatment</b></label>
        <div class="row">
            <div class="form-group col-md-8 control-label">
                <table class='table' id="addmedicine" class='table wrap'>
                    <tr>
                        <th>Medicine</th>
                        <th>QTY</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Days</th>
                    </tr>
                    <?php $treatment = isset($initialPatientRecord->treatment)?multipleJsonRecord($initialPatientRecord->treatment):[];  
                        $x = 0;
                        do { ?>
                            <tr class="clonetrmedicine">
                                <td width='20%'>
                                    <select class="select2 form-control add-medicine-initial" id="paid_medicine_id" name="treatment[Medicine][]">
                                        <option value="">--Select--</option>
                                        <?php 
                                            if($medicine){
                                                foreach($medicine as $key => $value){
                                                    $selected = "";
                                                    if( isset($treatment[$x]['ids']) && $value->id == $treatment[$x]['ids'] ){
                                                        $selected = "selected";
                                                    }
                                                    echo "<option value='{$value->id}__{$value->name}' qty='{$value->remaining_quantity}' {$selected} >{$value->name}</option>";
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
                                    <select name="treatment[Dosage][]" id="dosage" class="form-control">
                                        <option value="">--select--</option>
                                        <?php 
                                            foreach($treatDos as $value){
                                                $selected = "";
                                                if( isset($treatment[$x]['Dosage']) && $value == $treatment[$x]['Dosage'] ){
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
                                            "1-Spoon","2-Spoon","1/2-Spoon","10-Mg",
                                            "20-Mg","30-Mg","50-Mg","100-Mg","150-Mg",
                                            "200-Mg","250-Mg","300-Mg","500-Mg","1-Drop",
                                            "2-Drop","3-Drop", "4-Drop","5-Drop"];
                                    
                                    ?>
                                    <select name="treatment[Frequency][]" id="frequency" class="form-control" >
                                        <option value="">--select--</option>
                                        <?php 
                                            foreach($treatFreq as $value){
                                                $selected = "";
                                                if( isset($treatment[$x]['Frequency']) && $value == $treatment[$x]['Frequency'] ){
                                                    $selected = "selected";
                                                }
                                                echo "<option {$selected} value='{$value}'>{$value}</option>";
                                            }
                                        ?>
                                    </select>
                                </td>
                                <td colspan="2"><input type="text" name="treatment[Days][]" value="<?= $treatment[$x]['Days']??'' ?>"  size="15" value=""></td>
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
                <input type="button" class="addmedicine mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
            </div>
        </div>
    </div>

    <div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'diagnosis', 'Diagnosis', $initialPatientRecord->doctor_fillup??0); ?>
        <label for="panch_karma" class="col-md-8 control-label"><b>Diagnosis</b></label>
        <div class="row">
            <div class="form-group col-md-8 control-label">
                <table class='table' class='table wrap'>
                    <thead>
                        <th>Diagnosis</th>
                        <th>Sub Diagnosis</th>
                    </thead>
                    <tbody>
                    <?php $diagnosisDetails = isset($initialPatientRecord->diagnosis)?multipleJsonRecord($initialPatientRecord->diagnosis):[]; 
                        $x = 0;
                        do { ?>
                            <tr>
                                <td>
                                    <select class="select2 form-control diagnosisSelection"  name="diagnosis[Diagnosis][]">
                                        <option value="">--Select--</option>
                                        <?php
                                            if( $diagnosis ){
                                                foreach($diagnosis as $key => $value){
                                                    $childId = $selected = '';
                                                    
                                                    if( $patientss['rdiagnosis'] == $value->id ){
                                                        $selected = 'selected';
                                                        if(isset($diagnosisDetails[$x]['ids_child']) && !empty($diagnosisDetails[$x]['ids_child']) ){
                                                            $childId = $diagnosisDetails[$x]['ids_child'];
                                                        }else{
                                                            $childId = $patientss['rsub_diagnosis'];
                                                        }
                                                    }
                                                    if( $x > 0 ){
                                                        $selected = '';
                                                        if( $diagnosisDetails[$x]['ids_parent'] == $value->id ){
                                                            $selected = 'selected';
                                                            if(isset($diagnosisDetails[$x]['ids_child']) && !empty($diagnosisDetails[$x]['ids_child']) ){
                                                                $childId = $diagnosisDetails[$x]['ids_child'];
                                                            }else{
                                                                $childId = $patientss['rsub_diagnosis'];
                                                            }
                                                        }
                                                    }
                                                    echo "<option value='{$value->id}_{$value->name}' {$selected} childId='{$childId}'>{$value->name}</option>";
                                                }
                                            }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <select name="diagnosis[Sub_Diagnosis][]"  class='select2 form-control'>
                                        <option value="">--Select--</option>
                                    </select>
                                </td>
                                <?php 
                                    if( $x > 0 ){
                                        echo "<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class='fa fa-solid fa-trash fa-bounce ' role='button' aria-hidden='true'></i></a></td>";
                                    }
                                ?>
                            </tr>
                        <?php
                        $x++;
                        } while ($x < count($diagnosisDetails)); 
                    ?>
                    </tbody>
                </table>
                <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
            </div>
        </div>
    </div>

    <?php include(__DIR__.'/forReception.php'); ?>
    
</div>