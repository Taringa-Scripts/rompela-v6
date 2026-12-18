<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$favs = array();
$q = mysql_query($fav[$type]);
while($f = mysql_fetch_assoc($q)){ // a la mierda, hago esto a la mala, son las 2am
	if($type == 'topics'){
		$post = mysql_fetch_assoc(mysql_query("SELECT t.title, t.time, u.nick, c.name, c.urlname, g.name AS gname, g.urlname AS gurlname FROM group_posts AS t LEFT JOIN groups AS g ON t.group = g.id LEFT JOIN group_categories AS c ON g.cat = c.id LEFT JOIN users AS u ON t.author = u.id WHERE t.id = {$f['post']} GROUP BY t.id")) or die(mysql_error());
		$post['answers'] = (int) mysql_num_rows(mysql_query("SELECT id FROM group_comments WHERE post = '{$f['post']}'"));
		list($post['votes']) = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM group_points WHERE post = '{$f['post']}'"));
	}else{
		$post = mysql_fetch_assoc(mysql_query("SELECT p.title, p.time, u.nick, c.name, c.urlname FROM posts AS p LEFT JOIN categories AS c ON p.cat = c.id LEFT JOIN users AS u ON p.author = u.id WHERE p.id = {$f['post']}")) or die(mysql_error());
		$post['comments'] = (int) mysql_num_rows(mysql_query("SELECT id FROM comments WHERE post = '{$f['post']}'"));
		list($post['points']) = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM points WHERE post = '{$f['post']}'"));
	}
	$favs[] = array(
		'autor_nick' => $post['nick'],
		'categoria' => $post['urlname'],
		'categoria_name' => $post['name'],
		'fav_id' => (int) $f['id'],
		'fecha_creado' => (int) $post['time'],
		'fecha_creado_formato' => date('d.m.Y \a \l\a\s H:i \h\s\.', $post['time']),
		'fecha_creado_palabras' => timefrom($post['time']),
		'fecha_guardado' => (int) $f['time'],
		'fecha_guardado_formato' => date('d.m.Y \a \l\a\s H:i \h\s\.', $f['time']),
		'fecha_guardado_palabras' => timefrom($f['time']),
		'objId' => $f['post'],
		($type == 'topics' ? 'respuestas' : 'comentarios') => $post[($type == 'topics' ? 'answers' : 'comments')],
		'titulo' => htmlspecialchars($post['title']),
		'url' => URL.'/'.($type == 'topics' ? 'comunidades/'.$post['gurlname'] : 'posts/'.$post['urlname']).'/'.$f['post'].'/'.url($post['title']).'.html',
		($type == 'topics' ? 'votos' : 'puntos') => (int) $post[($type == 'topics' ? 'votes' : 'points')]
	);
	if($type == 'topics') $favs[count($favs)-1]['comunidad'] = htmlspecialchars($post['gname']);
}
?>
<script type="text/javascript" src="<?=URL?>/js/favorites.js?2?>"></script>
<script type="text/javascript">
var favoritos_data = <?=json_encode($favs)?>;
</script>
<div id="main-col">
	<div id="full-col">
		<div id="resultados">
			<table class="linksList favoritos">
				<thead>
					<tr>
						<th></th>
						<?php
						if($type == 'topics'){?>
						<th class="titulo"><a href="" onclick="favoritos.active2(this); favoritos.orden = 'titulo'; favoritos.query(); return false;">Titulo</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'comunidad'; favoritos.query(); return false;">Comunidad</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'fecha_creado'; favoritos.query(); return false;">Creado</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'fecha_guardado'; favoritos.query(); return false;" class="here">Guardado</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'respuestas'; favoritos.query(); return false;">Respuestas</a></th>
						<?}else{?>
						<th class="titulo"><a href="" onclick="favoritos.active2(this); favoritos.orden = 'titulo'; favoritos.query(); return false;">T&iacute;tulo</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'fecha_creado'; favoritos.query(); return false;">Creado</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'fecha_guardado'; favoritos.query(); return false;" class="here">Guardado</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'puntos'; favoritos.query(); return false;">Puntos</a></th>
						<th><a href="" onclick="favoritos.active2(this); favoritos.orden = 'comentarios'; favoritos.query(); return false;">Comentarios</a></th>
						<?}?>
						<th></th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>
<div id="sidebar">
	<div class="box">
		<div class="title clearfix">
			<h2>Buscar en mis Favoritos</h2>
		</div>
		<input type="text" autocomplete="off" onblur="favoritos.search_blur()" onfocus="favoritos.search_focus()" onkeyup="favoritos.search(this.value, event)" class="ui-corner-all form-input-text box-shadow-soft floatL" style="width:240px;display:block;margin-right:10px" id="favoritos-search">
	</div>
	<div class="categoriaList box">
		<div class="title clearfix">
			<h2>Categor&iacute;as</h2>
		</div>
		<ul>
		</ul>
	</div>
</div>
<div id="favoritos-templates" style="display:none">
	<div id="favorito"><!--
		<?if($type == 'topics'){?>
		<tr id="favorito_id___fav_id__">
			<td>
				<i class="icon __categoria__" title="__categoria_name__" style="margin:0"></i>
			</td>
			<td class="titulo">
				<a class="titlePost" title="__titulo__" href="__url__">__titulo__</a>
			</td>
			<td>
				<a class="titlePost" title="__comunidad__" href="__url__">__comunidad__</a>
			</td>
			<td title="__fecha_creado_formato__">__fecha_creado_palabras__</td>
			<td title="__fecha_guardado_formato__">__fecha_guardado_palabras__</td>
			<td>__respuestas__</td>
			<td>
				<a id="change_status" href="" onclick="favoritos.eliminar(__fav_id__, __objId__, 'tema', this); return false;"><img src="http://o1.t26.net/images/borrar.png" alt="Borrar" title="Borrar Favorito" /></a>
			</td>
		</tr>
		<?}else{?>
		<tr id="favorito_id___fav_id__">
			<td>
				<i class="icon __categoria__" title="__categoria_name__" style="margin:0"></i>
			</td>
			<td class="titulo">
				<a class="titlePost" title="__titulo__" href="__url__">__titulo__</a>
			</td>
			<td title="__fecha_creado_formato__">__fecha_creado_palabras__</td>
			<td title="__fecha_guardado_formato__">__fecha_guardado_palabras__</td>
			<td class="color_green">__puntos__</td>
			<td>__comentarios__</td>
			<td>
				<a id="change_status" href="" onclick="favoritos.eliminar(__fav_id__, __objId__, 'post', this); return false;"><img src="http://o1.t26.net/images/borrar.png" alt="Borrar" title="Borrar Favorito" /></a>
			</td>
		</tr>
		<?}?>
	--></div>
	<div id="categoria"><!--
		<li id="cat___categoria__">
			<a href="" onclick="favoritos.active(this); favoritos.categoria = '__categoria__'; favoritos.query(); return false;">__categoria_name__</a><span class="count">__count__</span>
		</li>
	--></div>
</div>