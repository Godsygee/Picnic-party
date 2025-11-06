<?php
$servername = "localhost";
$username = "root"; // Change if your DB username is different
$password = ""; // Add your DB password if any
$dbname = "picnic_party";

$conn= new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql ="CREATE TABLE IF NOT EXISTS picnic_registrations(
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    name VARCHAR (50) NOT NULL,
    email VARCHAR (50) NOT NULL,
    phone VARCHAR (15) NOT NULL,
    ticket VARCHAR (10) NOT NULL
)";
mysqli_query($conn,$sql);
$message ="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST['register'])){
      $student_id = $_POST['student_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $ticket = $_POST['ticket'];
        
            $sql ="INSERT INTO picnic_registrations (student_id,name,email,phone,ticket) 
            VALUES ('$student_id','$name','$email','$phone','$ticket')";

            if($conn->query($sql) === TRUE) {
              $message = "<div class='message success'>Registration successful!</div>";

            } else {
              echo "Error: "  . $conn->error;

               }     
        
    }
}


              $conn->close();
           
   ?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UPSA Picnic Party Registration</title>
  <style>
   * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

body {
  background: #f9f7ff;
  color: #db7093;
  width: 100%;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.container {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  width: 100%;
  height: 100%;
  padding: 40px 80px;
  gap: 60px;
}

/* LEFT SIDE */
.left-section {
  flex: 1.3;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

.title {
  font-size: 32px;
  font-weight: 700;
  color: #db7093;
}

.subtitle {
  margin-top: 5px;
  margin-bottom: 25px;
  font-size: 16px;
  color: #db7093;
}

/* Image gallery */
.image-gallery {
  display: flex;
  gap: 15px;
  margin-bottom: 30px;
}

.card {
  width: 32%;
  height: 150px;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(108, 0, 255, 0.15);
}

.card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: 0.4s;
}

.card img:hover {
  transform: scale(1.05);
}

/* Details section */
.details h2 {
  color: #db7093;
  margin-bottom: 10px;
}

.details ul {
  list-style: disc;
  padding-left: 20px;
  color: #db7093;
  margin-bottom: 20px;
}

.details ul li {
  margin-bottom: 8px;
  font-size: 15px;
}

.details p {
  font-size: 15px;
  margin-bottom: 8px;
  color: #db7093;
}

/* RIGHT SIDE (Form) */
.right-section {
  flex: 1;
  background: white;
  border-radius: 20px;
  box-shadow: 0 0 20px rgba(108, 0, 255, 0.15);
  padding: 40px 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.right-section h2 {
  text-align: center;
  color: #db7093;
  margin-bottom: 25px;
}

form {
  display: flex;
  flex-direction: column;
}

label {
  font-weight: 500;
  margin-bottom: 5px;
}

input,
select {
  border: 1px solid #6c00ff;
  border-radius: 8px;
  padding: 10px;
  margin-bottom: 15px;
  font-size: 14px;
  outline: none;
}

input[type="submit"] {
  background: linear-gradient(135deg, #db7093, #b060ff);
  color: white;
  border: none;
  border-radius: 30px;  
  padding: 12px;
  font-size: 15px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

input[type="submit"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(108, 0, 255, 0.4);
}

/* Responsive */
@media (max-width: 900px) {
  .container {
    flex-direction: column;
    padding: 30px;
  }

  .image-gallery {
    flex-direction: column;
  }

  .card {
    width: 100%;
  }

  .right-section {
    width: 100%;
    margin-top: 30px;
  }
}
 .message{
        padding:10px;
        margin-bottom:20px;
        border-radius:5px;
    }
    .success{
        background-color:#d4edda;
        color:#155724;
    }
    .error{
        background-color:#f8d7da;
        color:#721c24;
    }
  </style>
</head>
<body>
  <div class="container">
    
    <!-- LEFT: Event Info + Images -->
    <div class="left-section">
      <h1 class="title">🎉 Luv's Picnic Party 2025 🎉</h1>
      <p class="subtitle">Start your weekend with fun, music, and good vibes!</p>

      <div class="image-gallery">
        <div class="card"><img src="picnic 1.jpg.jpg" alt="Good vibes"></div>
        <div class="card"><img src="picnic 2.jpg.jpg" alt="Games"></div>
        <div class="card"><img src="picnic 3.jpg.jpg" alt="Music"></div>
      </div>

      <div class="details">
        <h2>Activities</h2>
        <ul>
          <li>Live performances</li>
          <li>Free photoshoot</li>
          <li>Games</li>
          <li>Bar & Delicious food</li>
        </ul>

        <p><strong>Date:</strong> 8th November 2025</p><br>
        <p><strong>Venue:</strong> Legon botanical gardens</p><br>
        <p><strong>Time:</strong> 9am – 5pm</p><br>
      </div>
    </div>

    <!-- RIGHT: Registration Form -->
    <div class="right-section">
      <h2>Register Now!</h2>
      <?php echo $message; ?>
      <form method="Post" action="">
        <label for="studentid">Student ID</label>
        <input type="text" name="student_id" placeholder="Enter student ID" required>

        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label for="phone">Phone number</label>
        <input type="text" name="phone" placeholder="Enter your phone number" required>

        <label for="ticket">Ticket Type</label>
        <select name="ticket" required>
          <option value="">-- Select Ticket --</option>
          <option value="Regular">Regular</option>
          <option value="VIP">VIP</option>
          <option value="VVIP">VVIP</option>
        </select>

        <input type="submit" name="register" value="Register">
      </form>
    </div>
  </div>
</body>
</html>
