<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа


/*=================== Авторизация ====================*/
function authorization(){
	global $connection;

	$login = trim(mysqli_real_escape_string($connection, $_POST['login']));
	$password = trim($_POST['password']);

	if(empty($login) OR empty($password)){

		$_SESSION['auth']['eroors'] = 'поля логин/пароль обязательни к заполнению';

	}else{

		$password = md5($password);
		$query = "SELECT * FROM users WHERE login = '$login' AND password = '$password' LIMIT 1";
		// exit($query);
		$res = mysqli_query($connection, $query);
		if(mysqli_num_rows($res) == 1){

			$row = mysqli_fetch_assoc($res);
			$_SESSION['auth']['user'] = $row['name'];
			$_SESSION['auth']['user_group'] = $row['user_group'];

		}else{
			$_SESSION['auth']['eroors'] = 'логин/пароль введени не верно';
		}

	}
	// print_arr($_POST);
}
/*=================== Авторизация ====================*/

?>