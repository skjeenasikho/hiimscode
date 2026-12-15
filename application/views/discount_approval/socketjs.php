<script src="<?= base_url('node_modules/socket.io/client-dist/socket.io.js') ?> "></script>

<?php /* 
<script>
    const socket = new WebSocket(
        'wss://whmuatwebsocket.hiims.in/hiims'
    );

    const userId = <?= (int) _allSession('id') ?>;

    socket.onopen = function() {

        console.log('✅ Connected');

        socket.send(JSON.stringify({
            type: 'register',
            user_id: userId
        }));

    };

    socket.onmessage = function(event) {

        const data = JSON.parse(event.data);

        console.log('📩', data);

        if (data.type === 'notification') {

            const notification = data.notification;

            console.log(
                '🔔',
                notification.title,
                notification.message
            );

            // update notification bell here
        }

    };
</script>  */ ?>

<script>
    const login_type = "<?= _allSession('login_type') ?>";
    const socket = io('<?= base_url() ?>', {
        transports: ['websocket'],
        reconnection: true,
        reconnectionAttempts: 10,
        reconnectionDelay: 1000,
        reconnectionDelayMax: 5000
    });


    socket.on('connect', function() {

        console.log('✅ Notification socket connected:', socket.id);

        const userId = <?= (int) _allSession('id') ?>;

        socket.emit('register_user', userId);

    });


    socket.on('notification', function(notification) {

        console.log('🔔 Notification received:', notification);

        /*
        |--------------------------------------------------------------------------
        | Elements
        |--------------------------------------------------------------------------
        */

        const $dropdown = $('.notification-dropdown');
        const $menu = $('.notification-menu');
        const $toggle = $('.notification-toggle');
        const $icon = $('.notification-icon');
        const $list = $('.notification-list');

        /*
        |--------------------------------------------------------------------------
        | Remove "No new notifications"
        |--------------------------------------------------------------------------
        */

        $list.find('.notification-empty').remove();

        /*
        |--------------------------------------------------------------------------
        | Create notification HTML
        |--------------------------------------------------------------------------
        */

        const message = notification.message || 'New notification';

        const referenceId = notification.reference_id || '';

        const notificationHtml = `
            <a
                href="<?= base_url('Discount_approval/discountApproveByApprover'); ?>"
                class="dropdown-item notification-item"
                data-notification-id="${referenceId}"
            >
                <i class="ti-info-alt bg-info"></i>

                <span>
                    ${message}
                </span>
            </a>
        `;


        /*
        |--------------------------------------------------------------------------
        | Append new notification
        |--------------------------------------------------------------------------
        */

        $list.prepend(notificationHtml);


        /*
        |--------------------------------------------------------------------------
        | Open notification dropdown
        |--------------------------------------------------------------------------
        */

        $dropdown.addClass('show');

        $menu.addClass('show')
            .css('position', 'absolute')
            .css('will-change', 'transform')
            .css('top', '0px')
            .css('left', '0px')
            .css('transform', 'translate3d(-196px, 34px, 0px)');

        // style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-196px, 34px, 0px);"

        $toggle
            .attr('aria-expanded', 'true');


        if (login_type != 'doctor') {
            $icon
                .removeClass('zmdi-comment-more')
                .addClass('zmdi-close');
        }


        /*
        |--------------------------------------------------------------------------
        | Optional pulse
        |--------------------------------------------------------------------------
        */

        $toggle.find('.open-small-chat').addClass('pulse');

    });


    socket.on('disconnect', function() {

        console.log('❌ Notification socket disconnected');

    });


    socket.on('connect_error', function(error) {

        console.error('❌ Socket connection error:', error);

    });
</script>