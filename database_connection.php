<?php
$namesurname = $_POST['namesurname']
$email = $_POST['email']
$number = $_POST['number']

// database connection
$conn  = new mysqli('localhost','root','','contact');
if($conn->connect_error){
    die('Connection failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into contact(namesurname, email, number") values (?,?,?);
    $stmt->bind_param("ssi",$namesurname,$email,$number);
    $stmt->execute();
    echo "contact successfully";
}
?>