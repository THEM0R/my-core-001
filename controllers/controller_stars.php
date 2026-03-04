<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include 'controller_all.php';

include "models/model_{$view}.php";

if( !isset($all_stars) ) $all_stars = null; // Инициализируем переменную ID Категорий


$bread_crumbs = "<a href='" .PATH. "'>Главная</a> / Знаменитости";

/*=========== Пагинация ==========*/

// количиство товаров на страницу
$per_page = 2;
// общие количиство товаров
$count_goods = count_all_stars();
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

$all_stars = all_stars($start_pos, $per_page);

include TEMPLATE ."{$view}.php";

?>