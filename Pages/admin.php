<?php
if(!defined($config['define']) || !isAllowedTo('showpanel')){ die; }
define('admin', true);
if(!mysql_num_rows(mysql_query("SELECT id FROM admin_logs WHERE user = '{$currentuser['id']}' && type = '0' && time > '".(time() - 600)."'"))){
	mysql_query("INSERT INTO admin_logs (user, type, time) VALUES ('{$currentuser['id']}', '0', '".time()."')") or die(mysql_error());
}
function s($n){ return number_format($n, 0, '.', '.'); }
?>
<script type="text/javascript" src="<?=URL?>/js/adm.js?2_s=<?=$currentuser['id']?>"></script>
<!-- estilo -->
<style type="text/css">
#nav, #search, #footer, #footer-links/*, #header .navbar*/{ display: none; }
.admin-stats .list-element.hide{ display: none; }
#header{ background-image: url(<?=IMG?>/header/header1.gif); }
@import url(http://fonts.googleapis.com/css?family=Ubuntu:700);
#header .welcome{
	font-size: 26pt;
	color: #444;
	font-family: 'Ubuntu', sans-serif;
	font-weight: bold;
	margin: 5px 10px;
	text-shadow: 1px 1px 5px rgba(255, 255, 255, .5); -1px 0 #fff;
}
#main{
	border-left: 1px solid #012C40;
	border-right: 1px solid #012C40;
}

.admin-main img{
	float: none!important;
}

.filterBy label{
	display: inline-block;
}

.nav-pages{
	height: 25px;
}

.linksList thead a.here{
	color: #333;
}

.banForm{
	/*text-align: center;*/
	padding: 10px 20px;
}

.banForm label{
	text-align: inherit;
	display: inline-block;
}


.banForm label.btitle{
	font-size: 10.5pt;
	display: block;
	margin-top: 10px;
}

.banForm label input[type=radio], .banForm label input[type=checkbox]{
	margin: 0;
	float: left;
	margin-right: 5px;
	margin-top: 2px;
}

.banForm input[type=text].form-input-text{
	width: inherit;
}

.disabled{
	opacity: .4;
}

.linksList img{
	margin: 0 !important;
	float: none !important;
	display: inline-block !important;
}

</style>
<!-- templates -->
<script type="text/html" id="newnav">
<div class="wrapper clearfix">
	<ul class="floatL">
		<li class="active" id="admin-section-general"><a href="#"><i class="icon home"></i></a><span></span></li>
		<li id="admin-section-posts"><a href="#">Posts</a></li>
		<li id="admin-section-users"><a href="#">Usuarios</a></li>
		<li id="admin-section-ips"><a href="#">IPs y MPs</a></li>
		<? if(isAllowedTo('ranks')){ ?><li id="admin-section-ranks"><a href="#">Rangos</a></li><? } ?>
		<li><a class="goHome" href="<?=URL?>">Volver a <?=$config['script_name']?></li>
	</ul>
</div>
</script>
<!-- scripts handlers -->
<script type="text/javascript">
$('#nav').html($('#newnav').html()).show();
$(function(){
	$('.hastipsy-m').tipsy({ gravity: 's', trigger: 'manual' }).tipsy('show');
	//$('<div />', { class: 'floatR welcome' }).html('<?=$currentuser['nick']?>').insertAfter('#search');
	$('#nav li a:not(.goHome)').click(function(e){
		e.preventDefault();
		admin.tab($(this).parent().attr('id').split('-')[2]);
	});
	$('#header .navbar').css('right', '15px');
});
</script>
<div id="sidebar">
	<div class="box sticky admin-stats">
		<div class="title clearfix">
			<h2>Estad&iacute;sticas</h2>
			<span class="action">
				I <span style="color:red;font-weight:bold">&#9829;</span> MOD
			</span>
		</div>
		<div class="boxy-content">
			<div class="list">
				<div class="list-element"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM posts WHERE deleted = '0'")))?></b> posts</div>
				<div class="list-element"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM group_posts WHERE active = '1'")))?></b> temas</div>
				<div class="view-more-list"><a onclick="$(this).parent().nextAll().show().end().remove();">Ver m&aacute;s</a></div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM groups")))?></b> comunidades (<b><?=s(mysql_num_rows(mysql_query("SELECT id FROM groups WHERE mods = '1'")))?></b> para moderadores)</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM comments")))?></b> comentarios</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM group_comments")))?></b> respuestas</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query("SELECT id FROM bans WHERE active = '1'")))?></b> usuarios suspendidos</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query('SELECT id FROM comment_votes')))?></b> votos en comentarios</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query('SELECT id FROM connected')))?></b> usuarios conectados</div>
				<div class="list-element hide"><b><?=s(mysql_num_rows(mysql_query('SELECT id FROM notifications')))?></b> notificaciones</div>
			</div>
		</div>
	</div>
</div>
<?php
$sa = (!$_GET['sa'] || !file_exists('adm/'.$_GET['sa'].'.php') ? 'index' : $_GET['sa']);
$title = array('index' => 'Inicio', 'auser' => 'Modificar usuario', 'ban' => 'Banear usuario', 'banip' => 'Banear IP', 'ban-list' => 'Lista de baneados', 'comment-votes' => 'Ver votos de un comentario', 'complaints' => 'Denuncias', 'config' => 'Editar la configuraci&oacute;n de la web', 'group-post-votes' => 'Ver votos de un tema', 'ipcontrol' => 'Control de IPs', 'logs' => 'Logs de acceso', 'massive' => 'Borrador masivo', 'newrank' => 'Crear/editar rango', 'notes' => 'Notas', 'pms' => 'Control de MPs', 'rank' => 'Dar rango', 'rank-list' => 'Lista de rangos', 'skins' => 'Administrar skins', 'stats' => 'Estad&iacute;sticas', 'user-list' => 'Lista de usuarios', 'words' => 'Censura', 'login_attempts' => 'Intentos de login fallidos');
?>
<div id="main-col">
	<div id="full-col">
		<div class="box sticky admin-main">
			<div class="title clearfix">
				<h2><?=$title[$sa]?></h2>
			</div>
			<div class="boxy-content"><? include('adm/'.$sa.'.php'); ?></div>
		</div>
	</div>
</div>