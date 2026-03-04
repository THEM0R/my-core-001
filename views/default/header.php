<header>
	<div class="head-left">
		<a href="<?=PATH?>">
			<h1>MorEngine</h1>
		</a>
	</div>
	<div class="head-left">
		<ul class="menu-head">
			<?php foreach($category as $item) : ?>

				<?php if( $cat_url == $item['url'] ) : ?>

					<li><a class="slavik" href="<?=PATH?><?=$item['url']?>"><?=$item['name']?></a></li>

				<?php else: ?>

					<li><a href="<?=PATH?><?=$item['url']?>"><?=$item['name']?></a></li>

				<?php endif; ?>

			<?php endforeach; ?>
		</ul>
	</div>
	<div class="head-right">
	</div>
</header>