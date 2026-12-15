<div class="row mb-5">
    <div class="col-md-2">
        <h5 class="font-20">Select IAF Form Type</h5>
    </div>

    <div class="col-md-3">
        <form action="<?= base_url('doctor/appointment/patientIAF/' . $visitId) ?>"
            method="post"
            id="iaf_type_form">

            <select name="iaf_form" id="iaf_select" class="form-control">
                <option value="">---- Select Form ----</option>
                <option value="general">General</option>
                <option value="joint_disease">Joint Disease</option>
                <option value="liver_disease">Liver Disease</option>
                <option value="kidney_disease">Kidney Disease</option>
                <option value="cancer">Cancer</option>
                <option value="skin_disease">Skin Disease</option>
            </select>

        </form>
    </div>
</div>

<script>
    $(document).on('change', '#iaf_select', function() {

        const value = $(this).val();

        if (!value) {
            return;
        }

        document.getElementById('iaf_type_form').submit();
    });
</script>