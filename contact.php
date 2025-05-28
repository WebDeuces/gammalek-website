<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Sanitize inputs
  $name = htmlspecialchars(trim($_POST["name"]));
  $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
  $subject = htmlspecialchars(trim($_POST["subject"]));
  $message = htmlspecialchars(trim($_POST["message"]));

  // Email settings
  $to = "chatstephensjnr@gmail.com"; // CHANGE THIS to your receiving email
  $headers = "From: $name <$email>" . "\r\n";
  $headers .= "Reply-To: $email" . "\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8";

  // Compose email
  $fullMessage = "You received a new message from your website:\n\n";
  $fullMessage .= "Name: $name\n";
  $fullMessage .= "Email: $email\n";
  $fullMessage .= "Subject: $subject\n\n";
  $fullMessage .= "Message:\n$message\n";

  // Send email
  if (mail($to, $subject, $fullMessage, $headers)) {
    echo "<script>alert('Message sent successfully!'); window.location.href='index.html';</script>";
  } else {
    echo "<script>alert('Message failed to send. Please try again.'); window.location.href='index.html';</script>";
  }
}
?>
