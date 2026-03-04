<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?> 
<ul class="jenres">

	<?php foreach( $jenre as $link => $item_jenre ) : ?>
		<?php if( $jenre_url == $link ) : ?>
			<li><a class="slavik" href="<?php echo PATH . 'films/' . $link; ?>"><?=$item_jenre?></a></li>
		<?php else: ?>
			<li><a href="<?php echo PATH . 'films/' . $link; ?>"><?=$item_jenre?></a></li>
		<?php endif; ?>
	<?php endforeach; ?>

</ul>

<style>

.jenres li {
	padding-bottom: 5px;
	width: 180px;
  float:left;
}

</style>