<?php  
    if(isset(_allSession()['dailerLogin']) && !empty(_allSession()['dailerLogin']) ){ 
        $dailDetails = json_decode(_allSession()['dailerLogin']); 
        $icon = base_url('/dialer/getIcon');  
        $loginHref = base_url('team/FollowLeads/login');
        
        echo "<ul class='nav nav-pills' id='dialerLoginButton' style='margin: 0;padding: 0;
                    background: #fff;
                    box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px, rgb(209, 213, 219) 0px 0px 0px 1px inset; display: inline-block;'>
                    <li class='nav-item active' style='color: #fff;background-color: #F79747;font-size: 13px;'>
                        <a href='{$loginHref}' class='nav-link text-light'>Login</a>
                    </li>
            </ul>";
        echo '<div class="dialerFrames">';
        if( isset($dailDetails->data->intalk_iframe_url) ){ ?>
                <div class="dialerContainer" id="dialerContainer">
                    <div class="iframe-container" id="iframe-container">
                        <iframe id="dialerFrame" src="<?= $dailDetails->data->intalk_iframe_url ?>" title="ivr" style="order: none; height: 420px;max-width: 320px; width: 320px;" allow="microphone">
                        </iframe>
                    </div>
                </div>
            </div>
    <?php }else if(empty($dailDetails->data)){
            // echo "<ul class='nav nav-pills' id='dialerLoginButton' style='margin: 0;padding: 0; display: inline flow-root list-item;
            //             background: #fff;
            //             box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px, rgb(209, 213, 219) 0px 0px 0px 1px inset;'>
            //             <li class='nav-item active' style='color: #fff;background-color: #F79747;font-size: 13px;'>
            //                 <a href='javascript:;' onclick='logout()' class='nav-link text-light'>Logout</a>
            //             </li>
            //     </ul>";
            echo "<div class='text-danger p-3'><i class='fa fa-phone fa-lg' aria-hidden='true'></i> Error: - {$dailDetails->message}</div>";
            }
        echo "</div>";           
    } ?>

