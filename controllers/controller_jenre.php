<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include 'controller_all.php';

include "models/model_{$view}.php";

if( !isset($jenre_id) ) $jenre_id = null; // Инициализируем переменную ID Категорий
$jenre_info = jenre_info($jenre_url); // получение инфи о жанре
$jenre_id = url_in_id('jenre', $jenre_url); // получение id по url
/*========== хлебние крохи ========*/
foreach ($jenre_info as $description => $name) {
$bread_crumbs = "<a href='" .PATH. "'>Главная</a> / <a href='" .PATH. "films'>Фильмы</a> / {$name} ($description)";
}
/*========== хлебние крохи ========*/
/*=========== Пагинация ==========*/
// количиство товаров на страницу
$per_page = 3;
// общие количиство товаров
$product_count = jenre_product_count($jenre_id);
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
$products = jenre_product($jenre_id, $start_pos, $per_page); // получение продуктов

include TEMPLATE ."{$view}.php";

?>