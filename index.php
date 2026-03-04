<?php error_reporting(E_ALL);// контроль ошибок (E_ALL & ~E_NOTICE);
define("CATALOG", TRUE); 																											// Глобальная констаннта Доступа
session_start();
include 'config.php';
//= Роутинг ====================//

$routes = array( 																															// Многомерный массив Роутинга

array('url' => '#^$|^\?#', 'view' => 'home'), 																// Многомерный массив главной
array('url' => '#^view/(?P<product_url>[a-z0-9-]+)#i', 'view' => 'product'),	// Многомерный массив Продуктов
array('url' => '#^star/(?P<star_url>[a-z0-9-]+)#i', 'view' => 'star'),			  // Многомерный массив Актера
array('url' => '#^star#i', 'view' => 'stars'),																// Многомерный массив Актеров
array('url' => '#^page/(?P<page_url>[a-z0-9-]+)#i', 'view' => 'page'), 				// Многомерный массив страниц
array('url' => '#^films/(?P<jenre_url>[a-z0-9-]+)#i', 'view' => 'jenre'), 		// Многомерный массив жанров
array('url' => '#^add_comment#i', 'view' => 'add_comment'), 									// добавления коментариев
array('url' => '#^login#i', 'view' => 'login'), 															// добавления коментариев
array('url' => '#^logout#i', 'view' => 'logout'), 														// добавления коментариев
//============================= Приоритет ====================================//
array('url' => '#^(?P<cat_url>[a-z0-9-]+)?#i', 'view' => 'category'), 				// Многомерный массив Категорий


);

$url = ltrim($_SERVER['REQUEST_URI'], '/'); 	// Глобальная пер-ная REQUEST_URI помещяем з-ние в пе-ную $url

foreach ($routes as $route) {

	if( preg_match($route['url'], $url, $match) ){
		$view = $route['view'];
		break;
	}
}

if( empty($match) ){ 						// Проверяем есть ли что то в массиве
	include TEMPLATE .'404.php'; 			// если нету то отправляєм на страницу 404
	exit; 												// и завершаем роботу скрипта
}

extract($match); 								// а если он не пустой извлекаем из него данные
//  $cat_id - ID категории			//
//  $product_url - url продукта //
//  $view - вид для подключения //
//= Роутинг ====================//
include "controllers/controller_{$view}.php";  	// подключаем заданий контроллер
