<?php
defined($config['define']) or die;
$id = ($_POST['id'] && ctype_digit($_POST['id']) ? (int) $_POST['id'] : 0);
$q = mysql_query("SELECT * FROM activity WHERE id > '$id' && type != '15' ORDER BY time DESC LIMIT ".($_GET['ajax'] ? 1000 : 100)) or die(mysql_error());
$data = array();
// accionObjeto: shout|post|tema
// accionTipo: votar|recomendar|etc
// accion_name: "Vot&oacute; un tema"
// id: id
// nick: nick del usuario
// titulo: (tema || post ? titulo del tema/post : (seguir usuario ? nick : etc))
// ts: H:i:s
// url: url
$types = array(
	1 => array('obj' => 'post', 'type' => 'agregar', 'name' => 'Cre&oacute; un nuevo post'),
	array('obj' => 'post', 'type' => 'recomendar', 'name' => 'Recomend&oacute; un post'),
	array('obj' => 'post', 'type' => 'comentar', 'name' => 'Nuevo comentario en el post'),
	array('obj' => 'tema', 'type' => 'crear', 'name' => 'Cre&oacute; un tema'),
	array('obj' => 'tema', 'type' => 'recomendar', 'name' => 'Recomend&oacute; un tema'),
	array('obj' => 'tema', 'type' => 'comentario-agregar', 'name' => 'Nueva respuesta en el tema'),
	array('obj' => 'comunidad', 'type' => 'agregar', 'name' => 'Cre&oacute; una comunidad'),
	array('obj' => 'comunidad', 'type' => 'participar', 'name' => 'Se uni&oacute; a una comunidad'),
	array('obj' => 'usuario', 'type' => 'seguir', 'name' => 'Est&aacute; siguiendo a un usuario'),
	11 => array('obj' => 'shout', 'type' => 'agregar', 'name' => 'Cre&oacute; un nuevo shout'),
	array('obj' => 'shout', 'type' => 'reshout', 'name' => 'Nuevo reshout'),
	array('obj' => 'shout', 'type' => 'comentario-agregar', 'name' => 'Nuevo comentario en el shout'),
	array('obj' => 'shout', 'type' => 'votar', 'name' => 'Vot&oacute; un shout'),
	array(), // el 15 es favoritos, así que, nada
	array('obj' => 'usuario', 'type' => 'seguir', 'name' => 'Nuevo usuario registrado'),
	array('obj' => 'post', 'type' => 'votar', 'name' => 'Vot&oacute; un post'),
	array('obj' => 'post', 'type' => 'favorito', 'name' => 'Agreg&oacute; un post a favoritos'),
	array('obj' => 'post', 'type' => 'seguir', 'name' => 'Est&aacute; siguiendo un post'),
	// abajo -> 20
	array('obj' => 'post', 'type' => 'comentario-votar', 'name' => 'Vot&oacute; un comentario en el post'),
	array('obj' => 'comunidad', 'type' => 'seguir', 'name' => 'Est&aacute; siguiendo una comunidad'),
	array('obj' => 'tema', 'type' => 'votar', 'name' => 'Vot&oacute; un tema'),
	array('obj' => 'tema', 'type' => 'comentario-votar', 'name' => 'Vot&oacute; una respuesta en el tema'),
	array('obj' => 'shout', 'type' => 'comentario-votar', 'name' => 'Vot&oacute; una respuesta en el shout')
);
while($f = mysql_fetch_assoc($q)){
	if(isset($types[(int) $f['type']])){
		list($f['nick']) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".($f['type'] == 16 ? $f['what'] : $f['user'])."'"));
		if($f['type'] == 14){
			$t = mysql_fetch_row(mysql_query("SELECT m.id, u.nick FROM mi AS m LEFT JOIN users AS u ON u.id = m.author WHERE m.id = '{$f['what']}'"));
			$f['link'] = URL.'/'.$t[1].'/mi/'.$t[0];
		}elseif($f['type'] == 16){
			$f['name'] = $f['nick'];
		}
		$data[] = array(
			'accionObjeto' => $types[$f['type']]['obj'],
			'accionTipo' => $types[$f['type']]['type'],
			'accion_name' => $types[$f['type']]['name'],
			'id' => $f['id'],
			'nick' => $f['nick'],
			'titulo' => ($f['type'] > 10 && $f['type'] < 16 ? 'Shout' : htmlspecialchars($f['name'])),
			'ts' => date('d/m/Y H:i:s', $f['time']),
			'url' => ($f['type'] == '9' ? URL.'/'.$f['name'] : $f['link']),
		);
	}
}
if($_GET['ajax']){ die(json_encode($data)); }
$txt['page_title'] = $config['script_name'].' - '.$config['script_name'].' al minuto';
?>