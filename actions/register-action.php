
<?php
include '../classes/User.php';

// create object
$user = new User;

// call the register function
$user->store($_POST);
?>