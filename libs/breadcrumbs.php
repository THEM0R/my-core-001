<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа
/*=========== хлебние крохи ==========*/
$cat_id = null;

$bread_crumbs_arr = bread_crumbs($category, $cat_id);

if($bread_crumbs_arr){
	$bread_crumbs = "<a href='". PATH ."'>Главная</a> / ";

	foreach($bread_crumbs_arr as $id => $title){
		$bread_crumbs .= "<a href='". PATH ."category/{$id}'>{$title}</a> / ";
	}
	if( !isset($get_one_product) ){ // если не существует масив $get_one_product

		$bread_crumbs = rtrim($bread_crumbs, " / ");
		$bread_crumbs = preg_replace("#(.+)?<a.+>(.+)</a>$#", "$1$2", $bread_crumbs );

	}else{ // иначе делаем ето
		$bread_crumbs .= $get_one_product['name'];
	}

	
}else{
	$bread_crumbs = "<a href='". PATH ."'>Главная</a> / Каталог";

}

?>