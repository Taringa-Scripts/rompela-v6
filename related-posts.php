<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if($_GET['title'] && $_GET['id']) {
	$title = mysql_clean(str_replace('-', ' ', $_GET['title']));
	$q = (substr_count($title, ' ') == 0 ? "SELECT title, id, cat, MATCH(title, message) AGAINST('$title') AS score FROM `posts` WHERE (title LIKE '%$title%' OR message LIKE '%$title%')" : "SELECT *, MATCH(title, message) AGAINST('$title') AS score FROM `posts` WHERE MATCH(title, message) AGAINST('$title')")." && id != '".mysql_clean($_GET['id'])."' && deleted = '0' ORDER BY score DESC LIMIT 10";
	$q = mysql_query($q);
	if(!mysql_num_rows($q)){
		echo '<div class="emptyData">No hay posts relacionados</div>';
		return;
	}
	while($f = mysql_fetch_assoc($q)) {
		$c = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$f['cat']."'"));
		echo '<div class="list-element overflow"><i class="icon '.$c[0].'"></i><a href="'.URL.'/posts/'.$f['urlname'].'/'.$f['id'].'/'.url($f['title']).'.html">'.htmlspecialchars($f['title']).'</a></div>';
	}
} // title
?>