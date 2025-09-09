<?php
	$name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $mob = $_POST['mob'];
    $gender = $_POST['gender'];
    $aadhar = $_POST['aadhar'];
    $roll = $_POST['roll'];
    $branch = $_POST['branch'];
    $sem = $_POST['sem'];
    $dor = $_POST['dor'];
	

	// Database connection
	$conn = new mysqli('localhost','root','','ravi');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into regis( name, dob, email, mob, gender, aadhar, roll, branch, sem, dor) values( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("ss", $name, $dob, $email, $mob, $gender, $aadhar, $roll, $branch, $sem, $dor);
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successfully...$email";
		$stmt->close();
		$conn->close();
	}
?>