<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(isLogged()) { include('login.php'); return; }

// recordar que este archivo se ejecuta desde el index.php
// toma esa ruta...
require "recaptchav2.php";
	
//if(($_GET['id'] && !$_GET['code']) || ($_GET['code'] && !$_GET['id'])) { die(error('OOPS', 'Faltan datos', array('Ir a la p&aacute;gina principal', 'Solicitar contrase&ntilde;a'), array('/', '/recuperar-clave/'))); }
$rec = false;
if($_GET['id'] && $_GET['code']){
	mysql_query("DELETE FROM `recover_codes` WHERE time < '".(time()-86400)."'");
	if(!mysql_num_rows($q = mysql_query("SELECT id, email, code FROM `recover_codes` WHERE id = '".mysql_clean($_GET['id'])."' && code = '".mysql_clean($_GET['code'])."'"))) {  die(error('OOPS', 'Los datos son incorrectos, o ya ha expirado el tiempo.', array('Ir a la p&aacute;gina principal', 'Solicitar contrase&ntilde;a'), array('/', '/recuperar-clave/'))); }
	$rec = mysql_fetch_assoc($q);
}

display_recaptcha_v2_script();
?>
<script type="text/javascript" src="<?=URL?>/js/recover-password.js"></script>
<style type="text/css">
#search, #nav, #footer, #footer-links, .anon-box, #menu { display: none }
#main { border: 0 none; background: none }
.error{
	background: none repeat scroll 0 0 red;
	margin-top: 5px;
	padding: 10px;
	position: relative;
	text-align: center;
	font-weight: bold;
	display: none;
	border-radius: 5px;
	-o-border-radius: 5px;
	-moz-border-radius: 5px;
	-webkit-border-radius: 5px;
}
.captchaDesc{
	color: #999999;
	font-weight: normal;
}
#recaptcha_image{
	float: none!important;
}
#recaptcha_response_field{
	margin-left: 0!important;
}

.identi span {
	float: none!important;
	text-align: center!important;
}
</style>
<div class="reg-form clearfix">
	<div class="reg-wr clearfix">
		<?php
		if($rec){?>
		<div class="reg-ct clearfix reg-toggle">
			<h2>Recuperar contraseña</h2>
			<p>Completa este formulario con tu nueva contraseña.</p>
			<form onsubmit="window.recuperar_password.submit(this);" action="javascript:" name="recuperar_password">
				<input type="hidden" value="<?=$rec['id']?>" name="id" />
				<input type="hidden" value="<?=$rec['code']?>" name="key" />
				<div class="divider clearfix">
					<h3>Elige tu nueva contraseña</h3>
				</div>

				<div class="error"></div>

				<!-- Password -->
				<div class="clearfix form-item">
					<label>Contraseña</label>
					<input type="password" required="required" tabindex="1" class="ui-corner-all form-input-text box-shadow-soft" name="password">
					<div style="display: none;" class="helper helper-login tooltip-error clearfix box-shadow-soft gris" />
						<span class="pico"></span>
						<p>Ingresa tu nueva clave</p>
					</div>
					<i></i>
				</div>

				<!-- Re Password -->
				<div class="clearfix form-item">
					<label>Confirmar contraseña</label>
					<input type="password" required="required" tabindex="2" class="ui-corner-all form-input-text box-shadow-soft" name="re_password">
					<div style="display:none" class="helper helper-login tooltip-error clearfix box-shadow-soft" />
						<span class="pico"></span>
						<p></p>
					</div>
					<i></i>
				</div>

				<div class="divider bt clearfix">
					<a onclick="$(this).closest('form').submit(); return false" href="">Aceptar</a>
					<input type="submit" style="visibility:hidden" class="ui-button ui-widget ui-state-default ui-corner-all" role="button" aria-disabled="false" />
				</div>

			</form>
			<script type="text/javascript">
				$('form[name="recuperar_password"] input[type="password"]:first').focus();
			</script>
		</div>
		<?}else{?>
		<div class="reg-ct clearfix reg-toggle">
			<h2>Recuperar mi contrase&ntilde;a</h2>
			<p id="#p">Completa este formulario y te enviaremos las instrucciones para recuperar tu contraseña a tu e-mail</p>
			<form name="recuperar" action="javascript:" onsubmit="window.recuperar.submit(this);" id="recuperar">
				<input name="action" type="hidden">
				<div class="divider clearfix">
					<h3>Recuperar Contrase&ntilde;a</h3>
				</div>
				<div class="error"></div>
				<!-- Nombre de usuario -->
				<div class="clearfix form-item">
					<label>Usuario o Email</label> <input name="nick" class="ui-corner-all form-input-text box-shadow-soft" tabindex="1" required="required" type="text">
					<div class="helper helper-login tooltip-error clearfix box-shadow-soft gris" style="display: none;">
						<span class="pico"></span>
						<p>Ingresa tu nombre de usuario o el e-mail de tu cuenta</p>
					</div><i></i>
				</div>
				<!-- Captcha -->
				<div class="clearfix form-item">
					<label>Verificaci&oacute;n</label>
					<?php
					display_recaptcha_v2()
					?>
				</div>
				<div class="divider bt clearfix">
					<a href="" onclick="$(this).closest('form').submit(); return false">Recuperar</a>
					<input aria-disabled="false" role="button" class="ui-button ui-widget ui-state-default ui-corner-all" style="visibility:hidden" type="submit">
				</div>
			</form>
			<script type="text/javascript">
			$('form[name="recuperar"] input[type="text"]:first').focus();
			</script>
		</div>
		<?}?>
		<div class="reg-sb" style="padding: 250px 30px 20px">
			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;No tienes una cuenta?</h3>
			</div><a role="button" href="/registro" class="ui-button-positive ui-btn ui-button ui-widget ui-state-default ui-corner-all identi ui-button-text-only" style="margin-top: 5px;display:block;text-align: center;"><span class="ui-button-text">Registrarme</span></a>
			<!--<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;Tienes problemas?</h3>
			</div>
			<ul>
				<li><a href="<?=URL?>/recuperar-nick">Olvide mi nombre de usuario.</a></li>
				<li><a href="<?=URL?>/registro-reenviar">No me llego el email de confirmación.</a></li>
			</ul>-->
		</div>
	</div>
</div>
<script type="text/html" id="template_recuperar_result">
	<p><%= message %></p>
</script>