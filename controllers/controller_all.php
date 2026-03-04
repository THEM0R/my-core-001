<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа
include 'models/model_all.php';
/*========================== Инициализируем переменние ========================================*/
if( !isset($product_id) ) $product_id = null; 				// Инициализируем переменную ID Статей
if( !isset($cat_url) ) $cat_url = null; 							// Инициализируем переменную URL категорий
if( !isset($page_url) ) $page_url = null; 						// Инициализируем переменную URL страниц
if( !isset($jenre_url) ) $jenre_url = null; 					// Инициализируем переменную ID Категорий
/*========================== Инициализируем переменние ========================================*/
$category = category(); 															// масив категорий
$category_derevo = derevo($category); 								// категории в дерево
$category_menu = category_to_html($category_derevo); 	// категории в код html5
$star_menu = star(); 																	// масив знаменитостей
$pages = pages();																			// Получение страниц меню
$jenre = get_jenre();																	// получение жанорв

?>