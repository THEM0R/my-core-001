<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?> 
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>engine.php</title>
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
			<br>
			<div class="bread_crumbs2">
				<?php foreach( $star_info as $item ) : ?>
					<p class="poster-star">
						<img src="<?=PATH?>upload/star/poster/<?=$item['poster']?>" alt="">
					</p>
					<h2><?=$item['name']?></h2>
					<h4><?=$item['alt_name']?></h4>
					<br>
					<p>
						<b>Рост:</b> <?=$item['growth']?>
					</p>
					<p>
						<b>День рождения:</b> <?=$item['birthday']?>
					</p>
					<p>
						<b>Место рождения:</b> <?=$item['place_birthday']?>
					</p>
					<p>
						<b>Жанры:</b> <?=$item['genres']?>
					</p>
					<p>
						<b>Супруга:</b> <?=$item['spouse']?>
					</p>
					<p>
						<b>Все фильмы:</b> <?=$item['all_movies']?>
					</p>

				<?php endforeach; ?>

			</div>
			<!-- star -->
			<?php if($star_id) : ?>
				<!-- продукти {products} -->
				<?php if($products) : ?>
					<!-- постраничная навигация {pagination} -->
					<?php if( $count_pages > 1 ): ?>
					<div class="bread_crumbs2"><?=$pagination;?></div>
					<?php endif; ?>
					<!-- постраничная навигация {pagination} -->
				<div class="count">
					<h4>товаров на странице: <?php echo $count_goods;?></h4>
				</div>
				<div class="block-products">
					<?php foreach($products as $item) : ?>
						<!-- <a class="products" href="<?=PATH?>product.php?product=<?=$item['id']?>&category=<?=$cat_id?>"> -->
						<a class="products" href="<?=PATH?>view/<?=$item['url']?>">
							<img src="<?=PATH?>upload/movies/poster/<?=$item['poster']?>" alt="<?=$item['name']?>">
							<p class="product-title"><?=$item['name']?></p>
						</a>
					<?php endforeach; ?>
				</div>
				<?php else : ?>
					<div class="bread_crumbs2">
					<p><h1>ERROR !!!</h1><h3>Звезди нет</h3></p>
					</div>
				<?php endif; ?>
				<!-- продукти {products} // -->
			<?php else : ?>
				<div class="bread_crumbs2">
					<p><h1>ERROR !!!</h1><h3>Такой знаменитости нет</h3></p>
				</div>
			<?php endif; ?>
			<!-- star -->
		</div>
	<footer>
		<?php include 'footer.php'; ?>
	</footer>
	</div>
	<script src="<?=PATH?>views/js/jquery-1.9.0.min.js"></script>
	<script src="<?=PATH?>views/js/jquery.accordion.js"></script>
	<script src="<?=PATH?>views/js/jquery.cookie.js"></script>
	<script>
		// $(document).ready(function(){
		// 	$(".category").dcAccordion();
		// });
	</script>
</body>
</html>