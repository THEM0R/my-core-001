<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include "models/model_all.php";

unset($_SESSION['auth']);
redirect();
?>