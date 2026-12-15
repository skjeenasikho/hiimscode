<style>
    .arogyaContainer .addButton{
        position: absolute;
        right: 0;
        margin: 6px;
        top: 0px;
    }
    #arogyaBranchRule_filter{
        display: none;
    }

    #arogyaBranchRule tr th{
        border: none;
    }
    #arogyaBranchRule thead th{
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 2;
        vertical-align: baseline;
    }
    .table-scroll{
        scrollbar-width: thin;
        scrollbar-color: #888 #f1f1f1;
    }

    /* Chrome, Edge, Safari */
    .table-scroll::-webkit-scrollbar{
        width: 6px;
        height: 6px;
    }

    .table-scroll::-webkit-scrollbar-track{
        background: #f1f1f1;
        border-radius: 100px;
    }

    .table-scroll::-webkit-scrollbar-thumb{
        background: #888;
        border-radius: 100px;
    }

    .table-scroll::-webkit-scrollbar-thumb:hover{
        background: #555;
    }

    .categoriesContain .alert .points{
        display: flex;
    }

    .loyalty-section {
        background: #fff;
        border-radius: 12px;
        padding: 10px 0px;

    }

    .loyalty-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #222;
    }

    .loyalty-card {
        background: #f8fbf8;
        border: 1px solid #e4eee4;
        text-align: center;
        transition: 0.3s;
        position: relative;
    }

    .loyalty-icon {
        color: #28a745;
        font-size: 20px;
    }

    .loyalty-points {
        font-weight: bold;
        padding: 12px;
    }

    .loyalty-name{
        padding: 12px 12px 0px 12px;
    }

    .card-layout.position-absolute {
        background: rgba(11, 108, 75, 0.85);
        width: 100%;
        height: 100%;
        color: #fff;
        align-content: center;
        z-index: 1;
        top: 0;
        right: 0;
        opacity: 0;
        visibility: hidden;
        transition: all .3s ease;
    }

    .loyalty-card:hover > .card-layout.position-absolute {
        opacity: 1;
        visibility: visible;
    }

    <?php //datatableStyle("arogyaBranchRule"); ?>
</style>
<div class="card arogyaContainer" style="box-shadow: none; background: transparent;">
    <div class="card-header position-relative">
        Swadeshi Health Card Branch Status
    </div>
</div>
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body table-scroll" style="height: calc(100vh - 180px );overflow-y: auto;margin-top: 0px;padding-top: 0;">
                <input type="hidden" id="loginBranchId" value='<?= getBranch() ?>'>
                <?php if(isset($allBranch)){ ?>
                        <input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
                <?php } ?>
                    <div style="clear:both;"></div>
                    <div class="d-flex align-items-center justify-content-between mt-2 pb-1 border-bottom">
                        <h5>Branches</h5>
                        <a href="javascript:;" title="Add" data-url="arogya/saveBranchCoinRule"
                            class="btn btn-info text-light customPopup">
                            Add
                        </a>
                    </div>
                <?php 
                    $header = [
                        [ 'name' => 'Branch'],
                        [ 'name' => 'Status'],
                        [ 'name' => 'Actions']
                    ];
                    echo renderDatatable(['headers' => $header, 'id' => 'arogyaBranchRule', 'class' => 'arogyaBranchRule','skalton' => 3, 'additionalClasses' => 'table-borderless' ]);
                ?>
        
                <div style="clear:both;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-body table-scroll" style="height: calc(100vh - 180px );overflow-y: auto;margin-top: 0px;padding-top: 0;">
                <div class="loyalty-section">

                    <?php 
                        if($pointsCategories){
                            foreach($pointsCategories as $key => $value){
                                echo "<div class='loyalty-title'>
                                        <i class='fa fa-star-o text-success mr-2'></i>
                                            {$key}
                                    </div>
                                    <div class='containerLoyal' style='display: flex; justify-content: space-between; margin-bottom: 16px;'>";
                                foreach($value as $childKey => $childValue){
                                    $type  = in_array('init', $childValue) ? 'Points' : '%';
                                    $value = current(array_filter($childValue, 'is_numeric'));
                                    $label = ucfirst((str_replace(['_by', '_to'], '', $childKey)));
                                    $dataId = json_encode($childValue);
                                    echo "<div class='card-loyal ' style='width: 100px;'>
                                            <div class='loyalty-card position-relative'>
                                                <a href='javascript:;' class='card-layout customPopup position-absolute' data-url='arogya/editPointsOrPercent' data-id='{$dataId}' ><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Edit</a>
                                                <div class='loyalty-name'>
                                                    {$label}
                                                </div>
                                                <div class='loyalty-points'>
                                                    {$value} {$type}
                                                </div>
                                            </div>
                                        </div>";
                                }
                                    echo 
                                    "</div>";         

                            }
                        }

                    ?>
                        
                    </div>

                </div>
                <?php //pre($pointsCategories); ?>
            </div>
        </div>
    </div>
</div>
</div>
<?php section('script') ?>
    <script>
        $('.popupSelect2').select2();
        $('.arogyaBranchList').select2();
    </script>
<?php end_section() ?>