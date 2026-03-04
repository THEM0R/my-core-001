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

			<div class="bread_crumbs2">
			<h2><?=$page['name']?></h2>
			<br>
			<?=$page['text']?>
			</div>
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