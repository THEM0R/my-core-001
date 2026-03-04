<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

// получение отдельного товара

// function get_one_product($product_id){ ід прордукта
function get_one_product($product_url){ // url прордукта
	global $connection;

	$product_url = mysqli_real_escape_string($connection, $product_url); // защита от sql инекций

	// $query = "SELECT * FROM products WHERE products_id = $product_id"; ід прордукта

	$query = "SELECT * FROM movies WHERE url = '$product_url'"; // url прордукта
	
	// exit($query);

	$res = mysqli_query($connection, $query);

	return mysqli_fetch_assoc($res);
}

// получение комментариев
function comments($product_id){
	global $connection;
	$query = "SELECT * FROM comments WHERE movie = $product_id ORDER BY id";
	$res = mysqli_query($connection, $query);
	$comments = array();
	while($row = mysqli_fetch_assoc($res)){
		$comments[$row['id']] = $row;
	}
	return $comments;
}

?>