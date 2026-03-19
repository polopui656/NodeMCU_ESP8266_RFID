<?php
	$Write="<?php $" . "UIDresult=''; " . "echo $" . "UIDresult;" . " ?>";
	file_put_contents('UIDContainer.php',$Write);
?>

<!DOCTYPE html>
<html lang="en">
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
		html {
			font-family: Arial;
			display: inline-block;
			margin: 0px auto;
		}
		
		textarea {
			resize: none;
		}

		ul.topnav {
			list-style-type: none;
			margin: auto;
			padding: 0;
			overflow: hidden;
			background-color: #4CAF50;
			width: 70%;
		}

		ul.topnav li {float: left;}

		ul.topnav li a {
			display: block;
			color: white;
			text-align: center;
			padding: 14px 16px;
			text-decoration: none;
		}

		ul.topnav li a:hover:not(.active) {background-color: #3e8e41;}

		ul.topnav li a.active {background-color: #333;}

		ul.topnav li.right {float: right;}

		@media screen and (max-width: 600px) {
			ul.topnav li.right, 
			ul.topnav li {float: none;}
		}
		
		/* ===== FORM BOX ===== */
		.form-box {
			margin: 30px auto;
			width: 500px;
			background: #ffffff;
			border-radius: 8px;
			padding: 30px;
			box-shadow: 0 0 12px rgba(0,0,0,0.08);
		}

		/* ===== TITLE ===== */
		.form-box h3 {
			text-align: center;
			margin-bottom: 25px;
			font-weight: bold;
		}

		/* ===== INPUT ===== */
		.control-group {
			margin-bottom: 15px;
		}

		.control-label {
			font-weight: 600;
			margin-bottom: 5px;
			display: block;
		}

		.controls input,
		.controls textarea,
		.controls select {
			width: 100%;
			padding: 8px 10px;
			border-radius: 4px;
			border: 1px solid #ccc;
		}

		/* ===== RFID TEXTAREA ===== */
		#getUID {
			background-color: #eef7ff;
			font-weight: bold;
			text-align: center;
		}

		/* ===== BUTTON ===== */
		.form-actions {
			text-align: center;
			margin-top: 20px;
		}

		.form-actions .btn {
			min-width: 120px;
		}

		/* ===== MOBILE ===== */
		@media (max-width: 600px) {
			.form-box {
				width: 95%;
				padding: 20px;
			}
		}
		
		</style>
		
		<title>Registration : NodeMCU with MYSQL Database</title>
	</head>
	
	<body>

		<h2 align="center">NodeMCU with MYSQL Database</h2>
		<ul class="topnav">
			<li><a href="home.php">Home</a></li>
			<li><a href="user_data.php">User Data</a></li>
			<li><a class="active" href="registration.php">Registration</a></li>
			<li><a href="read_tag.php">Read Tag ID</a></li>
		</ul>

		<div class="container">
			<br>
			<div class="form-box">
				<div class="row">
					<h3 align="center">Registration Form</h3>
				</div>
				<br>
				<form class="form-horizontal" action="insertDB.php" method="post" >
					<div class="control-group">
						<label class="control-label">ID</label>
						<div class="controls">
							<textarea name="id" id="getUID" placeholder="Please Tag your Card / Key Chain to display ID" rows="1" cols="1" required></textarea>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Name</label>
						<div class="controls">
							<input id="div_refresh" name="name" type="text"  placeholder="" required>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Gender</label>
						<div class="controls">
							<select name="gender">
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							</select>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Email Address</label>
						<div class="controls">
							<input name="email" type="text" placeholder="" required>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Class</label>
						<div class="controls">
							<input name="class" type="text"  placeholder="" required>
						</div>
					</div>
					
					<div class="form-actions">
						<button type="submit" class="btn btn-success">Save</button>
                    </div>
				</form>
				
			</div>               
		</div> <!-- /container -->	
	</body>
</html>