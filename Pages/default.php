<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
$revp = isAllowedTo('showrevposts');
$amd = isAllowedTo('massive_delete');
if($amd){?>
<style type="text/css">
.post-revision{
	background-color: orange!important;
	background-color: rgba(255, 165, 0, .3)!important;
}
.deleted-post{
	background-color: red!important;
	background-color: rgba(255, 0, 0, .3)!important;
}
.post-revision, .deleted-post{ border-radius: 3px; }
.list-element .ui-checkbox{ margin: -3px 5px 0 -0; }
.modActions .ui-button i.icon{margin-top:-2px!important;margin-right:5px}
.modActions .as{text-align:center}
.modActions .as a{margin:3px 4px}
.modActions{border:1px solid;margin:8px auto}
</style>
<?}?>
<!--<div id="main" class="clearfix homes">-->
<div id="main-col">
	<div id="left-col">
		<div class="box">
			<div class="title clearfix">
				<div class="action text">
					<select onchange="var v=$(this).val();if(v==-1){location.href=global_data.url+'/index.php'}else{location.href=global_data.url+'/posts/'+v}">
					<option value="-1">Todas</option>
					<optgroup label="-"></optgroup>
					<?php
					$q = mysql_query('SELECT `name`, `urlname` FROM `categories` ORDER BY `name` ASC');
					while($f = mysql_fetch_row($q)){ echo '<option value="',$f[1],'"',($_GET['cat'] == $f[1] ? ' selected="selected"' : ''),'>',$f[0],'</options>'; }
					?>
					</select>
				</div>
				<h2>Recientes</h2>
			</div>
			<div class="list">
			<?php
			if($amd){
			?>
			<div class="modActions hide">
				<div class="emptyData">
					<b style="display:block">Con seleccionados:</b>
				</div>
				<div class="as">
					<a onclick="mod.massive('delete')" class="ui-button ui-button-negative"><i class="icon delete"></i> Borrar</a>
					<a onclick="mod.massive('reactivate')" class="ui-button ui-button-positive"><i class="icon respam-color"></i> Reactivar</a>
					<a onclick="mod.massive('stick')" class="ui-button ui-state-default"><i class="icon sticky"></i> Fijar</a>
				</div>
			</div>
			<?
			}
			$cat = mysql_clean($_GET['cat']);
			if(!$_GET['cat']) { unset($cat); }
			// filtrado por paises ._.
			if($_COOKIE['country'] && mysql_num_rows($c = mysql_query("SELECT id, LOWER(code), name FROM countries WHERE code = '".mysql_clean($_COOKIE['country'])."' LIMIT 1"))){
				list($country, $country_code, $country_name) = mysql_fetch_row($c);
			}else{
				$country = false;
			}
			if($cat != 'novatos') {
				if(mysql_num_rows($query = mysql_query("SELECT id FROM categories WHERE urlname = '".$cat."'"))) {
					$f = mysql_fetch_assoc($query);
					$catn = $f['id'];
					unset($query, $f);
				} else { unset($cat); }
			}
			$q = "SELECT p.id, p.title, p.private, p.cat, p.sticky, p.deleted, p.revision FROM posts AS p, users AS u WHERE u.id = p.author && u.rank ".($cat == 'novatos' ? '=' : '!=')." '0'";
			if(isset($catn)) { $q .= " && p.cat = '".$catn."'"; }
			if($country){ $q .= " && u.country = '$country'"; }
			if(!$revp){ $q .= " && p.revision = '0' && p.deleted = '0'"; }
			$pn = $_GET['pn'];
			if(!$pn || $pn < 0 || !ctype_digit($pn)) {
				$pn = 0;
			}
			if($pn == 0) {
				$sp = "SELECT p.id, p.title, p.cat, p.sticky, p.superstick, p.revision, p.deleted, p.private FROM posts AS p, users AS u WHERE p.deleted = '0' && u.id = p.author && p.sticky = '1' && u.rank ".($cat == 'novatos' ? '=' : '!=')." '0'".($catn ? " && p.cat = '".$catn."'" : '').($country ? " && u.country = '$country'" : '')." ORDER BY p.superstick DESC, p.sticky_time DESC, p.time DESC, p.id DESC";
				$sr = mysql_num_rows(mysql_query($sp));
			} else {
				$sr = 0;
			}

			// STICKY
			if($pn == 0 && (!isset($cat) || $cat == 'novatos') && $sr) {
				$posts = mysql_query($sp) or die(mysql_error());
				while($post = mysql_fetch_assoc($posts)) {
					$qc = mysql_query("SELECT name, urlname FROM `categories` WHERE id = '".$post['cat']."'") or die(mysql_error());
					$pcat = mysql_fetch_assoc($qc);
					echo '<div class="list-element',($post['superstick'] != '0' ? ' patrocinado' : ''),($post['revision'] == '1' ? ' post-revision' : ''),($post['deleted'] == '1' ? ' deleted-post' : ''),'">'.($post['private'] == '1' && $newDesign ? '<img src="'.IMG.'/private-post.png" class="floatR hastipsy" alt="Post privado" title="Post privado" />' : '').'<i class="icon sticky" title="Sticky"></i><i title="',$pcat['name'],'" class="icon ',$pcat['urlname'],'"></i><a href="',URL,'/posts/',$pcat['urlname'],'/'.$post['id'].'/'.url($post['title']).'.html">',(strlen($post['title']) >= 40 ? substr(htmlspecialchars($post['title']), 0, 37).'...' : htmlspecialchars($post['title'])),'</a></div>';
				}
			}
			$tp = ceil((mysql_num_rows(mysql_query($q))+$sr)/52);
			if($pn > $tp) {
				$pn = $tp;
			}
			$posts = mysql_query($q." ORDER BY time DESC, id DESC LIMIT ".($pn*52).",52") or die(mysql_error());
			$lastid = false;
			echo '<div id="lastPosts">';
			while($post = mysql_fetch_assoc($posts)) {
				if(!$lastid) $lastid = $post['id'];
				$qc = mysql_query("SELECT name, urlname FROM `categories` WHERE id = '".$post['cat']."'") or die(mysql_error());
				$pcat = mysql_fetch_assoc($qc);
				echo '<div class="list-element',($post['revision'] == '1' ? ' post-revision' : ''),($post['deleted'] == '1' ? ' deleted-post' : ''),'">'.($post['private'] == '1' && $newDesign ? '<img src="'.IMG.'/private-post.png" class="floatR hastipsy" alt="Post privado" title="Post privado" />' : '').($amd ? '<input type="checkbox" name="pmd_mod" data-pid="'.$post['id'].'" class="custom-check" />' : '').'<i title="',$pcat['name'],'" class="icon ',$pcat['urlname'],'"></i><a href="',URL,'/posts/',$pcat['urlname'],'/'.$post['id'].'/'.url($post['title']).'.html">',(strlen($post['title']) >= 40 ? substr(htmlspecialchars($post['title']), 0, 37).'...' : htmlspecialchars($post['title'])),'</a></div>';
			}
			echo '</div>';
			?>
			</div>
			<!-- fin lista -->
			<?php
			if($pn != $tp){
				echo '<div class="view-more-list">';
				if($pn) { echo '<a href="',URL,(!empty($cat['name']) ? '/posts/'.$cat['name'] : ''),($pn == 1 ? '/' : '/pagina/'.($pn-1)),'">&laquo; Anterior</a>'; }
				if($pn && $pn != ($tp-1)) { echo '&nbsp;'; }
				if($pn < ($tp-1)) { echo '<a href="',URL,(!empty($cat['name']) ? '/posts/'.$cat['name'] : ''),'/pagina/',($pn + 1),'">Siguiente &raquo;</a>'; }
				echo '</div>';
			}
			?>
		</div>
	</div>
	<div id="right-col">
		<div id="estadisticasBox" class="box">
			<div class="title clearfix"><h2>Estad&iacute;sticas<?=($country ? ' - '.$country_name : '')?></h2></div>
			<?if($newDesign){?>
			<div class="new-box home_stats">
				<div>
					<strong data-type="online"><?=mysql_num_rows(mysql_query($country ? 'SELECT c.id FROM connected AS c, users AS u WHERE c.user = u.id && u.country = \''.$country.'\'' : 'SELECT id FROM `connected`'))?></strong>
					En l&iacute;nea
				</div>
				<div>
					<strong data-type="comments"><?php $q = mysql_fetch_row(mysql_query(($country ? 'SELECT COUNT(c.id) FROM comments AS c, users AS u WHERE c.author = u.id && u.country = \''.$country.'\'' : 'SELECT COUNT(id) FROM comments'))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong>
					Comentarios
				</div>
				<div>
					<strong data-type="posts"><?php $q = mysql_fetch_row(mysql_query(($country ? 'SELECT COUNT(p.sticky) FROM posts AS p, users AS u WHERE u.id = p.author && u.country = \''.$country.'\' && p.revision != \'1\' && p.deleted != \'1\'' : 'SELECT COUNT(sticky) FROM posts WHERE revision = \'0\' && deleted = \'0\''))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong>
					Posts
				</div>
				<div>
					<strong data-type="users"><?php $q = mysql_fetch_row(mysql_query('SELECT COUNT(id) FROM users'.($country ? ' WHERE `country` = \''.$country.'\'' : ''))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong>
					Usuarios
				</div>
			</div>
			<div class="new-box spaced"><a href="<?=URL?>/envivo/"><?=$config['script_name']?> en vivo</a></div>
			<?}else{?>
			<div style="margin:5px 0 0 0;">
				<div class="clearfix">
					<div class="floatL"><strong>
					<?php
					$q = mysql_num_rows(mysql_query($country ? 'SELECT c.id FROM connected AS c, users AS u WHERE c.user = u.id && u.country = \''.$country.'\'' : 'SELECT id FROM `connected`'));
					// echo ($q[0] ? number_format((int) $q[0], '.', '.', '.') : '0');
					echo number_format($q, 0, '.', '.');
					?> usuarios online</strong></div>
					<div class="floatR"><strong><?php $q = mysql_fetch_row(mysql_query('SELECT COUNT(id) FROM users'.($country ? ' WHERE `country` = \''.$country.'\'' : ''))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong> miembros</div>
				</div>
				<div class="clearfix">
					<div class="floatL"><strong><?php $q = mysql_fetch_row(mysql_query(($country ? 'SELECT COUNT(p.sticky) FROM posts AS p, users AS u WHERE u.id = p.author && u.country = \''.$country.'\' && p.revision != \'1\' && p.deleted != \'1\'' : 'SELECT COUNT(sticky) FROM posts WHERE revision = \'0\' && deleted = \'0\''))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong> posts</div>
					<div class="floatR"><strong><?php $q = mysql_fetch_row(mysql_query(($country ? 'SELECT COUNT(c.id) FROM comments AS c, users AS u WHERE c.author = u.id && u.country = \''.$country.'\'' : 'SELECT COUNT(id) FROM comments'))); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></strong> comentarios</div>
				</div>
				<div class="view-more-list" style="margin-top:5px"><a href="<?=URL?>/envivo/"><?=$config['script_name']?> en vivo</a></div>
			</div>
			<?}?>
		</div>
		<div class="box">
			<div class="title clearfix">
				<?php
				if($country){
					echo '<h2>Comentarios recientes - ',$country_name,'</h2>';
				}else{
					echo '<h2>Comentarios recientes</h2>
					<!--<div class="action text">
						<a href="#" class="size9" onclick="update_last_comments(\'',htmlspecialchars($_GET['cat']),'\');return false;"><i class="icon refresh"></i></a>
					</div>-->';
				}
				?>
			</div>
			<div class="list small-list new-list" id="lastCommentsBox">
			<?php include('ajax/lastcomments.php'); ?>
			</div>
		</div>
		<div class="box"><? include('Pages/featured.php'); ?></div>
		<? $topt = '1'; include('Pages/tops.php'); ?>
		<!--</  div>-->
	</div>
</div>
<div id="sidebar">
	<div class="box online">
		<div class="title clearfix"><h2>Usuarios online</h2></div>
		<div class="list">
			<div id="liveOnline">
			<?
			$count = 30;  /* numero de usuarios registrados online a mostrar */
			$tu = mysql_num_rows(mysql_query("SELECT id FROM connected WHERE display = '1' && user != '0'"));
			$q = mysql_query("SELECT u.id, u.nick, u.avatar FROM users AS u LEFT JOIN connected AS c ON u.id = c.user WHERE c.display = '1' ORDER BY RAND() LIMIT $count") or die(mysql_error());
			$dispd = mysql_num_rows($q);
			if($dispd){
				while($f = mysql_fetch_row($q)){ ?>
				<a href="<?=URL?>/<?=$f[1]?>"><img src="<?=AVATAR?>/64/<?=$f[2]?>" width="47" height="47" alt="Avatar de <?=$f[1]?>" class="hovercard" data-uid="<?=$f[0]?>" onerror="error_avatar(this)" /></a>
				<? }
			}else{
				echo '<div class="emptyData">No hay usuarios conectados</div>';
			}
			?>

			<? if($dispd > ($count - 1) && $tu > $count){ ?>
			<div class="read-more clearfix">
				<span class="show-more">...y <?=($tu - $count)?> m&aacute;s</span>
			</div>
			<? } ?>
			</div>
		</div>
	</div>
	<div class="box lastUsers">
		<div class="title clearfix"><h2>&Uacute;ltimos usuarios registrados</h2></div>
		<div class="list">
		<?
		$q = mysql_query("SELECT id, nick, avatar, name, name_show, personal_text FROM users ORDER BY id DESC LIMIT 5") or die(mysql_error());
		$lastreg = false;
		while($f = mysql_fetch_row($q)){
			$sl = showLevel($f['id']);
			if(!$lastreg) $lastreg = (int) $f[0];
			?>
			<div class="list-element">
				<a href="<?=URL?>/<?=$f[1]?>" class="user-avatar">
					<img src="<?=AVATAR?>/64/<?=$f[2]?>" alt="Avatar de <?=$f[1]?>" class="hovercard" data-uid="<?=$f[0]?>" width="48" height="38" onerror="error_avatar(this)" />
				</a>
				<a href="<?=URL?>/<?=$f[1]?>" class="user-nick"><?=$f[1]?></a>
				<br />
				<h4><?=htmlspecialchars($sl >= ((int) $f[4]) && !empty($f[3]) ? $f[3] : substr($f[5], 0, 20).(strlen($f[5]) > 20 ? '...' : ''))?></h4>
				<a href="<?=URL?>/mi/<?=$f[1]?>/bienvenido" class="welcome">Dale la bienvenida</a>
			</div>
		<? } ?>
		</div>
	</div>
	<!-- Últimos shouts en la home - Hecho por ouch01 -->
	<div class="box homeLastShouts">
		<div class="title clearfix"><h2>Shouts recientes</h2></div>
		<?php
		$del = isAllowedTo('delete_shouts');
		$delDef = isAllowedTo('delete_shouts_def');
		//$q = mysql_query('SELECT m.*, u.id AS uid, u.nick, u.avatar, COUNT(DISTINCT l.id) AS likes, COUNT(DISTINCT l2.id) AS liked, COUNT(DISTINCT c.id) AS comments FROM mi AS m LEFT JOIN users AS u ON m.author = u.id LEFT OUTER JOIN mi_likes AS l ON m.id = l.shout LEFT OUTER JOIN mi_likes AS l2 ON m.id = l.shout && l.user = \''.$currentuser['id'].'\' LEFT OUTER JOIN mi_comments AS c ON m.id = c.shout WHERE m.reshout = \'0\' && m.deleted = \'0\' GROUP BY m.id ORDER BY m.id DESC LIMIT 5') or die(mysql_error());
		// el host no soporta esta query ._.
		$q = mysql_query('SELECT m.*, u.id AS uid, u.nick, u.avatar FROM mi AS m LEFT JOIN users AS u ON m.author = u.id WHERE m.reshout = \'0\' && m.deleted = \'0\' GROUP BY m.id ORDER BY m.id DESC LIMIT 4') or die(mysql_error());
		if(!mysql_num_rows($q)){
			echo '<div class="emptyData">No hay shouts.</div>';
		}else{
			while($f = mysql_fetch_assoc($q)){
			// queries por host
			$f['likes'] = mysql_num_rows(mysql_query('SELECT id FROM mi_likes WHERE shout = \''.$f['id'].'\''));
			$f['liked'] = !!mysql_num_rows(mysql_query('SELECT id FROM mi_likes WHERE shout = \''.$f['id'].'\' && user = \''.$currentuser['id'].'\''));
			$f['comments'] = mysql_num_rows(mysql_query('SELECT id FROM mi_comments WHERE shout = \''.$f['id'].'\''));
			$at = ($f['attachment_type'] == 0 ? 'shout' : ($f['attachment_type'] == 1 ? 'image' : ($f['attachment_type'] == 2 ? 'video' : 'link')));
			$url = URL.'/'.$f['nick'].'/mi/'.$f['id'];
			?>
			<div data-id="<?=$f['id']?>" id="div_shout_<?=$f['id']?>" class="activity-element clearfix <?=$at?> real-shout">
				<div class="activity-content">
  					<a class="avatar" href="/<?=$f['nick']?>"><img onerror="error_avatar(this)" src="<?=AVATAR?>/32/<?=$f['avatar']?>"></a>
					<div class="floatL">
						<div class="activity-header clearfix">
							@<a data-uid="<?=$f['uid']?>" href="/<?=$f['nick']?>" class="hovercard"><?=$f['nick']?></a> compartió
							<?if($del || $delDef){?>
							<ul data-shout="<?=$f['id']?>" class="floatR s-action-list">
								<li class="s-delete">
								<i class="icon remove-s select-list"></i>
								<ul style="display:none" class="hide select-list" data-owner="<?=$f['uid']?>" data-id="<?=$f['id']?>">
									<?if($del){?>
									<li><a onclick="shout.mod('<?=($f['deleted'] == '1' ? 'reactivate' : 'delete')?>', $(this).parent());return false;"><?=($f['deleted'] == '1' ? 'Reactivar' : 'Eliminar')?></a></li>
									<?}if($delDef){?>
									<li><a onclick="shout.mod('delete-def', $(this).parent());return false;">Eliminar definitivamente</a></li>
									<?}?>
								</ul>
								</li>
							</ul>
							<?}?>
						</div>
						<div style="clear:both"></div>
						<div class="<?=$at?>-shout-content clearfix">
							<p><?=bbcode($f['body'], false, true, true, true, true)?></p>
							<?php
							$_s = $f;
							$_s['link'] = $url;
							echo shout_attachment($_s, false);
							?>
						</div>
					</div>
				</div>
				<div class="clearfix shout-footer">
					<div class="date-icon">
						<!--<i class="shout icon"></i> --><a class="date" href="/<?=$f['nick']?>/mi/<?=$f['id']?>"><?=timefrom($f['time'])?></a>
					</div>
					<div data-owner="<?=$f['uid']?>" data-id="<?=$f['id']?>" class="s-action-list">
						<!-- comentar icono -->
						<a href="<?=$url?>" title="Comentarios" class="button-action-s pointer hastipsy">
							<i class="icon s-comment"></i>
							<div class="action-number"><span><?=$f['comments']?></span></div>
						</a>
						<!-- likes -->
						<div title="Me gusta" class="require-login button-action-s action-vote hastipsy pointer<?=($f['liked'] ? ' ui-state-disabled' : '')?>">
							<i class="icon s-like<?=($f['liked'] ? ' s-like-color' : '')?>"></i>
							<div class="action-number"><span><?=$f['likes']?></span></div>
						</div>
					</div>
				</div>
			</div>
			<?}
		}
		?>
		<!--<div class="view-more-list"><a href="/mi">Ver m&aacute;s...</a></div>-->
	</div>
	<div class="box webs_amigas">
		<div class="title clearfix"><h2>Webs Amigas</h2></div>
		<div style="text-align:center">
			<!--<a href="http://chilepirata.com"><img width="100" height="100" alt="" src="http://i.imgur.com/QPPlC.png"></a>
			<a title="Proyecto! - Perdiendo el tiempo" href="http://proyectoouch.net"><img width="100" height="100" alt="proyectoouch.net" src="https://fbcdn-sphotos-e-a.akamaihd.net/hphotos-ak-frc3/1488659_533224106773357_819912286_n.png"></a>-->
		</div>
	</div>
</div>
<? if($amd){ ?>
<script type="text/javascript">
$(function(){
	$('.list-element :checkbox').change(function(){
		$('.modActions, .modActions+div')['slide' + ($(this).parents('.list').find(':checkbox:checked').length ? 'Down' : 'Up')]('fast');
	});
});
</script>
<? } ?>
<script type="text/javascript">
liveWeb.posts.cat = <?=($catn ? $catn : 'false')?>;
liveWeb.posts.noobs = <?=($cat === 'novatos' ? 'true' : 'false')?>;
liveWeb.posts.country = <?=($country ? $country : 'false')?>;
liveWeb.posts.last_id = <?=($lastid ? $lastid : 'false')?>;
liveWeb.posts.last_comment = <?=($lastcomm ? $lastcomm : 'false')?>;
liveWeb.last_reg = <?=($lastreg ? $lastreg : 'false')?>;
$(function(){
	setInterval(function(){ liveWeb.posts.getUpdated() }, liveWeb.interval);
})
</script>