<?php
	if(!defined('ok')) { die; }
?>
<div class="perfil-content box">
	<div class="title-w clearfix">
		<h2>Comunidades en las que participa<?=($user['id'] == $currentuser['id'] ? 's' : ' '.$user['nick']);?></h2>
	</div>
	<ul class="listado">
	<?php
		while($group = mysql_fetch_assoc($query)) {
			$cat = mysql_fetch_assoc(mysql_query("SELECT name, urlname FROM `group_categories` WHERE id = '".$group['cat']."'"));
			echo '<li class="clearfix">
				<div class="listado-content clearfix">
					<div class="listado-avatar">
						<a href="/comunidades/'.$group['urlname'].'/"><img src="'.htmlspecialchars($group['avatar']).'" alt="" onerror="error_avatar(this);" width="32" height="32" /></a>
					</div>
					<div class="txt">
						<a href="/comunidades/'.$group['urlname'].'/">'.htmlspecialchars($group['name']).'</a><br />
						<span class="categoriaCom '.$cat['urlname'].'"></span> <span class="grey">'.$cat['name'].'</span>
					</div>
				</div>
			</li>';
		}
		?>
	</ul>
</div>