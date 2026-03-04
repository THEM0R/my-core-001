<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

// получение страници
function get_page($page_url){ // url прордукта
	global $connection;

	$page_url = mysqli_real_escape_string($connection, $page_url); // защита от sql инекций

	$query = "SELECT * FROM pages WHERE url = '$page_url' LIMIT 1"; // url прордукта
	
	$res = mysqli_query($connection, $query);

	return mysqli_fetch_assoc($res);
}

?>