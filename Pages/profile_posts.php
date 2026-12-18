<?php if(!defined('ok')) { die; } ?>
<div class="perfil-content">
	<div class="widget w-posts box clearfix">
		<div class="title clearfix">
			<h2>&Uacute;ltimos posts creados</h2>
		</div>
		<div class="list">
			<?php
			while($post = mysql_fetch_row($query)) {
				$c = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$post[1]."'"));
				$p = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM `points` WHERE post = '".$post[0]."'"));
				echo '<div class="clearfix list-element"><i class="icon '.$c[0].'"></i><a href="'.URL.'/posts/'.$c[0].'/'.$post[0].'/'.url($post[2]).'.html">'.htmlspecialchars($post[2]).'</a> <span class="value">'.(empty($p[0]) ? '0' : $p[0]).'</span></div>';
			}
			?>
			<div class="view-more"><a href="javascript:alert('Pronto... paciencia');">Ver m&aacute;s &raquo;</a></div>
		</div>
	</div>
</div>