<?php
	$Write="<?php $" . "UIDresult=''; " . "echo $" . "UIDresult;" . " ?>";
	file_put_contents('UIDContainer.php',$Write);
?>

<!DOCTYPE html>
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="utf-8">
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<script src="js/bootstrap.min.js"></script>
		<script src="jquery.min.js"></script>
		<script>
			$(document).ready(function(){
				 $("#getUID").load("UIDContainer.php");
				setInterval(function() {
					$("#getUID").load("UIDContainer.php");	
				}, 500);
			});
		</script>
		<style>
			body {
				background-color: #f4f6f9;
				font-family: Arial, sans-serif;
			}

			/* ===== HEADER ===== */
			h2 {
				margin-top: 20px;
				font-weight: bold;
			}

			/* ===== NAV ===== */
			ul.topnav {
				list-style: none;
				margin: 20px auto;
				padding: 0;
				background: #4CAF50;
				width: 70%;
				border-radius: 6px;
				overflow: hidden;
			}

			ul.topnav li { float: left; }

			ul.topnav li a {
				display: block;
				color: white;
				padding: 14px 18px;
				text-decoration: none;
				font-weight: 500;
			}

			ul.topnav li a:hover:not(.active) {
				background-color: #3e8e41;
			}

			ul.topnav li a.active {
				background-color: #333;
			}

			@media (max-width: 600px) {
				ul.topnav {
					width: 95%;
				}
				ul.topnav li {
					float: none;
					text-align: center;
				}
			}

			/* ===== BLINK TEXT ===== */
			#blink {
				font-weight: bold;
				color: #0d6efd;
			}

			/* ===== USER CARD ===== */
			.user-card {
				width: 480px;
				margin: 20px auto;
				background: #fff;
				border-radius: 8px;
				box-shadow: 0 0 15px rgba(0,0,0,0.1);
				padding: 0;
			}

			.user-card-header {
				background: #10a0c5;
				color: #fff;
				padding: 12px;
				text-align: center;
				font-weight: bold;
				border-radius: 8px 8px 0 0;
			}

			.user-card-body {
				padding: 15px;
			}

			.user-row {
				display: flex;
				padding: 10px 0;
				border-bottom: 1px solid #eee;
			}

			.user-row:last-child {
				border-bottom: none;
			}

			.user-label {
				width: 130px;
				font-weight: bold;
			}

			.user-value {
				flex: 1;
			}

			/* ===== MOBILE ===== */
			@media (max-width: 600px) {
				.user-card {
					width: 95%;
				}
			}

		</style>
		
		<title>Read Tag : NodeMCU V3 ESP8266 / ESP12E with MYSQL Database</title>
	</head>
	
	<body>
		<h2 align="center">NodeMCU V3 ESP8266 / ESP12E with MYSQL Database</h2>
		<ul class="topnav">
			<li><a href="home.php">Home</a></li>
			<li><a href="user_data.php">User Data</a></li>
			<li><a href="registration.php">Registration</a></li>
			<li><a class="active" href="read_tag.php">Read Tag ID</a></li>
		</ul>
		
		<br>
		
		<h3 align="center" id="blink">Please Tag to Display ID or User Data</h3>
		
		<p id="getUID" hidden></p>
		
		<br>
		
		<div id="show_user_data">
			<div class="user-card">
				<div class="user-card-header">
					User Data
				</div>
				<div class="user-card-body">
					<div class="user-row">
						<div class="user-label">ID</div>
						<div class="user-value">--------</div>
					</div>
					<div class="user-row">
						<div class="user-label">Name</div>
						<div class="user-value">--------</div>
					</div>
					<div class="user-row">
						<div class="user-label">Gender</div>
						<div class="user-value">--------</div>
					</div>
					<div class="user-row">
						<div class="user-label">Email</div>
						<div class="user-value">--------</div>
					</div>
					<div class="user-row">
						<div class="user-label">Class</div>
						<div class="user-value">--------</div>
					</div>
				</div>
			</div>
		</div>

		<script>
			var myVar = setInterval(myTimer, 1000);
			var myVar1 = setInterval(myTimer1, 1000);
			var oldID="";
			clearInterval(myVar1);

			function myTimer() {
				var getID=document.getElementById("getUID").innerHTML;
				oldID=getID;
				if(getID!="") {
					myVar1 = setInterval(myTimer1, 500);
					showUser(getID);
					clearInterval(myVar);
				}
			}
			
			function myTimer1() {
				var getID=document.getElementById("getUID").innerHTML;
				if(oldID!=getID) {
					myVar = setInterval(myTimer, 500);
					clearInterval(myVar1);
				}
			}
			
			function showUser(str) {
				if (str == "") {
					document.getElementById("show_user_data").innerHTML = "";
					return;
				} else {
					if (window.XMLHttpRequest) {
						// code for IE7+, Firefox, Chrome, Opera, Safari
						xmlhttp = new XMLHttpRequest();
					} else {
						// code for IE6, IE5
						xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
					}
					xmlhttp.onreadystatechange = function() {
						if (this.readyState == 4 && this.status == 200) {
							document.getElementById("show_user_data").innerHTML = this.responseText;
						}
					};
					xmlhttp.open("GET","read_tag_data.php?id="+str,true);
					xmlhttp.send();
				}
			}
			
			var blink = document.getElementById('blink');
			setInterval(function() {
				blink.style.opacity = (blink.style.opacity == 0 ? 1 : 0);
			}, 750); 
		</script>
	</body>
</html>