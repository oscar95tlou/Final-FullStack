<?php
function check_login()
{
if(strlen($_SESSION['login'])==0)
	{	
		$extra="../../frontend/index1.php";		
		header("Location: $extra");
	}
}
?>