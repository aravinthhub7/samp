<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
 ?>

<?php include 'dash.php'; ?>

<?php }else {
	header("Location:../admin-login.php");
	exit;
} ?>