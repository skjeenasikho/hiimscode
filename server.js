const express = require('express');
// const fs = require('fs');
// const https = require('https');
const http = require('http');
const socketIo = require('socket.io');
const app = express();

// const options = {
//   key: fs.readFileSync('private_key.txt'),
//   cert: fs.readFileSync('CRT_key.txt')
// };

// const server = https.createServer(options, app);

//  server = https.createServer(app);

// const io = socketIo(server);

// io.on('connection', (socket) => {

//   socket.on('chat message', (message) => {
//       console.log( message )
//       io.emit('chat message', message); // Broadcast the message to all connected clients
//   });
//   socket.on('disconnect', () => {
//     console.log('User disconnected');
//   });
// });

// server.listen(3000, () => {
//   console.log('Server listening on port 3000');
// });

// Allow JSON requests from PHP
app.use(express.json());

const server = http.createServer(app);

const io = socketIo(server, {
  cors: {
    origin: '*',
    methods: ['GET', 'POST']
  }
});

io.on('connection', (socket) => {

  console.log('Notification socket connected:', socket.id);


  /*
  |--------------------------------------------------------------------------
  | Register logged-in user
  |--------------------------------------------------------------------------
  */

  socket.on('register_user', (userId) => {

    userId = parseInt(userId);

    if (!userId || userId <= 0) {
      return;
    }

    const room = `user_${userId}`;

    socket.join(room);

    socket.user_id = userId;

    console.log(
      `User ${userId} joined notification room: ${room}`
    );
  });


  /*
  |--------------------------------------------------------------------------
  | Disconnect
  |--------------------------------------------------------------------------
  */

  socket.on('disconnect', () => {

    console.log(
      'Notification socket disconnected:',
      socket.id
    );

  });

});


/*
|--------------------------------------------------------------------------
| Send Notification
|--------------------------------------------------------------------------
|
| CodeIgniter calls this endpoint after createNotification().
|
*/

app.post('/notification', (req, res) => {

  const {
    user_id,
    type,
    title,
    message,
    reference_id,
    reference_type
  } = req.body;


  if (!user_id) {

    return res.status(400).json({
      success: false,
      message: 'user_id is required'
    });

  }


  const userId = parseInt(user_id);

  if (!userId || userId <= 0) {

    return res.status(400).json({
      success: false,
      message: 'Invalid user_id'
    });

  }


  /*
  |--------------------------------------------------------------------------
  | Notification payload
  |--------------------------------------------------------------------------
  */

  const notification = {
    type: type || null,
    title: title || '',
    message: message || '',
    reference_id: reference_id || null,
    reference_type: reference_type || null
  };


  /*
  |--------------------------------------------------------------------------
  | Send only to this user
  |--------------------------------------------------------------------------
  */

  io.to(`user_${userId}`).emit(
    'notification',
    notification
  );


  console.log(
    `Notification sent to user ${userId}:`,
    notification
  );


  return res.json({
    success: true
  });

});


/*
|--------------------------------------------------------------------------
| Health Check
|--------------------------------------------------------------------------
*/

app.get('/', (req, res) => {

  res.json({
    success: true,
    message: 'Notification server is running'
  });

});


/*
|--------------------------------------------------------------------------
| Start
|--------------------------------------------------------------------------
*/

const PORT = 3000;

server.listen(PORT, () => {

  console.log(
    `Notification server running on port ${PORT}`
  );

});