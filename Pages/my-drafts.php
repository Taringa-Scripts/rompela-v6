<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()) {
	include('./Pages/register.php');
    return;
}
$drafts = array();
// a tomar por culo, query dentro de while
$q = mysql_query("SELECT * FROM drafts WHERE user = '{$currentuser['id']}' ORDER BY time DESC");
while($f = mysql_fetch_assoc($q)){
	if($f['section']){
		$group = mysql_fetch_assoc(mysql_query("SELECT name, urlname FROM groups WHERE id = {$f['tags']}"));
		$cat = 'group_categories';
	}else $cat = 'categories';
	$cat = mysql_fetch_assoc(mysql_query("SELECT name, urlname FROM $cat WHERE id = '{$f['cat']}'"));
	$drafts[] = array(
		'categoria' => $cat['urlname'],
		'categoria_name' => $cat['name'],
		'causa' => htmlspecialchars($f['reason']),
		'fecha_guardado' => (int) $f['time'],
		'fecha_print' => date('d/m/Y H:i:s \h\s', $f['time']),
		'id' => $f['id'],
		'origen' => $f['section'] ? 'tema' : 'post',
		'status' => '0',
		'tipo' => $f['reason'] ? 'eliminados' : 'borradores',
		'titulo' => htmlspecialchars($f['title']),
		'url' => URL.'/'.($f['section'] ? 'comunidades/'.$group['urlname'].'/' : '').'agregar/'.$f['id']
	);
	if($f['section']){
		$i = count($drafts)-1;
		$drafts[$i]['comunidad'] = (int) $f['tags'];
		$drafts[$i]['comunidad_name'] = $group['name'];
		$drafts[$i]['comunidad_shortname'] = $group['urlname'];
	}
}
?>
<div id="borradores">
	<script type="text/javascript" src="<?=URL?>/js/drafts.js?2>"></script>
	<script type="text/javascript">
	var borradores_data = <?=json_encode($drafts)?>;
	</script>
	<div id="main-col">
		<div id="full-col">
			<div class="box" id="caja-post">
				<div class="title clearfix">
					<h2>Posts</h2>
					<span class="action">
						<input type="text" id="borradores-search" value="" onKeyUp="borradores.search(this.value, event)" onFocus="borradores.search_focus()" onBlur="borradores.search_blur()" autocomplete="off" />
					</span>
				</div>
				<div id="res" class="boxy-content">
					<div id="resultados-borradores" class="list"></div>
				</div>
			</div>
	   		<div class="box" id="caja-tema">
				<div class="title clearfix">
					<h2>Temas</h2>
					<span class="action">
	        			<input type="text" id="borradores-search" value="" onKeyUp="borradores.search(this.value, event)" onFocus="borradores.search_focus()" onBlur="borradores.search_blur()" autocomplete="off" />
	        		</span>
				</div>
				<div id="res_temas" class="boxy-content">
					<div id="resultados-borradores-temas" class="list"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- sidebar -->
	<div id="sidebar">
		<div class="box">
			<div class="title clearfix">
				<h2>Filtrar</h2>
				<span></span>
			</div><!-- boxy-title -->

			<div id="filtro-opciones" class="boxy-content">
				<h4>Mostrar</h4>
				<ul class="cat-list categoriaList" id="borradores-filtros">
					<li id="todos" class="active"><span class="cat-title"><a href="" onclick="borradores.active(this); borradores.filtro = 'todos'; borradores.query(); cajasBorradores(1); return false;">Todos</a></span> <span class="count"></span></li>
          			<li id="total_post"><span class="cat-title"><a href="" onclick="borradores.active(this); cajasBorradores(2); return false;">Posts</a></span> <span id="count_posts" class="count"></span></li>
          			<li id="total_temas"><span class="cat-title"><a href="" onclick="borradores.active(this); cajasBorradores(3); return false;">Temas</a></span> <span id="count_temas" class="count"></span></li>
          			<li id="borradores"><span class="cat-title"><a href="" onclick="borradores.active(this); borradores.filtro = 'borradores'; borradores.query(); cajasBorradores(1); return false;">Borradores</a></span> <span class="count"></span></li>
					<li id="eliminados"><span class="cat-title"><a href="" onclick="borradores.active(this); borradores.filtro = 'eliminados'; borradores.query(); cajasBorradores(1); return false;">Eliminados</a></span> <span class="count"></span></li>
				</ul>
        		<h4>Ordenar por</h4>
				<ul id="borradores-orden" class="cat-list categoriaList">
					<li class="active"><span><a href="" onclick="borradores.active(this); borradores.orden = 'fecha_guardado'; borradores.query(); return false;">Fecha guardado</a></span></li>
					<li><span><a href="" onclick="borradores.active(this); borradores.orden = 'titulo'; borradores.query(); return false;">T&iacute;tulo</a></span></li>
    				<!-- <li><span><a href="" onclick="borradores.active(this); borradores.orden = 'categoria'; borradores.query(); return false;"></a></span></li> -->
        		</ul>
        		<span id="titulo-filtro"></span>
				<ul class="cat-list" id="borradores-categorias" style="display: none;">
					<li id="todas" class="active"><span class="cat-title active"><a href="" onclick="borradores.active(this); borradores.categoria = 'todas'; borradores.query(); return false;">Ver todas</a></span> <span class="count"></span></li>
				</ul>
				<ul class="cat-list" id="borradores-comunidades" style="display: none;">
					<li id="c_todas" class="active"><span class="cat-title active"><a href="" onclick="borradores.active(this); borradores.comunidad = 'todas'; borradores.query(); return false;">Ver todas</a></span> <span class="count"></span></li>
				</ul>
			</div><!-- boxy-content -->
		</div>
	</div>
	<!-- END LEFT -->

	<!-- ACTION DIALOGS -->
	<div id="action-dialogs" style="display:none;">
		<!-- POST -->
		<div class="borrador-dialog" title="Borradores - Eliminado"></div>
    </div>
	<!-- END ACTION DIALOGS -->

	<!-- TEMPLATE APRA BORRADORES DE POST -->
	<div id="template-result-borrador" style="display:none">
		<div id="borrador_id___id__" class="list-element">
			<a title="__categoria_name__" class="categoriaPost __categoria__ __tipo__" href="__url__" onclick="__onclick__">__titulo__</a><br/>
			<span class="causa">Causa: __causa__</span>
			<span class="gray">&Uacute;ltima vez guardado el __fecha_guardado__</span> <a style="float:right" onclick="borradores.eliminar(__borrador_id__, true,'post'); return false;"><img src="http://o1.t26.net/images/borrar.png" alt="eliminar" title="Eliminar Borrador" /></a>
		</div>
	</div>

	<!-- TEMPLATE APRA BORRADORES DE TEMAS -->
	<div id="template-result-borrador-temas" style="display:none">
		<div id="borrador_id___id__" class="list-element">
			<a title="__categoria_name__" class="categoriaCom __categoria_name__ titletema __tipo__" href="__url__" onclick="__onclick__">__titulo__</a>
			<span style="padding-left:5px;color:#444;">  __nombreCom__ </span><br>
			<span class="causa">Causa: __causa__</span>
			<span class="gray">&Uacute;ltima vez guardado el __fecha_guardado__</span> <a style="float:right" onclick="borradores.eliminar(__borrador_id__, true,'tema'); return false;"><img src="http://o1.t26.net/images/borrar.png" alt="eliminar" title="Eliminar Borrador" /></a>
		</div>
	</div>
</div>