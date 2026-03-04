<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?>

<li>
	<div class="comment-content<?php if($cats['is_admin']) echo ' manager';?>">
		<div class="comment-met">
			<b><?=htmlspecialchars($cats['author']);?></b>
			<?=$cats['created'];?>
		</div>
		<div>
		<?=nl2br(htmlspecialchars($cats['comment']));?>
			<p class="open-form">
				<a class="reply" data="<?=$cats['id']?>">Ответить</a>
			</p>
		</div>
		</div>
		<?php if( isset($cats['potomok']) && $cats['potomok'] ): ?>
			<ul>
				<?php echo category_to_html($cats['potomok'], 'comment_template.php'); ?>
			</ul>
		<?php endif; ?>
	
</li>