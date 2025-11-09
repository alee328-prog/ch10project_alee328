<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ch10 — Dynamic PHP Form</title>
  <link rel="stylesheet" href="styles/main.css" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>
<body>
  
  <header>
    <h1>Building a Dynamic Form with PHP</h1>
    <p>Your Name</p>
    <p><?php echo date('F j, Y'); ?></p>
  </header>

  <main>
    <form action="confirm.php" method="POST" class="contact-form">
      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" required />
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required />
      </div>

      <div class="field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
      </div>

      <input type="submit" value="Send" class="btn" />
    </form>
  </main>
</body>
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

</html>
