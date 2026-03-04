<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?>

<li>
	<a href="<?=PATH?>category/<?=$cats['url']?>"><?=$cats['name']?></a>

	<?php if( isset($cats['potomok']) && $cats['potomok'] ): ?>
		<ul>
			<?php echo category_to_html($cats['potomok']); ?>
		</ul>
	<?php endif; ?>
</li>