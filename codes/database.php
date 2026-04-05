<!-- <?php
session_start();
// Database connection
$con = mysqli_connect('localhost', 'root', '', 'mindmapdata');
if (!$con) {
    $_SESSION['msg'] = "Registration Failed: Unable to connect to database.";
    header('Location: register.php');
    exit();
    
}

// Collect data from form
$name = $_POST['Name'];
$username = $_POST['Username'];
$password = $_POST['Password'];
$email = $_POST['Email'];
$number = $_POST['Phone number'];

// Insert data into the database
$sql = "INSERT INTO registrationinfo(Name, username, password, email, phone number) VALUES ('$name','$username', '$password', '$email', '$phonenumber')";

if (mysqli_query($con, $sql)) {
    $_SESSION['msg'] = "Registration Successful!";
} else {
    $_SESSION['msg'] = "Registration Failed: " . mysqli_error($con);
}

// Redirect back to the registration page
header('Location: register.php');
?> --> -->