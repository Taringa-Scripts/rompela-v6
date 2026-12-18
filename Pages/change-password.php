<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
?>
<style type="text/css">
#search, #nav, #footer, #footer-links, .anon-box, #menu, #header .navbar { display: none }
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
<script type="text/javascript" src="<?=URL?>/js/change-password.js"></script>
<div class="reg-form clearfix">
	<div class="reg-wr clearfix">
		<div class="reg-ct clearfix reg-toggle">
			<h2>Cambiar contraseña</h2>
			<p id="p">Completa este formulario para cambiar tu contraseña.</p>

			<form name="password_cambiar" action="javascript:" onsubmit="window.password_cambiar.submit(this);">
				<div class="divider clearfix">
					<h3>Elige tu nueva contraseña</h3>
				</div>

				<div class="error"></div>

				<!-- Password actual -->
				<div class="clearfix form-item">
					<label>Contraseña actual</label>
					<input name="password" class="ui-corner-all form-input-text box-shadow-soft" tabindex="1" required="required" type="password">
					<div class="helper helper-login tooltip-error clearfix box-shadow-soft gris" style="display: none;">
						<span class="pico"></span>
						<p>Ingresa tu clave actual</p>
					</div>
					<i></i>
				</div>

				<!-- Password nuevo -->
				<div class="clearfix form-item">
					<label>Contraseña nueva</label>
					<input name="new_password" class="ui-corner-all form-input-text box-shadow-soft" tabindex="2" required="required" type="password">
					<div class="helper helper-login tooltip-error clearfix box-shadow-soft" style="display:none">
						<span class="pico"></span>
						<p></p>
					</div>
					<i></i>
				</div>

				<!-- Re Password nuevo -->
				<div class="clearfix form-item">
					<label>Confirmar contraseña nueva</label>
					<input name="re_new_password" class="ui-corner-all form-input-text box-shadow-soft" tabindex="3" required="required" type="password">
					<div class="helper helper-login tooltip-error clearfix box-shadow-soft" style="display:none">
						<span class="pico"></span>
						<p></p>
					</div>
					<i></i>
				</div>

				<div class="divider bt clearfix">
					<a href="" onclick="$(this).closest('form').submit(); return false">Aceptar</a>
					<input aria-disabled="false" role="button" class="ui-button ui-widget ui-state-default ui-corner-all" style="visibility:hidden" type="submit">
				</div>

			</form>
		<script type="text/javascript">
			$('form[name="password_cambiar"] input[type="password"]:first').focus();
		</script>
		</div>
		<div class="reg-sb" style="padding: 250px 30px 20px"></div>
	</div>
</div>
<script type="text/html" id="template_password_cambiar_result">
	<p><%= message %></p>
</script>