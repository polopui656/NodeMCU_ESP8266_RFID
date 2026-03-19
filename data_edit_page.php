<?php
    require 'database.php';
    $id = null;
    if ( !empty($_GET['id'])) {
        $id = $_REQUEST['id'];
    }
     
    $pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "SELECT * FROM sinhvien where id = ?";
	$q = $pdo->prepare($sql);
	$q->execute(array($id));
	$data = $q->fetch(PDO::FETCH_ASSOC);
	Database::disconnect();
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="utf-8">
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<script src="js/bootstrap.min.js"></script>
		
		<style>
		html {
			font-family: Arial;
			display: inline-block;
			margin: 0px auto;
		}

		/* ===== FORM BOX ===== */
		.form-box {
			margin: 30px auto;
			width: 500px;
			background: #fff;
			border: 1px solid #e5e5e5;
			border-radius: 6px;
			padding: 25px 30px;
		}

		/* ===== TITLE ===== */
		.form-box h3 {
			margin-bottom: 25px;
			font-weight: bold;
		}

		/* ===== HORIZONTAL FORM ===== */
		.control-group {
			display: flex;
			align-items: center;
			margin-bottom: 15px;
		}

		.control-label {
			width: 120px;
			font-weight: bold;
			margin-bottom: 0;
		}

		.controls {
			flex: 1;
		}

		.controls input,
		.controls select {
			width: 100%;
			padding: 6px 10px;
			border: 1px solid #ccc;
			border-radius: 4px;
		}

		.controls input[readonly] {
			background-color: #f5f5f5;
		}

		/* ===== BUTTON ===== */
		.form-actions {
			margin-top: 25px;
		}

		.form-actions .btn {
			min-width: 110px;
			margin: 0 8px;
		}

		/* ===== MOBILE ===== */
		@media (max-width: 600px) {
			.form-box {
				width: 95%;
			}

			.control-group {
				flex-direction: column;
				align-items: flex-start;
			}

			.control-label {
				width: 100%;
				margin-bottom: 5px;
			}
		}
		
		</style>
		
		<title>Edit : NodeMCU with MYSQL Database</title>
		
	</head>
	
	<body>
		<div class="container">
			<h2 class="text-center">NodeMCU with MYSQL Database</h2>

			<div class="form-box">
				<div class="row">
					<div class="col-12 text-center">
						<h3>Edit User Data</h3>
						<p id="defaultGender" hidden><?php echo $data['gender']; ?></p>
					</div>
				</div>

				<form class="form-horizontal" action="data_edit_tb.php?id=<?php echo $id ?>" method="post">

					<div class="control-group">
						<label class="control-label">ID</label>
						<div class="controls">
							<input name="id" type="text" value="<?php echo $data['id']; ?>" readonly>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Name</label>
						<div class="controls">
							<input name="name" type="text" value="<?php echo $data['name']; ?>" required>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Gender</label>
						<div class="controls">
							<select name="gender" id="mySelect">
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							</select>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Email</label>
						<div class="controls">
							<input name="email" type="text" value="<?php echo $data['email']; ?>" required>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Class</label>
						<div class="controls">
							<input name="class" type="text" value="<?php echo $data['class']; ?>" required>
						</div>
					</div>
					<br>
					<div class="form-actions text-center">
						<button type="submit" class="btn btn-success">Update</button>
						<a class="btn btn-secondary" href="user_data.php">Back</a>
					</div>
				</form>
			</div>
		</div>
		
		<script>
			var g = document.getElementById("defaultGender").innerHTML;
			if(g=="Male") {
				document.getElementById("mySelect").selectedIndex = "0";
			} else {
				document.getElementById("mySelect").selectedIndex = "1";
			}
		</script>
	</body>
</html>