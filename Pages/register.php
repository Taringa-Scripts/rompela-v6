<?php
    // recordar que este archivo se ejecuta desde el index.php
    // toma esa ruta...
	require "recaptchav2.php";
	display_recaptcha_v2_script();
?>
<script type="text/javascript" src="<?=URL?>/js/nregister.js"></script>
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
.identi span {
	float: none!important;
	text-align: center!important;
}
</style>
<div class="reg-form clearfix">
	<div class="reg-wr clearfix">
		<div class="reg-ct clearfix reg-toggle">
			<form name="register">
				<h2><?=($_GET['private'] == 'post' ? 'Este post es privado' : '&Uacute;nete a '.$config['script_name'])?></h2>
				<p><?=($_GET['private'] == 'post' ? 'S&oacute;lo los usuarios registrados de '.$config['script_name'].' pueden acceder.' : 'Por favor, toma un momento para ser parte de nuestra familia')?></p>
				<div class="divider clearfix">
					<h3>Registro</h3>
				</div>
				<div class="noCaptcha">
					<div class="clearfix form-item">
						<label>Nombre </label>
						<input id="name" type="text" name="firstname" maxlength="30" class="ui-corner-all form-input-text box-shadow-soft" autocomplete="off" />
						<div class="tooltip-error clearfix box-shadow-soft" style="display:none">
							<span class="pico"></span>
							<p></p>
						</div>
						<i></i>
					</div>
					<div class="clearfix form-item">
						<label>Apellido</label>
						<input id="lastname" type="text" name="lastname" maxlength="30" class="ui-corner-all form-input-text box-shadow-soft" autocomplete="off" />
						<div class="tooltip-error clearfix box-shadow-soft" style="display:none">
							<span class="pico"></span>
							<p></p>
						</div>
						<i></i>
					</div>
					<div class="clearfix form-item">
						<label>Apodo</label>
						<input id="nick" type="text" name="username" maxlength="30" class="ui-corner-all form-input-text box-shadow-soft" autocomplete="off" />
						<div class="tooltip-error clearfix box-shadow-soft" style="display:none">
							<span class="pico"></span>
							<p></p>
						</div>
						<i></i>
					</div>
					<div class="clearfix form-item">
						<label>Email</label>
						<input id="email" type="text" name="email" maxlength="255" class="ui-corner-all form-input-text box-shadow-soft" autocomplete="off" />
						<div class="tooltip-error clearfix box-shadow-soft" style="display:none">
							<span class="pico"></span>
							<p></p>
						</div>
						<i></i>
					</div>
					<div class="clearfix form-item">
						<label>Contrase&ntilde;a</label>
						<input id="password" type="password" name="password" maxlength="30" class="ui-corner-all form-input-text box-shadow-soft" autocomplete="off" />
						<div class="tooltip-error clearfix box-shadow-soft" style="display:none">
							<span class="pico"></span>
							<p></p>
						</div>
						<i></i>
					</div>
					<div class="clearfix form-item">
						<label>Fecha de nacimiento</label>
							<div class="floatL">
								<select id="dia" name="day" autocomplete="off">
									<option value="">D&iacute;a</option>
									<script type="text/javascript">for(i=1;i<32;i++) document.write('<option value="'+i+'">'+i+'</option>\n');</script>
								</select>
								<select id="mes" name="month" autocomplete="off">
									<option value="">Mes</option>
									<script type="text/javascript">$.each( registro.months, function(i,val){ document.write('<option value="'+(i+1)+'">'+val+'</option>\n') });</script>
								</select>
								<select id="anio" name="year" autocomplete="off">
									<option value="">A&ntilde;o</option>
									<script type="text/javascript">for(d=new Date(),i=d.getFullYear();i!=1910;i--) document.write('<option value="'+i+'">'+i+'</option>\n');</script> 
								</select>
							</div>
							<div id="date_msg" class="tooltip-error clearfix box-shadow-soft" style="display:none">
								<span class="pico"></span>
								<p></p>
							</div>
							<a class="reg" style="display:none;" href="">&#191;Por qu&eacute; debo ingresar mi fecha de nacimiento?</a>
					</div>
					<div class="clearfix form-item check"><label><input name="suscribe" value="1" checked="checked" type="checkbox" autocomplete="off" />Recibir Emails de noticias de <?=$config['script_name']?></label></div>
					<p style="font-size:11px; font-family:Georgia; color: #999;text-align:center">Al registrarme acepto los <a style="font-family: Georgia" href="<?=URL?>/terminos-y-condiciones" target="_blank">t&eacute;rminos y condiciones</a> del sitio.</p>
				</div>
				<div class="captcha" style="display:none">
					<!-- Captcha -->
					<div class="clearfix form-item">
						<label>Verificaci&oacute;n</label>
						<?php
						display_recaptcha_v2()
						?>
					</div>
				</div>

				<div class="divider bt clearfix">
					<a href="" onclick="registro.enviar(); return false">Registrarme!</a>
				</div>
			</form>
		</div>
		<div class="reg-ct clearfix reg-toggle reg-success" style="display:none">
			<h2>Felicitaciones!</h2>
			<p>Te hemos enviado un correo a	<strong></strong> con los &uacute;ltimos pasos para finalizar con el registro.</p>
			<p>Si en los pr&oacute;ximos minutos no lo encuentras en tu bandeja de entrada, por favor, <b>revisa tu carpeta de correo no deseado</b>, es posible que se haya filtrado.</p>
			<p>&#161;Muchas gracias!</p>
		</div>
		<? if($_GET['login']){ ?>
		<div class="reg-sb login">
			<form action="javascript:" onsubmit="window.login.submit(this)">
				<input type="hidden" name="redirect" value="<?=htmlspecialchars(urldecode($_GET['redirect']))?>" />
				<div class="divider clearfix">
					<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">Identificate</h3>
				</div>
				<div class="error"></div>
				<!-- Nombre de usuario -->
				<div class="clearfix form-item">
					<label>Usuario o Email</label>
					<input type="text" name="nick" class="ui-corner-all form-input-text box-shadow-soft" value="<?=htmlspecialchars($_COOKIE['lastNick'])?>" />
				</div>

				<!-- Password -->
				<div class="clearfix form-item">
					<label>Contrase&ntilde;a</label>
					<input type="password" name="pass" class="ui-corner-all form-input-text box-shadow-soft" />
				</div>

				<a href="" onclick="$(this).closest('form').submit(); return false" style="margin: 10px 0"  class="ui-btn ui-button-blue">Iniciar sesi&oacute;n</a>
				<input type="submit" style="visibility:hidden" />
			</form>
        
			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;Tienes problemas?</h3>
			</div>
			<ul>
				<li><a href="<?=URL?>/recuperar-clave">Olvid&eacute; mi contrase&ntilde;a.</a></li>
				<!--
				<li><a href="<?=URL?>/registro-reenviar">No me lleg&oacute; el email de confirmaci&oacute;n.</a></li>
				-->
			</ul>
		</div>
		<? }else{ ?>
		<div class="reg-sb" style="padding: 250px 30px 20px">
			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">&iquest;Ya tienes una cuenta?</h3>
			</div>
			<a href="<?=URL?>/login" class="ui-btn ui-button-blue ui-button ui-widget ui-state-default ui-corner-all clearfix identi ui-button-text-only" style="margin-top: 5px;display:block;text-align: center;" role="button"><span class="ui-button-text">Identificarme</span></a>

			<div class="divider clearfix">
				<h3 style="font-size: 15px;background: #FAFAFA;line-height: 25px;">Reg&iacute;strate ahora para:</h3>
			</div>
			<ul>
				<li>Empezar a interactuar con la comunidad.</li>
				<li>Crear y compartir tu contenido favorito.</li>
				<li>Votar lo que m&aacute;s te gusta del sitio.</li>
				<li>Buscar y seguir amigos.</li>
				<li>Promocionar e incrementar el tr&aacute;fico a tu sitio.</li>
				<li>Ser parte <?=$config['script_desc']?></li>
			</ul>
			<p class="action-now">&iexcl;Empieza a participar ahora, es gratis!</p>
		</div>
		<? } ?>
		<script type="text/html" id="template_login_suspendido">
			<div class="suspended_info">
				<h2>La cuenta se encuentra deshabilitada</h2>
				<p><strong>Causa:</strong> <%= causa %></p>
				<p><strong>Fecha de suspension:</strong> <%= fecha %></p>
				<p><strong>Termina:</strong> <%= termina %></p>
			</div>
		</script>
	</div>           
</div>
<script type="text/javascript">$(function(){ $('.ui-btn').button(); });</script>