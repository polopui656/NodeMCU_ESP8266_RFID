<?php
    require 'database.php';
    $id = 0;
     
    if ( !empty($_GET['id'])) {
        $id = $_REQUEST['id'];
    }
     
    if ( !empty($_POST)) {
        // keep track post values
        $id = $_POST['id'];
         
        // delete data
        $pdo = Database::connect();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "DELETE FROM sinhvien WHERE id = ?";
        $q = $pdo->prepare($sql);
        $q->execute(array($id));
        Database::disconnect();
        header("Location: user_data.php");
         
    }
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link   href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.min.js"></script>
	<title>Delete : NodeMCU with MYSQL Database</title>
	<style>
	
		body {
			background-color: #f8f9fa;
			font-family: Arial;
		}

		/* ===== DELETE BOX ===== */
		.delete-box {
			margin: 40px auto;
			width: 450px;
			background: #fff;
			border: 1px solid #e5e5e5;
			border-radius: 6px;
			padding: 30px;
			text-align: center;
		}

		/* ===== TITLE ===== */
		.delete-box h3 {
			margin-bottom: 25px;
			font-weight: bold;
		}

		/* ===== ALERT ===== */
		.alert-error {
			background-color: #f8d7da;
			color: #721c24;
			border: 1px solid #f5c6cb;
			border-radius: 4px;
			padding: 12px;
			margin-bottom: 25px;
		}

		/* ===== BUTTON ===== */
		.form-actions {
			margin-top: 15px;
		}

		.form-actions .btn {
			min-width: 100px;
			margin: 0 10px;
		}

		/* ===== MOBILE ===== */
		@media (max-width: 600px) {
			.delete-box {
				width: 95%;
			}
		}

		
	</style>
</head>
 
<body>

    <div class="container">
		<h2 class="text-center">NodeMCU with MYSQL Database</h2>
     
		<div class="delete-box">
			<div class="row">
				<h3 class="text-center">Delete User</h3>
			</div>

			<form class="form-horizontal" action="data_delete_page.php" method="post">
				<input type="hidden" name="id" value="<?php echo $id;?>"/>
				<p class="alert alert-error">Are you sure to delete ?</p>
				<div class="form-actions">
					<button type="submit" class="btn btn-danger">Yes</button>
					<a class="btn" href="user_data.php">No</a>
				</div>
			</form>
		</div>
                 
    </div> <!-- /container -->
  </body>
</html>