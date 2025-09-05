<?php
	$conn = new mysqli("localhost", "root", "", "roombook") or die(mysqli_error());
	mysqli_set_charset($conn, "utf8");
