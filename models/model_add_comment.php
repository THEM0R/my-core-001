<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа

// получение коментариев

function add_comment(){
	global $connection;

	$author = trim(mysqli_real_escape_string($connection, $_POST['author']));
	$comment = trim(mysqli_real_escape_string($connection, $_POST['comment']));
	$parent = (int)$_POST['parent'];
	$movie = (int)$_POST['movie'];

	// если нет id товара
	if(!$movie){
		$res = array('answer' => 'неизвесний продукт!');
		return json_encode($res);
	}

	// если не заполнени поля
	if(empty($author) OR empty($comment)){
		$res = array('answer' => 'заполните все поля!');
		return json_encode($res);
	}

	// 
	$query = "
	INSERT INTO comments (author, comment, parent, movie)
	VALUES ('$author', '$comment', $parent, $movie)
	";

	$res = mysqli_query($connection, $query);
	if( mysqli_affected_rows($connection) > 0 ){

		$comemnt_id = mysqli_insert_id($connection);
		$comment_html = get_last_comment($comemnt_id);
		return $comment_html;
		//$res = array('answer' => 'Комент добавлен!!!');
		//return json_encode($res);		

	}else{
		$res = array('answer' => 'Ошибка!');
		return json_encode($res);
	}

}

// получение добавленого коментария 

function get_last_comment($comemnt_id){
	global $connection;

	$query = "SELECT * FROM comments WHERE id = $comemnt_id";
	$res = mysqli_query($connection, $query);
	$comment = mysqli_fetch_assoc($res);
	$comment_html = "<div class='comment-content'>";
	$comment_html .= "<div class='comment-met'>";
	$comment_html .= "<b>" . htmlspecialchars($comment['author']) . "</b> " . $comment['created'];
	$comment_html .= "</div>";
	$comment_html .= "<div>". nl2br(htmlspecialchars($comment['comment'])) ."</div>";
	$comment_html .= "</div>";

	$res = array('answer' => 'Комент добавлен!!!', 'code' => $comment_html, 'id' => $comemnt_id);
		return json_encode($res);
}

?>