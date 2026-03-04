<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

// виво инфи о жанре
function jenre_info($url){

	global $connection;
	$query = "SELECT name, description FROM jenre WHERE url = '$url' ORDER BY name";
	$res = mysqli_query($connection, $query);

	$pages = array();

	while($row = mysqli_fetch_assoc($res)){
		$pages[$row['description']] = $row['name'];
	}

	return $pages;
}

//  получение товаров
function jenre_product($ids, $start_pos, $per_page){
	global $connection;

	if($ids){
		$query = "

		SELECT c.*, cn.* FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_jenre_id 
		IN($ids) 
		ORDER BY name 
		LIMIT $start_pos, $per_page

		";
	}else{
		$query = "

		SELECT * FROM movies 
		ORDER BY name 
		LIMIT $start_pos, $per_page

		";
	}
	$res = mysqli_query($connection, $query);

	$products = array();
	while($row = mysqli_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

// количиство товаров count

function jenre_product_count($ids){
	global $connection;

	if($ids){
		$query = "

		SELECT c.*, cn.* 
		FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_jenre_id 
		IN($ids)";

	}else{
		$query = "SELECT * FROM movies";
	}
	$res = mysqli_query($connection, $query);

	$products = array();
	while($row = mysqli_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}