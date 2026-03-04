<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>engine.php</title>

	<!-- jQuery-UI -->
	<link rel="stylesheet" href="<?=PATH?>views/style/jquery-ui/jquery-ui.min.css">
	<link rel="stylesheet" href="<?=PATH?>views/style/jquery-ui/jquery-ui.structure.min.css">
	<link rel="stylesheet" href="<?=PATH?>views/style/jquery-ui/jquery-ui.theme.min.css">
	<!-- jQuery-UI -->
	<link rel="stylesheet" href="<?=PATH . TEMPLATE ?>style/style.css">

</head>
<body>
	<div id="wrapper">
		<?php include 'header.php'; ?>
		<div id="content">
			<div class="bread_crumbs">
				<?=$bread_crumbs;?>
			</div>
			<div class="leftbar">
				<?php include 'sidebar.php'; ?>
			</div>
			
			<?php if($get_one_product): ?>
				<div class="bread_crumbs2">
		<?PHP
		global $connection;
$query = "

SELECT c.*, cn.* FROM connections cn
LEFT JOIN category c
ON c.id = cn.connect_category_id
WHERE cn.connect_product_id IN($product_id)

-- SELECT c.* FROM connections cn
-- LEFT JOIN posts c
-- ON c.id = cn.connect_product_id
-- WHERE cn.connect_category_id = 3


";



$result = mysqli_query($connection, $query);
$num = mysqli_num_rows($result);
if ($num >= 1) {
				echo "Категории: ";
                $data = mysqli_fetch_array($result);
                echo "<a href='". PATH ."?category={$data['id']}'>{$data['name']}</a><br>";

        }

?>
<br>
				<hr>
				<br>
				<?php print_arr($get_one_product); ?>
				</div>
			<?php else: ?>
				<div class="bread_crumbs2">
				Такого товара нет
				</div>
			<?php endif; ?>
				<div class="bread_crumbs2">
					<h3>Комментарии (0)</h3>
					<br>
					<ul class="comment">
						<?php echo $comments; ?>
					</ul>
					<button class="open-form">Добавить</button>
					<div id="form-wrap">
						<form action="<?=PATH?>add_comment" method="POST" class="form">
							<p>
								<label for="author">Имя:</label>
								<input type="text" name="author" id="author">
							</p>
							<p>
								<label for="comment">Комментарий:</label>
								<textarea name="comment" id="comment" cols="30" rows="5"></textarea>	
							</p>
							<input type="hidden" id="parent" name="parent" value="0">
							<!-- <p>
								<input type="submit" value="добавить" name="submit">
							</p> -->
						</form>
						<div id="errors"></div>
					</div>
				</div>
		</div>
	<footer>
		<?php include 'footer.php'; ?>
	</footer>
	</div>
	<!-- jQuery-UI -->
	<script src="<?=PATH?>views/js/jquery-ui/jquery-ui.min.js"></script>
	<!-- jQuery-UI -->
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	<script src="<?=PATH?>views/js/jquery.accordion.js"></script>
	<script src="<?=PATH?>views/js/jquery.cookie.js"></script>
	<script>
		$(document).ready(function(){
			// $(".category").dcAccordion();
			// 
			$('#errors').hide();
			// jQuery-UI
			$('#form-wrap').dialog({
				autoOpen: false, //скрить окно при загрузке страници
				width: 450, // ширина
				modal: true, // виджет окно
				title: 'Добавление коментария',
				resizable: false, // изменение розмера окна
				draggable: false, // перемещение окна
				show: {effect: 'fade', duraction: 500},
				buttons: {
					"Добавить": function(){
						var author = $.trim($('#author').val()); // переменние
						var comment = $.trim($('#comment').val()); // переменние
						var parent = $('#parent').val(); // переменние
						var movie = <?=$product_id?>; // переменние
							if(author == ''){ // проверка
								$('#errors').show().text('поле Имя должено быть заполнено');
								return;
							}
							if(comment == ''){ // проверка
								$('#errors').show().text('поле Коментарий должен быть заполнен');
								return;
							}
						// ajax запрос
						$.ajax({
							url: '<?=PATH?>add_comment',
							type: 'POST',
							data: {author: author, comment: comment, parent: parent, movie: movie},
							success: function(res){
								var result = JSON.parse(res);
								// console.log(result);
								var showComment = '<li class="new-comment" id="comment-' + result.id + '">'+ result.code +'</li>';
								if(parent == 0){ // если ето не ответ
									$('ul.comment').append(showComment);
								}else{ // если ответ
									// находим родителя 
									var parentComment = $this.closest('li');
									// еть ли ответи
									var childs = parentComment.children('ul');
									if(childs.lenght){
										// если ответи есть
										childs.append(showComment);
									}else{
										// если ответов пока нет
										parentComment.append('<ul>'+ showComment +'</ul>');
									}
								}
							},
							eroor: function(){
								alert('Ошибка !!!');
							}
						});
						// ajax запрос
						$('#comment').val(''); // обнулим поле текста
						$(this).dialog('close'); // и закриваем окно
						
					}
				},
				open: function(){ // закритье окна по клике на фон
						//$('body').addClass('stop-scrolling'), // отключяем скролинг Body

            $('.ui-widget-overlay').hide().fadeIn().bind('click',function(){
                $('#form-wrap').dialog('close'); // и закриваем окно
                $('#comment').val(''); // обнулим поле текста
                $('#errors').hide();
                //$('body').removeClass('stop-scrolling') // включяем скролинг Body
            })
        }
			});

			$('.open-form').click(function(){
				$('#form-wrap').dialog('open');
				var parent = $(this).children().attr('data');
				$this = $(this);
				if(!parseInt(parent)) parent = 0; // проверяем если в переменной значение undefained придаем ей значение 0
				$('input[name="parent"]').val(parent); // назначяем импуту значение data
			});
			// jQuery-UI
		});
	</script>
</body>
</html>