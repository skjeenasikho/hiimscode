<?php $panchkarma = $details['Ayurvedic_Therapies']??[]; 
$panchkarmaRemark = $details['AyurvedicTherapies']??[]; 
$panchkarmaFullHistory = multipleJsonRecord($pastHistory);


visitHistory(['visitHistory' => $panchkarmaFullHistory['Ayurvedic_Therapies']??[], 'singleData' => true ]);
?>
<div class='row m-0'>
    <label class="col-md-12"><b>Ayurvedic Therapies (Panchkarmas & Upkarmas)</b></label>
    <div class="col-md-6 form-group">
        <label>Poorva Karma</label>
        <select name='Ayurvedic_Therapies[poorva_karma][poorva_karma]' class='form-control'>
            <option value=''>--Select--</option>
            <option value='Deepan' <?= ($panchkarma['poorva_karma']['poorva_karma']?? '') == 'Deepan' ? 'selected' : ''; ?> >Deepan</option>
            <option value='Pachan' <?= ($panchkarma['poorva_karma']['poorva_karma']?? '') == 'Pachan' ? 'selected' : ''; ?> >Pachan</option>
            <option value='Snehan' <?= ($panchkarma['poorva_karma']['poorva_karma']?? '') == 'Snehan' ? 'selected' : ''; ?> >Snehan</option>
            <option value='Svedan' <?= ($panchkarma['poorva_karma']['poorva_karma']?? '') == 'Svedan' ? 'selected' : ''; ?> >Svedan</option>
            <option value='N/A'    <?= ($panchkarma['poorva_karma']['poorva_karma']?? '') == 'N/A' ? 'selected' : ''; ?> >N/A</option>
        </select>
    </div>
    <div class="col-md-6">
        <label>Medicine / Type</label>
        <textarea type='text' name='Ayurvedic_Therapies[poorva_karma][Medicine_Type]' rows="1" class='form-control m-0'><?= ($panchkarma['poorva_karma']['Medicine_Type']?? '') ?></textarea>
    </div>


    <label class="col-md-12"><b>Pradhan Karma (प्रधान कर्म)</b></label>
    <div class="col-md-6 form-group">
        <label>Panchkarma</label>
        <select name='Ayurvedic_Therapies[pradhan_karma][pradhan_karma]' class='form-control'>
            <option value=''>--Select--</option>
            <option value='Vaman' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'Vaman' ? 'selected' : ''; ?> >Vaman</option>
            <option value='Verechan' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'Verechan' ? 'selected' : ''; ?> >Verechan</option>
            <option value='Nasya' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'Nasya' ? 'selected' : ''; ?> >Nasya</option>
            <option value='Basti' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'Basti' ? 'selected' : ''; ?> >Basti</option>
            <option value='Rakt Mokshan' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'Rakt Mokshan' ? 'selected' : ''; ?> >Rakt Mokshan</option>
            <option value='N/A' <?= ($panchkarma['pradhan_karma']['pradhan_karma']?? '') == 'N/A' ? 'selected' : ''; ?> >N/A</option>
            
        </select>
    </div>
    <div class="col-md-6">
        <label>Remarks</label>
        <textarea type='text' name='Ayurvedic_Therapies[pradhan_karma][remark]' rows="1" class='form-control m-0'><?= ($panchkarma['pradhan_karma']['remark']?? '') ?></textarea>
    </div>

    <label class="col-md-12"><b>Paschat Karma (पाश्चात् कर्म)</b></label>
    <div class="col-md-6 form-group">
        <label>Paschat Karma</label>
        <select name='Ayurvedic_Therapies[paschat_karma][paschat_karma]' class='form-control'>
            <option value=''>--Select--</option>
            <option value='Sansarajan Karma' <?= ($panchkarma['paschat_karma']['paschat_karma']?? '') == 'Sansarajan Karma' ? 'selected' : ''; ?> >Sansarjan Karma</option>
            <option value='Any Other Upkarma' <?= ($panchkarma['paschat_karma']['paschat_karma']?? '') == 'Any Other Upkarma' ? 'selected' : ''; ?> >Any Other Upkarma</option>
            <option value='N/A' <?= ($panchkarma['paschat_karma']['paschat_karma']?? '') == 'N/A' ? 'selected' : ''; ?> >N/A</option>
        </select>
    </div>
    <div class="col-md-6">
        <label>Remarks</label>
        <textarea type='text' name='Ayurvedic_Therapies[paschat_karma][remark]' rows="1" class='form-control m-0'><?= ($panchkarma['paschat_karma']['remark']?? '') ?></textarea>
    </div>

    <label class="col-md-12"><b>Other Therapies</b></label>
    <div class="col-md-6 form-group">
        <label>Therepy</label>
        <textarea class="form-control m-0"  name="Ayurvedic_Therapies[other_therapies][therepy]"><?= ($panchkarma['other_therapies']['therepy']?? '') ?></textarea>
    </div>
    <div class="col-md-6">
        <label>Remarks</label>
        <textarea type='text' name='Ayurvedic_Therapies[other_therapies][remark]' rows="1" class='form-control m-0'><?= ($panchkarma['other_therapies']['remark']?? '') ?></textarea>
    </div>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='AyurvedicTherapies[summary_remark]' rows="1" class='form-control m-0'><?= ($panchkarmaRemark['summary_remark']?? '') ?></textarea>
    </div>
</div>
