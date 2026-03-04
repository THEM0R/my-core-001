<?php include 'catalog.php';




/*======================== АКТОРИ ======================*/
//  функція масиву Акторів

function actor(){

	global $connection; // глобальна переменная підключення до бд
	$zapros = "SELECT * FROM actor"; // сам запрос
	$vykonuem = mysqli_query($connection, $zapros); // виконуєм запрос

	$arr_actor = array(); // сам масив категорій

	while($row = mysqli_fetch_assoc($vykonuem)){
		$arr_actor[$row['id']] = $row;
	}

	return $arr_actor; // функція повертає наш масив
}

// получение id дочерних категорий

function actor_id($array, $cats_id){

	if(!$cats_id) return false;

	foreach ( $array as $item ){
		if($item['parent'] == $cats_id){
			$data .= $item['id'] . ",";
			$data .= category_id($array, $item['id']);
		}
	}
	return $data;

}

//  получение товаров

function actor_product($id){
	global $connection;

	if($id){
		$query = "SELECT * FROM products WHERE actor IN($id) ORDER BY title";
	}else{
		$query = "SELECT * FROM products ORDER BY title";
	}
	$res = mysqli_query($connection, $query);

	$products = array();
	while($row = mysqli_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

/*======================== АКТОРИ ======================*/


$actor = actor();
$actor_id = (int)$_GET['actor'];

$ids = actor_id($actor, $actor_id);

$ids = !$ids ? $actor_id : rtrim($ids, ",");

$actor_products = actor_product($ids);

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>engine.php</title>

	<link rel="stylesheet" href="<?=PATH?>style/style.css">
</head>
<body>
	<div id="wrapper">
		<header>
			<div class="head-left">
				<a href="<?=PATH?>">
					<h1>engine.php</h1>
				</a>
			</div>
			<div class="head-right">
				<a href="<?=PATH?>slavik/careate.php">Добавить</a>
			</div>
		</header>
		<div id="content">
			<div class="leftbar">
				<br>
				<ul class="cat_menu">
					<h4>Актори</h4><br>
					<?php foreach( $actor as $item ) : ?>
						<li><a href="<?=PATH?>actor.php?actor=<?=$item['id']?>"><?=$item['name']?></a></li>
					<?php endforeach; ?>
				</ul>
				<br>
				<br>
			</div>
			<div class="bread_crumbs">
			<?php print_arr($actor[$actor_id]); ?>
			</div>
			<!-- продукти {products} -->
			<?php if($actor_products) : ?>
				<!-- постраничная навигация {pagination} -->
				<?php if( $count_pages > 1 ): ?>
				<div class="bread_crumbs"><?=$pagination;?></div>
				<?php endif; ?>
				<!-- постраничная навигация {pagination} -->
			<div class="block-products">
				<?php foreach($actor_products as $item) : ?>
					<a class="products" href="<?=PATH?>product.php?product=<?=$item['id']?>">
						<img src="<?=PATH?>img/poster/<?=$item['image']?>" alt="<?=$item['title']?>">
						<p class="product-title"><?=$item['title']?></p>
					</a>
				<?php endforeach; ?>
			</div>
			<?php else : ?>
				<div class="bread_crumbs">
				<p><h1>ERROR !!!</h1><h3>здесь товаров нет</h3></p>
				</div>
			<?php endif; ?>

			<!-- продукти {products} // -->
		</div>
	</div>
	<script src="<?=PATH?>js/jquery-1.9.0.min.js"></script>
	<script src="<?=PATH?>js/jquery.accordion.js"></script>
	<script src="<?=PATH?>js/jquery.cookie.js"></script>
	<script>
		// $(document).ready(function(){
		// 	$(".category").dcAccordion();
		// });
	</script>
</body>
</html>