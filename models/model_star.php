<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

//  Получение данных о звезде

function star_info($id){

	global $connection; // глобальна переменная підключення до бд

	$id = mysqli_real_escape_string($connection, $id); // защита от sql инекций

	$zapros = "

	SELECT * 
	FROM star 
	WHERE url = '$id'
	LIMIT 1

	"; // сам запрос
	$vykonuem = mysqli_query($connection, $zapros); // виконуєм запрос

	$arr_star = array(); // сам масив категорій

	while($row = mysqli_fetch_assoc($vykonuem)){
		$arr_star[$row['id']] = $row;
	}

	return $arr_star; // функція повертає наш масив
}

//  получение товаров

function star_movies($star_id, $start_pos, $per_page){
	global $connection;

	if($star_id){
		$query = "

		SELECT c.*, cn.* FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_star_id 
		IN($star_id) 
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

function movies_count($ids){
	global $connection;

	if($ids){
		$query = "

		SELECT c.*, cn.* 
		FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_star_id 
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

// количиство товаров
?>