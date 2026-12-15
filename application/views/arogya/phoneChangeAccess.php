<?php 
if(isset($phoneNumber) && $phoneNumber ){ 
    $ids = phoneChangeAccess();
    if( in_array(_allSession('id'), $ids)){
        $phone = encrypt($phoneNumber);
        $ud = encrypt($uhid);
        $url   = base_url('/');
        echo "<a href='javascript:;' class='action-icon phoneNumberChangeProcess' data-phone='{$phone}' data-ud='{$ud}' data-url='{$url}'>⇄</a>";
    }
    ?>
    <?php section('script') ?>
        <script>
            $(document).on('click', '.phoneNumberChangeProcess', function () {
                let {phone, url, ud} = $(this).data()
                let baseUrl = `${url}arogya/phoneNumberChangeProcess?token=${phone}&ud=${ud}`
                let w = 1000;
                let h = 600;
                let left = (screen.width - w) / 2;
                let top = (screen.height - h) / 2;
                window.open(
                    baseUrl,
                    'dprWindow',
                    `width=${w},height=${h},top=${top},left=${left},menubar=no,toolbar=no,location=no,status=no`
                );
            });
        </script>

    <?php end_section() ?>
<?php } ?>