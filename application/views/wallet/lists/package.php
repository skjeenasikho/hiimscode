<div class="patientDetails">
    <div class="p-fieldset">
        <fieldset class='my-0'>
            <div class="p-fieldset-content">
                <div class="header" style="display: flex;
                    justify-content: space-between;
                    margin-bottom: 8px;
                    align-items: center;">
                    <h6 class="m-0">Packages</h6>
                    <?php 
                        if(!in_array(_allSession('group_id'), [VIEWGROUP])){
                            if( in_array('add',$access) ){
                                echo '<button type="button" class="border-less badge-success btn btn-success  float-right " data-toggle="modal" data-target="#walletAddCenter">
                                        Add
                                    </button>';   
                            }
                        }
                    ?>
                </div>
                <div class="selected-body"></div>
                <?php $header = [ '', 'Id' , 'Status', 'Package', 'Total₹', 'Discount%', 'Package₹', 'Wallet₹', 'Pending₹', 
                                'Join Date', 'Added By (Branch)', 'Add Amount', 'Action']; ?>

                    <table class='table table-sm small' style="font-size: 13px;">
                        <thead>
                            <tr>
                                <?php 
                                    foreach($header as $value){
                                        echo "<th>{$value}</th>";
                                    }
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($packageList as $value){
                                    echo "<tr>";
                                    foreach($value as $key){
                                        echo "<td>{$key}</td>";
                                    }
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
        </fieldset>
    </div>
    <?php 
        if($packageList){
            echo "<div class='' style='border: 1px solid #d1d5db;
                    border-top: 0; background: #fff; border-left: 3px solid #dc3545;'>
                    <div class='pl-2 d-flex' style='align-items: center;'>
                        <p class='m-0 text-danger'>Note:</p>
                        <div class='pl-2 ml-2' style='border-left: 1px solid #d1d5db;' >
                            <p class='m-0' style='font-size: 11px;'>Once the Jeena Sikho Wallet is submitted for the refund process, you cannot add any amount to the same wallet. To add money again, you will need to create a new wallet.</p>
                            <p class='m-0' style='font-size: 11px;'>Jeena Sikho Wallet को एक बार रिफंड प्रक्रिया में डालने के बाद आप उसी वॉलेट में दोबारा राशि नहीं जोड़ सकते। राशि जोड़ने के लिए आपको नया वॉलेट बनाना होगा।</p>
                        </div>
                    </div>
            </div>";
        }
        
    ?>
    <div></div>
</div>

