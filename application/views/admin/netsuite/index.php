<style>

    table.dataTable th {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
    }

    table.dataTable td {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
        text-align: center;
        height: 25px;
    }
    table.dataTable td.child {
        text-align: justify;
    }
    table.dataTable {
        border-collapse: separate;
        empty-cells: hide;
    }
    .SerachDatatableFilter span{
        position: absolute;
        right: 0;
        z-index: 2;
        top: 0px;
        padding: 7px;
        background: transparent;
        color: black;
        cursor: pointer;
    }
    .SerachDatatableFilter input:focus{
        border: 1px solid #dbdbdb;
    }

    .SerachDatatableFilter input{
        padding-right: 28px;
        padding-left: 5px;
    }
    .form-group.has-search.position-relative.SerachDatatableFilter {
        margin-bottom: 2px;
    }

    #netsuiteDatatable_filter{
        display: none !important;
    }

    .table thead th{
        vertical-align: top !important;
    }

    #netsuiteDatatable thead tr th:nth-child(2){
        width: 200px !important;
    }

</style>

<div class="row">
	<div class="col-md-12">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Netsuite History'); ?></h5>
	</div>
	<?php
	 if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } ?>
    <input type='hidden' id="slug" value = "<?= htmlspecialchars(json_encode($slug), ENT_QUOTES, 'UTF-8') ?>" />
    <input type='hidden' id="status" value = "<?= htmlspecialchars(json_encode([ ['name' => 'SUCCESS', 'id' => 'SUCCESS'], ['name' => 'ERROR', 'id' => 'ERROR'] ]), ENT_QUOTES, 'UTF-8') ?>" />

	<div class="col-md-12">
		<div class='pt-4 pb-4'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
				<div class="col-md-6" style="display: flex;">
                    <form action='<?= base_url('admin/netsuite/retrySyncBySlug') ?>' method="POST">
                        <div style="display: flex; justify-content: center; align-items: anchor-center; ">
                            <div class="form-group mr-2">
                                <label>Retry Date</label>
                                <input name="retryDate" class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Retry Sync</label>
                                <select class="form-control" name='syncgroup'>
                                    <option value=''> --Select-- </option>
                                    <?php 
                                        if($slug){
                                            foreach($slug as $value){
                                                echo "<option value='{$value['id']}'>{$value['name']}</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group ml-2">
                                <label>Limit</label>
                                <select class="form-control" name='limit'>
                                    <option value='50'>50</option>
                                    <option value='100'>100</option>
                                    <option value='300'>300</option>
                                    <option value='500'>500</option>
                                    <option value='1000'>1000</option>
                                </select>
                            </div>
                            <button type='submit' class='btn btn-success ml-3 text-light' id='retryApply' style="margin-top: 10px;">Apply</button>
                        </div>
                    </form>
				</div>
				<div class="col-md-5">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>
				<div class='col-md-1' style="display: flex;justify-content: center;" >
					<div>
						<label></label>
						<button class="btn btn-success mt-2 text-light" id="resetDatatable">Reset</button>
					</div>
				</div>

			</div>
		</div>
		
	</div>
</div>



<!--End of Action//-->
 <div style="clear:both;"></div>

 <?php 
	$header = [
		[ 'name' => '#' ],
		[ 'name' => 'Branch'],
		[ 'name' => 'Primary ID'],
		[ 'name' => 'UHID'],
		[ 'name' => 'Script No'],
		[ 'name' => 'Slug'],
		[ 'name' => 'Status'],
		[ 'name' => 'Created at'],
		[ 'name' => 'Request'],
		[ 'name' => 'Response'],
		[ 'name' => 'Sync'],
		[ 'name' => 'Actions']
	];
	echo renderDatatable(['headers' => $header, 'id' => 'netsuiteDatatable', 'class' => 'netsuiteDatatable','skalton' => 6 ]);
?>

<div style="clear:both;"></div>
<?php section('script') ?>
<script>

    $(document).on('click', '.retrySync', function(e){
        e.preventDefault();
        let url = $(this).attr('href');
        Swal.fire({
            title: "Do you want to retry the sync?",
            showCancelButton: true,
            confirmButtonText: "Retry",
        }).then((result) => {
            if (result.isConfirmed){
                window.location.href= url;
            }
        });
    })


    function formatJson(e) {
        let jsonContainer = e.closest('.jsonContainer');
        let unbeauty = jsonContainer.querySelector('.unbeauty').textContent;
        let beautifyCode = jsonContainer.querySelector('.beautifyCode')
        try {
            const parsed = JSON.parse(unbeauty);
            beautifyCode.style.whiteSpace = 'pre-wrap';
            beautifyCode.innerHTML = syntaxHighlight(JSON.stringify(parsed, null, 2));
            jsonContainer.querySelector('.unbeauty').style.display = "none"
        } catch(e) {
            beautifyCode.innerHTML = '<span style="color:red">Invalid JSON: ' + e.message + '</span>';
        }
    }

    function syntaxHighlight(json) {
        json = json.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
        return json.replace(
            /("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,
            match => {
                let cls = 'color:#854F0B';
                if (/^"/.test(match)) {
                    cls = /:$/.test(match) ? 'color:#185FA5;font-weight:500' : 'color:#3B6D11';
                } else if (/true|false/.test(match)) {
                    cls = 'color:#534AB7';
                } else if (/null/.test(match)) {
                    cls = 'color:#993556';
                }
                return `<span style="${cls}">${match}</span>`;
            }
        );
    }

    document.addEventListener('click', function(e){
        if(e.target.className == 'jsonBeautify' ){
            formatJson(e.target);
        }
    })

    $(function() {
        $('input[name="retryDate"]').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minYear: 2026,
            autoApply: false,
            maxYear: parseInt(moment().format('YYYY'), 10),
            applyButtonClasses: 'btn-primary text-light',
            locale: {
                applyLabel: 'Apply',
                format: 'DD-MM-YYYY'    
            }
        }, function(start, end, label) {
            var years = moment().diff(start, 'years');
            $('input[name="retryDate"]').val(start.format('DD-MM-YYYY'));  
        });
    });


</script>

<?php end_section() ?>