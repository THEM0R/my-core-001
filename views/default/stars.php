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
			<!-- продукти {products} -->
			<?php if($all_stars) : ?>
				<!-- постраничная навигация {pagination} -->
				<?php if( $count_pages > 1 ): ?>
				<div class="bread_crumbs2"><?=$pagination;?></div>
				<?php endif; ?>
				<!-- постраничная навигация {pagination} -->
				<div class="bread_crumbs2">
					<h4>Актеров на странице: <?php echo $count_goods;?></h4>
				</div>
				<div class="block-products">
					<?php foreach($all_stars as $item) : ?>
						<a class="products" href="<?=PATH?>star/<?=$item['url']?>">
							<img src="<?=PATH?>upload/star/poster/<?=$item['poster']?>" alt="<?=$item['name']?>">
							<p class="product-title"><?=$item['name']?></p>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="bread_crumbs2">
				<p><h1>ERROR !!!</h1><h3>здесь Актеров нет</h3></p>
				</div>
			<?php endif; ?>
			<!-- продукти {products} // -->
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