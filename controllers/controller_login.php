<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

include "models/model_all.php";
include "models/model_{$view}.php";

if(isset($_POST['log_in'])){
	authorization();
	redirect();
}else{
	header("location:" . PATH); // перенос на главную
}

// include "views/{$view}.php";

?>