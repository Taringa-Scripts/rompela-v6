<?php
include '../config.php';
include '../functions.php';
if(!isLogged()) die('No estas logueado');
if(!mysql_num_rows($post = mysql_query('SELECT p.id, p.author, p.title, p.revision, p.complaints, u.nick FROM posts AS p LEFT JOIN users AS u ON p.author = u.id WHERE p.id = \''.(int) $_GET['id'].'\' && p.deleted = \'0\' GROUP BY p.id'))) die('El post no existe o fue eliminado.');
$post = mysql_fetch_assoc($post);
//if($post['author'] == $currentuser['id']) die('No puedes denunciar tus propios posts.');
if($post['revision']) die('El post ya se encuentra en revisi&oacute;n por acumulaci&oacute;n de denuncias.');
//if(isAllowedTo('complaints')) die('No puedes denunciar siendo moderador.');
if(mysql_num_rows(mysql_query("SELECT id FROM complaints WHERE post = '{$post['id']}' && (user = '{$currentuser['id']}' || ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."')"))) die('Ya has denunciado este post');
if(isset($_GET['submit'])){
	if(!ctype_digit($_GET['reason']) || (int) $_GET['reason'] < 0 || (int) $_GET['reason'] > 12) die('Raz&oacute;n inv&aacute;lida');
	$reason  = (int) $_GET['reason'];
	$comment = mysql_real_escape_string(trim($_GET['comment']));
	if($post['complaints'] == '1'){
		mysql_query("INSERT INTO complaints (post, user, ip, comment, reason, time) VALUES ('{$post['id']}', '{$currentuser['id']}', '".mysql_clean($_SERVER['REMOTE_ADDR'])."', '$comment', '$reason','".time()."')");
		if(mysql_num_rows(mysql_query("SELECT id FROM complaints WHERE post = '{$post['id']}'")) >= $config['rev']) mysql_query("UPDATE posts SET revision = '1' WHERE id = '{$post['id']}'");
	}
	die('1');
}
?>
<div>
<form id="flag-post-form" action="javascript:flag_post(<?=$post['id']?>, true)" method="post">
	<label>Denunciar el post:</label>
	<span class="gray">#<?=$post['id']?> <?=htmlspecialchars($post['title'])?></span>
	<label>Autor del post:</label>
	<span class="gray"><?=$post['nick']?></span>
	<label>Raz&oacute;n de la Denuncia:</label>
	<select name="reason" style="color:black; background-color: #FAFAFA; font-size:12px">
		<option value="0">Re-post</option>
		<option value="1">Se hace Spam</option>
		<option value="2">Tiene links muertos</option>
		<option value="3">Es Racista o irrespetuoso</option>
		<option value="4">Contiene informaci&oacute;n personal</option>
		<option value="5">El Titulo esta en may&uacute;scula</option>
		<option value="6">Contiene Pedofilia</option>
		<option value="7">Es Gore o asqueroso</option>
		<option value="8">Est&aacute; mal la fuente</option>
		<option value="9">Post demasiado pobre / Crap</option>
		<option value="10"><?=$config['script_name'];?> no es un foro</option>
		<option value="11">No cumple con el protocolo</option>
		<option value="12">Otra raz&oacute;n (especificar)</option>
	</select>
	<br /><br />
	<label>Aclaracion</label>
	<textarea name="comment" style="height:auto!important" wrap="hard"></textarea>
	<span class="gray">en caso de repost indicar el id del post original</span>
	<input type="hidden" name="id" value="<?=$post['id']?>">
</form>
</div>