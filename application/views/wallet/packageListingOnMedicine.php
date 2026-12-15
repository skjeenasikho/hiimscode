<?php 

    

    if( isset($uhidForWallet) ){
        $walletPackage = getOnlyPackages($uhidForWallet); 
    }
    $walletPackage = releaseAmountForTPA($patientArr['uhid'], $walletPackage);

    if($walletPackage  ){
        $selectedPack = (isset($_GET['selectedPackage']) && !empty($_GET['selectedPackage']))? array_filter(explode('_', base64_decode($_GET['selectedPackage']))):'';
        $countPackage = count($walletPackage);
        $isCountSelected = ( !empty($selectedPack) && count($selectedPack) == $countPackage )?true:false;
        if( isset($isServices) && $isServices ){
            $walletPackage = array_filter($walletPackage, function($value){
                return $value->sanklp_type == 'advance';
            });
        }

        $isAdvacneWalletExist = array_filter($walletPackage, function($value){
            return $value->sanklp_type == 'advance';
        });

        if( $walletPackage && count($walletPackage) > 0 ){ ?>
            <div class="col-md-4 pl-1">
                <div class="packageListOnMedicine">
                    <table class="table table-striped m-0 table-bordered">
                        <tbody>
                            <?php 

                                $walletTypeList = [];

                                usort($walletPackage, function ($a, $b) {
                                    return $a->pwp_id <=> $b->pwp_id;
                                });

                                foreach($walletPackage as $key => $value){
                                    $sankalpType = 'Shuddhi-Sanklp-OPD';
                                    if( $value->sanklp_type == 'ipd' ){
                                        $sankalpType = 'Shuddhi-Sanklp-IPD';
                                    }
                                    elseif($value->sanklp_type == 'mmb'){
                                        $sankalpType = 'Madhumeh Mukt Bharat';
                                    }
                                    elseif($value->sanklp_type == 'advance'){
                                        $sankalpType = 'Jeena Sikho Wallet';
                                    }
                                    if( isset($isServices) && $isServices &&  $value->sanklp_type !== 'advance' ){
                                        continue;
                                    }
                                    $walletTypeList[$sankalpType][] = $value;
                                }

                                $i = 0;
                                foreach($walletTypeList as $key => $value){
                                    
                                    echo "<tr>
                                            <td><h6 style='font-size:12px;'>". str_replace('-', " ", $key). "</h6></td>
                                            <td style='font-size:12px;' >Amount</td>
                                            <td style='font-size:12px;' >Status</td>
                                        </tr>";
                                    foreach($value as $list){ 
                                        $status = ($list->status && date('Y-m-d H:i:s', strtotime($list->expire)) > date('Y-m-d H:i:s') )?"<span class='badge badge-success'>Active</span>": "<span class='badge badge-danger'>Inactive</span>";
                                        $selected = "";
                                        $dNone = 'd-none';                                        
                                        if( !empty($selectedPack) && in_array($list->pwid, $selectedPack)){
                                            $selected = "selectedWallet";
                                            $dNone = '';
                                        }
                                        echo "<tr class='selectWallet {$selected} cursor-pointer' walletId='{$list->pwid}' walletstatus = '{$list->status}'>
                                        <td style='font-size:12px;'>{$list->type}</td>
                                        <td style='font-size:12px;' class='position-relative'>{$list->pwrm}<span class='{$dNone} position-absolute' style='right:10px;' ></span></td>
                                        <td>{$status}</td>
                                        </tr>
                                    ";
                                    }
                                    $i++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php   }

        $isActiveWallet = array_column($walletPackage, 'status', 'pwid');

        $activeWallet = array_filter($walletPackage, function ($value) use ($isActiveWallet) {
            return isset($isActiveWallet[$value->pwid]) && $isActiveWallet[$value->pwid] == 1 && strtotime($value->expire) > time();
        });
        $walletPackage = $activeWallet;

     } ?>
<script>
    document.querySelectorAll('.checkAllPack').forEach(function(checkAllElement) {
        checkAllElement.addEventListener('change', function() {
            let isChecked = this.checked;
            let parentContainer = this.closest('.table');
            if (parentContainer) {
                parentContainer.querySelectorAll('.packageId').forEach(function(checkbox) {
                    checkbox.checked = isChecked;
                });
            }
        });
    });

    var applyWallet = document.querySelectorAll('.selectWallet');
    if (applyWallet.length > 0) {
        applyWallet.forEach(function(checkElement) {
            checkElement.addEventListener('click', function(e){
                let walletid = this.getAttribute('walletid');
                let walletstatus = this.getAttribute('walletstatus');
                if(walletstatus == 1 ){
                    this.classList.toggle('selectedWallet');
                    this.children[1].children[0].classList.toggle('d-none');
                    redirectWallet();
                }
            })
        });
    }

    var redirectWallet = () => {
        let selectedWallet = document.querySelectorAll('.selectedWallet');
        let selectedArray = [];
        selectedWallet.forEach(function(element){
            let walletid = element.getAttribute('walletid');
            selectedArray.push(walletid)
        })
        let red = selectedArray.join('_');
        window.location.href = `?selectedPackage=${btoa(red)}`; 

    }
</script>