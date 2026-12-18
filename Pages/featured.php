<?php
// PARA PRINCIPAL
//EL $_GET['rel'] PUEDE NO SER 'REL' SINO OTRO...
if($_GET['page'] == 'default' || $_GET['rel']){
	if(!$_GET['page']){include('../config.php');include('../functions.php');}
	$rela = array('-1' => 'Global', 'ar' => 'Argentina', 'mx' => 'M&eacute;xico', 'es' => 'Espa&ntilde;a', 'cl' => 'Chile', 'co' => 'Colombia', 'pe' => 'Per&uacute', 've' => 'Venezuela', 'uy' => 'Uruguay', 'us' => 'Estados Unidos', 'py' => 'Paraguay');
	if(!$_GET['rel'] || !array_key_exists($_GET['rel'], $rela)) { $rel = '-1'; } else { $rel = $_GET['rel']; }
	$tt[1] = '15m';
	$tt[2] = '1h';
	$tt[3] = '3h';
	$tt[4] = '6h';
	$ti[1] = time()-900;
	$ti[2] = time()-3600;
	$ti[3] = time()-10800;
	$ti[4] = time()-21600;
	?>
<div class="box" id="trendsPostBox">
	<div class="title clearfix">
		<h2>Destacados</h2>
		<div class="action text drop time-tops-filter">
			<span>6h</span>
			<ul id="trendsPostBox-filter" class="min-dropdown time-box">
				<li><a id="15mtrends" href="javascript:nTopsTabs('trendsPostBox','15mtrendsPostBox', '15mtrends')" class="15mtrendsPostBox">15m</a></li>
				<li><a id="1htrends" href="javascript:nTopsTabs('trendsPostBox','1htrendsPostBox', '1htrends')" class="1htrendsPostBox">1h</a></li>
				<li><a id="3htrends" href="javascript:nTopsTabs('trendsPostBox','3htrendsPostBox', '3htrends')" class="3htrendsPostBox">3h</a></li>
				<li><a id="6htrends" href="javascript:nTopsTabs('trendsPostBox','6htrendsPostBox', '6htrends')" class="6htrendsPostBox">6h</a></li>
			</ul>
		</div>
	</div>
	<!--<div class="list">-->
		<?php
		for($i=1;$i<=4;$i++){
			echo '<div id="'.$tt[$i].'trendsPostBox"'.($i == 4 ? '' : ' style="display:none;"').' class="list new-list">';
			// Obviusly, I need to change this queryes, so don't forget it bitch
			// NOTA: Esto tira de puntos, cambios: fuck u
			// OTRA NOTA: Esto está pa novatos tambien!   I mean $cat contains "novatos" :/
			if($cat == 'novatos') { $tc = "u.rank = '0' && "; }
			if($rel != '-1') { $p = mysql_fetch_row(mysql_query("SELECT id FROM `countries` WHERE code = '".$rel."'")); $tc .= "u.country = '".$p[0]."' && "; }
			$query = mysql_query("SELECT p.id, p.title, cat.urlname, SUM(po.pnum) AS h FROM posts AS p, points AS po, categories AS cat, users AS u WHERE po.post = p.id && po.time >= '".$ti[$i]."' && u.id = p.author && ".$tc."cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 10") or die('D->'.mysql_error());
			if(!mysql_num_rows($query)){
				echo '<div class="emptyData">Nada por aqu&iacute;</div>';
			}else{
				$c = 0;
				while($f = mysql_fetch_row($query)) {
					++$c;
					echo '<div class="list-element clearfix"><span class="number-list">',$c,'.</span> <a href="',URL,'/posts/',$f[2],'/',$f[0],'/',url($f[1]),'.html">',htmlspecialchars(substr($f[1], 0, 40)),'</a></div>';
				}
			}
			echo '</div>';
		}
		?>
	<!--</div>-->
	<div class="<?=($newDesign ? 'new-box spaced' : 'view-more-list')?>"><a href="<?=URL?>/destacados/?cat=<?=$catn?>">Ver m&aacute;s</a></div>
</div>
<?php
// FIN PARA PRINCIPAL

} else { // ELSE&nbsp;PRINCIPAL
if(!defined($config['define'])) { include('../config.php');include('../functions.php'); }

if($_GET['periodo']) {
  switch($_GET['periodo']) {
    case '15m': $time = time()-900; break;
    case '1h': $time = time()-3600; break;
    case '3h': $time = time()-10800; break;
    case '6h': $time = time()-21600; break;
    default: $time = time()-900; $_GET['periodo'] = '15m'; break;
  }
  $period = $_GET['periodo'];
} else {
  $time = time()-900;
  $period = '15m';
}
if($_GET['cat']) {
  if(!is_numeric($_GET['cat'])) {
    $query = mysql_query("SELECT id FROM `countries` WHERE code = '".strtoupper(mysql_clean($_GET['cat']))."'");
    if(mysql_num_rows($query)) {
      $c = mysql_fetch_row($query);
      $qcat = '&& u.country = \''.$c[0].'\' ';
      $cat = strtolower($_GET['cat']);
    }
  } else {
    $query = mysql_query("SELECT id FROM `categories` WHERE id = '".mysql_clean($_GET['cat'])."'");
    if(mysql_num_rows($query)) {
      $qcat = '&& p.cat = \''.mysql_clean($_GET['cat']).'\' ';
      $cat = $_GET['cat'];
    }
  }
}
if(!$cat){$cat='-1';}
$content = '<div class="box sticky"><div class="title clearfix"><h2>Comentarios</h2></div><div class="list">';
$query = mysql_query("SELECT DISTINCT p.id, p.title, cat.urlname, COUNT(c.id) AS h FROM posts AS p, comments AS c, categories AS cat, users AS u WHERE p.id = c.post && c.time >= '".$time."' && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('1->'.mysql_error());
if(mysql_num_rows($query)){
	while($f = mysql_fetch_row($query)){
		$content .= '<div class="list-element categoriaPost clearfix"><i class="icon '.$f[2].'"></i><a class="link" href="'.URL.'/posts/'.$f[2].'/'.$f[0].'/'.url($f[1]).'.html">'.htmlspecialchars($f[1]).'</a><span class="value">'.$f[3].'</span></div>';
	}
}else{
	$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
}
$content .= '</div></div>
	<div class="box sticky">
	<div class="title clearfix"><h2>Puntos recibidos</h2></div>
	<div class="list">';
	$query = mysql_query("SELECT p.id, p.title, cat.urlname, SUM(po.pnum) AS h FROM posts AS p, points AS po, categories AS cat, users AS u WHERE po.post = p.id && po.time >= '".$time."' && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('2->'.mysql_error());
	if(mysql_num_rows($query)){
		while($f = mysql_fetch_row($query)) {
			$content .= '<div class="list-element categoriaPost clearfix">
			<i class="icon '.$f[2].'"></i><a class="link" href="'.URL.'/posts/'.$f[2].'/'.$f[0].'/'.url($f[1]).'.html">'.htmlspecialchars($f[1]).'</a>
			<span class="value">'.$f[3].'</span>
			</div>';
		}
	}else{
		$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
	}
	$content .= '</div></div>

	<div class="box sticky"><div class="title clearfix"><h2>Favoritos</h2></div><div class="list">';
	$query = mysql_query("SELECT p.id, p.title, cat.urlname, COUNT(f.id) AS h FROM posts AS p, favorites AS f, categories AS cat, users AS u WHERE f.post = p.id && f.time >= '".$time."' && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('3->'.mysql_error());
	if(mysql_num_rows($query)){
		while($f = mysql_fetch_row($query)) {
			$content .= '<div class="list-element categoriaPost clearfix"><i class="icon '.$f[2].'"></i><a class="link" href="'.URL.'/posts/'.$f[2].'/'.$f[0].'/'.url($f[1]).'.html">'.htmlspecialchars($f[1]).'</a><span class="value">'.$f[3].'</span></div>';
		}
	}else{
		$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
	}
	$content .= '</div></div>
	<div class="box sticky">
		<div class="title clearfix"><h2>Recomendaciones</h2></div>
		<div class="list">';
		$query = mysql_query("SELECT p.id, p.title, cat.urlname, COUNT(DISTINCT n.who) AS h FROM posts AS p, notifications AS n, categories AS cat, users AS u WHERE n.type = '1' && n.time >= '".$time."' && n.what = p.id && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('4->'.mysql_error());
		if(mysql_num_rows($query)){
			while($f = mysql_fetch_row($query)) {
				$content .= '<div class="list-element categoriaPost clearfix '.$f[2].'"><i class="icon '.$f[2].'"></i><a class="link" href="'.URL.'/posts/'.$f[2].'/'.$f[0].'/'.url($f[1]).'.html">'.htmlspecialchars($f[1]).'</a>		<span class="value">'.$f[3].'</span></div>';
			}
		}else{
			$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
		}
	$content .= '</div></div>

		<div class="box sticky">
			<div class="title clearfix"><h2>Usuarios que recibieron recomendaci&oacute;n</h2></div>
			<div class="list">';
	$query = mysql_query("SELECT DISTINCT u.id, p.id, p.title, cat.urlname, COUNT(n.user) AS h FROM posts AS p, notifications AS n, categories AS cat, users AS u WHERE n.type = '1' && n.time >= '".$time."' && n.what = p.id && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('4->'.mysql_error());
	if(mysql_num_rows($query)){
		while($f = mysql_fetch_row($query)){
			$content .= '<div class="list-element categoriaPost clearfix"><i class="icon '.$f[3].'"></i><a class="link" href="'.URL.'/posts/'.$f[3].'/'.$f[1].'/'.url($f[2]).'.html">'.htmlspecialchars($f[2]).'</a><span class="value">'.$f[4].'</span></div>';
		}
	}else{
		$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
	}
	$content .= '</div></div>

		<div class="box sticky">
			<div class="title clearfix"><h2>Veces puntuado</h2></div>
			<div class="list">';
	$query = mysql_query("SELECT p.id, p.title, cat.urlname, COUNT(po.id) AS h FROM posts AS p, points AS po, categories AS cat, users AS u WHERE po.post = p.id && po.time >= '".$time."' && u.id = p.author ".$qcat."&& cat.id = p.cat && p.deleted = '0' && p.revision = '0' GROUP BY p.id ORDER BY h DESC LIMIT 15") or die('6->'.mysql_error());
	if(mysql_num_rows($query)){
		while($f = mysql_fetch_row($query)){
			$content .= '<div class="list-element categoriaPost clearfix"><i class="icon '.$f[2].'"></i><a class="link" href="/posts/'.$f[2].'/'.$f[0].'/'.url($f[1]).'.html">'.htmlspecialchars($f[1]).'</a><span class="value">'.$f[3].'</span></div>';
		}
	}else{
		$content .= '<div class="emptyData">Nada por aqu&iacute;</div>';
	}
	$content .= '</div></div>';
// if($_GET['_']){ die($content); }
if(!defined($config['define'])){ die($content); }
?>
<div id="sidebar">
	<div class="box">
		<div class="title clearfix"><h2>Filtrar</h2></div>
		<div>
			<h4>Categor&iacute;a</h4>
			<select onchange="location.href='<?=URL?>/destacados/?periodo=<?=$period;?>&cat=' + $(this).val()">
				<option value="-1"<?=($cat=='-1'||!is_numeric($cat) ? ' selected' : '');?>>Todas</option>
				<?php
				$query = mysql_query("SELECT id, name FROM `categories` ORDER BY name ASC");
				while($c = mysql_fetch_row($query)) {
					echo '<option value="'.$c[0].'"'.($cat==$c[0] ? ' selected' : '').'>'.$c[1].'</option>';
				}
				?>
			</select>
			<br /><br />
			<hr />
			<h4>Per&iacute;odo</h4>
			<ol>
				<li><a href="<?=URL?>/destacados/?periodo=15m&cat=<?=$cat;?>"<?=($period=='15m' ? ' class="selected"' : '');?>>&Uacute;ltimos 15 minutos</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=<?=$cat;?>"<?=($period=='1h' ? ' class="selected"' : '');?>>&Uacute;ltima hora</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=3h&cat=<?=$cat;?>"<?=($period=='3h' ? ' class="selected"' : '');?>>&Uacute;ltimas 3 horas</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=6h&cat=<?=$cat;?>"<?=($period=='6h' ? ' class="selected"' : '');?>>&Uacute;ltimas 6 horas</a></li>
				<br />
				<hr />
				<h4>Pa&iacute;s</h4>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=-1"<?=($cat=='-1'||is_numeric($cat) ? ' class="selected"' : '');?>>Todos</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=ar"<?=($cat=='ar' ? ' class="selected"' : '');?>>Argentina</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=mx"<?=($cat=='mx' ? ' class="selected"' : '');?>>M&eacute;xico</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=es"<?=($cat=='es' ? ' class="selected"' : '');?>>Espa&ntilde;a</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=cl"<?=($cat=='cl' ? ' class="selected"' : '');?>>Chile</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=co"<?=($cat=='co' ? ' class="selected"' : '');?>>Colombia</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=pe"<?=($cat=='pe' ? ' class="selected"' : '');?>>Per&uacute;</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=ve"<?=($cat=='ve' ? ' class="selected"' : '');?>>Venezuela</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=uy"<?=($cat=='uy' ? ' class="selected"' : '');?>>Uruguay</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=us"<?=($cat=='us' ? ' class="selected"' : '');?>>Estados Unidos</a></li>
				<li><a href="<?=URL?>/destacados/?periodo=1h&cat=ec"<?=($cat=='ec' ? ' class="selected"' : '');?>>Ecuador</a></li>
			</ol>
		</div>
	</div>
</div>
<div id="main-col">
	<div id="full-col" class="tops">
		<div id="trends-content"><?=$content;?></div>
	</div>
</div>
<script type="text/javascript">
	jQuery(document).ready(function($){
		var trends_update = setInterval(function(){
			$.ajax({
				type: 'GET',
				url: global_data.url + '/Pages/featured.php',
				data: 'periodo=<?=$period;?>&cat=<?=$cat;?>',
				success: function(r){ $('#trends-content').html(r); }
			});
		}, 60000);
	});
</script>
<? } /* IF PARA PRINCI */ ?>