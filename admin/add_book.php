<?php
	require("functions.php");
	session_start();
	#fetch admin data from database
	$connection = mysqli_connect("localhost","root","");
	$db = mysqli_select_db($connection,"lms");
	$name = "";
	$email = "";
	$mobile = "";
	$query = "SELECT * FROM admins WHERE email = '$_SESSION[email]'";
	$query_run = mysqli_query($connection, $query);
	while ($row = mysqli_fetch_assoc($query_run)){
		$name = $row['name'];
		$email = $row['email'];
		$mobile = $row['mobile'];
	}

	# Fetch authors and categories
	$authors = mysqli_query($connection, "SELECT * FROM authors");
	$categories = mysqli_query($connection, "SELECT * FROM category");
?>
<!DOCTYPE html>
<html>
<head>
	<title>Add New Book</title>
	<meta charset="utf-8" name="viewport" content="width=device-width,intial-scale=1">
	<link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
  	<script type="text/javascript">
  		function alertMsg(){
  			alert("Book added successfully...");
  			window.location.href = "admin_dashboard.php";
  		}
  	</script>
</head>
<body>
	<!-- Navbar and other HTML code remains unchanged -->

	<center><h4>Add a new Book</h4><br></center>
	<div class="row">
		<div class="col-md-4"></div>
		<div class="col-md-4">
			<form action="" method="post">
				<div class="form-group">
					<label for="book_name">Book Name:</label>
					<input type="text" name="book_name" class="form-control" required>
				</div>
				<div class="form-group">
					<label for="book_author">Author Name:</label>
					<select name="book_author" class="form-control" required>
						<option value="">Select Author</option>
						<?php
							while($author = mysqli_fetch_assoc($authors)){
								echo "<option value='".$author['author_id']."'>".$author['author_name']."</option>";
							}
						?>
					</select>
				</div>
				<div class="form-group">
					<label for="book_category">Category Name:</label>
					<select name="book_category" class="form-control" required>
						<option value="">Select Category</option>
						<?php
							while($category = mysqli_fetch_assoc($categories)){
								echo "<option value='".$category['cat_id']."'>".$category['cat_name']."</option>";
							}
						?>
					</select>
				</div>
				<div class="form-group">
					<label for="book_no">Book Number:</label>
					<input type="text" name="book_no" class="form-control" required>
				</div>
				<div class="form-group">
					<label for="book_price">Book Price:</label>
					<input type="text" name="book_price" class="form-control" required>
				</div>
				<button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
			</form>
		</div>
		<div class="col-md-4"></div>
	</div>
</body>
</html>

<?php
	if(isset($_POST['add_book']))
	{
		$connection = mysqli_connect("localhost","root","");
		$db = mysqli_select_db($connection,"lms");

		$book_name = $_POST['book_name'];
		$book_author = $_POST['book_author']; // author_id
		$book_category = $_POST['book_category']; // cat_id
		$book_no = $_POST['book_no'];
		$book_price = $_POST['book_price'];

		$query = "INSERT INTO books (book_name, author_id, cat_id, book_no, book_price) VALUES ('$book_name', '$book_author', '$book_category', '$book_no', '$book_price')";
		$query_run = mysqli_query($connection,$query);

		if($query_run){
			echo "<script>alertMsg();</script>";
		}else{
			echo "<script>alert('Error adding book');</script>";
		}
	}
?>
