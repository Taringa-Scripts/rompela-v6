<?php if(!defined($config['define'])) { header('Location: /index.php'); } ?>
<!DOCTYPE html>
<div id="main-col">
    <div id="full-col">
        <div class="mapa_del_sitio">
            <div class="box_title">
                <div class="box_txt">Home</div>
            </div>
            <div class="box_cuerpo">
                <ul>
                    <li><a href="<?=URL?>/anuncie/">Anuncie en <?=$config['script_sl']?></a></li>
                    <!--<li><a href="">Ayuda y FAQs</a></li>-->
                    <li><a href="<?=URL?>/buscador/">Buscador</a></li>
                    <!--<li><a href="<?=URL?>/tags/">Buscador de tags</a></li>-->
                    <li><a href="<?=URL?>/chat/">Chat</a></li>
                    <li><a href="<?=URL?>/contactenos/">Contacto</a></li>
                    <li><a href="<?=URL?>/denuncia-publica/">Denuncias</a></li>
                    <!--<li><a href="<?=URL?>/enlazanos/">Enlazanos</a></li>
                    <li><a href="<?=URL?>/laboratorio/">Laboratorio</a></li>
                    <li><a href="<?=URL?>/tag-cloud/">Nube de Tags</a></li>
                    <li><a href="<?=URL?>/prensa/">Prensa</a></li>-->
                    <li><a href="<?=URL?>/privacidad-de-datos/">Privacidad de datos</a></li>
                    <li><a href="<?=URL?>/protocolo/">Protocolo</a></li>
                    <li><a href="<?=URL?>/terminos-y-condiciones/">T&#195;&#169;rminos y condiciones</a></li>
                    <li><a href="<?=URL?>/top/">Top</a></li>
                </ul>
            </div>
        </div>
        <div class="mapa_del_sitio">
            <div class="box_title">
                <div class="box_txt">Categor&iacute;as</div>
            </div>

            <div class="box_cuerpo">
                <ul>
					<?php
					$q = mysql_query('SELECT name, urlname FROM categories ORDER BY name ASC');
					while($r = mysql_fetch_row($q)){?>
                    <li><i class="icon <?=$r[1]?>"></i><a href="<?=URL?>/posts/<?=$r[1]?>/"><?=$r[0]?></a></li>
					<?}?>
                </ul>
            </div>
        </div>
        <div class="mapa_del_sitio">
            <div class="box_title">
                <div class="box_txt">Comunidades</div>
            </div>
            <div class="box_cuerpo">
                <ul>
					<?php
					$q = mysql_query('SELECT name, urlname FROM group_categories WHERE sub = \'0\' ORDER BY name ASC');
					while($r = mysql_fetch_row($q)){?>
                    <li><i class="icon <?=$r[1]?>"></i><a href="<?=URL?>/comunidades/cat/<?=$r[1]?>/"><?=$r[0]?></a></li>
					<?}?>
                </ul>
            </div>
        </div>
    </div>
</div>
<div id="sidebar">
    <div class="mapa_del_sitio">
        <div class="box_title">
            <div class="box_txt">
                <img width="14" border="0" align="absmiddle" heigth="14" src="http://o1.t26.net/images/rss.gif" title="RRS" alt="RSS"> RSS
            </div>
        </div>

        <div class="box_cuerpo">
            <ul>
                <li><a href="http://feeds.feedburner.com/<?=$config['script_name2']?>/ultimos-post">&Uacute;ltimos posts</a></li>
                <li><a href="http://feeds.feedburner.com/<?=$config['script_name2']?>/top-post-semana">Top posts de la semana</a></li>
                <li><a href="http://feeds.feedburner.com/<?=$config['script_name2']?>/usuarios-top-mes">Usuarios top del mes</a></li>
            </ul>
        </div>
    </div>
</div>