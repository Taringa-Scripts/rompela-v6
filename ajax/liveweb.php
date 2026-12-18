<?php
include '../config.php';
include '../functions.php';
if(!isset($_GET['sa']) || empty($_POST['check'])) die('[]');
$check = explode(',', $_POST['check']);
$response = array();
$statsq = array(
	'online' => 'SELECT id FROM connected',
	'comments' => 'SELECT c.id FROM comments AS c',
	'posts' => "SELECT id FROM posts WHERE deleted = '0' && revision = '0'",
	'users' => 'SELECT id FROM users'
);
switch($_GET['sa']){
	case 'posts':
		$noobs = isset($_POST['noobs']);
		$cat = isset($_POST['cat']) && mysql_num_rows(mysql_query("SELECT name FROM categories WHERE id = '".(int) $_POST['cat']."'")) ? (int) $_POST['cat'] : false;
		$country = isset($_POST['country']) && mysql_num_rows(mysql_query("SELECT code FROM countries WHERE id = '".(int) $_POST['country']."'")) ? (int) $_POST['country'] : false;
		// posts
		if(in_array('posts', $check) && !empty($_POST['last_id'])){
			$response['last_id'] = false;
			$q = mysql_query("SELECT p.id, p.title, c.name, c.urlname FROM posts AS p LEFT JOIN categories AS c ON p.cat = c.id LEFT JOIN users AS u ON p.author = u.id WHERE p.deleted = '0' && p.revision = '0' && u.rank ".($noobs ? '' : '!')."= '0' && p.id > '".(int) $_POST['last_id']."' ".($cat ? "&& p.cat = '$cat' " : '').($country ? "&& u.country = '$country' " : '')."ORDER BY p.id DESC LIMIT 50");
			if(mysql_num_rows($q)){
				$response['posts'] = array();
				while($f = mysql_fetch_assoc($q)){
					if(!$response['last_id']) $response['last_id'] = (int) $f['id'];
					$response['posts'][] = array(
						'id' => (int) $f['id'],
						'title' => htmlspecialchars($f['title']),
						'url_title' => url($f['title']),
						'cat' => $f['urlname'],
						'cat_name' => $f['name']
					);
				}
			}
		}
		// comentarios
		if(in_array('comments', $check) && !empty($_POST['last_comment'])){
			$response['last_comment'] = false;
			$q = mysql_query("SELECT p.id, p.title, c.id AS cid, ca.urlname, u2.nick
							FROM comments AS c
							LEFT JOIN posts AS p ON c.post = p.id
							LEFT JOIN categories AS ca ON p.cat = ca.id
							LEFT JOIN users AS u ON p.author = u.id
							LEFT JOIN users AS u2 ON c.author = u2.id
							WHERE p.deleted = '0' && p.revision = '0' && u.rank ".($noobs ? '' : '!')."= '0' && c.id > '".(int) $_POST['last_comment']."' ".($cat ? "&& p.cat = '$cat' " : '').($country ? "&& u.country = '$country' " : '')."
							GROUP BY c.id ORDER BY c.id DESC LIMIT 15") or die(mysql_error());
			if(mysql_num_rows($q)){
				$response['comments'] = array();
				while($f = mysql_fetch_assoc($q)){
					if(!$response['last_comment']) $response['last_comment'] = (int) $f['cid'];
					$response['comments'][] = array(
						'title' => htmlspecialchars($f['title']),
						'nick' => $f['nick'],
						'link' => $f['urlname'].'/'.$f['id'].'.'.$f['cid'].'/'.url($f['title']).'.html#comid-'.$f['cid']
					);
				}
			}
		}
		if($cat || $country){
			$statsq['comments'] .= " LEFT JOIN posts AS p ON c.post = p.id ".($country ? 'LEFT JOIN users AS u ON p.author = u.id ' : '')."WHERE ".($cat ? "p.cat = '$cat' ".($country ? '&& ' : '') : '').($country ? "u.country = '$country'" : '');
			$statsq['posts'] = "SELECT p.id FROM posts AS p ".($country ? 'LEFT JOIN users AS u ON p.author = u.id ' : '')."WHERE ".($cat ? "p.cat = '$cat' ".($country ? '&& ' : '') : '').($country ? "u.country = '$country'" : '');
		}
		if($country){
			$statsq['online'] = "SELECT c.id FROM connected AS c LEFT JOIN users AS u ON c.user = u.id WHERE u.country = '$country'";
			$statsq['users'] .= " WHERE country = '$country'";
		}
		break;
	case 'groups':
		$cat = isset($_POST['cat']) && mysql_num_rows(mysql_query("SELECT name FROM group_categories WHERE id = '".(int) $_POST['cat']."' && sub = '0'")) ? (int) $_POST['cat'] : false;
		// temas
		if(in_array('topics', $check) && !empty($_POST['last_id'])){
			$response['last_id'] = false;
			$q = mysql_query("SELECT t.id, t.title, g.urlname, gc.name AS cname, gc.urlname AS curl, u.nick
							FROM group_posts AS t
							LEFT JOIN groups AS g ON t.group = g.id
							LEFT JOIN group_categories AS gc ON g.cat = gc.id && gc.sub = '0'
							LEFT JOIN users AS u ON t.author = u.id
							WHERE t.active = '1' && t.id > '".(int) $_POST['last_id']."'".($cat ? " && g.cat = '$cat'" : '')."
							GROUP BY t.id ORDER BY t.id DESC LIMIT 50") or die(mysql_error());
			if(mysql_num_rows($q)){
				$response['topics'] = array();
				while($f = mysql_fetch_assoc($q)){
					if(!$response['last_id']) $response['last_id'] = (int) $f['id'];
					$response['topics'][] = array(
						'id' => (int) $f['id'],
						'title' => htmlspecialchars($f['title']),
						'urlname' => $f['urlname'],
						'cat' => $f['curl'],
						'cat_name' => $f['cname'],
						'nick' => $f['nick'],
						'url_title' => url($f['title'])
					);
				}
			}
		}
		// respuestas
		if(in_array('answers', $check) && !empty($_POST['last_answer'])){
			$response['last_answer'] = false;
			$q = mysql_query("SELECT c.id AS cid, t.id, t.title, g.urlname, u.nick
							FROM group_comments AS c
							LEFT JOIN group_posts AS t ON c.post = t.id
							LEFT JOIN groups AS g ON c.group = g.id
							LEFT JOIN users AS u ON c.author = u.id
							WHERE t.active = '1' && c.id > '".(int) $_POST['last_answer']."' ".($cat ? "&& g.cat = '$cat' " : '')."
							GROUP BY t.id ORDER BY c.id DESC LIMIT 15") or die(mysql_error());
			if(mysql_num_rows($q)){
				$response['answers'] = array();
				while($f = mysql_fetch_assoc($q)){
					if(!$response['last_answer']) $response['last_answer'] = (int) $f['cid'];
					$response['answers'][] = array(
						'id' => (int) $f['id'],
						'cid' => (int) $f['cid'],
						'title' => htmlspecialchars($f['title']),
						'urlname' => $f['urlname'],
						'nick' => $f['nick'],
						'link' => 'comunidades/'.$f['urlname'].'/'.$f['id'].'.'.$f['cid'].'/'.url($f['title']).'.html#c'.$f['cid']
					);
				}
			}
		}
		$statsq['comments'] = 'SELECT c.id FROM group_comments AS c'/*.($cat ? " LEFT JOIN groups AS g ON c.group = g.id WHERE g.cat = '$cat'" : '')*/;
		$statsq['posts'] = "SELECT t.id FROM group_posts AS t "./*($cat ? "LEFT JOIN groups AS g ON t.group = g.id WHERE g.cat = '$cat' && t.active = '1'" :*/ "WHERE t.active = '1'"/*)*/;
		$statsq['users'] = 'SELECT id FROM groups'/*.($cat ? " WHERE cat = '$cat'" : '')*/; // users are groups here.
		break;
}
if($_GET['sa'] === 'stats' || in_array('stats', $check)){
	$response['stats'] = array();
	foreach($statsq as $k => $v){
		$v = mysql_query($v) or die(mysql_error());
		$response['stats'][$k] = number_format(mysql_num_rows($v), 0, '.', '.');
	}
}
if($_GET['sa'] === 'lastonline' || in_array('lastonline', $check)){
	// basado en el código de shout
	$count = 30;
	$total = mysql_num_rows(mysql_query("SELECT id FROM connected WHERE display = '1' && user != '0'"));
	$q = mysql_query("SELECT u.id, u.nick, u.avatar FROM users AS u LEFT JOIN connected AS c ON u.id = c.user WHERE c.display = '1' ORDER BY RAND() LIMIT $count") or die(mysql_error());
	$rows = mysql_num_rows($q);
	$response['lastonline'] = array(
		'users' => array(),
		'more' => ($total-$count < 0 ? 0 : $total-$count)
	);
	while($r = mysql_fetch_row($q)){
		$response['lastonline']['users'][] = array(
			'id' => (int) $r[0],
			'nick' => $r[1],
			'avatar' => $r[2]
		);
	}
}
if(($_GET['sa'] === 'lastreg' || in_array('lastreg', $check)) && !empty($_POST['last_reg'])){
	$q = mysql_query("SELECT id, nick, avatar, name, name_show, personal_text FROM users WHERE id > '".(int) $_POST['last_reg']."' ORDER BY id DESC LIMIT 5") or die(mysql_error());
	if(mysql_num_rows($q)){
		$response['last_reg'] = false;
		$response['lastreg'] = array();
		while($f = mysql_fetch_assoc($q)){
			if(!$response['last_reg']) $response['last_reg'] = (int) $f['id'];
			$response['lastreg'][] = array(
				'id' => (int) $f['id'],
				'nick' => $f['nick'],
				'avatar' => $f['avatar'],
				'text' => (htmlspecialchars(showLevel($f['id']) >= $f['name_show'] && !empty($f['name']) ? $f['name'] : substr($f['personal_text'], 0, 20).(strlen($f['personal_text']) > 20 ? '...' : '')))
			);
		}
	}
}
echo json_encode($response);
?>