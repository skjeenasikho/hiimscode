<div class="hiimsdevChat content-chat ">
   <div class="content-chat-user">
      <div class="search-user">
         <div class="position-relative">
            <input id="search-input" type="text" placeholder="Search..." name="search" class="search searchUser">
            <span class="searchIcon">
               <i class="fa-solid fa fa-search searchLens" aria-hidden="true"></i>
               <i class="fa fa-times searchClose d-none" aria-hidden="true"></i>
            </span>
         </div>
      </div>
      <div class="list-search-user-chat">
         <?php 
            if( count($list) > 0 ){
                foreach($list as $key => $value){ ?>
                    <div class="user-chat position-relative userSelected" id="userSelected_<?= $value['id'] ?>" userid="<?= $value['id'] ?>" username="<?= ucwords($value['name']) ?>">
                    <div class="user-chat-img">
                        <span class="badge badge-primary"><span><?= ucLetter($value['name']) ?></span></span>
                     </div>
                     <div class="user-chat-text">
                        <p class="mt-0 mb-0 position-relative">
                           <strong><?= ucwords($value['name']) ?></strong>
                           <span class="listUsers position-absolute"><?= $value['email'] ?></span>
                        </p>
                        <!-- <small><?= ucwords($value['text']) ?></small> -->
                     </div>
                     <?php  if( $value['unread_count'] > 0 ){ ?>
                        <span class="badge badge-success counter"><?= $value['unread_count'] ?></span>
                     <?php  } ?>
                  </div>
                <?php }
            }
         ?>
      </div>

      <input type="hidden" id="authId" value="<?= $this->session->userdata('id'); ?>">
   </div>
   <div class="content-chat-message-user" >
      <div class="head-chat-message-user">
         <div class="message-user-profile">
            <p class="mt-0 mb-0 text-white"><div id="selectedUser" connection_id =""></div></p>
         </div>
      </div>
      <div class="body-chat-message-user">
         <div class="userActivity d-none" id="userActivity">
         </div>
         <div class="userNotActivity">
            <h3>No conversation selected yet...</h3>
         </div>
      </div>
      <div class="footer-chat-message-user d-none">
         <div class="message-user-send">
            <input type="text" placeholder="Type your message here" id="messageRat">
         </div>
         <button type="button" id="sendMsg">
         <i class="fa fa-paper-plane" style="color: white;" aria-hidden="true"></i>
         </button>
      </div>
   </div>
</div>

<script src="<?= base_url('node_modules/socket.io/client-dist/socket.io.js') ?> "></script>
<script>
   
   const messanger_url = `<?= base_url('messanger') ?>`
   let socket = io.connect( `<?= WS_HOST ?>`,{ transports: ['websocket']  } );
   
   socket.on('connect', () => {
       //console.log('socket => ', socket );   
   })
   

   $(document).ready(function(){      
      if( localStorage.getItem('selectedUserId') !== null ){
         scrollActiveUser()
         showAllMsgSelectedUser(localStorage.getItem('selectedUserId'));
         alreadySelectedUser();
         $('.footer-chat-message-user').removeClass('d-none');
         $('.userActivity').removeClass('d-none');
         $('.userNotActivity').addClass('d-none');
      }else{
         $('.userNotActivity').removeClass('d-none');
         $('.userActivity').addClass('d-none');
         $('.footer-chat-message-user').addClass('d-none');
      }
   });

   const scrollActiveUser = () => {
      setTimeout(function(){
         var activeElement = $('.userSelected.active:first');
         if (activeElement.length > 0) {
            var offsetTop = activeElement.offset().top;
            var container = $('.list-search-user-chat');
            var containerTop = container.offset().top;
            var containerHeight = container.height();
            var activeElementHeight = activeElement.height();
            var scrollTo = offsetTop - containerTop - (containerHeight / 2) + (activeElementHeight / 2);
            container.scrollTop(scrollTo);
         }
      },500)
   }



   let sendMsg = document.getElementById('sendMsg');
   let messageRat = document.getElementById('messageRat');

   sendMsg.addEventListener('click',function(event){
      if( messageRat ){
         if( messageRat.value.length > 0 ){
            sendMessages(messageRat.value);    
         }
      }
   });

   if( messageRat ){
      messageRat.addEventListener("keydown", function(event) {
         if (event.keyCode === 13 && event.target.value.length > 0 ) {
            sendMessages(event.target.value);
         }
      });
   }


   const sendMessages = (data) => {
      messageRat.value = '';
      let sender_id = $('#authId').val();
      let receiver_id = localStorage.getItem('selectedUserId');
      $.ajax({
         url: `${messanger_url}/saveMessages`,
         method: 'GET',
         headers: {
            'X-CSRF-Token': '<?= $this->security->get_csrf_hash(); ?>'
         },
         data: {
            sender_id: sender_id,
            receiver_id: receiver_id,
            text: data
         },
         error: (error) => console.log(error),
         success: (result) => {
            let date = new Date();
            let details = {
               msg: data,
               time: getTimeAgo(),
               name: `<?= ucwords($this->session->userdata('name')) ?>`,
               sender_id: sender_id,
               receiver_id: receiver_id,
            }
            getAllUsers()
            socket.emit('chat message', JSON.stringify(details));
         }
         
      })
      msgHtml({
         msg: data,
         time: getTimeAgo(),
         name: 'Me' 
      },'right');
      scrollBottom() 
   }

   socket.on('chat message', function (msg) {
      alreadySelectedUser()
      let jsonMessage = JSON.parse(msg);
         if( jsonMessage.msg !== 'undefined' ){
            getAllUsers()
             if( jsonMessage.receiver_id == $('#authId').val() && localStorage.getItem('selectedUserId') === jsonMessage.sender_id  ){
               msgHtml(jsonMessage,'left');
                scrollBottom() 
             }
         }
   });

   const userSelected = document.querySelectorAll('.userSelected');

   const alreadySelectedUser = () => {
      let selectedUser = document.getElementById('selectedUser');
      selectedUser.innerText = localStorage.getItem('selectedUser');
      userSelected.forEach(key => {
         let userId = key.getAttribute('userid');
         let selectedUserId = localStorage.getItem('selectedUserId')

         if( selectedUserId == userId ){
            key.classList.add('active');
         }else{
            key.classList.remove('active');
         }
      })
   }
   

   const showAllMsgSelectedUser = (userId) => {
      $('#selectedUser').html(`${localStorage.getItem('selectedUser')}`);
      $.ajax({
         url: `${messanger_url}/showAllMsgByUser`,
         method: 'GET',
         async: true, 
         headers: {
            'X-CSRF-Token': '<?= $this->security->get_csrf_hash(); ?>'
         },
         data: {
            receiver_id: userId,
         },
         error: (error) => console.log(error),
         success: (result) => {
            $('.userActivity').html('')
            if( result ){
               for(let value of result ){
                  if( value.receiver_id == userId ){
                     msgHtml({
                        msg: value.text,
                        time: getTimeAgo(value.created_at),
                        name: 'Me' 
                     },'right');
                  }else{
                     msgHtml({
                        msg: value.text,
                        time: getTimeAgo(value.created_at),
                        name: value.senderName 
                     },'left');
                  }
                  
               }
               scrollBottom() 
            }
         }
         
      })
   }

   const scrollBottom = () => {
      let activityDiv = $(".body-chat-message-user");
      activityDiv.scrollTop(activityDiv.prop("scrollHeight"));
   }


   const msgHtml = (data,position) => {
      let html = `<div class="message-user-${position}">
         <div class="message-user-${position}-img">`;
            if( position === 'right' ){
               html +=  `<p class="mt-0 mb-0"><strong>${data.name}</strong></p>
                         <small>${data.time}</small>
                         <div class="user-chat-img">
                           <span class="badge badge-primary"><span>${ucwordLetter(data.name)}</span></span>
                        </div>`;
            }else{
            html +=  `<div class="user-chat-img">
                  <span class="badge badge-primary"><span>${ucwordLetter(data.name)}</span></span>
               </div>
               <p class="mt-0 mb-0"><strong>${data.name}</strong></p>
               <small>${data.time}</small>`;   
            }
      html +=   `</div>
         <div class="message-user-${position}-text">
            <strong>${data.msg}</strong>
         </div>
      </div>`;
      $('.userActivity').removeClass('d-none');
      $('.userActivity').append(html);
      $('.userNotActivity').addClass('d-none');
   } 

   const getAllUsers = (search = "") => {
      $.ajax({
         url: `${messanger_url}/chatUsersList`,
         method: 'GET',
         headers: {
            'X-CSRF-Token': '<?= $this->security->get_csrf_hash(); ?>'
         },
         data:{ search: search },
         error: (error) => console.log(error),
         success: (result) => {
            let listed = '';
            if( result.length > 0 ){
               for(let value of result){
                  let active = "";
                  if(value.id == localStorage.getItem('selectedUserId') ){
                     active = 'active';
                  }
                  let count = "";
                  if(  value.unread_count > 0 ){
                     count = `<span class="badge badge-success counter">${value.unread_count}</span>`
                  }

                  if( value.text == null ){
                     value.text = '';
                  }

                  listed += `<div class="user-chat position-relative userSelected ${active}" id="userSelected_${value.id}" userid="${value.id}" username="${value.name}">
                    <div class="user-chat-img">
                     <span class="badge badge-primary"><span>${ucwordLetter(value.name)}</span></span>
                    </div>
                    <div class="user-chat-text">
                        <p class="mt-0 mb-0 position-relative">
                           <strong>${value.name}</strong>
                           <span class="listUsers position-absolute">${value.email}</span>
                        </p>
                    </div>
                    ${count}
                    </div>`
               }
            }

            /* <small>${value.text}</small> */

            $('.list-search-user-chat').html(listed);

         }
         
      })
   }

   const getTimeAgo =(timedate = null) => {
      let currentDate = new Date();
      if( timedate ){
         currentDate = new Date(timedate);
      }
      let dayNamesShort = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
      let currentDayNameShort = dayNamesShort[currentDate.getDay()];
      let currentHours = currentDate.getHours();
      let currentMinutes = currentDate.getMinutes();
      let currentSeconds = currentDate.getSeconds();
      let ampm = currentHours >= 12 ? 'PM' : 'AM';
      let displayHours = (currentHours % 12) || 12;
      let formatWithLeadingZero = num => (num < 10 ? `0${num}` : num);
      let formattedTime = `${formatWithLeadingZero(displayHours)}:${formatWithLeadingZero(currentMinutes)}:${formatWithLeadingZero(currentSeconds)} ${ampm}`;
      return `${currentDayNameShort}, ${formattedTime}`;

   }
   

   
   const ucwordLetter = (name) => {
      let username = name.split(' ');
      let ucName = "" ;
      if( username[0] === 'Me' ){
         return username[0];
      }else{
         if( typeof username[0] !== 'undefined' ){
            ucName += username[0][0].toUpperCase();
         }
         if( typeof username[1] !== 'undefined' && username[1] !== '' ){
            ucName += username[1][0].toUpperCase();
         }
         return ucName

      }
   }

   $(document).on('click','.userSelected',function(){
      $('.footer-chat-message-user').removeClass('d-none');
      $('.userSelected').removeClass('active');
      let username = $(this).attr('username');
      let userid = $(this).attr('userid');
      $(this).addClass('active');

      $('#selectedUser').html(`<i class="icon fa fa-user-o" aria-hidden="true"></i>${username}`);
      localStorage.setItem('selectedUser',username);
      localStorage.setItem('selectedUserId',userid);
      showAllMsgSelectedUser(userid); 

   })

   $(document).on('keyup','#search-input',function(){
         let value = $(this).val();
         setTimeout(function(){
            getAllUsers(value);
         },1000)
         if( value !== '' ){
            $('.searchLens').addClass('d-none');
            $('.searchClose').removeClass('d-none');
         }else{
            $('.searchLens').removeClass('d-none');
            $('.searchClose').addClass('d-none');
         }
   });

   $(document).on('click','.searchClose',function(){
         $('#search-input').val('');
         $('.searchLens').removeClass('d-none');
         $('.searchClose').addClass('d-none');
         getAllUsers();
   });


</script>




