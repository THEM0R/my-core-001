<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

// получение id дочерних категорий

function category_id($array, $cats_id){

	if(!$cats_id) return false;

	$data = null; // Инициализируем переменную

	foreach( $array as $item ){
		if( $item['parent'] == $cats_id ){
			$data .= $item['id'] . ",";
			$data .= category_id($array, $item['id']);
		}
	}
	return $data;

}

// //  получение товаров

function product($ids, $start_pos, $per_page){
	global $connection;

	if($ids){
		$query = "

		SELECT c.*, cn.* FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_category_id 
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

function product_count($ids){
	global $connection;

	if($ids){
		$query = "

		SELECT c.*, cn.* 
		FROM connections cn
		LEFT JOIN movies c
		ON c.id = cn.connect_product_id
		WHERE cn.connect_category_id 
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


// Функция уникального масива 
// 1 уникальний товар в родительских категориях

function unique_multidim_array($array, $key) { 
    $temp_array = array(); 
    $i = 0; 
    $key_array = array(); 
    
    foreach($array as $val) { 
        if (!in_array($val[$key], $key_array)) { 
            $key_array[$i] = $val[$key]; 
            $temp_array[$i] = $val; 
        } 
        $i++; 
    } 
    return $temp_array; 
} 

?>