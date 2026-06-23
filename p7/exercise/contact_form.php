<?php

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$lengthname = strlen($name);
$lengthmsg = strlen($message);

if (empty($name)||$length < 2) {
throw new Exception("The name field can not empty or less than 2 characters.");
}

if (empty($message)||$lengthmsg < 10) {
throw new Exception("The feedback message can not empty or less than 10 characters.");
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Contact Us Form</title>
</head>
<body>
<h1>Give Us Your Feedback</h1>
<form method="POST" action="contact_form.php">
<p>
<label>Name: </label>
<input type="text" name="name" value="<?php echo $name; ?>">
</p>
<p>
<label>Email: </label>
<input type="email" name="email" value="<?php echo $email; ?>">
</p>
<p>
<label>Feedback Message: </label>
<textarea name="message"><?php echo $message; ?></textarea>
</p>
<p>
<input type="submit" value="Submit Feedback">
</p>
</form>
</body>
</html>