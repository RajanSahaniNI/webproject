<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
// Initialize a feedback message variable
$feedback_msg = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize user input to prevent SQL Injection
    $uname = mysqli_real_escape_string($conn, $_POST['name']);
    $uemail = mysqli_real_escape_string($conn, $_POST['email']);
    $umessage = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert data into the database
    $sql = "INSERT INTO feedbacks (username, useremail, msg) VALUES ('$uname', '$uemail', '$umessage')";

    if (mysqli_query($conn, $sql)) {
        $feedback_msg = "<span style='color:green;font-weight:bold;'>Feedback submitted successfully!</span>";
    } else {
        $feedback_msg = "<span style='color:red;font-weight:bold;'>Error: " . mysqli_error($conn) . "</span>";
    }
}

// Close the connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="contactus.css">
</head>
<body>
   <!-- Header -->
   <header class="main-header">
       <div class="header-logo">Employee Payroll System</div>
       <nav>
           <a href="dashboard.php">Home</a>
           <a href="contactus.php">Contact Us</a>
           <a href="logout.php" class="logout-btn">Logout</a>
       </nav>
   </header>

   <!-- Main Contact Section -->
   <main class="contact-container">
       <section class="contact-form">
           <h2>Get in Touch</h2>
           <p>Have any questions or feedback? Fill out the form below, and we'll get back to you as soon as possible.</p>

           <!-- Display feedback message -->
           <?php if(!empty($feedback_msg)) echo "<p>$feedback_msg</p>"; ?>

           <form action="" method="POST">
               <label for="name">Your Name</label>
               <input type="text" id="name" name="name" required>

               <label for="email">Your Email</label>
               <input type="email" id="email" name="email" required>

               <label for="message">Your Feedback</label>
               <textarea id="message" name="message" rows="5" required></textarea>

               <button type="submit" id="submit">Submit</button>
           </form>
       </section>

       <!-- Contact Information -->
       <section class="contact-info">
           <h2>Contact Details</h2>
           <p>📧 <strong>Email:</strong> nishadr106@gmail.com</p>
           <p>📞 <strong>Phone:</strong> 6280906759</p>
           <p>🏢 <strong>Address:</strong> #1658, Section 30-B, Chandigarh, India</p>
           
           <h3>Follow Us</h3>
           <p>
               <a href="https://www.linkedin.com/in/rajan-nishad-76044a379?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app">LinkedIn</a> | 
               <a href="https://github.com/RajanSahaniNI">GitHub</a> | 
               <a href="https://www.instagram.com/rajannishad_0417">Instagram</a>
           </p>
       </section>
   </main>

   <!-- Footer -->
   <footer class="main-footer">
    <div>
      &copy; <?php echo date('Y'); ?> Employee Payroll System. All rights reserved. Developed by Rajan.
    </div>
  </footer>
</body>
</html>