<?php
if(!defined('admin')) { echo 'Lee si quieres comepichas :D'; }
?>
<div class="emptyData">Hola @<a href="<?=URL?>/<?=$currentuser['nick']?>" class="hovercard" data-uid="<?=$currentuser['id']?>"><?=$currentuser['nick']?></a>, tienes el privilegio de ser <?=rankName($currentuser['rank'])?> de <a href="<?=URL?>/" style="font-weight:bold"><?=$config['script_sl']?></a>; tal vez seas nuevo, as&iacute; que esto te puede ser &uacute;til:</div>
<div class="list admin">
	<div class="list-element">&raquo; <strong>Normas y recomendaciones</strong></div>
	<div class="list-element">&bull; Un moderador ha de ser un ejemplo a seguir, moderar no lo es todo</div>
	<div class="list-element">&bull; Un moderador no puede banear a otro sin raz&oacute;n o puede perder su rango</div>
	<div class="list-element">&bull; Un moderador ha de ser responsable y totalmente objetivo, y servir de juez si hay alguna discusi&oacute;n</div>
	<div class="list-element">&bull; Un moderador es querido por pocos y odiado por muchos.</div>
	<div class="list-element">&bull; Si posteas algo especial, asegurate de que cumple las normas; los usuarios han de tener un ejemplo bueno que seguir.</div>
	<div class="list-element">&bull; Este panel es exclusivo de <b><?=$config['script_sl']?></b></div>
	<div class="list-element">&raquo; <strong>Tutoriales de ayuda</strong></div>
	<div class="list-element">Aqu&iacute; encontrar&aacute;s una mini-guia de c&oacute;mo usar el panel de administraci&oacute;n</div>
	<div class="list-element">&bull; <strong>Notas</strong> <span>Aqu&iacute; podr&aacute;s dejar notas para decir algo que s&oacute;lo el staff vea. Recuerda que no es un chat.</span></div>
	<div class="list-element">&bull; <strong>Denuncias</strong> <span>Seguramente ser&aacute; la opci&oacute;n que m&aacute;s usar&aacute;s. &iexcl;Recuerda que crear un post cuesta mucho trabajo!</span></div>
	<div class="list-element">&bull; <strong>Lista de usuarios/baneados</strong> <span>Aqu&iacute; podr&aacute;s ver la lista de usuarios [baneados] y buscar por nick.</span></div>
	<div class="list-element">&bull; <strong>Ver votos</strong> <span>Sirve para ver los votos de un tema/comentario. Recuerda, &iexcl;respeta la privacidad de los usuarios!</span></div>
	<div class="list-element">&bull; <strong>Control de IPs y banear IP</strong> <span>Sirve para controlar las cuentas clones y restringir el acceso a ciertas IPs. &iexcl;&Uacute;salo con cuidado!</span></div>
	<div class="list-element">&bull; <strong>Borrador masivo</strong> <span>Con esta herramienta podr&aacute;s borrar posts, comentarios y todo el contenido de un usuario, &iexcl;y con un s&oacute;lo click!</span></div>
	<div class="list-element">&bull; <strong>Control de MPs</strong> <span>Desde aqu&iacute; podr&aacute;s ver todos los MPs de la web. &iexcl;Recuerda respetar la privacidad de los usuarios!</span></div>
</div>
<style type="text/css">
.list.admin .list-element span{
	font-weight: normal;
	color: #777;
	font-size: 8pt;
}
</style>