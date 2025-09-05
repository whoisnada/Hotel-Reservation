<?php
	session_start();
	session_unset(user_id);
	header("location:books_list.php");
?>