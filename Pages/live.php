<?php
defined($config['define']) or die;
?>
<style type="text/css">#menu{display:none}</style>
<script src="<?=URL?>/js/live.js?1.1" type="text/javascript"></script>
<script type="text/javascript">
var live_data = <?=json_encode($data)?>;
$(document).ready(function(){
	live.calcVel(2000); //Velocidad inicial
	live.inicializar();
});
</script>
<div id="live">
	<div id="main-col">
		<div id="full-col">
				<div class="">
					<h2 style="font-size: 24px;font-family:Helvetica,Arial; font-weight:bold;margin-bottom:5px; float: left;"><?=$config['script_name']?> en vivo</h2>
					<a class="hosted floatR"><img src="<?=URL?>/img/hosted-on.gif" alt="Hosting" title="Hosting" /></a>
				</div>
				<table id="liveBoard" cellpadding="0" cellspacing="0">
					<thead>
						<tr>
							<th class="usuario">Usuario</th>
							<th class="accion">Acci&oacute;n</th>
							<th class="titulo">Título</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
		</div>
	</div>
	<div id="sidebar">
		<div id="estadisticas" class="categoriaList estadisticasList box">
			<div class="clearfix title">
			<h2>Estad&iacute;sticas</h2>
			<span id="PlayPause" class="action"><img src="<?=URL?>/img/icon_pause.png" alt="" /></span>
			</div>
			<ul>
				<li class="clearfix"><span class="floatL">Tiempo</span><span id="time" class="floatR number">00:00:00</span></li>
				<li class="clearfix"><span class="floatL">Velocidad actual</span><span id="velocidad" class="floatR number" title="Medido en acciones por segundo">0 a/s</span></li>
				<li class="clearfix"><span class="floatL">Acciones totales</span><span id="total" class="floatR number">0</span></li>
			</ul>
		</div>

		<div id="filtros" class="categoriaList box">
			<div class="title clearfix">
			<h2>Filtrar Actividad</h2>
			</div>
			<ul class="vivo-filter">
				<span class="accionObjeto_post">
					<li class="clearfix"><input style="margin:0 3px 0 5px" type="checkbox" checked="checked" onclick="$(this).parent().parent().find('input[type=checkbox]').attr('checked', $(this).is(':checked')).trigger('change')" /><strong>Posts</strong></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'agregar')" />Nuevos</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti puntos-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'votar')" />Puntos</label><span class="accionTipo_votar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti favoritos-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'favorito')" />Favoritos</label><span class="accionTipo_favorito floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti recomendar-p"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'recomendar')" />Recomendados</label><span class="accionTipo_recomendar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti follow-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'seguir')" />Seguidos</label><span class="accionTipo_seguir floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti comentarios-n-b"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'comentario-agregar')" />Nuevos comentarios</label><span class="accionTipo_comentario-agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="thumbs thumbsUp"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('post', 'comentario-votar')" />Votos en comentarios</label><span class="accionTipo_comentario-votar floatR number">0</span></li>
				</span>

				<span class="accionObjeto_comunidad">
					<li class="clearfix"><input style="margin:0 3px 0 5px" type="checkbox" checked="checked" onclick="$(this).parent().parent().find('input[type=checkbox]').attr('checked', $(this).is(':checked')).trigger('change')" /><strong>Comunidades</strong></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('comunidad', 'agregar')" />Nuevas</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti follow-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('comunidad', 'participar')" />Miembros</label><span class="accionTipo_participar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti follow-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('comunidad', 'seguir')" />Seguidas</label><span class="accionTipo_seguir floatR number">0</span></li>
				</span>

				<span class="accionObjeto_tema">
					<li class="clearfix"><input style="margin:0 3px 0 5px" type="checkbox" checked="checked" onclick="$(this).parent().parent().find('input[type=checkbox]').attr('checked', $(this).is(':checked')).trigger('change')"><strong>Temas</strong></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('tema', 'agregar')" />Nuevos</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="thumbs thumbsUp"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('tema', 'votar')" />Votados</label><span class="accionTipo_votar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('tema', 'recomendar')" />Recomendados</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti respuesta-n-b"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('tema', 'respuesta-agregar')" />Nuevas respuestas</label><span class="accionTipo_respuesta-agregar floatR number">0</span></li>
				</span>
				
				<span class="accionObjeto_shout">
					<li class="clearfix"><input style="margin:0 3px 0 5px" type="checkbox" checked="checked" onclick="$(this).parent().parent().find('input[type=checkbox]').attr('checked', $(this).is(':checked')).trigger('change')" /><strong>Shouts</strong></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('shout', 'agregar')" />Nuevos</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti follow-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('shout', 'reshout')" />Reshouts</label><span class="accionTipo_reshout floatR number">0</span></li>
					<li class="clearfix"><label><span class="thumbs thumbsUp"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('shout', 'votar')" />Votados</label><span class="accionTipo_votar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti comentarios-n-b"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('shout', 'comentario-agregar')" />Nuevos comentarios</label><span class="accionTipo_comentario-agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="thumbs thumbsUp"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('shout', 'comentario-votar')" />Votos en comentarios</label><span class="accionTipo_comentario-votar floatR number">0</span></li>
				</span>
				
				<span class="accionObjeto_usuario">
					<li class="clearfix"><input style="margin:0 3px 0 5px" type="checkbox" checked="checked" onclick="$(this).parent().parent().find('input[type=checkbox]').attr('checked', $(this).is(':checked')).trigger('change')" /><strong>Usuarios</strong></li>
					<li class="clearfix"><label><span class="icon-noti post-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('usuario', 'agregar')" />Registrados</label><span class="accionTipo_agregar floatR number">0</span></li>
					<li class="clearfix"><label><span class="icon-noti follow-n"></span><input type="checkbox" autocomplete="off" checked="checked" onchange="live.changeFiltro('usuario', 'seguir')" />Seguidores</label><span class="accionTipo_seguir floatR number">0</span></li>
				</span>
			</ul>
		</div>
	</div>
	<div id="template-liveBoard"><!--
		<tr class="__class__">
			<td class="usuario">
				<a href="/__nick__" target="_blank">__nick__</a>
			</td>
			<td class="accion">__accion_name__</td>
			<td class="titulo">
				<a href="__url__" target="_blank">__titulo__</a>
			</td>
		</tr>
	--></div>
</div>
<style type="text/css">
.categoriaList li label {
	float: left;
}
#live #PlayPause {
	text-align: center;
	display: block;
	margin-top: 5px;
	float: right;
	cursor:	pointer;
	-moz-border-radius: 4px;
	-webkit-border-radius: 4px;
	border-radius: 4px;
}
#live #live #PlayPause:active {
	background-color: #C1C1C1;
}
#live table#liveBoard {

}
#live table#liveBoard th{
	margin: 0;
	color: #576b86;
	padding: 8px;
	text-align: left;
	text-transform: uppercase;
	background: #d6dee8;
	border-bottom: 1px solid #576b86;
}

#live table#liveBoard tr {
	background: #EEE;
} 

.vivo-filter label {
	font-weight: normal!important;
}

.vivo-filter strong {
	color: #FF6600!important;
}

#live table#liveBoard th.usuario {

	-moz-border-radius-topleft: 5px;
	-webkit-border-radius-topleft: 5px;
	border-radius-topleft: 5px;
}
#live table#liveBoard th.accion{
	width: 185px;
}
#live table#liveBoard th.titulo{
	-moz-border-radius-topright: 5px;
	-webkit-border-radius-topright: 5px;
	border-radius-topright: 5px;
}

#live table#liveBoard td{
	margin: 0;
	padding: 5px;
	color: #FFF!important;
	border-bottom: 1px solid #CCC;
				border-top: 1px solid #FFF;
	
}
#live table#liveBoard td a {
	margin: 0;
	font-weight: bold;
	color: #777!important;
	width: 90px;
	overflow: hidden;
	
}

#live table#liveBoard td.usuario  a {
	display: block;
} 

#live table#liveBoard td.usuario, #live table#liveBoard th.usuario {
	width: 100px;
	overflow: hidden;

}
#live .categoriaList ul li stong {
	color: #000;
}
#live table#liveBoard  td.accion {
	font-weight: bold;
				width: 185px;
	
}

#live table#liveBoard  th.titulo,#live table#liveBoard  td.titulo{
				overflow: hidden;
	
}

	
#live table#liveBoard tr.post td.accion {
	color: #004a95!important;
}

#live table#liveBoard tr.comentario td.accion  {
	color: #f7941d!important;
}

#live table#liveBoard tr.comunidad td.accion  {
	color: #007236!important;
}


#live table#liveBoard tr.tema  td.accion {
	color: #7cc576!important;
	
}

#live table#liveBoard tr.usuario td.accion {
	color: #ed145b!important;
}

#live table#liveBoard tr.shout td.accion  {
	color: #77AABC!important;
}

#live table#liveBoard tr.album td.accion  {
	color: #AABC77!important;
}

#live table#liveBoard tr.track td.accion  {
	color: #AABC77!important;
}


/* Estadisticas / filtros */
#live .categoriaList h6{
	float: left;
	background: none;
	margin: 0;
}
#live .categoriaList ul{
	background: url(<?=URL?>/img/hrline.gif) repeat-x scroll left top transparent;
}
#live .categoriaList ul li{
	color: #8D8D8D;
}
#live .categoriaList ul li span.number{
	color: #000000;
	display: block;
	font-weight: bold;
	margin-right: 10px;
}
</style>