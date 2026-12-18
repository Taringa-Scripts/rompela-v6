<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()){ die(error('Error', 'Debes estar logueado para acceder al chat')); }
?>
<div id="alertmsg">
	<h1>Bienvenido al chat</h1>
	<div>CHAT GOES HERE</div>
	<div class="box" style="text-align:left;margin:10px auto;width:90%">
		<div class="title clearfix"><h2>Reglas:</h2></div>
		<ul style="margin:7px 20px;list-style:outside">
			<li>Est&aacute; prohibido faltar el respeto, insultar, provocar, difamar, acosar, amenazar o hacer cualquier otra cosa no deseada, tanto directa como indirecta a otras personas.</li>
			<li>No est&aacute; permitido utilizar lenguaje vulgar, obsceno, discriminatorio y/u ofensivo.</li>
			<li>No est&aacute; permitido el SPAM, publicidad o propaganda de p&aacute;ginas personales, chats, foros, mensajes comerciales destinados a vender productos o servicios, etc.</li>
			<li>No repetir o enviar varias lineas de texto en un cierto tiempo, NO FLOOD.</li>
			<li>Recomendamos no abusar de las MAY&Uacute;SCULAS y utilizarlas s&oacute;lo en comienzos de oraci&oacute;n, nombres propios o siglas, ya que el uso de &eacute;sta significa GRITAR.</li>
		</ul>
	</div>
	<input type="button" class="ui-btn ui-state-default" value="Volver a la p&aacute;gina principal" title="Volver a la p&aacute;gina principal" onclick="location.href = '<?=URL?>/'" />
</div>
<script type="text/javascript">
var s = $('#_ca'), p = $('#_ca').parent();
s.css({
	top: (p.height() - s.height()) / 2,
	left: (p.width() - s.width()) / 2
});
</script>