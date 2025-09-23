<?php
//collecting variables
$firstName = $_POST['firstName'];
$lastName = $_POST['lasttName'];
$placeOfBirth = $_POST['placeOfBirth'];
$dateOfBirth = $_POST['dateOfBirth'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$message = $_POST['message'];
$passWord = $_POST['passWord'];

//this is for creating connectiviety
$conn = new mysqli('localhost', 'root', '', 'form');

//checking the connectivity
if($conn->connect_error){
    die("connection failed:" . $conn->connect_error);
}
else
    //inserting the data
    {
     $stmt = $scon->prepare("insert into registration(firstName, lastName,placeOfBirth, detaOfBirth, gender, email, message, passWord)
    values(?,?,?,?,?,?,?,?)");
    $stmt->bind_parma("ssssssss", $firstName, $lastName, $placeOfBirth, $dateOfBirth, $gender, $email, $message, $passWord);
    $stmt->execute();
    echo "registration successful";
    $stmt->close();
    $stmt->close():
}
?>
   