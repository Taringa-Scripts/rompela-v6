<?php
defined($config['define']) or die;
?>
<style>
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

.identi span {
	float: none!important;
	text-align: center!important;
}
</style>
<div class="reg-form clearfix">
	<div class="reg-wr clearfix">
		<div class="reg-ct clearfix reg-toggle" style="min-height:440px">
			<h2>Identificarme en <?=$config['script_name']?></h2>
			<p>Te damos la bienvenida nuevamente a la gran familia de <?=$config['script_name']?>.</p>

			<form name="login" action="javascript:" onsubmit="window.login.submit(this)" id="login-form">
				<input type="hidden" name="redirect" value="<?=htmlspecialchars($_GET['redirect'])?>">
				
				<div class="divider clearfix">
					<h3>Identificate</h3>
				</div>

				<div class="error"></div>

				<!-- Nombre de usuario -->
				<div class="clearfix form-item">
					<label>Usuario o Email</label>
					<input type="text" name="nick" class="ui-corner-all form-input-text box-shadow-soft" value="<?=htmlspecialchars($_COOKIE['lastNick'])?>">
					<div class="helper tooltip-error clearfix box-shadow-soft" style="display: none;">
						<span class="pico"></span>
						<p></p>
					</div>
					<i></i>
				</div>

				<!-- Password -->
				<div class="clearfix form-item">
					<label>Contraseña</label>
					<input type="password" name="pass" class="ui-corner-all form-input-text box-shadow-soft">
					<div class="helper tooltip-error clearfix box-shadow-soft gris" style="display: none; ">
						<span class="pico"></span>
						<p>Ingresa tu contraseña</p>
					</div>
					<i></i>
				</div>

				<div class="divider bt clearfix">
					<a href="" onclick="$(this).closest('form').submit(); return false">Iniciar Sesi&oacute;n</a>
					<input type="submit" style="visibility:hidden" class="ui-button ui-widget ui-state-default ui-corner-all" role="button" aria-disabled="false">
				</div>
			</form>
		</div>

		<script type="text/javascript">
				$('form[name="login"] input[name="<?=($_COOKIE['lastNick'] ? 'pass' : 'nick')?>"]').focus();
		</script>

		<div class="reg-sb" style="padding: 250px 30px 20px">
			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;No tienes una cuenta?</h3>
			</div>
			<a href="<?=URL?>/registro" class="ui-button-positive  ui-btn ui-button ui-widget ui-state-default ui-corner-all identi ui-button-text-only" style="margin-top: 5px;display:block;text-align: center;" role="button"><span class="ui-button-text">Registrarme</span></a>

			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;Tienes problemas?</h3>
			</div>
			<ul>
				<li><a href="<?=URL?>/recuperar-clave">Olvid&eacute; mi contrase&ntilde;a.</a></li>
				<!--
				<li><a href="<?=URL?>/recuperar-nick">Olvid&eacute; mi nombre de usuario.</a></li>
				<li><a href="<?=URL?>/registro-reenviar">No me lleg&oacute; el email de confirmaci&oacute;n.</a></li>
				-->
			</ul>
		</div>
	</div>
</div>
<script type="text/html" id="template-login-suspendido">
<div class="suspended_info">
	<h2>La cuenta se encuentra deshabilitada</h2>
	<p><strong>Causa:</strong> <%= causa %></p>
	<p><strong>Fecha de suspension:</strong> <%= fecha %></p>
	<p><strong>Duraci&oacute;n:</strong> <%= duracion %></p>
</div>
</script>