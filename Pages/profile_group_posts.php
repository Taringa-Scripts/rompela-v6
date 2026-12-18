<?php if(!defined('ok')) { die; } ?>
<div class="perfil-content general">
	<div class="widget w-temas clearfix box">
	  <div class="title clearfix">
		  <h2>&Uacute;ltimos temas creados</h2>
		</div>
		<div class="list">
			<? while($f = mysql_fetch_assoc($query)){
				$cat = mysql_fetch_row(mysql_query("SELECT name, urlname FROM group_categories WHERE id = '{$f['cat']}' && sub = '0'"));
			?>
			<div class="clearfix categoriaCom list-element">
				<i class="icon <?=$cat[1]?>"></i>
				<a title="<?=$cat[0]?> | <?=htmlspecialchars($f['title'])?>" class="titletema" href="<?=URL?>/comunidades/<?=$f['urlname']?>/<?=$f['id']?>/<?=url($f['title'])?>.html"><?=htmlspecialchars($f['title'])?></a>
				<a href="" style="color:#999;padding:0 5px!important"> &raquo; </a>
				<a href="<?=URL?>/comunidades/<?=$f['urlname']?>/"><?=htmlspecialchars($f['gname'])?></a>
				<span class="value"><?=mysql_num_rows(mysql_query("SELECT id FROM group_comments WHERE post = '{$f['id']}'"))?> respuestas</span>
			</div>
			<? } ?>
			<div class="view-more"><a href="<?=URL?>/buscar/temas/?q=@<?=$user['nick']?>">Ver m&aacute;s &raquo;</a></div>
		</div>
	</div>
</div>