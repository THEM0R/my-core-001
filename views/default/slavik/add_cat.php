<?php 
include '../config.php';
include '../functions.php';


if(isset($_POST['submit'])){
	$name = strip_tags(trim($_POST['name']));

	$parent_category = (int)$_POST['parent_category'];

	global $connection;
	$query = "INSERT INTO categories (title, parent) VALUES('$name', '$parent_category')";
	$res = mysqli_query($connection, $query);

	if($query){
			echo "<script>alert('Категорія добавлена')</script>";
?>
<script>
	window.location="add_cat.php";
</script>

<?php 
	}else{
		echo "<script>alert('дані не добавлено')</script>";
	}
}

// функція для select моя

function get_options($array, $parent=0, $indent="") {
    $return = array();
    foreach($array as $key => $val) {
      if($val["parent"] == $parent) {
        $return["x".$val["id"]] = $indent.$val["title"];
        $return = array_merge($return, get_options($array, $val["id"], $indent."&nbsp;&nbsp;&nbsp;"));
      }
    }
    return $return;
  }

// функція для select моя

// controller
 $category = category();

 $options = get_options($category);


?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Добавление категории</title>

	<link rel="stylesheet" href="../style/style.css">
</head>
<body>
	<div id="wrapper">
		<header>
			<div class="head-left">
				<a href="/">
					<h1>engine.php</h1>
				</a>
			</div>
		</header>

		<div id="content">
		<h2>Добавление Категории</h2>
			<form action="add_cat.php" method="POST">
				<br>
				<span>Имя:</span><br>
				<input type="text" placeholder="" name="name">
				<br>
				<br>
				<span>Основная категория:</span><br>
				<?php 
					echo "<select name=\"parent_category\">";
					echo "<option value='0'></option>";

					foreach($options as $key => $val) {
						echo "<option value='".substr($key,1)."'>".$val."</option>";
					}
					echo "</select>";	?>
				<br>
				<br>	
				<input type="submit" value="Добавить" name="submit">
			</form>
		</div>
	</div>
</body>
</html>