<?php 
inculde "db.php"

$message="";

if($_SERVER["REQUEST_METHOD"] == "POST")
	$fullname = trim($_POST["Fullname"]);
	$email = trim($_POST["Email"]);
	$membership_plan = trim($_POST["Membership plans"]);
	$duration = trim($_POST["Duration"];

if(
	empty($fullname) || empty($email) || empty($membership_plan) || empty($duration)
){
	$message = "all fields are reqired";
}elseif(!filter_var($email , FILTER_FILTER_VALIDATION))
 $message= "invalid email format "
else{

	$stmt = $conn -> prepare(
			"Insert into registration
			(fullname, email, memebership_plan , duration)
			VALUES(?,?,?,?)
");

	$stmt = blind_param("sssd" , $fullname , $email , $membership_plan , $duration);

	if($stmt->execute()){
		$message= "Welcome to elite fitness";
	} else {
		$message= "error occured.Please try again."
	}
$stmt-> close();
?>

<!DOCTYPE html>
<html lang="en">

<meta charset="UTR-8">
<link ref="stylesheet" href="style.css">
	<title> Gym Membership Enrollment </title>

<main>
	<header>
		<h1> GYM MEMBERSHIP </h1>
	</header>

<body>
	<form method = "POST">
		<label for = full-name >Full name: </label>
		<input text= "Enter your name" placeholder=full-name name=full-name><br>

		<label for= email>Email:</label>
		<input text= "Enter yout email" placeholder= email name =email><br>

		<label for = membership_plan> Membership Plan: </label>
		<input text = membership_plan placeholder=membership_plan name=membership_plan><br>

		<label for= duration> Duration </duration>
		<input text="months of membership" placeholder=duration name=duration><br>

		<button id="button"> Submit </button>
</form>
</main>

<footer>
&copy; 2026 Gym Membership </footer>
</body>
</html>
