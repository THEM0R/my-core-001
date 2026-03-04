<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?>

<ul class="menu-head">

	<?php foreach( $pages as $link => $item_page ) : ?>
		<?php if( $page_url == $link ) : ?>
			<li><a class="slavik" href="<?php echo PATH . 'page/' . $link; ?>"><?=$item_page?></a></li>
		<?php else: ?>
			<li><a href="<?php echo PATH . 'page/' . $link; ?>"><?=$item_page?></a></li>
		<?php endif; ?>
	<?php endforeach; ?>
</ul>
<br>
