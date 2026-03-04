<?php defined("CATALOG") or die ("доступ не разрешён(Access denied)"); // Глобальная констаннта Доступа ?>
<p>
	
	<div class="form">
		<!-- авторизация -->
		<div id="auth">
		<h3>Вход</h3>
		<br>
			<?php if(!isset($_SESSION['auth']['user'])): ?>
			<form action="<?=PATH?>login" method="POST">
				<p>
					<label for="login">login:</label>
					<input type="text" id="login" name="login">
				</p>
				<br>
				<p>
					<label for="password">password:</label>
					<input type="password" id="password" name="password">
				</p>
				<br>
				<p>
					<input type="submit" name="log_in" value="Войти">
				</p>
			</form>
			<br>
			<p>
				<a href="<?=PATH?>reg">Регистрация</a> |
				<a id="losspass-link" href="<?=PATH?>losspass">Забил пароль</a>
			</p>
			<?php if(isset($_SESSION['auth']['eroors'])): ?>
				<div class="errors">
					<?=$_SESSION['auth']['eroors']?>
				</div>
				<?php unset($_SESSION['auth']);?>
			<?php endif; ?>
			<?php else: ?>
				<p>
					Привет <b><?=htmlspecialchars($_SESSION['auth']['user'])?></b>!!!
				</p>
				<a href="<?=PATH?>logout">виход</a>
			<?php endif; ?>
		</div>
		<!-- авторизация -->
		<!-- смена пароля -->
		<div id="losspass">
		<br>
		<h3>смена пароля</h3>
		<br>
			<form action="<?=PATH?>losspass" method="POST">
				<p>
					<label for="email">email:</label>
					<input type="text" id="email" name="email">
				</p>
				<br>
				<p>
					<input type="submit" name="lpass" value="Востановить">
				</p>
			</form>
			<p><a id="auth-link" href="">Вход на сайт</a></p>
		</div>
		<!-- смена пароля -->
	</div>
</p>
<br>
<hr><br>
<ul class="cat_menu">
	<h4>Категории</h4><br>
	<?php echo $category_menu; ?>
</ul>
<br>
<ul class="cat_menu">
	<h4>Звезды</h4><br>
<?php foreach($star_menu as $item) : ?>
	<li><a href="<?=PATH?>star/<?=$item['url']?>"><?=$item['name']?></a></li>
<?php endforeach; ?>

</ul>