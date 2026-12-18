<?php if(!defined($config['define'])) { header('Location: /index.php'); } ?>
<script type="text/javascript">
function validate_data(){
	var f=document.forms.Fdenuncia;
	var fit='nombre,email,post,comentarios'.split(',');
	for(var i=0; i<fit.length; i++){
		if(f[fit[i]].value==''){
			alert('El campo ' + fit[i] + ' es obligatorio.');
			f[fit[i]].focus();
			return false;
		}
	}
	if(document.forms.Fdenuncia.post.value=='http://'){
		alert('El campo post es obligatorio.');
		document.forms.Fdenuncia.post.focus();
		return false;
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
		<div class="ct-data">
			<div class="title clearfix">
				<h2>Canal de denuncias</h2>
			</div>
			<p><?=$config['script_name']?> cuenta un canal de denuncias para reportar contenido que pueda infringir derechos de terceros. Conoce c&oacute;mo funciona y c&oacute;mo denunciar. Recuerda utilizar este canal de manera responsable.</p>
			<ul class="anchor-list">
				<li><a href="#que-es-<?=$config['script_name']?>">Qu&eacute; es <?=$config['script_name']?></a></li>
				<li><a href="#compromiso-de-<?=$config['script_name']?>-con-la-libertad-y-neutralidad">Compromiso de <?=$config['script_sl']?> con la libertad de expresi&oacute;n y la neutralidad en la red</a></li>
				<li><a href="#compromiso-con-terceros">Compromiso con terceros</a></li>
				<li><a href="#como-denunciar-y-en-que-casos">C&oacute;mo denunciar y en qu&eacute; casos</a></li>
			</ul>

			<a name="propiedad-intelectual" class="anchor"></a>
			<h3>Propiedad Intelectual</h3>
			<ul class="anchor-list">
				<li><a href="#compromiso-de-<?=$config['script_name']?>-con-los-derechos-de-autor">Compromiso de <?=$config['script_name']?> con los derechos de autor</a></li>
				<li><a href="#que-es-dmca">&iquest;Qu&eacute; es el DMCA?</a></li>
				<li><a href="#como-denunciar-si-soy-propietario-de-un-derecho">C&oacute;mo denunciar si soy propietario de un derecho</a></li>
				<li><a href="#como-son-procesadas-las-denuncias">C&oacute;mo son procesadas las denuncias</a></li>
				<li><a href="#en-que-casos-se-da-de-baja-un-contenido-y-en-que-casos-no">En qu&eacute; casos se da de baja un contenido y en qu&eacute; casos no</a></li>
				<li><a href="#que-sucede-si-inhabilitan-mi-post-por-copyright">Qu&eacute; sucede si inhabilitan mi post por copyright</a></li>
				<li><a href="#como-hago-una-contra-denuncia-si-no-estoy-de-acuerdo">C&oacute;mo hago una contra-denuncia si no estoy de acuerdo</a></li>
			</ul>

			<a id="denunciar" class="btn a btn-big" href="<?=URL?>/denuncia-publica/formulario">Denunciar</a>

			<a name="que-es-<?=$config['script_name']?>" class="anchor"></a>
			<h3>Qu&eacute; es <?=$config['script_name']?></h3>
			<p><?=$config['script_name']?> es la comunidad virtual donde miles de personas compartenn todo tipo de contenido a trav&eacute;s de diferentes secciones como Post, Shouts (micro contenido) y Comunidades.  Dicho contenido es comentado y valorado por la comunidad. <?=$config['script_name']?> permite expresarse y conectarse libremente, exponiendo ideas, pensamientos y contenido con millones de personas alrededor del mundo.<!--<br />
			Adem&aacute;s de su plataforma social, cuenta con un canal oficial de m&uacute;sica por streaming, <?=$config['script_name']?> M&uacute;sica, una secci&oacute;n de juegos online <?=$config['script_name']?> Juegos y una versi&oacute;n en ingl&eacute;s, Socialphy, dirigida a la comunidad anglosajona.</p>
			<p><?=$config['script_name']?> es una de las 10 p&aacute;ginas de Internet m&aacute;s visitadas de Am&eacute;rica Latina, seg&uacute;n COMScore.--></p>

			<a name="compromiso-de-<?=$config['script_name']?>-con-la-libertad-y-neutralidad" class="anchor"></a>
			<h3>Compromiso de <?=$config['script_sl']?> con la libertad de expresi&oacute;n y la neutralidad en la red</h3>
			<p>La libertad de expresi&oacute;n es un valor esencial para <?=$config['script_name']?> Trabajamos todos los d&iacute;as para generar una plataforma democr&aacute;tica, donde las personas se expresan en igualdad de condiciones y tienen un mayor acceso a la informaci&oacute;n.</p>
			<p>Plataformas como <?=$config['script_name']?> permiten a cualquier persona con acceso a Internet  difundir sus ideas y hacer o&iacute;r su voz en el mundo, sin intermediarios. Nuestro objetivo es potenciar esta herramienta y limitar al m&iacute;nimo posible cualquier intervenci&oacute;n sobre los contenidos creados por la propia comunidad. Buscamos un constante equilibrio entre la libertad de expresi&oacute;n de los usuarios en Internet y el respeto de los derechos de terceros, el cuidado de los menores, y los derechos de propiedad intelectual.</p>
			<p>La tecnolog&iacute;a de la informaci&oacute;n inaugur&oacute; nuevos desaf&iacute;os para la libertad de expresi&oacute;n en Internet. En este sentido, <?=$config['script_name']?> defiende la denominada &ldquo;neutralidad en la red&rdquo;, seg&uacute;n la cual  ning&uacute;n tipo de contenido debe tener privilegios en Internet.  Todos los sitios, desde los m&aacute;s visitados hasta los menos exitosos, tienen el mismo derecho a circular en la web sin ninguna discriminaci&oacute;n arbitraria previa por parte de ning&uacute;n proveedores de servicios web.</p>

			<a name="compromiso-con-terceros" class="anchor"></a>
			<h3>Compromiso con terceros</h3>
			<p>Como parte de su compromiso con la libertad de expresi&oacute;n, <?=$config['script_name']?> no controla de manera anticipada los contenidos publicados por los usuarios en la plataforma, para evitar incurrir en casos de censura previa.<br />
			As&iacute; mismo, <?=$config['script_name']?> cuenta con un canal oficial de denuncias a trav&eacute;s del cual cualquier persona, empresa o instituci&oacute;n puede contactarse directamente con la compa&ntilde;&iacute;a para notificar contenidos que consideren puedan violar alg&uacute;n derecho.  Los mismos son revisados con alta celeridad y dados de baja en los casos que correspondan.<br />
			Adem&aacute;s de las denuncias realizadas por los usuarios, <?=$config['script_name']?> establece pol&iacute;ticas de cuidado hacia terceros, que limitan la difusi&oacute;n de informaci&oacute;n personal de terceros, tales como emails, nombres y tel&eacute;fonos, as&iacute; mismo se proh&iacute;be la publicaci&oacute;n de contenido para adultos, apolog&iacute;a del delito y enlaces a archivos alojados en hosting que tienen como finalidad retribuir de forma econ&oacute;mica a los usuarios, entre otros.</p>

			<a name="como-denunciar-y-en-que-casos" class="anchor"></a>
			<h3>C&oacute;mo denunciar y en qu&eacute; casos</h3>
			<p>Si considera que alg&uacute;n contenido de <?=$config['script_name']?> puede estar infringiendo derechos de terceros, puede denunciarlo a trav&eacute;s de 3 v&iacute;as:</p>
			<ul>
				<li>Cada post tiene un &iacute;cono (bandera) que habilita el formulario de denuncias</li>
				<li>A trav&eacute;s del Formulario ubicado en la p&aacute;gina de denuncias</li>
				<li>
					A trav&eacute;s del email <a href="mailto:denuncias@<?=$config['script_name2']?>.com">denuncias@<?=$config['script_name2']?>.com</a>. En dicho correo se deber&aacute; especificar:
					<ul>
						<li>URL donde se encuentra el contenido.</li>
						<li>Los motivos en que se funda tal reclamo.</li>
						<li>Los datos identificatorios y de contacto de quien env&iacute;a la denuncia.</li>
						<li>Declaraci&oacute;n jurada/ de buena fe sobre la propiedad del contenido denunciado</li>
					</ul>
				</li>
			</ul>
			<p>Una vez recibida la denuncia, es analizada por nuestro equipo especializado, y se toman las medidas que correspondan. Algunos de los motivos para denunciar un contenido:</p>
			<ul>
				<li>Contenido racista / Apolog&iacute;a a la violencia</li>
				<li>Infringen derecho de autor</li>
				<li>Contiene im&aacute;genes o informaci&oacute;n personal</li>
				<li>Pedofilia</li>
			</ul>
			<p>Adem&aacute;s de inhabilitar la publicaci&oacute;n, <?=$config['script_name']?> se reserva el derecho de aplicar una suspensi&oacute;n del usuario que gener&oacute; el contenido.<br />
			El usuario que denuncia es plenamente responsable ante <?=$config['script_name']?> y/o terceros por el ejercicio abusivo, injustificado, o indiscriminado del procedimiento de denuncias.</p>
			<p>Los usuarios son debidamente notificados cuando un contenido es dado de baja en <?=$config['script_name']?></p>

			<a name="compromiso-de-<?=$config['script_name']?>-con-los-derechos-de-autor" class="anchor"></a>
			<h3>Compromiso de <?=$config['script_name']?> con los derechos de autor</h3>
			<p><?=$config['script_name']?> reconoce la leg&iacute;tima defensa de los derechos de autor en Internet.<br />
			La compa&ntilde;&iacute;a adopta un proceso eficiente llamado &ldquo;notices and takedown&rdquo; basado en el modelo norteamericano de Propiedad Intelectual conocido como DMCA, el cual es implementado por empresas de importancia en Internet.<br />
			A trav&eacute;s de este mecanismo, ofrecemos a cualquier propietario de una obra, derecho de autor o patente,  un canal para que pueda comunicarse de manera directa con <?=$config['script_name']?> y notificar un contenido que pueda estar infringiendo su derecho, para que sea dado de baja.</p>

			<a name="que-es-dmca" class="anchor"></a>
			<h3>&iquest;Qu&eacute; es el DMCA?</h3>
			<p>DMCA (por sus siglas en ingl&eacute;s Digital Millenium Copyright Act) es la Ley de Propiedad Intelectual de Estados Unidos sancionada en el a&ntilde;o 1996 por Bill Clinton, que propone un modelo para gestionar los derechos de autor en Internet. DMCA provee un proceso legal a trav&eacute;s del cual se puede solicitar a cualquier compa&ntilde;&iacute;a proveedora de servicios de Internet que elimine el acceso a un  contenido que haya sido subido sin la autorizaci&oacute;n de la persona que detenta el derecho de autor.  Al mismo tiempo, la compa&ntilde;&iacute;a proveedora de Internet deber&aacute; notificar al propietario del sitio web o del contenido eliminado para que pueda presentar un contra reclamo en caso de no estar de acuerdo con el mismo.</p>

			<a name="como-denunciar-si-soy-propietario-de-un-derecho" class="anchor"></a>
			<h3>C&oacute;mo denunciar si soy propietario de un derecho</h3>
			<p>Los propietarios de derecho de autor que consideren que un usuario comparti&oacute; un  contenido sin su autorizaci&oacute;n en <?=$config['script_name']?> pueden realizar la denuncia a trav&eacute;s de dos v&iacute;as:</p>
			<ul>
				<li>A trav&eacute;s de nuestro <a href="<?=URL?>/denuncia-publica/formulario">Canal de denuncias</a>.</li>
				<li>
					A trav&eacute;s del email <a href="mailto:denuncias@<?=$config['script_name2']?>.com">denuncias@<?=$config['script_name2']?>.com</a>. En dicho correo debe especificar:
					<ul>
						<li>La URL exacta del contenido que aparece en <?=$config['script_name']?></li>
						<li>Los motivos en que se funda tal reclamo.</li>
						<li>Los datos identificatorios y de contacto de quien env&iacute;a la denuncia.</li>
						<li>Recepci&oacute;n de las denuncias</li>
						<li>Declaraci&oacute;n jurada.</li>
					</ul>
				</li>
			</ul>
			<p><a href="http://www.google.com/url?q=http%3A%2F%2Fwww.chillingeffects.org%2Fdmca512%2Fnotice.cgi%3FNoticeID%3D861&amp;sa=D&amp;sntz=1&amp;usg=AFQjCNHvPMrtWt27kolhGVFT4Kv_v7qrcQ" target="_blank">Ver modelo de denuncia</a></p>
			<p>Las denuncias son recibidas por nuestro equipo que eval&uacute;a el contenido y lo elimina de la plataforma en caso de que corresponda. De manera inmediata, el autor del post, la comunidad o el shout recibe una notificaci&oacute;n,  otorg&aacute;ndole la posibilidad de que presente una contra denuncia.</p>

			<a name="como-son-procesadas-las-denuncias" class="anchor"></a>
			<h3>C&oacute;mo son procesadas las denuncias</h3>
			<p>Las denuncias son recibidas de manera inmediata por <?=$config['script_name']?> y gestionadas en 24/48hs hs h&aacute;biles.<br />
			Un equipo interno revisa diariamente todas las denuncias recibidas por las dos v&iacute;as y eval&uacute;a los criterios aplicados. En caso de que corresponda, el contenido es eliminado manualmente de la plataforma y el autor del mismo es notificado para que pueda presentar una contra denuncia si no est&aacute; de acuerdo con la medida. En caso de que esto suceda <?=$config['script_name']?> tiene la obligaci&oacute;n de activar nuevamente el contenido, y luego las partes deben continuar el caso de manera privada. </p>

			<a name="en-que-casos-se-da-de-baja-un-contenido-y-en-que-casos-no" class="anchor"></a>
			<h3>En qu&eacute; casos se da de baja un contenido y en qu&eacute; casos no</h3>
			<p><?=$config['script_name']?> s&oacute;lo da de baja los contenidos denunciados por Derecho de Autor en los que el denunciante cumple con todos los requisitos establecidos para presentar un reclamo de este tipo:</p>
			<ul>
				<li>Especificar si se trata del propietario de derecho de autor o de una persona autorizada para actuar en nombre del propietario del derecho de autor.</li>
				<li>Incluir datos de contacto, nombre verdadero, direcci&oacute;n postal, email y n&uacute;mero de tel&eacute;fono.</li>
				<li>Identificar cu&aacute;l es el trabajo o la obra protegido por copyright que se cree est&aacute; siendo infringida.</li>
				<li>Identificar claramente el post, la comunidad, o el shout que aparentemente est&aacute; infligiendo dicho derecho de autor y que desea que sea eliminado o desactivado por <?=$config['script_name']?></li>
				<li>Declaraci&oacute;n de buena fe de que cree que el material denunciado hace un uso no autorizado por el propietario del derecho de autor.</li>
				<li>Declarar que toda la informaci&oacute;n suministrada es verdadera y firmar la notificaci&oacute;n ya sea con una firma f&iacute;sica o electr&oacute;nica.</li>
			</ul>
			<p>Si alguno de estos requisitos no es cumplido por la persona o instituci&oacute;n que eleva la denuncia, el contenido permanece publicado en el sitio.</p>

			<a name="que-sucede-si-inhabilitan-mi-post-por-copyright" class="anchor"></a>
			<h3>Qu&eacute; sucede si inhabilitan mi post por copyright</h3>
			<p>Si recibes una notificaci&oacute;n por parte de <?=$config['script_name']?> informando que un contenido ha sido inhabilitado por una denuncia de copyright,  tienes la posibilidad de enviar una contra- denuncia argumentando los motivos por los cuales dicho material no debe ser eliminado del sitio. <?=$config['script_name']?> volver&aacute; a evaluar el caso y podr&aacute; habilitar nuevamente el contenido.<br />
			Las denuncias por Derecho de Autor no generan sanciones en los usuarios en una primera instancia. Sin embargo, los usuarios que incurran de manera reiterada en la generaci&oacute;n de contenido protegido por derecho de autor y que acumulen denuncias de este tipo a pesar de haber sido notificados, podr&aacute;n ser sancionados en su karma (reputaci&oacute;n) y dependiendo de la seriedad, suspendidos de la comunidad.</p>

			<a name="como-hago-una-contra-denuncia-si-no-estoy-de-acuerdo" class="anchor"></a>
			<h3>C&oacute;mo hago una contra-denuncia si no estoy de acuerdo</h3>
			<p>Si no est&aacute;s de acuerdo con la eliminaci&oacute;n de un contenido por denuncias de Derecho de Autor, puedes enviar un reclamo a trav&eacute;s de <a href="mailto:denuncias@<?=$config['script_name2']?>.com">denuncias@<?=$config['script_name2']?>.com</a> explicando los motivos, y la compa&ntilde;&iacute;a revisar&aacute; la medida.</p>
			<p>En caso de que se determine habilitar nuevamente el contenido, el denunciante ser&aacute; notificado por <?=$config['script_name']?> y ambas partes deber&aacute;n mantener una comunicaci&oacute;n directa para llegar a un acuerdo privado.</p>


		</div>
	</div>
</div>
<div id="sidebar" class="list">
	<ul>
		<li><a href="<?=URL?>/protocolo/">Protocolo</a></li>
		<!--<li><a href="http://ayuda.i<?=$config['script_name']?>.net" target="_blank">Ayuda</a></li>-->
		<li><a class="active" href="<?=URL?>/denuncia-publica/">Denuncia p&uacute;blica</a></li>
		<li><a href="<?=URL?>/takedown-notice.php">Report Abuse - DMCA (english)</a></li>
		<li><a href="<?=URL?>/terminos-y-condiciones/">T&eacute;rminos y condiciones</a></li>
		<li><a href="<?=URL?>/privacidad-de-datos/">Privacidad de datos</a></li>
		<!--<li><a href="http://www.<?=$config['script_name']?>.net/juegos/about/legal.php" class="first">Terminos <?=$config['script_name']?> Juegos</a></li>-->
	</ul>
</div>