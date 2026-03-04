<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа


function all_stars($start_pos, $per_page){


	global $connection; // глобальна переменная підключення до бд
	$zapros = "

	SELECT * FROM star
	ORDER BY name
	LIMIT $start_pos, $per_page

	"; // сам запрос
	$vykonuem = mysqli_query($connection, $zapros); // виконуєм запрос

	$arr_cat = array(); // сам масив категорій

	while($row = mysqli_fetch_assoc($vykonuem)){
		$arr_cat[$row['id']] = $row;
	}

	return $arr_cat; // функція повертає наш масив

}


function count_all_stars(){


	global $connection; // глобальна переменная підключення до бд
	$query = "SELECT COUNT(*) FROM star"; // сам запрос
	
	$res = mysqli_query($connection, $query);

	$count_goods = mysqli_fetch_row($res);

	return $count_goods[0];

}

?>