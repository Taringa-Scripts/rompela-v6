<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('editsettings')) { die; }
if(false) { echo 'No tienes permiso para acceder aqu&iacute;...'; } else {
if($_POST) {
	$vars = array('db_server', 'db_name', 'db_user', 'db_password', 'script_name', 'script_name2', 'script_sl', 'script_desc', 'script_url', 'lang', 'cookie_name', 'define', 'recaptcha_privatekey', 'recaptcha_publickey', 'min_age', 'noreply_email', 'maintenance');
	if(!$_POST['db_password'] || empty($_POST['db_password'])) {
		$_POST['db_password'] = $config['db_password'];
	}
	if(!$_POST['script_url'] || empty($_POST['script_url'])) {
		$_POST['script_url'] = $_SERVER['HTTP_HOST'];
	}
	$_POST['maintenance'] = ($_POST['maintenance'] ? 'true' : 'false');
	if(count($_POST) != count($vars)) {
		echo '<center>Faltan datos...<br><br><a href="/admin/configuracion">Reintentar</a></center>';
		$error = true;
	}
	if(!$error) {
		foreach($vars as $var) {
			if(!$_POST[$var]) {
				echo '<center>Faltan datos...<br><br><a href="/admin/configuracion">Reintentar</a></center>';
				$error = true;
				break;
			}
		}
	}
	if(!$error) {
		$file = file('config.php', FILE_USE_INCLUDE_PATH);
		$vars = array('db_server', 'db_name', 'db_user', 'db_password', 'script_name', 'script_name2', 'script_sl', 'script_desc', 'script_url', 'lang', 'cookie_name', 'define', 'recaptcha_privatekey', 'recaptcha_publickey', 'min_age', 'noreply_email', 'maintenance');
		$nc = array('maintenance', 'min_age');
		$implode = 'WTF|'.implode('|', $vars).'|FTW';
		$content = '';
		foreach($file as $line => $text) {
			if(preg_match("/^\$config\['".$implode."'\]/", $text, $match) && substr($text, 0, 7) == '$config') {
				$explode = explode(';', $text, 2);
				$content .= '$config[\''.$match[0].'\'] = '.(in_array($match[0], $nc) ? $_POST[$match[0]] : '\''.$_POST[$match[0]].'\'').';'.$explode[1];
			} else {
				$content .= $text;
			}
			$content .= "\n";
		}
		mysql_query("INSERT INTO admin_logs (user, type, time) VALUES ('{$currentuser['id']}', '3', '".time()."')") or die(mysql_error());
		$write = fopen('config.php', 'w', true);
		fwrite($write, $content);
		fclose($write);
		echo '<center>Los cambios se han realizado correctamente<br><br><a href="/">Ir a la p&aacute;gina principal</a></center>';
	}
} else {
?>
<style type="text/css">
	.form label{
		width: 150px;
		cursor: default;
		font-weight: bold;
		color: #111;
		float: left;
		padding: 5px 10px;
	}
	.form div.clearfix{
		display: inline-block;
		border-left: 1px solid #CCC;
		margin: 7px 0 7px 5px;
		width: 525px;
	}
	.form div.clearfix:hover{
		border-left: 1px solid #555;
	}
	.form label, .form input.myinput{ display: inline-block; }
	.form input.myinput{
		float: left;
		width: 300px;
	}
	.form h3{
		display: block;
		border-bottom: 1px solid #eee;
		padding-bottom: 4px;
		font-family: courier new;
		margin: 10px 0 5px 5px;
	}
	.form .myinput:focus{
		background: #E4E4E4!important;
		border: 1px solid #BCBCBC!important;
	}
</style>
<form name="conf" method="post" class="form">
	<h3>Conexi&oacute;n a la base de datos</h3>
	<div class="clearfix">
		<label for="db_server">Host</label>
		<input type="text" name="db_server" id="db_server" class="myinput" value="<?=$config['db_server']?>" />
	</div>
	<div class="clearfix">
		<label for="db_name">Base de datos</label>
		<input type="text" name="db_name" id="db_name" class="myinput" value="<?=$config['db_name']?>" />
	</div>
	<div class="clearfix">
		<label for="db_user">Usuario</label>
		<input type="text" name="db_user" id="db_user" class="myinput" value="<?=$config['db_user']?>" />
	</div>
	<div class="clearfix">
		<label for="db_password">Contrase&ntilde;a <span class="hastipsy-w" title="Por seguridad, no se muestra, pero si lo dejas en blanco no cambiar&aacute;">(?)</span></label>
		<input type="password" name="db_password" id="db_password" class="myinput" />
	</div>
	
	<h3>Configuraci&oacute;n general</h3>
	<div class="clearfix">
		<label for="script_name">Nombre</label>
		<input type="text" name="script_name" id="script_name" class="myinput" value="<?=$config['script_name']?>" />
	</div>
	<div class="clearfix">
		<label for="script_name2">Nombre sin formato</label>
		<input type="text" name="script_name2" id="script_name2" class="myinput" value="<?=$config['script_name2']?>" />
	</div>
	<div class="clearfix">
		<label for="script_sl">Letra de abreviatura</label>
		<input type="text" name="script_sl" id="script_sl" class="myinput" value="<?=$config['script_sl']?>" />
	</div>
	<div class="clearfix">
		<label for="script_desc">Slogan</label>
		<input type="text" name="script_desc" id="script_desc" class="myinput" value="<?=$config['script_desc']?>" />
	</div>
	<div class="clearfix">
		<label for="script_url">Direcci&oacute;n</label>
		<input type="text" name="script_url" id="script_url" class="myinput" value="<?=$config['script_url']?>" />
	</div>
	<div class="clearfix">
		<label for="min_age">Edad m&iacute;nima</label>
		<input type="text" name="min_age" id="min_age" class="myinput" value="<?=$config['min_age']?>" />
	</div>
	<div class="clearfix">
		<label for="lang">Idioma <span class="hastipsy-w" title="Debe existir en la carpeta /Texts/">(?)</span></label>
		<input type="text" name="lang" id="lang" class="myinput" value="<?=$config['lang']?>" />
	</div>
	<div class="clearfix">
		<label for="noreply_email">E-mail</label>
		<input type="text" name="noreply_email" id="noreply_email" class="myinput" value="<?=$config['noreply_email']?>" />
	</div>

	<h3>Recaptcha</h3>
	<div class="clearfix">
		<label for="recaptcha_publickey">Clave p&uacute;blica</label>
		<input type="text" name="recaptcha_publickey" id="recaptcha_publickey" class="myinput" value="<?=$config['recaptcha_publickey']?>" />
	</div>
	<div class="clearfix">
		<label for="recaptcha_privatekey">Clave privada</label>
		<input type="text" name="recaptcha_privatekey" id="recaptcha_privatekey" class="myinput" value="<?=$config['recaptcha_privatekey']?>" />
	</div>

	<h3>Otros datos</h3>
	<div class="clearfix">
		<label for="cookie_name">Cookie</label>
		<input type="text" name="cookie_name" id="cookie_name" class="myinput" value="<?=$config['cookie_name']?>" />
	</div>
	<div class="clearfix">
		<label for="define">Define</label>
		<input type="text" name="define" id="define" class="myinput" value="<?=$config['define']?>" />
	</div><br />
	<div class="clearfix">
		<label for="maintenance">Mantenimiento</label>
		<input type="checkbox" id="maintenance" name="maintenance"<?=($config['maintenance'] === true ? ' checked' : '');?> class="custom-check" />
	</div><br />
	<h2><input type="submit" class="ui-btn ui-state-default" value="Cambiar configuraci&oacute;n" /></h2>
</form>
<? } /*POST*/ } /* RANGO */ ?>