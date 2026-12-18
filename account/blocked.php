<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<fieldset>
	<div class="bloqueadosList list">
		<?

		if(!$currentuser['blocked']) echo '<div class="emptyData">No has bloqueado a nadie</div>'; else{
			$currentuser['blocked_array'] =  explode(',', $currentuser['blocked']);
			foreach($currentuser['blocked_array'] as $user){
			$u = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '{$user}'"));
			?>
			<div class="list-element">
				<a href="<?=URL?>/<?=$u[0]?>"><?=$u[0]?></a>
				<span class="value">
					<a class="desbloqueadosU bloquear_usuario_<?=$user?>" onclick="buser(<?=$user?>, true);$(this).parent().parent().slideUp()" title="Desbloquear usuario">Desbloquear</a>
				</span>
			</div>
			<? }
		} ?>
	</div>
</fieldset>
<div class="clearfix"></div>