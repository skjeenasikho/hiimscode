<div class="modal fade" id="selectedPopupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Packages</h5>
                <?= (isset($_GET['back']))?'<button type="button" class="close" data-dismiss="modal">&times;</button>':'' ?>
                
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <table class="table">
                        <thead>
                            <th></th>
                            <th>Package</th>
                            <th>Discount %</th>
                            <th>Remaining ₹</th>
                            <th>Pending ₹</th>
                        </thead>
                        <tbody>
                            <?php 
                                if( $packages ){
                                    $uhid = $_GET['uhid']??'';
                                    $back = isset($_GET['back'])?urlencode($_GET['back']):'';
                                    foreach($packages as $key => $value){
                                        $encryptId = encrypt($value->id);
                                        $selected = "";
                                        if( isset($_GET['selectedPack']) && $value->id == decrypt($_GET['selectedPack']) ){
                                            $selected = "checked";
                                        }
                                        echo "<tr class='selectedpackPopUp'>";
                                        echo "<td><input {$selected} type='radio' name='patientPackageId' value='{$encryptId}' data-uhid='{$uhid}' data-back='{$back}' class='form-control'></td>";
                                        echo "<td>{$value->type}</td>";
                                        echo "<td>{$value->discount}</td>";
                                        echo "<td>{$value->remaning_amount}</td>";
                                        echo "<td>{$value->pending}</td>";
                                        echo "</tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary text-light implementPackage">Ok</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.implementPackage', function(){
        let radioInput = $("input[name='patientPackageId']:checked");    
        let radioVal  = radioInput.val();
        if( radioVal ){
            let {uhid, back } = radioInput.data();
            window.location.href = `${baseUrl}wallet/generateOrder?uhid=${uhid}&back=${back}&selectedPack=${radioVal}`;
        }
    })

</script>