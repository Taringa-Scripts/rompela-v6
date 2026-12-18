<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
?>
<div id="main-col">
	<div id="full-col" class="post-deleted notFound warning">
		<div class="content-splash">
			<div class="warning-header">
				<h1><span class="orange">Oops!</span> lo que estás buscando no está por aquí!</h1>
				<p>Pero no te escapes, aun puedes seguir buscándolo..</p>
			</div>
			<div class="searchFil">
				<div style="margin-bottom: 5px;">
					<div class="tabs404 filterBy filterFull clearfix ui-corner-all">
						<ul class="select-search">
							<li class="here"><a>Posts</a></li>
							<li class=""><a>Comunidades</a></li>
						</ul>
						<div class="clearfix"></div>
					</div>
				</div>
				<div class="boxBox">
					<div class="searchEngine">
						<div style="display: block;" id="PostsSearch">
							<form style="padding:0;margin:0" name="buscador" method="get" action="<?=URL?>/buscar/posts/">
								<input name="q2" size="25" class="searchBar real-shadow rounded searchq" id="search-big" value="" type="text">
								<a role="button" class="btn_search ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" name="q"><span class="ui-button-text">Buscar</span></a>
							</form>
						</div>
						<div id="ComunidadesSearch" style="display: none;">
							<form style="padding:0;margin:0" name="buscador" method="get" action="<?=URL?>/buscar/temas/">
								<input name="q2" size="25" class="searchBar real-shadow rounded searchq" id="search-big" value="" type="text">
								<a role="button" class="btn_search ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" name="q"><span class="ui-button-text">Buscar</span></a>
							</form>
						</div>
						<div class="clearfix"></div>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="clearfix"></div>
			</div>
			<div style="display: block;" id="TopsPosts">
				<div class="box">
					<div class="title clearfix">
						<h2>...o visita el mejor contenido de la semana</h2>
					</div>
					<div class="list">
					<?php
					$t = strtotime('first day of this week 00:00');
					$q = mysql_query("SELECT p.id, p.title, c.urlname FROM posts AS p LEFT JOIN categories AS c ON p.cat = c.id LEFT JOIN points AS po ON po.post = p.id WHERE po.time > '$t' && p.deleted = '0' GROUP BY p.id ORDER BY SUM(po.pnum) DESC LIMIT 30") or die(mysql_error());
					if(!mysql_num_rows($q)) echo '<div class="emptyData">Nada por aqu&iacute;</div>'; else{
						while($f = mysql_fetch_assoc($q)){?>
						<div class="list-element">
							<i class="icon <?=$f['urlname']?>"></i><a href="<?=URL?>/posts/<?=$f['urlname']?>/<?=$f['id']?>/<?=url($f['title'])?>.html" title="<?=htmlspecialchars($f['title'])?>"><?=htmlspecialchars($f['title'])?></a>
						</div>
						<?}
					}
					?>

					</div>
				</div>
			</div>
			<div style="display: none;" id="TopsComunidades" class="hide">
				<div class="box">
					<div class="title clearfix">
						<h2>...o visita el mejor contenido de la semana</h2>
					</div>
					<div class="list">
					<?php
					$q = mysql_query("SELECT t.id, t.title, g.urlname, c.urlname AS cat FROM group_posts AS t LEFT JOIN groups AS g ON t.group = g.id LEFT JOIN group_categories AS c ON g.cat = c.id LEFT JOIN group_points AS po ON po.post = t.id && po.pnum = '1' WHERE po.time > '$t' && t.active = '1' GROUP BY t.id ORDER BY COUNT(po.id) DESC LIMIT 30") or die(mysql_error());
					if(!mysql_num_rows($q)) echo '<div class="emptyData">Nada por aqu&iacute;</div>'; else{
						while($f = mysql_fetch_assoc($q)){?>
						<div class="list-element">
							<i class="icon <?=$f['cat']?>"></i><a href="<?=URL?>/comunidades/<?=$f['urlname']?>/<?=$f['id']?>/<?=url($f['title'])?>.html" title="<?=htmlspecialchars($f['title'])?>"><?=htmlspecialchars($f['title'])?></a>
						</div>
						<?}
					}
					?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="sidebar">
	<img src="<?=IMG?>/404graph.png">
</div>
<script type="text/javascript">
$('.select-search a').click(function(){
	$('.select-search li').removeClass('here');
	$(this).parent('li').addClass('here');
	$('#TopsPosts, #TopsComunidades, #PostsSearch, #ComunidadesSearch').toggle();
});
</script>