<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include 'controller_all.php';

include "models/model_{$view}.php";

$page = get_page($page_url);

if( !$page ){
	include TEMPLATE .'404.php'; 	// если нету то отправляєм на страницу 404
	exit;
}

$bread_crumbs = "<a href='" .PATH. "'>Главная</a> / {$page['name']} ";

include TEMPLATE ."{$view}.php";

?>