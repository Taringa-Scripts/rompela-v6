<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(isset($topt)) {
	//echo '<div class="filterBy">
    //    Filtrar por: <a id="filter_'.$topt.'_Semana" href="#" onclick="TopsTabs(\''.($topt == '1' ? 'posts_' : 'users_').'\',\'Semana\');return false;"'.($topt == '1' ? ' class="here"' : '').'>Semana</a> - <a id="filter_'.$topt.'_Mes" href="#" onclick="TopsTabs(\''.($topt == '1' ? 'posts_' : 'users_').'\',\'Mes\');return false;"'.($topt == '2' ? ' class="here"' : '').'>Mes</a> - <a id="filter_'.$topt.'_Historico" href="#" onclick="TopsTabs(\''.($topt == '1' ? 'posts_' : 'users_').'\',\'Historico\');return false;">Hist&oacute;rico</a>    </div>';
	//$qt[1] = time()-((date('N')-1)*86400+((((int) mb_substr(date('i'), 0, 1)) == 0 ? (int) mb_substr(date('i'), 1) : (int) date('i'))*60)+((((int) mb_substr(date('s'), 0, 1)) == 0 ? (int) mb_substr(date('s'), 1) : (int) date('s')))); // semana
	//$qt[2] = time()-((date('j')-1)*86400+((((int) mb_substr(date('i'), 0, 1)) == 0 ? (int) mb_substr(date('i'), 1) : (int) date('i'))*60)+((((int) mb_substr(date('s'), 0, 1)) == 0 ? (int) mb_substr(date('s'), 1) : (int) date('s')))); // mez
    $qt[1] = time()-(date('H')*3600+date('i')*60+date('s')+86400);
    $qt[2] = time()-(date('H')*3600+date('i')*60+date('s'));
    $qt[3] = time()-(date('w')*86400+date('G')*3600+date('i')+date('s')*60);
	$qt[4] = time()-((date('j')-1)*86400+date('G')*3600+date('i')*60);
	$qt[5] = 0;
	//
    $qm[1] = time()-(date('H')*3600+date('i')*60+date('s'));
    $qm[2] = time();
    $qm[3] = time();
    $qm[4] = time();
    $qm[5] = time();
	//
    $tt[1] = 'Ayer';
	$tt[2] = 'Hoy';
	$tt[3] = 'Semana';
	$tt[4] = 'Mes';
	$tt[5] = 'Historico';
    // $tt[2] = 'Hoy';
    $name[1] = 'TOP usuarios';
    $name[2] = 'TOP posts';
    $name[3] = 'Populares'; // comunidades
    $name[4] = 'TOP Temas';
    // $name[] = 'TOP Temas';
    $abbr[1] = 'User';
    $abbr[2] = 'Post';
    $abbr[3] = 'Comunidad';
    $abbr[4] = 'Tema';
	//
    $low[1] = 'usuarios';
    $low[2] = 'posts';
    $low[3] = 'Com';
    $low[4] = 'Tem';
    if($cat) {
      if($cat == 'novatos') {
        $tc = "&& u.rank = '0' ";
      } else {
        $tc = "&& p.cat = '".$catn."' ";
      }
    }

    ?>
	<div class="box" id="tops<?=$abbr[$topt]?>PopBox">
		<div class="title clearfix">
			<h2><?=$name[$topt]?></h2>
			<div class="action text drop time-tops-filter">
				<span>Hoy</span>
				<ul class="min-dropdown time-box" id="tops<?=$abbr[$topt]?>PopBox-filter" style="display: none;">
					<? for($i=1,$c=count($tt);$i<=$c;$i++){ ?>
					<li><a class="<?=$tt[$i],$abbr[$topt]?>PopList" href="javascript:nTopsTabs('tops<?=$abbr[$topt]?>PopBox','<?=$tt[$i],$abbr[$topt]?>Box', '<?=$tt[$i],$abbr[$topt]?>Pop')" id="<?=$tt[$i],$abbr[$topt]?>Pop"><?=$tt[$i]?></a></li>
					<? } ?>
				</ul>
			</div>
		</div>
		<?php
		for($i=1;$i<=5;$i++) {
			$first = true;
			// echo '<ol class="filterBy cleanlist" id="filterBy'.$tt[$i].$abbr[$topt].'"'.($i == 3 && $topt != '1' ? ' style="display:block;"' : '').($i == 4 && $topt == '1' ? ' style="display:block;"' : '').'>';
			echo '<div class="list new-list" id="',$tt[$i],$abbr[$topt],'Box"',($i == 2 ? '' : ' style="display:none"'),'>';
			if($topt == '1') {
				if($cat != 'novatos') { $tc = "&& u.rank != '0' "; }
				$query = mysql_query("SELECT u.id, u.nick, u.avatar, SUM(po.pnum) AS points FROM users AS u, posts AS p, points AS po WHERE po.post = p.id && po.time > '".$qt[$i]."' && po.time < '".$qm[$i]."' && u.id = p.author ".$tc."GROUP BY u.id ORDER BY points DESC LIMIT 15");
				$c = 0;
				while($user = mysql_fetch_assoc($query)) {
					++$c;
					if($first){
						$ifh = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$user['id']}' && user = '{$currentuser['id']}'"));
						echo '<div class="list-element user-highlight">
							<a href="',URL,'/',$user['nick'],'"><img alt="Avatar de usuario" onerror="error_avatar(this)" src="',AVATAR,'/48/',$user['avatar'],'" width="48" height="48" /></a>
							<div class="highlight-data">
								<div class="clearfix">
									<a href="',URL,'/',$user['nick'],'">',$user['nick'],'</a>
									<span class="value">',$user['points'],'</span>
								</div>
								<div class="follow-buttons">
									<a obj="user" objid="',$user['id'],'" class="btn g not-following"',($ifh ? ' style="display:none"' : ''),'>
										<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
									</a>
									<a class="btn v following"',(!$ifh ? ' style="display:none"' : ''),'>
										<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
									</a>
									<a obj="user" objid="',$user['id'],'" class="btn r unfollowing" style="display:none">
										<div class="btn-text unfollow-text">Dejar de seguir</div>
									</a>
								</div>
							</div>
						</div>';
						$first = false;
					}else{
						echo '<div class="list-element clearfix"><span class="number-list">',$c,'.</span> <a href="',URL,'/'.htmlspecialchars($user['nick']).'/">'.htmlspecialchars($user['nick']).'</a> <span class="value">'.$user['points'].'</span></div>';
					}
				}
			}elseif($topt == '2'){
				$query = mysql_query("SELECT p.id, p.title, c.urlname, SUM(po.pnum) AS points FROM posts AS p, points AS po, categories AS c WHERE p.id = po.post && po.time > '".$qt[$i]."' && po.time < '".$qm[$i]."' && c.id = p.cat ".($cat!='novatos' ? $tc : '')."GROUP BY p.id ORDER BY points DESC LIMIT 15");
				$c = 0;
				while($post = mysql_fetch_assoc($query)) {
					++$c;
					echo '<div class="list-element clearfix"><span class="number-list">'.str_pad($c, 2, '0', STR_PAD_LEFT).'</span> <a href="',URL,'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.htmlspecialchars(mb_substr($post['title'], 0, 35)).'</a> <span>'.$post['points'].'</span></div>';
				}
			}elseif($topt == 3){
				$query = mysql_query("SELECT g.name, g.urlname AS url, COUNT(m.id) AS members FROM groups AS g, group_members AS m WHERE m.group = g.id && m.time >= '".$qt[$i]."' && m.time < '".$qm[$i]."' GROUP BY g.id ORDER BY members DESC LIMIT 15");
				$c = 0;
				while($group = mysql_fetch_assoc($query)) {
					++$c;
					echo '<div class="list-element clearfix"><span class="number-list">'.str_pad($c, 2, '0', STR_PAD_LEFT).'</span> <a href="',URL,'/comunidades/'.$group['url'].'/">'.htmlspecialchars(mb_substr($group['name'], 0, 35)).'</a> <span class="value">'.$group['members'].'</span></div>';
				}
			}else{
				$query = mysql_query("SELECT t.id, t.title, g.urlname AS url, t.points FROM groups AS g LEFT JOIN group_posts AS t ON g.id = t.group WHERE g.id = '".$gid."' && t.time >= '".$qt[$i]."' && t.time < '".$qm[$i]."' GROUP BY t.id ORDER BY t.points DESC LIMIT 15") or die(mysql_error());
				$c = 1;
				while($f = mysql_fetch_assoc($query)) {
					echo '<div class="list-element clearfix"><span class="number-list">'.$c++.'</span> <a href="',URL,'/comunidades/'.$f['url'].'/',$f['id'],'/',url($f['title']),'.html">'.htmlspecialchars(mb_substr($f['title'], 0, 35)).'</a> <span class="value">'.$f['points'].'</span></div>';
				}
			}
			if(!mysql_num_rows($query)){ echo '<div class="emptyData">Nada por aqu&iacute;</div>'; }
			echo '</div>';
		}
        ?>
	</div>
    <?php
} else { // principal -.-
	switch($_GET['fecha']) {
		default:
		case '0':
			$period = '0';
			$qt = '0';
			$qtm = time();
		break;
		break;
		case '1':
			$period = '1';
			$qt = time()-date('G')*3600-date('i')*60-date('s');
			$qtm = time();
		break;
		case '2':
			$period = '2';
			$qt = time()-date('G')*3600-date('i')*60-date('s')-86400;
			$qtm = time()-date('G')*3600-date('i')*60-date('s');
		break;
		case '3':
			$period = '3';
			$qt = time()-date('G')*3600-date('i')*60-date('s')-518400;
			$qtm = time();
		break;
		case '4':
			$period = '4';
			$qt = time()-date('j')*86400-date('G')*3600-date('i')*60-date('s');
			$qtm = time();
		break;
		case '5':
			$period = '5';
			$qt = time()-date('j')*86400-date('G')*3600-date('i')*60-date('s')-86400*(date('t')=='31' ? (date('n') == '3' ? (date('L')=='1' ? 29 : 28) : 30) : 31);
			$qtm = time()-date('j')*86400-date('G')*3600-date('i')*60-date('s');
		break;
        case '6':
            $period = '6';
            $qt = time()-date('G')*3600-date('i')*60-date('s')-date('z')*86400;
            $qtm = time();
	}
	if($currentTop == 'posts' || $currentTop == 'users') {
		$cq = mysql_query("SELECT id, name FROM `categories` WHERE id = '".mysql_clean($_GET['cat'])."'");
	} else {
		$cq = mysql_query("SELECT id, name FROM `group_categories` WHERE sub = '0' && id = '".mysql_clean($_GET['cat'])."'");
	}
	$cat = (mysql_num_rows($cq) ? mysql_clean($_GET['cat']) : 0);
	$catq = ($cat == 0 ? '' : " && c.id = '".$cat."'");
?>
<script type="text/javascript">
$(function(){
	$('.box.filters ul li a.selected').removeAttr('href');
});
</script>
<div id="sidebar">
	<div class="box filters">
		<div class="title clearfix">
			<h2>Filtrar</h2>
		</div>
		<div class="boxy-content">
			<h4>Categor&iacute;a</h4>
			<select onchange="location.href=global_data.url+'/top/<?=$currentTop2;?>/?fecha=<?=$period;?>&cat='+$(this).val()">
				<option value="0">Todas</option>
				<?php
				if($currentTop == 'posts' || $currentTop == 'users') {
					$query = mysql_query("SELECT id, name FROM `categories` ORDER BY id ASC");
				} else {
					$query = mysql_query("SELECT id, name FROM `group_categories` WHERE sub = '0' ORDER BY id ASC");
				}
				while($cc = mysql_fetch_assoc($query)) {
					echo '<option value="'.$cc['id'].'"'.($cc['id']==$cat ? ' selected' : '').'>'.$cc['name'].'</option>';
				}
				?>
			</select>
			<h4>Per&iacute;odo</h4>
			<ul>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=0&cat=<?=$cat;?>"<?=($period==0 ? ' class="selected"' : '');?>>Todos los tiempos</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=1&cat=<?=$cat;?>"<?=($period==1 ? ' class="selected"' : '');?>>Hoy</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=2&cat=<?=$cat;?>"<?=($period==2 ? ' class="selected"' : '');?>>Ayer</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=3&cat=<?=$cat;?>"<?=($period==3 ? ' class="selected"' : '');?>>&Uacute;ltimos 7 d&iacute;as</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=4&cat=<?=$cat;?>"<?=($period==4 ? ' class="selected"' : '');?>>Del mes</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=5&cat=<?=$cat;?>"<?=($period==5 ? ' class="selected"' : '');?>>Mes anterior</a></li>
				<li><a href="<?=URL?>/top/<?=$currentTop2;?>/?fecha=6&cat=<?=$cat;?>"<?=($period==6 ? ' class="selected"' : '');?>>Del a&ntilde;o</a></li>
			</ul>
		</div>
	</div>
</div>
<div id="main-col">
	<div id="full-col" class="clearfix tops">
		<?php
		if($currentTop == 'posts') {
		?>
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top post con m&aacute;s puntos</h2>
				<span class="action">
					<i class="icon points"></i>
				</span>
			</div>
			<div class="boxy-content">
				<div class="list">
					<?php
					$query = mysql_query("SELECT p.id, p.title, c.urlname, SUM(po.pnum) AS points FROM posts AS p, categories AS c, points AS po WHERE p.id = po.post && c.id = p.cat && po.time > '".$qt."' && po.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY points DESC LIMIT 15");
					$i = 0;
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
					while($post = mysql_fetch_assoc($query)) {
						$i++;
						echo '<div class="list-element clearfix">
							<span class="number-list">',$i,'</span>
							<i class="icon ',$post['urlname'],'"></i>
							<a href="',URL,'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
							<span class="value">'.$post['points'].'</span>
						</div>';
					}
					?>
				</div>
			</div>
		</div>

		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top post m&aacute;s favorito</h2>
				<span class="icon-noti favoritos-n"></span>
			</div>
			<div class="boxy-content">
				<div class="list">
				<?php
				$query = mysql_query("SELECT p.id, p.title, c.urlname, COUNT(f.id) AS favs FROM posts AS p, categories AS c, favorites AS f WHERE p.id = f.post && c.id = p.cat && f.time > '".$qt."' && f.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY favs DESC LIMIT 15");
				$i = 0;
				if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
				while($post = mysql_fetch_assoc($query)) {
					$i++;
					echo '<div class="list-element clearfix">
						<span class="number-list">',$i,'</span>
						<i class="icon ',$post['urlname'],'"></i>
						<a href="',URL,'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
						<span class="value">'.$post['favs'].'</span>
					</div>';
				}
				?>
				</div>
			</div>
		</div>
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top post m&aacute;s comentado</h2>
			</div>
			<div class="boxy-content">
				<div class="list">
					<?php
					$query = mysql_query("SELECT p.id, p.title, c.urlname, COUNT(co.id) AS comments FROM posts AS p, categories AS c, comments AS co WHERE p.id = co.post && c.id = p.cat && co.time > '".$qt."' && co.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY comments DESC LIMIT 15");
					$i = 0;
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
					while($post = mysql_fetch_assoc($query)){
						$i++;
						echo '<div class="list-element categoriaPost clearfix '.$post['urlname'].'">
							<span class="number-list">',$i,'</span>
							<i class="icon ',$post['urlname'],'"></i>
							<a href="',URL,'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
							<span class="value">'.$post['comments'].'</span>
						</div>';
					}
					?>	
				</div>
			</div>
		</div>
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top post con m&aacute;s seguidores</h2>
			</div>
			<div class="boxy-content">
				<div class="list">
					<?php
					$query = mysql_query("SELECT p.id, p.title, c.urlname, COUNT(f.id) AS follows FROM posts AS p, categories AS c, follows AS f WHERE f.what = '1' && f.who = p.id && c.id = p.cat && f.time > '".$qt."' && f.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY follows DESC LIMIT 15");
					$i = 0;
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
					while($post = mysql_fetch_assoc($query)) {
						echo '<div class="list-element categoriaPost clearfix '.$post['urlname'].'">
							<span class="number-list">',(++$i),'</span>
							<i class="icon ',$post['urlname'],'"></i>
							<a href="',URL,'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
							<span class="value">'.$post['follows'].'</span>
						</div>';
					}
					?>
				</div>
			</div>
		</div>
	<? } elseif($currentTop == 'groups') { ?>
	<div class="box sticky">
		<div class="title clearfix">
			<h2>Comunidades m&aacute;s populares</h2>
			<span class="icon-noti popular-n"></span>
		</div>
		<div class="boxy-content">
			<div class="list">
			<?php
			$query = mysql_query("SELECT g.name, g.urlname, c.urlname AS cat, COUNT(DISTINCT m.id) AS members FROM groups AS g, group_categories AS c, group_members AS m WHERE g.id = m.group && c.id = g.cat && m.time > '".$qt."' && m.time < '".$qtm."'".$catq." GROUP BY g.id ORDER BY members DESC LIMIT 15");
			if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
			$i = 0;
			while($group = mysql_fetch_assoc($query)) {
				echo '<div class="list-element categoriaCom clearfix '.$group['cat'].'">
					<span class="number-list">',(++$i),'</span>
					<i class="icon ',$group['cat'],'"></i>
					<a class="titletema" href="',URL,'/comunidades/'.$group['urlname'].'">'.mb_substr(htmlspecialchars($group['name']), 0, 35).'</a>
					<span class="value">'.$group['members'].'</span>
				</div>';
			}
			?>
			</div>
		</div>
	</div>
	<div class="box sticky">
			<div class="title clearfix">
				<h2>Comunidades con m&aacute;s temas</h2>
				<span class="icon-noti comunidades-n"></span>
			</div>
			<div class="boxy-content">
				<div class="list">
					<?php
					$query = mysql_query("SELECT g.name, g.urlname, c.urlname AS cat, COUNT(DISTINCT t.id) AS posts FROM groups AS g, group_categories AS c, group_posts AS t WHERE g.id = t.group && c.id = g.cat && t.time > '".$qt."' && t.time < '".$qtm."'".$catq." GROUP BY g.id ORDER BY posts DESC LIMIT 15");
					$i = 0;
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
					while($group = mysql_fetch_assoc($query)) {
						echo '<div class="list-element categoriaCom clearfix '.$group['cat'].'">
							<span class="number-list">',(++$i),'</span>
							<i class="icon ',$group['cat'],'"></i>
							<a class="titletema" href="',URL,'/comunidades/'.$group['urlname'].'">'.mb_substr(mb_substr(htmlspecialchars($group['name']), 0, 35), 0, 35).'</a>
							<span class="value">'.$group['posts'].'</span>
						</div>';
					}
					?>	
				</div>		
			</div>
	</div>

		
			<div class="box sticky">
		<div class="title clearfix">
				<h2>Comunidades con m&aacute;s respuestas</h2>
				<span class="icon-noti comentarios-n-g"></span>
			</div>
			<div class="boxy-content boxb">
				<div class="list">
				<?php
				$query = mysql_query("SELECT g.name, g.urlname, c.urlname AS cat, COUNT(DISTINCT co.id) AS comments FROM groups AS g, group_categories AS c, group_comments AS co WHERE g.id = co.group && c.id = g.cat && co.time > '".$qt."' && co.time < '".$qtm."'".$catq." GROUP BY g.id ORDER BY comments DESC LIMIT 15");
				$i = 0;
				if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
				while($group = mysql_fetch_assoc($query)) {
					echo '<div class="list-element categoriaCom clearfix '.$group['cat'].'">
						<span class="number-list">',(++$i),'</span>
						<i class="icon ',$group['cat'],'"></i>
						<a class="titletema" href="',URL,'/comunidades/'.$group['urlname'].'">'.mb_substr(htmlspecialchars($group['name']), 0, 35).'</a>
						<span class="value">'.$group['comments'].'</span>
					</div>';
				}
				?>	
				</div>
			</div>
		</div>

		
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Comunidades con m&aacute;s seguidores</h2>
				<span class="icon-noti follow-n"></span>
			</div>
			<div class="boxy-content boxb">
				<div class="list">
					<?php
					$query = mysql_query("SELECT g.name, g.urlname, c.urlname AS cat, COUNT(DISTINCT f.id) AS follows FROM groups AS g, group_categories AS c, follows AS f WHERE f.what = '3' && f.who = g.id && c.id = g.cat && f.time > '".$qt."' && f.time < '".$qtm."'".$catq." GROUP BY g.id ORDER BY follows DESC LIMIT 15");
					$i = 0;
					if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
					while($group = mysql_fetch_assoc($query)) {
						echo '<div class="list-element categoriaCom clearfix '.$group['cat'].'">
							<span class="number-list">',(++$i),'</span>
							<i class="icon ',$group['cat'],'"></i>
							<a class="titletema" href="',URL,'/comunidades/'.$group['urlname'].'">'.mb_substr(htmlspecialchars($group['name']), 0, 35).'</a>
							<span class="value">'.$group['follows'].'</span>
						</div>';
					}
					?>
				</div>
			</div>
		</div>
	<?php } elseif($currentTop == 'group_posts') { ?>
	<div class="box sticky">
		<div class="title clearfix">
				<h2>Temas m&aacute;s votados</h2>
				<span class="icon-noti votada-n"></span>
			</div>
			<div class="boxy-content">
					<div class="list">	
						<?php
						$query = mysql_query("SELECT p.id, g.name, p.title, g.urlname, c.urlname AS cat, COUNT(DISTINCT po.id) AS points FROM group_posts AS p, groups AS g, group_categories AS c, group_points AS po WHERE g.id = p.group && c.id = g.cat && p.id = po.post && p.active = '1' && po.time > '".$qt."' && po.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY points DESC LIMIT 15") or die(mysql_error());
						$i = 0;
						if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
						while($post = mysql_fetch_assoc($query)) {
							echo '<div class="list-element categoriaCom clearfix '.$post['cat'].'">
								<span class="number-list">',(++$i),'</span>
								<i class="icon ',$post['cat'],'"></i>
								<a class="titletema" href="',URL,'/comunidades/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
								<span class="value">'.$post['points'].'</span>
							</div>';
						}
						?>
						</div>
						</div>
		</div>

		
			<div class="box sticky">
		<div class="title clearfix">
				<h2>Temas m&aacute;s visitados</h2>
				<span class="icon-noti"></span>
			</div>
			<div class="boxy-content">
						<div class="list">
						<?php
						$query = mysql_query("SELECT p.id, g.name, p.title, g.urlname, c.urlname AS cat, COUNT(DISTINCT v.id) AS visits FROM group_posts AS p, groups AS g, group_categories AS c, group_visits AS v WHERE g.id = p.group && c.id = g.cat && p.id = v.post && p.active = '1' &&  v.time > '".$qt."' && v.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY visits DESC LIMIT 15") or die(mysql_error());
						$i = 0;
						if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
						while($post = mysql_fetch_assoc($query)) {
							echo '<div class="list-element categoriaCom clearfix '.$post['cat'].'">
								<span class="number-list">',(++$i),'</span>
								<i class="icon ',$post['cat'],'"></i>
								<a class="titletema" href="',URL,'/comunidades/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
								<span class="value">'.$post['visits'].'</span>
							</div>';
						}
						?>	
						
						</div>
						</div>
		</div>

		
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Temas con m&aacute;s respuestas</h2>
			</div>
			<div class="boxy-content"><div class="list">
				<?php
				$query = mysql_query("SELECT p.id, g.name, p.title, g.urlname, c.urlname AS cat, COUNT(DISTINCT co.id) AS comments FROM group_posts AS p, groups AS g, group_categories AS c, group_comments AS co WHERE g.id = p.group && c.id = g.cat && p.id = co.post && p.active = '1' && co.time > '".$qt."' && co.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY comments DESC LIMIT 15");
				$i = 0;
				if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
				while($post = mysql_fetch_assoc($query)) {
					echo '<div class="list-element categoriaCom clearfix '.$post['cat'].'">
						<span class="number-list">',(++$i),'</span>
							<i class="icon ',$post['cat'],'"></i>
						<a class="titletema" href="',URL,'/comunidades/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
						<span class="value">'.$post['comments'].'</span>
					</div>';
				}
				?>
			</div>
			</div>
		</div>
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Temas con m&aacute;s seguidores</h2>
			</div>
			<div class="boxy-content"><div class="list">
						<?php
						$query = mysql_query("SELECT p.id, g.name, p.title, g.urlname, c.urlname AS cat, COUNT(DISTINCT f.id) AS follows FROM group_posts AS p, groups AS g, group_categories AS c, follows AS f WHERE f.what = '4' && f.who = p.id && p.active = '1' && g.id = p.group && c.id = g.cat && f.time > '".$qt."' && f.time < '".$qtm."'".$catq." GROUP BY p.id ORDER BY follows DESC LIMIT 15");
						//$height4 = mysql_num_rows($query)*22;
						if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
						while($post = mysql_fetch_assoc($query)) {
							echo '<div class="list-element categoriaCom clearfix '.$post['cat'].'">
								<span class="number-list">',(++$i),'</span>
								<i class="icon ',$post['cat'],'"></i>
								<a class="titletema" href="',URL,'/comunidades/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.mb_substr(htmlspecialchars($post['title']), 0, 35).'</a>
								<span class="value">'.$post['follows'].'</span>
							</div>';
						}
						?>	
						
			</div>
			</div>
		</div>
	<?php } else { ?>
		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top Usuario m&aacute;s puntuado</h2>
			</div>
			<div class="boxy-content"><div class="list">
						<?php
						$query = mysql_query("SELECT u.avatar, u.nick, SUM(po.pnum) AS points FROM users AS u, posts AS p, categories AS c, points AS po WHERE u.id = p.author && c.id = p.cat && po.post = p.id && po.time > '".$qt."' && po.time < '".$qtm."'".$catq." GROUP BY u.id ORDER BY points DESC LIMIT 15");
						$i = 0;
						if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
						while($user = mysql_fetch_assoc($query)) {
							echo '<div class="list-element"><span class="number-list">',(++$i),'</span>
					<img align="absmiddle" src="'.AVATAR.'/16/'.$user['avatar'].'" width="16" height="16" />
					<a href="',URL,'/'.mb_substr(htmlspecialchars($user['nick']).'">'.htmlspecialchars($user['nick']), 0, 35).'</a>
					<span class="value">'.$user['points'].'</span>
				</div>';
						}
						?>				
			</div>
			</div>
		</div>

		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top usuario m&aacute;s seguido</h2>
			</div>
			<div class="boxy-content"><div class="list">
				<?php
				$query = mysql_query("SELECT u.avatar, u.nick, COUNT(f.id) AS follows FROM users AS u, follows AS f WHERE f.what = '2' && f.who = u.id && f.time > '".$qt."' && f.time < '".$qtm."'".$catq." GROUP BY u.id ORDER BY follows DESC LIMIT 15")or die(mysql_error());
				$i = 0;
				if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
				while($user = mysql_fetch_assoc($query)) {
					echo '<div class="list-element"><span class="number-list">',(++$i),'</span>
			<img align="absmiddle" src="'.AVATAR.'/16/'.$user['avatar'].'" width="16" height="16" />
			<a href="',URL,'/'.mb_substr(htmlspecialchars($user['nick']).'">'.htmlspecialchars($user['nick']), 0, 35).'</a>
			<span class="value">'.$user['follows'].'</span>
		</div>';
				}
				?>
			</div>
			</div>
		</div>

		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top usuario m&aacute;s posteador</h2>
			</div>
			<div class="boxy-content"><div class="list">
						<?php
						$query = mysql_query("SELECT u.avatar, u.nick, COUNT(p.id) AS posts FROM users AS u, posts AS p, categories AS c WHERE u.id = p.author && c.id = p.cat && p.time > '".$qt."' && p.time < '".$qtm."'".$catq." GROUP BY u.id ORDER BY posts DESC LIMIT 15");
						$i = 0;
						if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
						while($user = mysql_fetch_assoc($query)) {
							echo '<div class="list-element">
							<span class="number-list">',(++$i),'</span>
					<img align="absmiddle" src="'.AVATAR.'/16/'.$user['avatar'].'" width="16" height="16" />
					<a href="',URL,'/'.mb_substr(htmlspecialchars($user['nick']).'">'.htmlspecialchars($user['nick']), 0, 35).'</a>
					<span class="value">'.$user['posts'].'</span>
				</div>';
						}
						?>
			</div>
			</div>
		</div>

		<div class="box sticky">
			<div class="title clearfix">
				<h2>Top usuario m&aacute;s comentador</h2>
			</div>
			<div class="boxy-content"><div class="list">
				<?php
				$query = mysql_query("SELECT u.avatar, u.nick, COUNT(co.id) AS comments FROM users AS u, posts AS p, categories AS c, comments AS co WHERE u.id = co.author && co.time > '".$qt."' && co.time < '".$qtm."' && p.id = co.post && c.id = p.cat".$catq." GROUP BY u.id ORDER BY comments DESC LIMIT 15") or die(mysql_error());
				$i = 0;
				if(!mysql_num_rows($query)) echo '<div class="emptyData">Nada por aqu&iacute;</div>';
				while($user = mysql_fetch_assoc($query)) {
				echo '<div class="list-element">
				<span class="number-list">',(++$i),'</span>
				<img align="absmiddle" src="'.AVATAR.'/16/'.$user['avatar'].'" width="16" height="16" />
				<a href="',URL,'/'.mb_substr(htmlspecialchars($user['nick']).'">'.htmlspecialchars($user['nick']), 0, 35).'</a>
				<span class="value">'.$user['comments'].'</span>
				</div>';
				}
				?>
			</div>
			</div>
		</div>
	<? } ?>
	</div>
</div>
<? } /* MIERDA DE LO DE PRINCIPAL */ ?>