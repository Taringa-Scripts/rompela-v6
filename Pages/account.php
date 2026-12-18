<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
define('account_define', true);
if(!isLogged()) {
	/* include('./Pages/register.php');
    include('./footer.php');
    die; */
	header('Location: '.URL.'/registro-login?redirect='.urlencode($_SERVER['REQUEST_URI']));
	die;
}
// 360 303 303
$currentuser['bgurl'] = file_exists('upload/backgrounds/bg_'.$currentuser['id'].'.jpg') ? URL.'/upload/backgrounds/bg_'.$currentuser['id'].'.jpg?'.filesize('upload/backgrounds/bg_'.$currentuser['id'].'.jpg') : false;
?>
<style type="text/css">
#menu{display:none}
body{
	background-color: #<?=$currentuser['bgcolor']?>;
	background-repeat: <?=($currentuser['bgrepeat'] ? 'repeat' : 'no-repeat')?>;
	<?if($currentuser['bgurl']){?>
	background-image: url('<?=$currentuser['bgurl']?>');
	<?}?>
}
</style>
<script src="<?=URL?>/js/cuenta.js?2.1" type="text/javascript"></script>
<script type="text/javascript">
var meses = new Array('','Enero','Febrero','Marzo','Abril', 'Mayo' , 'Junio', 'Julio', 'Agosto','Septiembre', 'Octubre','Noviembre','Diciembre');
var dias = new Array(0,31,28,31,30,31,30,31,31,30,31,30,31);
$(document).ready(function(){
	<?php
	$query = mysql_query("SELECT name FROM `cities` WHERE id = '".$currentuser['city']."'");
	$c = mysql_fetch_row($query);
	?>
	cuenta.ciudad_id = '<?=$currentuser['city']?>';
	cuenta.ciudad_text = "<?=$c[0]?>";
	if(typeof location.href.split('#')[1] != 'undefined'){
		$('ul.menu-tab > li > a:contains('+location.href.split('#')[1]+')').click();
	}
	$('#desactivar_cuenta').click(function(){
		cuenta.desactivar(1);
	});
});
</script>
<div id="main-col">
	<div id="full-col">
		<div class="tabbed-d clearfix">
			<ul class="menu-tab clearfix">
				<li class="active"><a rel="account-tab-account" onclick="cuenta.setActiveTab(this)">Cuenta</a></li>
				<li><a rel="profile-tab-account" onclick="cuenta.setActiveTab(this)">Perfil</a></li>
				<li><a rel="options-tab-account" onclick="cuenta.setActiveTab(this)">Opciones</a></li>
				<li><a rel="design-tab-account" onclick="cuenta.setActiveTab(this)">Dise&ntilde;o</a></li>
				<li><a rel="photos-tab-account" onclick="cuenta.setActiveTab(this)">Mis Fotos</a></li>
				<li class=""><a rel="blocked-tab-account" onclick="cuenta.setActiveTab(this)">Bloqueados</a></li>
				<li><a rel="password-tab-account" href="<?=URL?>/cambiar-clave">Cambiar Clave</a></li>
				<li class="privacy"><a rel="privacy-tab-account" onclick="cuenta.setActiveTab(this)">Privacidad</a></li>
			</ul>
			<a name="alert-cuenta"></a>
			<form name="editarcuenta" class="horizontal" action="" method="post">
				<div id="account-tab-account" class="content-tabs cuenta">
					<? include('account/index.php'); /* cuenta */ ?>
				</div>
				<div id="profile-tab-account" class="content-tabs perfil" style="display:none">
					<? include('account/profile.php'); /* perfil (nuevo) */ ?>
				</div>
				<div id="options-tab-account" class="content-tabs opciones" style="display:none">
					<? include('account/options.php'); /* opciones */ ?>
				</div>
				<div id="design-tab-account" class="content-tabs" style="display:none">
					<? include('account/design.php'); /* diseño y fondo */ ?>
				</div>
				<div id="photos-tab-account" class="content-tabs mis-fotos" style="display: none">
					<? include('account/photos.php'); /* fotos */ ?>
				</div>
				<div id="blocked-tab-account" class="content-tabs bloqueados" style="display: none">
					<? include('account/blocked.php'); /* bloqueados */ ?>
				</div>
				<div id="privacy-tab-account" class="content-tabs privacidad" style="display:none">
					<? include('account/privacy.php'); /* privacidad */ ?>
				</div>
			</form>
		</div>
	</div><!-- /#full-col -->
</div><!-- /#main-col -->
<div id="sidebar">
	<div class="tabbed-d">
		<div class="box clearbeta avatar-edit">
			<div class="title clearfix">
				<h2>Mi Avatar</h2>
			</div>
			<div class="sidebar-tabs clearbeta">
				<div class="avatar-preview">
					<div class="avatar-loading hide"></div>
					<img src="<?=AVATAR?>/<?=$currentuser['avatar']?>" alt="" width="120" height="120" class="avatar-big" />
				</div>
				<div class="clearfix"></div>
				<input id="filename" name="file" type="file" onchange="avatar.upload(this)" />
			</div>
		</div>
	</div>
	<!-- ACTION DIALOGS -->
	<div id="action-dialogs" style="display:none;">
		<div class="crop-dialog" title="Avatar"></div>
		<div class="deactivate-dialog" title="Desactivar cuenta">
		</div>
	</div>
	<!-- END ACTION DIALOGS -->
	<div class="clearfix"></div>
	<h3 id="porc-completado-label" style="margin: 25px 0 0; padding: 0">Perfil completo al <?=round($currentuser['percent']);?>%</h3>
	<div id="porc-completado" style="margin-top:5px;text-align:center;font-size:13px;margin-bottom:10px;color:#FFF;text-shadow: 0 1px 0px #000">
		<div style="background: #CCC;padding:2px;line-height:17px">
			<div id="porc-completado-barra" style="width:<?=round($currentuser['percent']);?>%;height:17px;border-right:1px solid #004b8d; border-left: 1px solid #004b8d;background: url('<?=URL?>/img/barra.gif') top left repeat-x;"></div>
		</div>
	</div>
</div>