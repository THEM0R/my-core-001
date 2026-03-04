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
				<?php include 'menu_jenre.php'; ?>
			</div>
			<div class="bread_crumbs">
				<?=$bread_crumbs;?>
			</div>

			<div class="leftbar">
				<?php include 'sidebar.php'; ?>
			</div>
			<br>
			<div class="bread_crumbs2">
				<?php var_dump($jenre_id); ?>
			</div>
			<!--  -->
			<?php if($jenre_id) : ?>

				<!-- <div class="bread_crumbs2"><?php print_arr($products); ?></div> -->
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
					<p><h1>ERROR !!!</h1><h3>здесь товаров нет</h3></p>
					</div>
				<?php endif; ?>
				<!-- продукти {products} // -->
			<?php else : ?>
				<div class="bread_crumbs2">
					<p><h1>ERROR !!!</h1><h3>Такой категории не существует</h3></p>
				</div>
			<?php endif; ?>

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