
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
            $list = "<div class='init-list card p-3'>
                        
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
                $list = "<div class='init-list card p-3'>";
                $list .= "<div class='accordion_head parentAccordionHead'>{$title}<span class='plusminus'>+</span></div>";
                $list .= "<div class='accordion_body' style='display: none;'>";
                //$list .= "<div class='card-title'>{$title}</div>";
                foreach($data as $key => $value ){
                    $list .= "<div class='accordion_head childAccordionHead'>{$value['visit']}<span class='plusminus'>+</span></div>";
                    $list .= "<div class='accordion_body' style='display: none;'>";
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

function multipleJsonRecord($jsonEncode){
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

function isCheckBoxChecked($key, $value){
    if( isset($value[$key]) &&  $value[$key] ){
        return 'checked';
    }
}

function inArrayCheckBoxChecked($value, $array){
    if( is_array($array) &&  in_array($value, $array) ){
        return 'checked';
    }
}

?>




<div id="tab1" class="tab active">

    <?php include(__DIR__.'/forReception.php'); 
        $display = ( in_array($this->session->userdata('group_id'), [8, 13] ) )?'display:none':'';
    ?>
    
    <div style="<?= $display; ?>">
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
            <label for="tongue" class="control-label">Tongue(जीभ) </label>
            <div style="margin-bottom: 10px;">
                <img src='<?= base_url('images/normal-tongue.png') ?>' style='width: 100px;' />
            </div>
            <div class="row">
                <div class='col-md-12'>
                    <div class="form-group">
                    <!-- tongue[Diseases][] -->
                        <table width="100%" class="table">
                            <tr>
                                <td>
                                    <b>S.No.</b> 
                                </td>
                                <td>
                                    <b>Features</b> 
                                </td>
                                <td>
                                    <b>Remarks</b> 
                                </td>
                            </tr>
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
                                    $tr .= "<td><textarea class='form-control' name='tongue[{$value}]'>{$saveValues}</textarea></td>";
                                    $tr .= "</tr>";
                                    echo $tr;
                                }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'naadi' , 'Naadi(नाडी)'); ?>
            <label for="naadi" class="col-md-8 ">Pulse(नाडी)</label>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    
                    <table width="100%" class="table">
                        <tr>
                            <td>
                                <b>Vaat:</b> 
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
        <?= singleFields($initialAllRecords,'eye', 'Eyes(आँख)') ?>
            <div class="form-group">
                <label for="eyes" class="control-label">Eyes(आँख)</label>
                <input type="text" name="eye" size="15" class="form-control" value="<?= $initialPatientRecord->eye??'' ?>" style="width: 50% !important" >
            </div>
        </div>
        <div class="form-group background-design">
        <?= singleFields($initialAllRecords,'nail', 'Nail(नाखून)') ?>
            <div class="form-group">
                <label for="nail" class="control-label">Nails(नाखून)</label>
                <input type="text" name="nail" size="15" class="form-control" value='<?= $initialPatientRecord->nail??'' ?>' style="width: 50% !important"  >
            </div>
        </div>
        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'patient_full_history' , 'Patient Full History'); ?>
            <div>
                <h5>Patient's Full History</h5>
                <p>Chief Complaints (मुख्य शिकायतें):</p>
                <table class='table'>
                <thead>
                    <th>Symptoms(लक्षण)</th>
                    <th>Duration(अवधि)</th>
                    <th>Initial Scoring(प्रारंभिक स्कोरिंग)</th>
                    <th>Improvement Scoring(सुधार स्कोरिंग)</th>
                </thead>
                <tbody>
                <?php 
                    $patient_full_history = (isset($initialPatientRecord->patient_full_history))?multipleJsonRecord($initialPatientRecord->patient_full_history):[];
                    $x = 0;
                    do { ?>
                        <tr>
                            <td><input type="text" name="patient_full_history[symptoms][]" class="form-control" id="" value="<?= $patient_full_history[$x]['symptoms']??'' ?>"/></td>
                            <td><input type="text" name="patient_full_history[duration][]" class="form-control" id="" value="<?= $patient_full_history[$x]['duration']??'' ?>"/></td>
                            <td><input type="text" name="patient_full_history[initial_score][]" class="form-control" id="" value="<?= $patient_full_history[$x]['initial_score']??'' ?>"/></td>                              
                            <td><input type="text" name="patient_full_history[improvement][]" class="form-control" id="" value="<?= $patient_full_history[$x]['improvement']??'' ?>"/></td>
                        </tr>
                    <?php
                    $x++;
                    } while ($x < count($patient_full_history)); 
                ?>
                
                        
                </tbody>
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>

            </div>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords,'dharn', 'धरण/कोडी') ?>
            <?php $dharn = (isset($initialPatientRecord->dharn) && $initialPatientRecord->dharn )?json_decode(($initialPatientRecord->dharn)):''; ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="" class="col-md-6 control-label">धरण/कोडी:</label>
                        <select name="dharn[dharn]" id="" class="form-control" >
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($dharn->dharn??'') == 'Yes')? 'selected':'' ?> >Yes</option>
                            <option value="No"  <?= (($dharn->dharn??'') == 'No')? 'selected':'' ?>>No</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="" class="col-md-6 control-label">Duration: </label>
                        <input name="dharn[Duration]" id="dharnDuration" class="form-control mt-0" value="<?= $dharn->Duration??'' ?>"  />
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'surgical_procidure_history', 'Surgical Procedure History (सर्जिकल प्रक्रिया का इतिहास)'); ?>
            <div>
                <table class="table">
                    <thead>
                        <th>Surgical Procedure History (सर्जिकल प्रक्रिया का इतिहास)</th>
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
        <?= arrayFields($initialAllRecords, 'history_of_illness', 'History of Past illness (पिछली बीमारी का इतिहास)'); ?>
            <label for="history_of_illness" class="col-md-8 control-label"><b>History of Past illness (पिछली बीमारी का इतिहास):
            </b></label>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class="table">
                        <thead>
                            <th>Diagnosis(निदान)</th>
                            <th>Disease(बीमारी)</th>
                            <th>Treatment / Pathy / Indication (उपचार / पैथी / संकेत)</th>   
                        </thead>
                        <tbody>
                        <?php 
                            $historyOfIllness = (isset($initialPatientRecord->history_of_illness))?multipleJsonRecord($initialPatientRecord->history_of_illness):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td><input type="text" name="history_of_illness[diagnosis][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['diagnosis']??'' ?>"/></td>
                                    <td><input type="text" name="history_of_illness[disease][]" class="form-control" id="" size="15" value="<?= $historyOfIllness[$x]['disease']??'' ?>"/></td>
                                    <td><input type="text" name="history_of_illness[treatment][]" class="form-control" id="" value="<?= $historyOfIllness[$x]['treatment']??'' ?>"/></td>
                                    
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
        <?= arrayFields($initialAllRecords, 'gynaec_history', 'Gynaec/OBS History'); ?>
            <div>
                <h6>Gynaec/OBS History(स्त्री रोग/ओबीएस इतिहास)</h6>
                <table id="gyanaeadd" width="100%" class="table">
                    <thead>
                        <th>Gynaec</th>
                        <th>Menstrual History</th>
                    </thead>
                    <tbody>
                        <?php 
                            $gynaecHistory = (isset($initialPatientRecord->gynaec_history))?multipleJsonRecord($initialPatientRecord->gynaec_history):[];
                            $x = 0;
                            do { ?>
                                <tr>
                                    <td>
                                        <textarea name="gynaec_history[Gynaec][]" class="form-control" ><?= $gynaecHistory[$x]['Gynaec']??'' ?></textarea> 
                                    </td>
                                    <td>
                                        <textarea name="gynaec_history[Menstrual_History][]" class="form-control" ><?= $gynaecHistory[$x]['Menstrual_History']??'' ?></textarea>
                                    </td>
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
        <?= arrayFields($initialAllRecords, 'gastroenterology', 'Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)', 'check'); ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="gastroenterology" class="col-md-8 control-label"><b>Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)</b></label>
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
        <?= arrayFields($initialAllRecords, 'pulmonary_system', 'Pulmonary System/cardiac System <br /> (फुफ्फुसीय प्रणाली/हृदय प्रणाली)', 'check'); ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="pulmonary_system" class="col-md-8 control-label"><b>Pulmonary System/cardiac System <br /> (फुफ्फुसीय प्रणाली/हृदय प्रणाली)</b></label>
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
        <?= arrayFields($initialAllRecords, 'dermatological', 'Dermatological Examination <br /> (त्वचाविज्ञान परीक्षण)', 'check'); ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="dermatological" class="col-md-6 control-label"><b>Dermatological Examination <br /> (त्वचाविज्ञान परीक्षण)</b></label>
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
            <?= arrayFields($initialAllRecords, 'nervous_system', 'Nervous System Examination (तंत्रिका तंत्र परीक्षा)', 'check'); ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="nervous_system" class="col-md-8 control-label"><b>Nervous System Examination (तंत्रिका तंत्र परीक्षा)</b></label>
                        <?php $nervousSystem = isset($initialPatientRecord->nervous_system)?json_decode($initialPatientRecord->nervous_system, true):[]; ?>
                        <div class="form_checkbox">
                            Reflexes <input type="checkbox" name="nervous_system[reflexes]" <?= isCheckBoxChecked('reflexes', $nervousSystem) ?> value="Yes" >
                            An Anomaly <input type="checkbox" name="nervous_system[an_anomaly]" <?= isCheckBoxChecked('an_anomaly', $nervousSystem) ?> value="Yes" >
                            Hemiparesis (if any) <input type="checkbox" name="nervous_system[hemiparesis_if_any]" <?= isCheckBoxChecked('any_hemiparesis', $nervousSystem) ?> value="Yes">
                            Motor Functions <input type="checkbox" name="nervous_system[motor_functions]" <?= isCheckBoxChecked('motor_functions', $nervousSystem) ?> value="Yes" >
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'investigation' , 'Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)'); ?>



            <div id="education">
                <label for="Investigation" class="col-md-6 control-label"><b>Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)</b></label>
                <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#exampleModal">
                    Investigation Test
                </button>
            </div>
        </div>
        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'diagnisis', 'Provisional Diagnosis/Final Diagnosis/Line of Treatment'); ?>
            <table class='table'>
                <tr>
                    <th>Provisional Diagnosis</th>
                    <th>Final Diagnosis</th>
                    <th>Line of Treatment</th>
                </tr>
                <?php $diagnisis = isset($initialPatientRecord->diagnisis)?json_decode($initialPatientRecord->diagnisis, true):[]; ?>
                <tr>
                    <td><input type="text" name="diagnisis[provisional]" class="form-control" id="" value="<?= $diagnisis['provisional']??'' ?>"/></td>
                    <td><input type="text" name="diagnisis[final]" class="form-control" id="" value="<?= $diagnisis['final']??'' ?>"/></td>
                    <td><textarea name="diagnisis[line_treatment]" class="form-control" ><?= $diagnisis['line_treatment']??'' ?></textarea></td>
                </tr>
            </table>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'balance_disorders', 'Balance disorders (संतुलन विकार)'); ?>
            <label for="balance_disordrs" class="col-md-6 control-label"><b>Balance disorders (संतुलन विकार)</b></label>
            <?php $balanceDisorders = isset($initialPatientRecord->balance_disorders)?json_decode($initialPatientRecord->balance_disorders, true):[]; ?>
            <table class='table'>
                <thead>
                    <th>Sitting</th>
                    <th>Standing</th>
                </thead>
                <tbody>
                    <tr>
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
                </tbody>
            </table>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'coordinatien', 'Coordination (समन्वय)'); ?>
            <div>
                <label for="coordinatien" class="col-md-6 control-label"><b>Coordination (समन्वय)</b></label>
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
                        <td><textarea type="text" name="coordinatien[comment]"  class="form-control" ><?= $coordinatien['comment']??'' ?></textarea></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'pain_scale', 'Pain Scale'); ?>
            <label for="pain_scale" class="col-md-6 control-label"><b>Pain Scale:</b></label>
            <?php $painScale = isset($initialPatientRecord->pain_scale)?json_decode($initialPatientRecord->pain_scale, true):[]; ?>
            <table class='table'>
                <tbody>
                    <tr>
                        <td style="width: 30%;"><b>No Pain (कोई दर्द नहीं)</b></td>
                        <td style="width: 25%;"><span style='font-size:20px;'>&#128522;</span></td>
                        <td style="width: 25%;">0</td>
                        <td style="width: 20%;"><input type="checkbox" name="pain_scale[no_pain]" <?= isCheckBoxChecked('no_pain', $painScale) ?> value="Yes" class="form-control" ></td>
                    </tr>
                    <tr>
                        <td><b>Mild (हल्का)</b></td>
                        <td><span style='font-size:20px;'>&#128522;</span></td>
                        <td>1-3</td>
                        <td><input type="checkbox" name="pain_scale[mild]" <?= isCheckBoxChecked('mild', $painScale) ?> value="Yes" class="form-control" ></td>
                    </tr>
                    <tr>
                        <td><b>Moderate Severe (मध्यम गंभीर)</b></td>
                        <td><span style='font-size:20px;'>&#128528; &#128529;</span></td>
                        <td>4-6</td>
                        <td><input type="checkbox" name="pain_scale[moderate_severe]" <?= isCheckBoxChecked('moderate_severe', $painScale) ?> value="Yes" class="form-control" >
                    </tr>
                    <tr>
                        <td><b>Very Severe (कड़ी से कड़ी)</b></td>
                        <td><span style='font-size:20px;'>&#128530;</span></td>
                        <td>7-9</td>
                        <td><input type="checkbox" name="pain_scale[very_severe]" <?= isCheckBoxChecked('very_severe', $painScale) ?> value="Yes" class="form-control" ></td>
                    </tr>
                    <tr>
                        <td><b>Worst Possible (सबसे ख़राब संभव)</b></td>
                        <td><span style='font-size:20px;'>&#128557;</span></td>
                        <td>10</td>
                        <td><input type="checkbox" name="pain_scale[worst_possible]" <?= isCheckBoxChecked('worst_possible', $painScale) ?> value="Yes" class="form-control" ></td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'poorav_karma', 'Poorva Karma (पूर्वा कर्म)'); ?>
            <label for="poorav_karma" class="col-md-8 control-label"><b>Poorva Karma (पूर्वा कर्म)</b></label>
            <?php $pooravKarma = isset($initialPatientRecord->poorav_karma)?json_decode($initialPatientRecord->poorav_karma, true):[]; ?>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class='table'>
                        <tr>
                            <th>Days Medicine</th>
                            <th>Benefits, Risk</th>
                            <th>Next follow up advice</th>
                            <th>Next follow up date</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="poorav_karma[Days_Medicine]" value="<?= $pooravKarma['Days_Medicine']??'' ?>" class="form-control" ></td>
                            <td><input type="text" name="poorav_karma[Benefits]" value="<?= $pooravKarma['Benefits']??'' ?>"  class="form-control"></td>
                            <td><input type="text" name="poorav_karma[Next_follow_up_advice]" value="<?= $pooravKarma['Next_follow_up_advice']??'' ?>" class="form-control"></td>
                            <td><input type="text" name="poorav_karma[Next_follow_up_date]" value="<?= $pooravKarma['Next_follow_up_date']??'' ?>" class="form-control"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'pradhan_karma', 'Pradhan Karma (प्रधान कर्म)'); ?>
            <label for="poorav_karma" class="col-md-8 control-label"><b>Pradhan Karma (प्रधान कर्म)</b></label>
            <?php $pradhanKarma = isset($initialPatientRecord->pradhan_karma)?json_decode($initialPatientRecord->pradhan_karma, true):[]; ?>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class='table'>
                        <tr>
                            <th>Days Medicine</th>
                            <th>Benefits, Risk</th>
                            <th>Next follow up advice</th>
                            <th>Next follow up date</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="pradhan_karma[Days_Medicine]" value="<?= $pradhanKarma['Days_Medicine']??'' ?>" class="form-control" ></td>
                            <td><input type="text" name="pradhan_karma[Benefits]" value="<?= $pradhanKarma['benifits1']??'' ?>"  class="form-control"></td>
                            <td><input type="text" name="pradhan_karma[Next_follow_up_advice]" value="<?= $pradhanKarma['Next_follow_up_advice']??'' ?>" class="form-control"></td>
                            <td><input type="text" name="pradhan_karma[Next_follow_up_date]" value="<?= $pradhanKarma['Next_follow_up_date']??'' ?>" class="form-control"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'paschat_karma', 'Paschat Karma (पाश्चात् कर्म)'); ?>
            <label for="poorav_karma" class="col-md-8 control-label"><b>Paschat Karma (पाश्चात् कर्म)</b></label>
            <?php $paschatKarma = isset($initialPatientRecord->paschat_karma)?json_decode($initialPatientRecord->paschat_karma, true):[]; ?>
            <div class="row">
                <div class="form-group col-md-8 control-label">
                    <table class='table'>
                        <tr>
                            <th>Days Medicine</th>
                            <th>Benefits, Risk</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="paschat_karma[Days_Medicine]" value="<?= $paschatKarma['Days_Medicine']??'' ?>" class="form-control" ></td>
                            <td><input type="text" name="paschat_karma[Benefits]" value="<?= $paschatKarma['Benefits']??'' ?>"  class="form-control"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'panchkarma', 'Panch Karma (पंचकर्म)'); ?>
            <label for="panch_karma" class="col-md-8 control-label"><b>Panch Karma (पंचकर्म)</b></label>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class='table' id="addpanchkarma" class='table'>
                        <tr>
                            <th style="width: 40%;">Therapy</th>
                            <th>Duration</th>
                            <th>Daily/Alternate</th>
                            <th>No of days</th>
                            <?php 
                                if( isset($initialPatientRecord->id) ){
                                    echo "<th>Reason of change</th>";
                                }
                            ?>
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
                                        <select class="select2  form-control" name="panchkarma[Therapy][]" id="panchkarmaName" >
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
                                    <td><input type="text" name="panchkarma[Duration][]" value="<?= $panchkarmaRecord[$x]['Duration']??'' ?>"  class="form-control mt-0"></td>
                                    <td>
                                        <select name="panchkarma[Daily/Alternate][]" class="form-control" >
                                            <option value="">--select--</option>
                                            <option <?= ($panchkarmaRecord[$x]['Daily/Alternate']??'' == 'Daily' )?'selected':'' ?> value="Daily">Daily</option>
                                            <option <?= ($panchkarmaRecord[$x]['Daily/Alternate']??'' == 'Alternate' )?'selected':'' ?>  value="Alternate">Alternate</option>
                                            
                                        </select>
                                    </td>
                                    <td>
                                        <select name="panchkarma[No_of_days][]" class="form-control" >
                                            <option value="">--select--</option>
                                            <?php 
                                                for($i = 1; $i < 11; $i++){
                                                    $select = "";
                                                    if( isset($panchkarmaRecord[$x]['No_of_days']) && $i == $panchkarmaRecord[$x]['No_of_days']??'' ){
                                                        $select = "selected";
                                                    }
                                                    echo "<option {$select} value='{$i}'>{$i}</option>";
                                                }
                                            ?>
                                        </select>
                                    </td>
                                    <?php 
                                        if( isset($initialPatientRecord->id) ){
                                            $change = $panchkarmaRecord[$x]['Change_reason']??'';
                                            echo "<td><textarea name='panchkarma[Change_reason][]' class='form-control'>{$change}</textarea></td>";
                                        }
                                    ?>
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
        <?= arrayFields($initialAllRecords, 'treatment', 'Treatment (इलाज)'); ?>
            <label for="panch_karma" class="col-md-12 control-label"><b>Treatment (इलाज)</b></label>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class='table' id="addmedicine" class='table wrap'>
                        <tr>
                            <th>Medicine</th>
                            <th>QTY</th>
                            <th>Frequency</th>
                            <th>Dosage</th>
                            <th style="width: 20%;">Days</th>
                        </tr>
                        <?php $treatment = isset($initialPatientRecord->treatment)?multipleJsonRecord($initialPatientRecord->treatment):[];  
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
                    <input type="button" class="addmedicine mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
                </div>
            </div>
        </div>

        <div class="form-group background-design">
        <?= arrayFields($initialAllRecords, 'diagnosis', 'Diagnosis (निदान)'); ?>
            <label for="panch_karma" class="col-md-8 control-label"><b>Diagnosis (निदान)</b></label>
            <div class="row">
                <div class="form-group col-md-12 control-label">
                    <table class='table' class='table wrap'>
                        <thead>
                            <th>Diagnosis</th>
                            <th>Sub Diagnosis</th>
                            <th>Ayurvedic</th>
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
                                                        
                                                        if( $details['rdiagnosis'] == $value->id ){
                                                            $selected = 'selected';
                                                            if(isset($diagnosisDetails[$x]['ids_child']) && !empty($diagnosisDetails[$x]['ids_child']) ){
                                                                $childId = $diagnosisDetails[$x]['ids_child'];
                                                            }else{
                                                                $childId = $details['rsub_diagnosis'];
                                                            }
                                                        }
                                                        if( $x > 0 ){
                                                            $selected = '';
                                                            if( $diagnosisDetails[$x]['ids_parent'] == $value->id ){
                                                                $selected = 'selected';
                                                                if(isset($diagnosisDetails[$x]['ids_child']) && !empty($diagnosisDetails[$x]['ids_child']) ){
                                                                    $childId = $diagnosisDetails[$x]['ids_child'];
                                                                }else{
                                                                    $childId = $details['rsub_diagnosis'];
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
                                    <td>
                                        <textarea name="diagnosis[ayurvedic][]" class="form-control" ><?= $diagnosisDetails[$x]['ayurvedic']??'' ?></textarea>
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
    </div>
</div>

<?php include(__DIR__.'/investigationRequired.php'); ?>