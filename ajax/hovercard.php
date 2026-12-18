<?php
if(!ctype_digit($_GET['id'])){ die('404 Not Found'); }
$id = (int) $_GET['id'];
include('../config.php');
include('../functions.php');
$q = mysql_query("SELECT u.*, r.name AS rname, LOWER(c.code) AS ccode, c.name AS cname FROM users AS u LEFT JOIN ranks AS r ON u.rank = r.id LEFT JOIN countries AS c ON u.country = c.id WHERE u.id = '$id'") or die(mysql_error());
if(!mysql_num_rows($q)){ die('{"status":"0","data":"El usuario no existe"}'); }
$user = mysql_fetch_assoc($q);
// boton seguir
if(isLogged() && $currentuser['id'] != $id){
	$ifh = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE user = '{$currentuser['id']}' && what = '2' && who = '{$id}'"));
}else{
	$ifh = false;
}
// seguidores
$followers = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '$id'"));
// showlevel
$sl = showLevel($id);
echo json_encode(array(
	'status' => '1',
	'data' => array(
		'followButton' => (isLogged() ? '<a obj="user" objid="'.$id.'" class="btn g'.($ifh ? '' : ' not-following').'"'.($ifh ? ' style="display:none"' : '').'><div class="btn-text follow-text"><i class="follow"></i>Seguir</div></a><a class="btn v following"'.(!$ifh ? ' style="display:none"' : '').'><div class="btn-text following-text"><i class="follow"></i>Siguiendo</div></a><a obj="user" objid="'.$id.'" class="btn r unfollowing" style="display:none"><div class="btn-text unfollow-text">Dejar de seguir</div></a>' : ''),
		'nick' => $user['nick'],
		'nick_full' => $user['nick'],
		'avatar' => AVATAR.'/48/'.$user['avatar'],
		'flag' => $user['ccode'],
		'flag_name' => $user['cname'],
		'rango' => $user['rname'],
		'followers' => $followers,
		'nameline' => 'Acerca de '.(!empty($user['name']) && $user['name_show'] >= $sl ? htmlspecialchars($user['name']) : $user['nick']),
		'bio' => (!empty($user['personal_text']) ? htmlspecialchars($user['personal_text']) : '').'<span class="bio"><i class="icon gender"></i>Es un'.($user['gender'] == '1' ? ' <strong>hombre</strong>' : 'a <strong>mujer</strong>').'</span>'.($user['birth_show'] >= $sl ? '<span class="bio"><i class="icon age"></i>Tiene '.(date('Y') - ((int) $user['birth_year'])).' a&ntilde;os</span>' : '').'<span class="bio"><i class="icon lives"></i>Vive en '.$user['cname'].'</span>'.(!empty($user['work']) && $user['work_show'] >= $sl ? '<span class="bio"><i class="icon work"></i>Trabaja en '.htmlspecialchars($user['work']).'</span>' : '').'<span class="bio"><i class="icon joined"></i>Se uni&oacute; a <strong>'.$config['script_name'].'</strong> '.strtolower(timefrom($user['reg_time'])).'</span>',
		'id' => $id
	)
));
?>