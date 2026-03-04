<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include 'controller_all.php';

include "models/model_{$view}.php";


// $slavik = 123;

$slavik = str_replace("%body%", "black", "<div text='%body%'>123</div>");

if( !isset($cat_id) ) $cat_id = null; // Инициализируем переменную ID Категорий

$cat_id = url_in_id('category', $cat_url); // получяем id из url

// include 'libs/breadcrumbs.php';

/*=========== получение товаров ==========*/
// id дочерних категорий
$ids = category_id($category, $cat_id);

$ids = !$ids ? $cat_id : rtrim($ids, ",");
// $ids = !$ids/*якшо в перемінній $ids false(0)*/?/*? то поміщаємо*/$cat_id/*id категоріїї*/: rtrim($ids, ",");/* : а інакше помістимо туда $ids */;
/*=========== Пагинация ==========*/

// количиство товаров на страницу
$per_page = 3;
// общие количиство товаров
$product_count = product_count($ids);
$product_count = unique_multidim_array($product_count, 'url'); // 1 уникальний товар в родительских категориях

$count_goods = count($product_count);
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

$products = product($ids, $start_pos, $per_page); // получение продуктов

$products = unique_multidim_array($products, 'url'); // 1 уникальний товар в родительских категориях

// $count_goods = count($products);

include TEMPLATE ."{$view}.php";

?>