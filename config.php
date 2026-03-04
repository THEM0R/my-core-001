<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

define("DBHOST", "localhost");
define("DBUSER", "root");
define("DBPASS", "");
define("DB", "php_test");
define("PATH", "http://php.loc/");
define("TEMPLATE", "views/default/");

$connection = @mysqli_connect(DBHOST, DBUSER, DBPASS, DB) or die("Нет соединения с БД");
mysqli_set_charset($connection, "utf8") or die("Не установлена кодировка соединения");