<?php
	session_start();
	#connect to database
	$connection = mysqli_connect("localhost","root","");
	$db = mysqli_select_db($connection,"lms");

	$book_name = "";
	$book_no = "";
	$author_id = "";
	$cat_id = "";
	$book_price = "";

	# Fetch book details
	$query = "SELECT * FROM books WHERE book_no = $_GET[bn]";
	$query_run = mysqli_query($connection,$query);
	if($row = mysqli_fetch_assoc($query_run)){
		$book_name = $row['book_name'];
		$book_no = $row['book_no'];
		$author_id = $row['author_id'];
		$cat_id = $row['cat_id'];
		$book_price = $row['book_price'];
	}

	# Fetch authors and categories
	$authors = mysqli_query($connection, "SELECT * FROM authors");
	$categories = mysqli_query($connection, "SELECT * FROM category");
?>
<!DOCTYPE html>
<html>
<head>
	<title>Edit Book</title>
	<meta charset="utf-8" name="viewport" content="width=device-width,intial-scale=1">
	<link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<!-- Navbar code unchanged -->
	</nav><br>

	<span><marquee>This is library management system. Library opens at 8:00 AM and closes at 8:00 PM</marquee></span><br><br>

	<center><h4>Edit Book</h4><br></center>
	<div class="row">
		<div class="col-md-4"></div>
		<div class="col-md-4">
			<form action="" method="post">
				<div class="form-group">
					<label>Book Number:</label>
					<input type="text" name="book_no" value="<?php echo $book_no;?>" class="form-control" disabled required>
				</div>
				<div class="form-group">
					<label>Book Name:</label>
					<input type="text" name="book_name" value="<?php echo $book_name;?>" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Author Name:</label>
					<select name="author_id" class="form-control" required>
						<option value="">Select Author</option>
						<?php
							while($author = mysqli_fetch_assoc($authors)){
								$selected = ($author['author_id'] == $author_id) ? "selected" : "";
								echo "<option value='".$author['author_id']."' $selected>".$author['author_name']."</option>";
							}
						?>
					</select>
				</div>
				<div class="form-group">
					<label>Category Name:</label>
					<select name="cat_id" class="form-control" required>
						<option value="">Select Category</option>
						<?php
							while($category = mysqli_fetch_assoc($categories)){
								$selected = ($category['cat_id'] == $cat_id) ? "selected" : "";
								echo "<option value='".$category['cat_id']."' $selected>".$category['cat_name']."</option>";
							}
						?>
					</select>
				</div>
				<div class="form-group">
					<label>Book Price:</label>
					<input type="text" name="book_price" value="<?php echo $book_price;?>" class="form-control" required>
				</div>
				<button type="submit" name="update" class="btn btn-primary">Update Book</button>
			</form>
		</div>
		<div class="col-md-4"></div>
	</div>
</body>
</html>

<?php
	if(isset($_POST['update'])){
		$book_name = $_POST['book_name'];
		$author_id = $_POST['author_id'];
		$cat_id = $_POST['cat_id'];
		$book_price = $_POST['book_price'];

		$query = "UPDATE books 
		          SET book_name = '$book_name', author_id = '$author_id', cat_id = '$cat_id', book_price = '$book_price' 
		          WHERE book_no = $_GET[bn]";
		$query_run = mysqli_query($connection,$query);

		if($query_run){
			header("Location: manage_book.php");
			exit();
		}else{
			echo "<script>alert('Error updating book');</script>";
		}
	}
?>
