<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа
include 'controller_all.php';
include "models/model_{$view}.php";

if( !isset($star_id) ) $star_id = null; // Инициализируем переменную ID Категорий
if( !isset($star_url) ) $star_url = null; // Инициализируем переменную ID Категорий
if( !isset($star_info) ) $star_info = null; // Инициализируем переменную ID Категорий



$star_id = url_in_id('star', $star_url); // получяем id из url
//======= биография актера =======//
$star_info = star_info($star_url);
// if( !$star_info ){
// 	include 'views/404.php'; 	// если нету то отправляєм на страницу 404
// 	exit;
// }

foreach ($star_info as $item) {
$bread_crumbs = "<a href='" .PATH. "'>Главная</a> / <a href='" .PATH. "star'>Знаменитости</a> / {$item['name']}";
}

/*=========== Пагинация ==========*/

// количиство товаров на страницу
$per_page = 3;
// общие количиство товаров
$movies_count = movies_count($star_id);
// $movies_count = unique_multidim_array($movies_count, 'url'); // 1 уникальний товар в родительских категориях
$count_goods = count($movies_count);
// необходимое количиство страниц
$count_pages = ceil($count_goods / $per_page);
// минимум 1 страница
if( !$count_pages ) $count_pages = 1;
// получение текущей страници
if( isset($_GET['page']) ){
	$page = (int)$_GET['page'];
	if( $page < 1 ) $page = 1;
}else{ $page = 1; }
// если запрушуваямая странича больше максимума
if( $page > $count_pages ) $page = $count_pages;
// echo "/ page={$page} /";
// начальная позиция для запроса
$start_pos = ($page - 1) * $per_page;
$pagination = pagination($page, $count_pages);
/*=========== Пагинация ==========*/
/*=========== получение товаров ==========*/
$products = star_movies($star_id, $start_pos, $per_page); // получение продуктов

// $products = unique_multidim_array($products, 'url'); // 1 уникальний товар в родительских категориях

include TEMPLATE ."{$view}.php";

?>