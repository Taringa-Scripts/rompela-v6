<?php
defined($config['define']) or die;
//if($currentuser['rank'] != 8){ echo 'Error'; return; }
// Buscador "terminado" por ouch01, terminando el trabajo de Shout, pero no veas cómo... -yao
?>
<style type="text/css">#main{background:#fff}</style>
<script type="text/javascript">
var search_base;
$(function(){
	$('.btn_search').on('click', function(){
		if (typeof search_base == 'undefined') search_base = global_data.url + '/buscar/';
		document.location = search_base + '?q=' + encodeURIComponent($.trim($(this).prev('input').val())) + ($.param($('.searchfield')) ? $.trim($('.old-filters').val()) + '&' + $.param($('.searchfield')) : '');
	});
	$('#filters select').on('change', function(){ $('#filters').submit(); });
	$('input[name=search-in]').change(function(){ search_base = $(this).val(); }).find(':checked').trigger('change');
});
</script>
<? if(!trim($_GET['q'])){ ?>
<div class="gral-search clearfix">
	<div class="clearfix">
		<input class="ui-corner-all form-input-text box-shadow-soft searchq" type="text" />
		<a class="btn_search ui-btn ui-button-positive search-q ui-button" onclick="$('.btn_search:first').click()">
			<span class="ui-button-text">
				<span class="ui-button-text">Buscar</span>
			</span>
		</a>
	</div>
	<div class="clearfix mg-top">
		<label><input name="search-in" type="radio" class="radio" value="<?=URL?>/buscar/" checked="checked">Todos</label>
		<label><input name="search-in" type="radio" class="radio" value="<?=URL?>/buscar/posts/">Posts</label>
		<label><input name="search-in" type="radio" class="radio" value="<?=URL?>/buscar/comunidades/">Comunidades</label>
		<label><input name="search-in" type="radio" class="radio" value="<?=URL?>/buscar/temas/">Temas</label>
		<label><input name="search-in" type="radio" class="radio" value="<?=URL?>/buscar/mi/">Shouts</label>
	</div>
</div>
<? }else{
	$s = mysql_clean($_GET['q']);

	// @mention trick
	$uid = $author = false;
	if(($q{0} == '@' && mysql_num_rows($user = mysql_query("SELECT nick, id, avatar, rank, gender, country FROM users WHERE nick = '".substr($s, 1)."'"))) || ($_GET['author'] && mysql_num_rows($user = mysql_query("SELECT nick, id, avatar, rank, gender, country FROM users WHERE nick = '".mysql_clean($_GET['author'])."'")))){
		$user = mysql_fetch_assoc($user);
		$author = $user['nick'];
		$uid = $user['id'];
		if(!$q) $q = '@'.$author;
		if($s{0} == '@') $s = '';
	}

	$filters = array(
		'posts' => (!$_GET['sa'] || $_GET['sa'] == 'posts'),
		'groups' => (!$_GET['sa'] || $_GET['sa'] == 'comunidades'),
		'gposts' => (!$_GET['sa'] || $_GET['sa'] == 'temas'),
		'mi' => (!$_GET['sa'] || $_GET['sa'] == 'mi')
	);
	/*if($_GET['interval'] != '' && $_GET['interval'] != 'recent' && $_GET['interval'] != 'last-week' && $_GET['interval'] != 'last-month' && $_GET['interval'] != 'last-year'){
		$_GET['interval'] = '';
	}*/
	$times = array(
		'recent' => strtotime('today 00:00'),
		'last-week' => strtotime('first day of this week 00:00'),
		'last-month' => strtotime('first day of this month 00:00'),
		'last-year' => strtotime(date('Y').'/01/01 00:00'),
		'' => 0
	);
	$interval = isset($times[(string) $_GET['interval']]) ? $_GET['interval'] : '';
	$ftime = $times[$interval];
	$hsp = strpos($q, ' ') !== false;
	$limit = $_GET['sa'] ? 30 : 10; // limit nigga!
	$pn = ctype_digit($_GET['p']) ? (int) $_GET['p'] : 0;
?>
<div id="main-col">
	<div id="full-col">
		<form method="get" action="<?=URL?>/buscar/<?=$_GET['sa']?>" class="search-in-search clearfix">
			<input id="search-big" class="real-shadow rounded searchq" type="text" value="<?=$q?>" name="q" />
			<a class="btn_search ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button" onclick="$(this).parent().submit()"><span class="ui-button-text">Buscar</span></a>
		</form>

		<!--<div id="search-suggest" class="hide">Quisiste decir <a href="<?=URL?>/buscar/<?=($_GET['sa'] ? $_GET['sa'].'/' : '')?>?interval=&amp;type=-1&amp;author=&amp;sort=date&amp;p=1"></a>?</div>
		<script type="text/javascript">Search.suggest("<?=$q?>");</script>-->

		<? if(false){ ?>
		<div class="box clearfix">
			<div class="title clearfix">
				<h2>Im&aacute;genes <span style="font-weight: normal;font-size:14px;color:#C1C1C1;">(<?=mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '0' && attachment_type = '1' && body LIKE '%$s%' LIMIT 100"))?>)</span></h2>
				<!--<div class="action text drop time-tops-filter">
					<span>Fecha</span>
					<ul class="min-dropdown time-box">
						<li><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>&sort=relevance">Relevancia</a></li>
						<li><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>&sort=forwards">Compartido</a></li>
						<li><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>&sort=replies">Respuestas</a></li>
						<li><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>&sort=positive">Votos</a></li>
						<li><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>&sort=favorites">Favoritos</a></li>
					</ul>
				</div>-->
			</div>
			<div class="search-widget images-result" style="width:710px;overflow:hidden;padding-bottom:4px;border-bottom:1px dotted #ccc">
				<div style="width:6666px"><?
					$query = "SELECT u.nick, m.id, m.attachment FROM mi AS m LEFT JOIN users AS u ON u.id = m.author WHERE m.attachment_type = '1' && m.body LIKE '%$s%'".($uid ? " && u.id = '$uid'" : '')." LIMIT ";
					$query .= ($_GET['only_imgs'] ? (ctype_digit($_GET['p']) ? (((int) $_GET['p']) * 50) : '0').', 50' : '8');
					$query = mysql_query($query) or die(mysql_error());
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;...</div>';
					while($f = mysql_fetch_row($query)){
						echo '<a href="'.URL.'/'.$f[0].'/mi/'.$f[1].'" class="image-search-preview"><img src="'.$f[2].'" onerror="$(this).parent().remove()" /></a>';
					}
				?></div>
			</div>
			<? if($_GET['sa'] != 'imagenes'){ ?>
			<div class="view-more">
				<a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>">Ver m&aacute;s resultados &raquo;</a>
			</div>
			<? } ?>
		</div>
		<? }
		 if($filters['posts']){ ?>
		<div class="box clearfix">
			<div class="title clearfix">
				<?php
				$otypes = array('relevancia' => "MATCH(p.title, p.message) AGAINST('$s')", 'fecha' => 'p.time', 'calificacion' => 'pp');
				if(isset($otypes[$_GET['sort']])){
					$oq = $otypes[$_GET['sort']];
					$on = ucfirst($_GET['sort']);
				}else{
					$oq = "MATCH(p.title, p.message) AGAINST('$s')";
					$on = 'Relevancia';
				}
				$pcat = isset($_GET['pcat']) && mysql_num_rows(mysql_query("SELECT urlname FROM categories WHERE id = '".(int) $_GET['pcat']."'")) ? (int) $_GET['pcat'] : false;
				$query = "SELECT p.id AS pid, p.title, u.nick, c.name, c.urlname, p.time, p.deleted, (SELECT SUM(pnum) FROM points WHERE post = pid) AS pp FROM posts AS p LEFT JOIN users AS u ON u.id = p.author LEFT JOIN categories AS c ON c.id = p.cat WHERE p.time > '$ftime' ".($s ? '&& '.($hsp ? "MATCH(p.title, p.message) AGAINST('$s')" : "(p.title LIKE '%$s%' || p.message LIKE '%$s%')") : '').($uid ? " && p.author = '$uid'" : '').($pcat ? " && p.cat = '$pcat'" : '').(isAllowedTo('showrevposts') ? '' : " && p.deleted = '0' && p.revision = '0'")." GROUP BY p.id ORDER BY $oq DESC".(count(explode(' ', $_GET['q'])) == 1 ? '' : ", ((LENGTH(p.title) - LENGTH(REPLACE(LOWER(p.title), LOWER('$s'), ''))) / LENGTH(p.title)) * 1.5 + ((LENGTH(p.message) - LENGTH(REPLACE(LOWER(p.message), LOWER('$s'), ''))) / LENGTH(p.message)) DESC");
				//echo $query;
				$tpp = mysql_num_rows(mysql_query($query));
				$tp = ceil($tpp / $limit);
				if($tp != 0 && $pn > $tp) $pn = $tp;
				$pg = $pn*$limit;
				// paginado
				$query .= " LIMIT $pg, $limit";
				?>
				<h2>Posts <span style="font-weight: normal;font-size:14px;color:#C1C1C1;">(<?=$tpp?>)</span></h2>
				<div class="action text drop time-tops-filter">
					<span><?=$on?></span>
					<ul class="min-dropdown time-box">
						<?php
						foreach($otypes as $k => $v){
							if($k == $_GET['sort']) continue;
							echo '<li><a href="',URL,'/buscar/posts/?q=',$q,'&sort=',$k,'&interval=',$interval,'&author=',$author,'">',ucfirst($k),'</a></li>';
						}
						?>
					</ul>
				</div>
			</div>
			<div id="ad-post" style="font-weight:normal;text-align:center">
				<!-- ad -->
			</div>
			<?php
			// LIMIT ".(ctype_digit($_GET['p']) ? ($_GET['p'] * 50) : '0').", 50"
			$query = mysql_query($query) or die(mysql_error());
			if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;...</div>';
			
			while($f = mysql_fetch_row($query)){
				$f[8] = $s ? preg_replace('/('.$s.')/i', '<span>\1</span>', htmlspecialchars($f[1])) : htmlspecialchars($f[1]);
				echo '<div class="result-post clearfix"'.($f[6] == 1 ? ' style="background-color:rgba(255, 0, 0, .2)"' : '').'><i class="icon ',$f[4],'"></i><h3 class="title"><a href="'.URL.'/posts/'.$f[4].'/'.$f[0].'/'.url($f[1]).'.html">'.$f[8].'</a></h3><p>'.timefrom($f[5]).' - En '.$f[3].' - Por <a href="'.URL.'/'.$f[2].'">'.$f[2].'</a> - '.mysql_num_rows(mysql_query("SELECT id FROM favorites WHERE post = '{$f[0]}'")).' favoritos - '.mysql_num_rows(mysql_query("SELECT id FROM comments WHERE post = '{$f[0]}'")).' comentarios</p><div class="points"><span>'.($f[7] ? $f[7] : 0).'</span> puntos</div></div>';
			}
			if($_GET['sa'] != 'posts'){ ?>
			<div class="view-more">
				<a href="<?=URL?>/buscar/posts/?q=<?=$q?>">Ver m&aacute;s resultados &raquo;</a>
			</div>
			<? }else{ ?>
			<div class="nav-pages">
				<ul class="clearfix">
					<? if($pn != 0){ ?><li><a href="<?=URL?>/buscar/posts/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn-1?>">&laquo; Anterior</a></li><? }?>
					<? if($pn < ($tp - 1)){ ?><li><a href="<?=URL?>/buscar/posts/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn+1?>">Siguiente &raquo;</a></li><? }?>
				</ul>
			</div>
			<? } ?>
		</div>
		<? } if($filters['groups']){ ?>
		<div class="box">
			<div class="title clearfix">
				<?php
				$otypes = array('relevancia' => "MATCH(g.name) AGAINST('$s')", 'fecha' => 'g.time', 'miembros' => 'g.members', 'temas' => 'g.posts');
				if(isset($otypes[$_GET['sort']])){
					$oq = $otypes[$_GET['sort']];
					$on = ucfirst($_GET['sort']);
				}else{
					$oq = 'members';
					$on = 'Miembros';
				}
				$ccat = isset($_GET['ccat']) && mysql_num_rows(mysql_query("SELECT urlname FROM categories WHERE id = '".(int) $_GET['ccat']."'")) ? (int) $_GET['ccat'] : false;
				$query = "SELECT g.name, g.urlname, g.avatar, g.members, g.posts, c.name AS cat_name FROM groups AS g LEFT JOIN group_categories AS c ON c.id = g.cat WHERE g.time > '$ftime'".($s ? ' && '.($hsp ? "MATCH(g.name, g.description) AGAINST('$s')" : "(g.name LIKE '%$s%' || g.description LIKE '%$s%')").($uid ? " && g.creator = '$uid'" : '').($ccat ? " && g.cat = '$ccat'" : '') : '')." GROUP BY g.id ORDER BY $oq DESC".(count(explode(' ', $_GET['q'])) == 1 ? '' : ", ((LENGTH(g.name) - LENGTH(REPLACE(LOWER(g.name), LOWER('$s'), ''))) / LENGTH(g.name)) * 1.5 + ((LENGTH(g.description) - LENGTH(REPLACE(LOWER(g.description), LOWER('$s'), ''))) / LENGTH(g.description)) DESC");
				//echo $query;
				$tpp = mysql_num_rows(mysql_query($query));// or die(mysql_error());
				$tp = ceil($tpp / $limit);
				$pn = ctype_digit($_GET['p']) ? (int) $_GET['p'] : 0;
				if($tp != 0 && $pn > $tp) $pn = $tp;
				$pg = $pn*$limit;
				// paginado
				$query .= " LIMIT $pg, $limit";
				?>
				<h2>Comunidades <span style="font-weight: normal;font-size:14px;color:#C1C1C1;">(<?=$tpp?>)</span></h2>
				<div class="action text drop time-tops-filter">
					<span><?=$on?></span>
					<ul class="min-dropdown time-box">
						<?php
						foreach($otypes as $k => $v){
							if($k == $_GET['sort']) continue;
							echo '<li><a href="',URL,'/buscar/comunidades/?q=',$q,'&sort=',$k,'&interval=',$interval,'">',ucfirst($k),'</a></li>';
						}
						?>
					</ul>
				</div>
			</div>
			<div class="clearfix">
			<?php
			$query = mysql_query($query) or die(mysql_error());
			if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;...</div>';
			while($f = mysql_fetch_assoc($query)){
				$f['name'] = $s ? preg_replace('/('.$s.')/i', '<span>\1</span>', htmlspecialchars($f['name'])) : htmlspecialchars($f['name']);
				?>
				<div class="result-post clearfix">
					<img src="<?=htmlspecialchars($f['avatar'])?>">
					<h3><a href="<?=URL, '/comunidades/', $f['urlname']?>"><?=$f['name']?></a></h3>
					<p><?=$f['cat_name']?> - <?=$f['posts']?> Temas</p>
					<div class="points"><span><?=$f['posts']?></span> Miembros</div>
				</div>
			<?}
			if($_GET['sa'] != 'comunidades'){ ?>
				<div class="view-more">
					<a href="<?=URL?>/buscar/comunidades/?q=<?=$q?>">Ver m&aacute;s resultados &raquo;</a>
				</div>
			<? }else{ ?>
				<div class="nav-pages">
					<ul class="clearfix">
						<? if($pn != 0){ ?><li><a href="<?=URL?>/buscar/comunidades/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn-1?>">&laquo; Anterior</a></li><? }?>
						<? if($pn < ($tp - 1)){ ?><li><a href="<?=URL?>/buscar/comunidades/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn+1?>">Siguiente &raquo;</a></li><? }?>
					</ul>
				</div>
			<? } ?>
				<div id="ad-comunidad" style="font-weight:normal;text-align:center">
					<!-- ads -->
				</div>
			</div>
		</div><!-- box -->
		<? } if($filters['gposts']){ ?>
		<div class="box">
			<div class="title clearfix">
				<?php
				$otypes = array('relevancia' => "MATCH(t.title, t.message) AGAINST('$s')", 'fecha' => 't.time', 'calificacion' => 'votes');
				if(isset($otypes[$_GET['sort']])){
					$oq = $otypes[$_GET['sort']];
					$on = ucfirst($_GET['sort']);
				}else{
					$oq = "MATCH(t.title, t.message) AGAINST('$s')";
					$on = 'Relevancia';
				}
				$tcat = isset($_GET['tcat']) && mysql_num_rows(mysql_query("SELECT urlname FROM categories WHERE id = '".(int) $_GET['tcat']."'")) ? (int) $_GET['tcat'] : false;
				$query = "SELECT t.id, t.title, u.nick, t.time, t.active, t.comments, g.name, g.urlname, c.name AS cat_name, c.urlname AS cat_url, (SELECT SUM(pnum) FROM group_points WHERE post = t.id) AS votes FROM group_posts AS t LEFT JOIN users AS u ON u.id = t.author LEFT JOIN groups AS g ON t.group = g.id LEFT JOIN group_categories AS c ON c.id = g.cat WHERE t.time > '$ftime'".($s ? ' && '.($hsp ? "MATCH(t.title, t.message) AGAINST('$s')" : "(t.title LIKE '%$s%' || t.message LIKE '%$s%')") : '').($uid ? " && t.author = '$uid'" : '').($tcat ? " && g.cat = '$tcat'" : '').(isAllowedTo('showrevposts') ? '' : " && t.active = '1'")." GROUP BY t.id ORDER BY $oq DESC".(count(explode(' ', $_GET['q'])) == 1 ? '' : ", ((LENGTH(t.title) - LENGTH(REPLACE(LOWER(t.title), LOWER('$s'), ''))) / LENGTH(t.title)) * 1.5 + ((LENGTH(t.message) - LENGTH(REPLACE(LOWER(t.message), LOWER('$s'), ''))) / LENGTH(t.message)) DESC");
				//echo $query;
				$tpp = mysql_num_rows(mysql_query($query));// or die(mysql_error());
				$tp = ceil($tpp / $limit);
				if($tp != 0 && $pn > $tp) $pn = $tp;
				$pg = $pn*$limit;
				// paginado
				$query .= " LIMIT $pg, $limit";
				?>
				<h2>Temas <span style="font-weight: normal;font-size:14px;color:#C1C1C1;">(<?=$tpp?>)</span></h2>
				<div class="action text drop time-tops-filter">
					<span><?=$on?></span>
					<ul class="min-dropdown time-box">
						<?php
						foreach($otypes as $k => $v){
							if($k == $_GET['sort']) continue;
							echo '<li><a href="',URL,'/buscar/temas/?q=',$q,'&sort=',$k,'&interval=',$interval,'&author=',$author,'">',ucfirst($k),'</a></li>';
						}
						?>
					</ul>
				</div>
			</div>
			<?php
			$query = mysql_query($query) or die(mysql_error());
			if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;...</div>';
			while($f = mysql_fetch_assoc($query)){
				$f['title_r'] = $s ? preg_replace('/('.$s.')/i', '<span>\1</span>', htmlspecialchars($f['title'])) : htmlspecialchars($f['title']);
				?>
				<div class="result-post clearfix">
					<i class="icon <?=$f['cat_url']?>"></i>
					<h3 class="title"><a href="<?=URL, '/comunidades/', $f['urlname'], '/', $f['id'], '/', url($f['title'])?>.html"><?=$f['title_r']?></a></h3>
					<p><?=timefrom($f['time'])?> - En <a href="<?=URL, '/comunidades/', $f['urlname']?>"><?=htmlspecialchars($f['name'])?></a> - Por <a href="<?=URL, '/', $f['nick']?>"><?=$f['nick']?></a> - <?=(int) $f['votes']?> votos</p>
					<div class="points"><span><?=$f['comments']?></span> Respuestas</div>
				</div>
			<?}
			if($_GET['sa'] != 'temas'){ ?>
				<div class="view-more">
					<a href="<?=URL?>/buscar/temas/?q=<?=$q?>">Ver m&aacute;s resultados &raquo;</a>
				</div>
			<?}else{?>
				<div class="nav-pages">
					<ul class="clearfix">
						<? if($pn != 0){ ?><li><a href="<?=URL?>/buscar/temas/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn-1?>">&laquo; Anterior</a></li><? }?>
						<? if($pn < ($tp - 1)){ ?><li><a href="<?=URL?>/buscar/temas/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&p=<?=$pn+1?>">Siguiente &raquo;</a></li><? }?>
					</ul>
				</div>
			<?}?>
			<div id="ad-tema" style="font-weight:normal;text-align:center">
				<!-- something -->
			</div>
		</div><!-- box -->
		<? }
		if($_GET['sa'] == 'mi'){
			$type = isset($_GET['type']) && ctype_digit($_GET['type']) && $_GET['type'] > -1 && $_GET['type'] < 4 ? (int) $_GET['type'] : false;
			$otypes = array(
				'relevancia' => "MATCH(s.body) AGAINST('$s')",
				'compartido' => 'shares',
				'respuestas' => 'replies',
				'votos' => 'votes',
				'favoritos' => 'favs',
				'fecha' => 's.time'
			);
			if(isset($otypes[$_GET['sort']])){
				$oq = $otypes[$_GET['sort']];
				$on = ucfirst($_GET['sort']);
			}else{
				$oq = "s.time";
				$on = 'Fecha';
			}
			$where = "s.deleted = '0' && s.reshout = '0' && ".($hsp ? "MATCH(s.body) AGAINST('$s')" : "s.body LIKE '%$s%'").($type ? " && s.attachment_type = '$type'" : '').($uid ? " && s.author = '$uid'" : '')." && s.time > '$ftime'";
			$tpp = mysql_num_rows(mysql_query("SELECT s.id FROM mi AS s WHERE $where"));// or die(mysql_error());
			$tp = ceil($tpp / $limit);
			if($tp != 0 && $pn > $tp) $pn = $tp;
			$pg = $pn*$limit;
		?>
		<div class="box">
			<div class="title clearfix">
				<h2>Shouts <span style="font-weight: normal;font-size:14px;color:#C1C1C1;">(<?=$tpp?>)</span></h2>
				<div class="action text drop time-tops-filter">
					<span><?=$on?></span>
					<ul class="min-dropdown time-box">
						<?php
						foreach($otypes as $k => $v){
							if($k == $_GET['sort']) continue;
							echo '<li><a href="',URL,'/buscar/mi/?q=',$q,'&sort=',$k,'&interval=',$interval,'&author=',$author,'&type=',$k,'">',ucfirst($k),'</a></li>';
						}
						?>
					</ul>
				</div>
			</div>
			<div class="bubblead">
				<span class="dialog"></span>
				<div id="ad-top-shout"></div>
			</div>
			<?php
			$query = mysql_query("SELECT s.id, s.body, s.attachment, s.attachment_type, s.time, s.author,
					  COUNT(s2.id) AS shares, COUNT(c.id) AS replies, COUNT(l.id) AS votes, COUNT(f.id) AS favs
					  FROM mi AS s LEFT OUTER JOIN mi AS s2 ON s.id = s2.reshout
					  LEFT JOIN mi_comments AS c ON s.id = c.shout
					  LEFT JOIN mi_likes AS l ON s.id = l.shout
					  LEFT JOIN mi_favs AS f ON s.id = f.shout
					  WHERE $where GROUP BY s.id ORDER BY $oq DESC LIMIT $pg, $limit");
			if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;...</div>';
			while($shout = mysql_fetch_assoc($query)){
				$user = mysql_fetch_assoc(mysql_query("SELECT id, nick, avatar FROM users WHERE id = '{$shout['author']}'"));
				echo shout($shout, $user);
			}
			?>
			<div class="nav-pages">
				<ul class="clearfix">
					<?if($pn != 0){?><li><a href="<?=URL?>/buscar/mi/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&type=<?=$type?>&p=<?=$pn-1?>">&laquo; Anterior</a></li><?}?>
					<?if($pn < ($tp - 1)){?><li><a href="<?=URL?>/buscar/mi/?q=<?=$q?>&sort=<?=$k?>&interval=<?=$interval?>&author=<?=$author?>&type=<?=$type?>&p=<?=$pn+1?>">Siguiente &raquo;</a></li><?}?>
				</ul>
			</div>
		</div>
		<?}?>
	</div>
</div>
<div id="sidebar">
	<?php
	if($uid){
	$user['rank'] = rankName($user['rank']);
	$user['followers'] = mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '2' && who = '$uid'"));
	$user['posts'] = mysql_num_rows(mysql_query("SELECT id FROM posts WHERE author = '$uid' && deleted = '0'"));
	list($user['points']) = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM points WHERE user_to = '$uid'"));
	?>
	<div class="box" id="post-author-box"><!-- POST AUTHOR -->
		<div class="title clearfix">
			<h2 class="author-nick"><a href="<?=URL?>/<?=$author?>" style="display:block; max-width:162px; overflow:hidden" data-width="162" class="textlimit" rel="author"><?=$author?></a></h2>
			<div class="action">
				<i title="<?=$user['rank']?>" class="icon <?=rankUrl($user['rank'])?> hastipsy"></i>
				<i title="<?=($user['gender'] == '2' ? 'Mujer' : 'Hombre')?>" class="icon hastipsy <?=($user['gender'] == '2' ? 'femme' : 'male')?>"></i>
				<i class="icon flag"><img width="16" hspace="3" align="absmiddle" height="11" alt="<?=$user['country_n'] = numtocname($user['country'])?>" src="<?=IMG?>/flags/<?=numtoabbr($user['country'])?>.png" title="<?=$user['country_n']?>" class="hastipsy country-name"></i>
			</div>
		</div>
		<div class="author clearfix">
			<div class="floatL profile">
				<a href="<?=URL?>/<?=$author?>"><img onerror="error_avatar(this)" src="<?=AVATAR, '/120/', $user['avatar']?>" class="big-avatar"></a>
				<span class="rank"><a href="<?=URL?>/<?=$author?>"><?=$user['rank']?></a></span>
			</div>
			<div class="stats">
				<div id="user-metadata-post">
					<div>
						<i class="icon followers"></i>
						<span class="value followers-count">
							<a href="<?=URL?>/<?=$author?>/seguidores" data-val="<?=$user['followers']?>" class="data-followers-count"><?=$user['followers']?></a>
						</span>
						<span>Seguidores</span>
					</div>
					<div>
						<i class="icon points"></i>
						<span data-val="<?=(int) $user['points']?>" class="value"><?=(int) $user['points']?></span>
						<span>Puntos</span>
					</div>
					<div>
						<i class="icon sprite-document-text-image"></i>
						<span data-val="<?=$user['posts']?>" class="value"><a href="<?=URL?>/<?=$author?>/posts"><?=$user['posts']?></a></span>
						<span>Posts</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?}?>
	<form class="box filters" action="" method="get" id="filters">
		<input name="q" type="hidden" value="<?=$q?>" />
		<input name="interval" type="hidden" value="<?=$interval?>" />
		<input name="author" type="hidden" value="<?=$author?>" />
		<input name="author" type="hidden" value="<?=$author?>" />
		<div class="title clearfix">
			<h2>Filtros</h2>
		</div>
		<? if($_GET['sa'] == 'mi'){ ?>
		<div class="clearfix">
			<h4>Tipo</h4>
			<ul>
				<li><a <?=($type === false ? 'class="selected" ' : '')?>href="<?=URL?>/buscar/mi/?q=<?=$q?>&interval=<?=$interval?>&author=<?=$author?>&sort=<?=$sort?>&type=-1">Todos</a></li>
				<li><a <?=($type === 1 ? 'class="selected" ' : '')?>href="<?=URL?>/buscar/mi/?q=<?=$q?>&interval=<?=$interval?>&author=<?=$author?>&sort=<?=$sort?>&type=1">Im&aacute;genes</a></li>
				<li><a <?=($type === 2 ? 'class="selected" ' : '')?>href="<?=URL?>/buscar/mi/?q=<?=$q?>&interval=<?=$interval?>&author=<?=$author?>&sort=<?=$sort?>&type=2">Videos</a></li>
				<li><a <?=($type === 3 ? 'class="selected" ' : '')?>href="<?=URL?>/buscar/mi/?q=<?=$q?>&interval=<?=$interval?>&author=<?=$author?>&sort=<?=$sort?>&type=3">Links</a></li>
				<li><a <?=($type === 0 ? 'class="selected" ' : '')?>href="<?=URL?>/buscar/mi/?q=<?=$q?>&interval=<?=$interval?>&author=<?=$author?>&sort=<?=$sort?>&type=0">Texto</a></li>
			</ul>
		</div>
		<? } ?>
		<div class="clearfix">
			<h4>Creado</h4>
			<ul>
				<li><a <?=($interval == 'recent' ? 'class="selected" ' : '')?>href="<?=URL?>/buscar<?=($_GET['sa'] ? '/'.$_GET['sa'] : '')?>/?q=<?=$q?>&sort=<?=$k?>&author=<?=$author?>&p=<?=$pn?>&interval=recent">&Uacute;ltimas 24 horas</a></li>
				<li><a <?=($interval == 'last-week' ? 'class="selected" ' : '')?>href="<?=URL?>/buscar<?=($_GET['sa'] ? '/'.$_GET['sa'] : '')?>/?q=<?=$q?>&sort=<?=$k?>&author=<?=$author?>&p=<?=$pn?>&interval=last-week">&Uacute;ltima semana</a></li>
				<li><a <?=($interval == 'last-month' ? 'class="selected" ' : '')?>href="<?=URL?>/buscar<?=($_GET['sa'] ? '/'.$_GET['sa'] : '')?>/?q=<?=$q?>&sort=<?=$k?>&author=<?=$author?>&p=<?=$pn?>&interval=last-month">&Uacute;ltimo mes</a></li>
				<li><a <?=($interval == 'last-year' ? 'class="selected" ' : '')?>href="<?=URL?>/buscar<?=($_GET['sa'] ? '/'.$_GET['sa'] : '')?>/?q=<?=$q?>&sort=<?=$k?>&author=<?=$author?>&p=<?=$pn?>&interval=last-year">&Uacute;ltimo a&ntilde;o</a></li>
				<li><a <?=(!$interval ? 'class="selected" ' : '')?>href="<?=URL?>/buscar<?=($_GET['sa'] ? '/'.$_GET['sa'] : '')?>/?q=<?=$q?>&sort=<?=$k?>&author=<?=$author?>&p=<?=$pn?>">Hist&oacute;rico</a></li>
			</ul>
		</div>
		<?if($filters['posts']){?>
		<div class="clearfix">
			<h4 class="sub"><?=($_GET['sa'] ? 'Categor&iacute;a' : 'Posts')?></h4>
			<select class="filter-category" data-filter="posts" name="pcat">
				<option value="-1">Todas las categorias</option>
				<?php
				$c = mysql_query("SELECT id, name FROM categories ORDER BY name ASC") or die(mysql_error());
				while($f = mysql_fetch_row($c)) echo '<option',($pcat == $f[0] ? ' selected' : ''),' value="',$f[0],'">',$f[1],'</option>';
				?>
			</select>
		</div>
		<?}
		if($filters['groups']){?>
		<div class="clearfix">
			<h4 class="sub"><?=($_GET['sa'] ? 'Categor&iacute;a' : 'Comunidades')?></h4>
			<select class="filter-category" data-filter="comunidades" name="ccat">
				<option value="-1">Todas las categorias</option>
				<?php
				$c = mysql_query("SELECT id, name FROM group_categories WHERE sub = '0'") or die(mysql_error());
				while($f = mysql_fetch_row($c)){
					echo '<option',($ccat == $f[0] ? ' selected' : ''),' value="'.$f[0].'">'.$f[1].'</option>';
				}
				?>
			</select>
		</div>
		<?}
		if($filters['gposts']){?>
		<div class="clearfix">
			<h4 class="sub"><?=($_GET['sa'] ? 'Categor&iacute;a' : 'Temas')?></h4>
			<select class="filter-category" data-filter="temas" name="tcat">
				<option value="-1">Todas las categorias</option>
				<?php
				$c = mysql_query("SELECT id, name FROM group_categories WHERE sub = '0'") or die(mysql_error());
				while($f = mysql_fetch_row($c)){
					echo '<option',($tcat == $f[0] ? ' selected' : ''),' value="'.$f[0].'">'.$f[1].'</option>';
				}
				?>
			</select>
		</div>
		<?}
		if($_GET['sa']){?>
		<div class="clearfix">
			<h4 class="sub">Autor</h4>
			<input type="text" value="<?=$author?>" name="author">
			<input type="submit" value="Ir »"> 
		</div>
		<?}
		if($_GET['sa'] == 'mi'){?><br />
		<div id="tags-trendsBox" class="box">
			<div class="title clearfix">
				<h2>#Hashtags del momento</h2>
			</div>
			<div id="tagcloud" class="textrank-tags hashlist clearfix">
				<ul><?
				$q = mysql_query("SELECT * FROM hashtags ORDER BY num DESC, `time` DESC, RAND() DESC LIMIT 6") or die(mysql_error());
				while($f = mysql_fetch_assoc($q)){ ?>
					<li class="clearfix">
						<a class="first" href="<?=URL?>/mi/pin/<?=$f['tag']?>">#<?=$f['tag']?></a>
					</li>
				<? } ?></ul>
			</div>
		</div>
		<?}?>
	</form>
	<?php
	if(false){?>
	<div class="box">
		<div class="title clearfix">
			<h2>Videos</h2>
		</div>
		<div class="latest-media video clearfix">
			<!-- #todo<? /* buscar el video donde attachment_type sea 1 */ ?> -->
		</div>
	</div>
	<div class="box">
		<div class="title clearfix">
			<h2>Relacionados</h2>
		</div>
		<div class="tag"><!-- tags relacionados #todo --></div>
	</div>
	<?}?>
</div>
<? } ?>