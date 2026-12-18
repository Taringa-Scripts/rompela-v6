<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
if($_POST) die(error('omlol', 'laralarala...'));
?>
<script>
function validate_data(){
	var f=document.forms.Fdenuncia;
	var fit='nombre,email,comentarios'.split(',');
	for(var i=0; i<fit.length; i++){
		if(f[fit[i]].value==''){
			alert('El campo ' + fit[i] + ' es obligatorio.');
			f[fit[i]].focus();
			return false;
		}
	}
	if($('#recaptcha_response_field').val()==''){
		alert('El campo captcha es obligatorio.');
		$('#recaptcha_response_field').focus();
		return false;
	}
}
</script>
<div id="main-col">
	<div id="full-col">
		<div class="register-header formulario clearfix">
			<h1><span class="orange">Formulario</span> de contacto</h1>
		</div>
		<form onsubmit="return validate_data();" name="Fdenuncia" action="" method="post" class="contacto" style="text-align:center;">
			<div class="form-item clearfix">
				<label>Su nombre:</label>
				<input type="text" size="30" name="nombre" tabindex="1" class="ui-corner-all form-input-text box-shadow-soft" />
			</div>
			<div class="form-item clearfix">
				<label>E-mail:</label>
				<input type="text" size="30" name="email" tabindex="2" class="ui-corner-all form-input-text box-shadow-soft" />
			</div>
			<div class="form-item clearfix">
				<label>Empresa:</label>
				<input type="text" size="30" name="empresa" tabindex="3" class="ui-corner-all form-input-text box-shadow-soft" />
			</div>
			<div class="form-item clearfix">
				<label>Tel&eacute;fono:</label>
				<input type="text" size="30" name="telefono" value="" tabindex="4" class="ui-corner-all form-input-text box-shadow-soft" />
			</div>
			<div class="form-item clearfix">
				<label>Horarios de contacto:</label>
				<input type="text" size="30" name="horario" tabindex="5" class="ui-corner-all form-input-text box-shadow-soft" />
			</div>
			<div class="form-item clearfix">
				<label>Comentarios:</label>
				<textarea name="comentarios" tabindex="6" class="ui-corner-all form-input-text box-shadow-soft"></textarea>
			</div>
			<div class="form-item clearfix">
				<label>Ingrese el c&oacute;digo de la imagen:</label>
				<script type="text/javascript">
				var RecaptchaOptions = {
					theme: "clean",
					lang: "es",
					tabindex: "7",
					custom_theme_widget: "recaptcha_widget"
				};
				</script>
				<script type="text/javascript" src="http://api.recaptcha.net/challenge?k=6Ld2YtoSAAAAAGxiap_MnBy7pKzQYviWxmmEwngD"></script>
				<noscript>
					<iframe src="http://api.recaptcha.net/noscript?k=6Ld2YtoSAAAAAGxiap_MnBy7pKzQYviWxmmEwngD" height="300" width="500" frameborder="0"></iframe>
					<br/>
					<textarea name="recaptcha_challenge_field" rows="3" cols="40"></textarea>
					<input type="hidden" name="recaptcha_response_field" value="manual_challenge" />
				</noscript>
				<input type="submit" class="login ui-button ui-widget ui-state-default ui-corner-all" value="Enviar" title="Enviar" tabindex="8" />
			</div>
		</form>
	</div>
</div>