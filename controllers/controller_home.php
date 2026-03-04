<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include 'controller_all.php';

include "models/model_{$view}.php";

include TEMPLATE ."{$view}.php";

?>