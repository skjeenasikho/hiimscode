<?php
$NutritionalAssessmentForm = $details;
$dietHistory = multipleJsonRecord($NutritionalAssessmentForm['diet_history'] ?? []);
$nAfHistory = multipleJsonRecord($pastHistory);

?>
<section class="section form-group overflow-hidden">
    <label for="poorav_karma" class="control-label gray w-100"><b>Diet History (आहार इतिहास)</b></label>
    <?php visitHistory(['visitHistory' => $nAfHistory['diet_history'] ?? [], 'type' => 'col']);
    $x = 0;
    do { ?>
    <div class="row m-0">
        <div class="col">
            <?php if (!$x) { ?>
            <label class="m-0">Date<span class='text-danger'>*</span></label>
            <?php } ?>
            <input type="date" name="diet_history[Date][]" required value="<?= $dietHistory[$x]['Date'] ?? '' ?>"
                class="form-control" >
        </div>
        <div class="col <?= ($x) ? 'd-flex' : ''; ?>">
            <?php if (!$x) { ?>
            <label class="m-0">Diet Detail<span class='text-danger'>*</span></label>
            <?php } ?>
            <textarea name="diet_history[Diet-Detail][]" required rows="1"
                class="form-control"><?= $dietHistory[$x]['Diet-Detail'] ?? '' ?></textarea>
            <?php if ($x) {
                    echo '<div class="trash-col bg-danger p-1 removeClone rounded-right"><i class="fa fa-trash  text-light" aria-hidden="true"></i></div>';
                } ?>
        </div>
    </div>
    <?php
        $x++;
    } while ($x < count($dietHistory));
    ?>
</section>

<!-- medical History -->

<?php

$medicialHistoryLabel = [
    'Diabetes' => 'Diabetes (मधुमेह)',
    'HTN' => 'HTN (hypertension - उच्च रक्तचाप)',
    'Coronary_Artery_Disease' => 'Coronary Artery Disease',
    'Thyroid' => 'Thyroid (थाइरोइड)',
];

if(isset($patientDetails->gender) && $patientDetails->gender != 'male' ){
    $medicialHistoryLabel = $medicialHistoryLabel + ['Menstrual' => 'Menstrual (मासिक)'];
}
    ?>
<section class="section form-group overflow-hidden">
    <label for="medical_history" class="control-label gray w-100"><b> Medical History (please give full
            details)</b></label>
    <?php visitHistory(['visitHistory' => $nAfHistory['Medical_History'] ?? [], 'type' => 'col']); ?>
    <div class="row mb-2 m-0">
        <table class="table table-borderless col-md-12">
            <thead>
                <?php
                foreach ($medicialHistoryLabel as $key => $value) {
                    echo "<th>{$value}</th>";
                }
                ?>
            </thead>
            <tbody>
                <tr>
                    <?php foreach ($medicialHistoryLabel as $key => $value) { ?>
                    <td>
                        <select name="Medical_History[<?= $key ?>][dropdown]" class="form-control mb-2">
                            <option value="">--select--</option>
                            <option value="Yes"
                                <?= (isset($NutritionalAssessmentForm['Medical_History'][$key]['dropdown']) && $NutritionalAssessmentForm['Medical_History'][$key]['dropdown'] == 'Yes' )? 'selected' : '' ?>>
                                Yes</option>
                            <option value="no"
                                <?= (isset($NutritionalAssessmentForm['Medical_History'][$key]['dropdown']) && $NutritionalAssessmentForm['Medical_History'][$key]['dropdown'] == 'no' )? 'selected' : '' ?>>
                                No</option>
                        </select>
                        <textarea class="form-control" name="Medical_History[<?= $key ?>][remark]" placeholder="Remarks"
                            rows="3"><?= $NutritionalAssessmentForm['Medical_History'][$key]['remark'] ?? '' ?></textarea>
                    </td>
                    <?php } ?>
            </tbody>
        </table>

    </div>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='NutritionalAssessmentForm[summary_remark]' rows="1" class='form-control m-0'><?= ($NutritionalAssessmentForm['NutritionalAssessmentForm']['summary_remark']?? '') ?></textarea>
    </div>
</section>