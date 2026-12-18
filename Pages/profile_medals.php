<?php
	if(!defined('ok')) { die; }
?>
<div class="box">
	<div class="title clearfix">
		<h2><?=($user['id'] == $currentuser['id'] ? 'Tus medallas' : 'Medallas de '.$user['nick'])?></h2>
	</div>
	<div class="list">
	<?php
	$medals = array(array(), array(), array(), array(), array(), array(), array());
	while($medal = mysql_fetch_assoc($query)){
		//$medal = mysql_fetch_assoc(mysql_query("SELECT name, type FROM `medals_data` WHERE id = '".$mid."'"));
		switch(substr($medal['type'], 8)) {
			case 'bronce':
				$medals[0][] = $medal;
				break;
			case 'plata':
				$medals[1][] = $medal;
				break;
			case 'oro':
				$medals[2][] = $medal;
				break;
			case 'platino':
				$medals[3][] = $medal;
				break;
			case 'diamante':
				$medals[4][] = $medal;
				break;
			case 'great-user':
				$medals[5][] = $medal;
				break;
			case 'moderador':
				$medals[6][] = $medal;
				break;
		}
	}
	krsort($medals);
	foreach($medals as $key => $mt) {
		$asd = explode(' ', $key);
		switch($asd[0]){
			case '0':
				$type = 'bronce';
				break;
			case '1':
				$type = 'plata';
				break;
			case '2':
				$type = 'oro';
				break;
			case '3':
				$type = 'platino';
				break;
			case '4':
				$type = 'diamante';
				break;
			case '5':
				$type = 'great-user';
				break;
			case '6':
				$type = 'moderador';
				break;
		}
		foreach($mt as $medal) {
			switch(date('n', $medal['time'])) {
				case '1': $month = 'Enero'; break;
				case '2': $month = 'Febrero'; break;
				case '3': $month = 'Marzo'; break;
				case '4': $month = 'Abril'; break;
				case '5': $month = 'Mayo'; break;
				case '6': $month = 'Junio'; break;
				case '7': $month = 'Julio'; break;
				case '8': $month = 'Agosto'; break;
				case '9': $month = 'Septiembre'; break;
				case '10': $month = 'Octubre'; break;
				case '11': $month = 'Noviembre'; break;
				case '12': $month = 'Diciembre'; break;
			}
			list(,$itype) = explode('-', $medal['type']);
			$itype = ucfirst($itype);
			?>
			<div class="list-element clearfix">
				<div class="medalla <?=$medal['type']?>-big">
					<span title="<?=$itype?>" class="icon-medallas medalla-<?=$type,' ',$type,' ',strtolower(url($medal['name']))?>"></span>
				</div>
				<div class="txt">
					<strong class="medalla-title"><?=$medal['name']?></strong> - <span class="grey"><?=date('j', $medal['time'])?> de <?=$month?> de <?=date('Y', $medal['time'])?></span><br />
					<span class="grey"><?=(empty($medal['link']) ? '' : '<a href="'.$medal['link'].'" title="'.htmlspecialchars($medal['link_title']).'">'.(strlen($medal['link_title']) > 35 ? htmlspecialchars(substr($medal['link_title'], 0, 32)).'...' : htmlspecialchars($medal['link_title'])).'</a> - ').$medal['desc']?></span>
				</div>
			</div>
		<?}
	}
	?>
	</div>
</div>
<? return ?>
<!-- ----------------- -->
<div class="perfil-content">
<div class="title-w clearfix">
	<h2><?=($user['id'] == $currentuser['id'] ? 'Tus medallas' : 'Medallas de '.$user['nick']);?></h2>
</div>
<ul class="listado">
<?php
	while($medal = mysql_fetch_assoc($query)) {
		switch(date('n', $medal['time'])) {
			case '1': $month = 'Enero'; break;
			case '2': $month = 'Febrero'; break;
			case '3': $month = 'Marzo'; break;
			case '4': $month = 'Abril'; break;
			case '5': $month = 'Mayo'; break;
			case '6': $month = 'Junio'; break;
			case '7': $month = 'Julio'; break;
			case '8': $month = 'Agosto'; break;
			case '9': $month = 'Septiembre'; break;
			case '10': $month = 'Octubre'; break;
			case '11': $month = 'Noviembre'; break;
			case '12': $month = 'Diciembre'; break;
		}
		list(,$type) = explode('-', $medal['type']);
		$type = ucfirst($type);
		echo '<li class="clearfix">
				<div class="listado-content clearfix">
					<div class="medalla '.$medal['type'].'-big" title="'.$type.'">
						<span></span>
					</div>
				<div class="txt">
					<span class="medalla-title">'.$medal['name'].'</span> - <span class="grey">'.date('j', $medal['time']).' de '.$month.' de '.date('Y', $medal['time']).'</span><br />
					<span class="grey">'.(empty($medal['link']) ? '' : '<a href="'.$medal['link'].'" title="'.htmlspecialchars($medal['link_title']).'">'.(strlen($medal['link_title']) > 35 ? htmlspecialchars(substr($medal['link_title'], 0, 32)).'...' : htmlspecialchars($medal['link_title'])).'</a> - ').$medal['desc'].'</span>
				</div>
			</div>
		</li>';
	}
	?>
</ul>
</div>
<?php
// aki faltan estilos para botones de seguir k no estan, para el menu-tabs ese (k no hay, es menu-tabs-perfil y no MUAHAHAHA) y para el paginador; cuidado!
?>