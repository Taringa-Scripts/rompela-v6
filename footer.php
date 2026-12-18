<?php
if(!defined($config['define'])) { die; }
?>
</div>
<? if($_GET['page'] == 'admin'){ ?>
	<div class="wrapper" style="background:#004160;border-radius:0 0 5px 5px;border:1px solid #012C40;width:982px;margin:0 auto;padding:9px">
		<div class="floatL"><a onclick="scrollTo(0, 0)" style="color:white;font-weight:bold;border-bottom:1px dotted #ccc;text-decoration:none">Ir al cielo</a></div>
		<div class="floatR" style="color:white">&copy; <?=$config['script_name']?> - <?=date('Y')?></div>
		<div class="clearBoth clearbeta clearfix"></div>
	</div>
<? } ?>
<div id="footer">
	<div class="wrapper clearfix">
		<div class="last-action clearfix">
		<div id="asd" class="floatL">
			<input type="text" placeholder="Buscar..." class="searchq fast-search">
			<a class="btn_search"></a>
		</div>
		<div class="floatL">
			<a class="pie-hosted" alt="Hosting" title="Hosting"></a>
		</div>
		<div class="floatR">
			<a onclick="scrollTo(0, 0)" class="irCielo"><strong>Ir al cielo</strong></a>
		</div>
		</div>
	</div>
</div>
<div id="footer-links" style="width: 1002px; margin:0 auto;position:relative">
	<ul class="clearfix footer-list">
		<li><a href="<?=URL?>/protocolo/">Protocolo</a></li>
		<li><a href="<?=URL?>/takedown-notice.php">Report Abuse - DMCA</a></li>
		<li><a href="<?=URL?>/terminos-y-condiciones/">Términos y condiciones</a></li>
		<li><a href="<?=URL?>/privacidad-de-datos/">Privacidad de datos</a></li>
	</ul>
</div>
<?php if(!isLogged()){ ?>
<!-- tooltip anonimo -->
<div class="tooltip-anonimo clearfix box-shadow-soft" style="display:none">
	<span class="pointer" style="position:absolute;top:0;right:5px" onclick="$('.tooltip-anonimo').hide();">X</span>
	<span class="pico"></span>
	<p><strong>Se parte de <?=$config['script_name']?></strong></p>
	<p>Esta acci&oacute;n es solo para usuarios de <?=$config['script_name']?></p>
	<a class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" href="<?=URL?>/registro"><span class="ui-button-text">Reg&iacute;strate</span></a>
	<a class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" href="<?=URL?>/login?redirect=<?=urlencode($_SERVER['REQUEST_URI'])?>"><span class="ui-button-text">Identificarme</span></a>
</div>
<? }else{ ?>
<script id="lastmessages_tmpl" type="text/html">
	<% if ( data.length == 0 ) { %>
	<div class="list-element">
		No tienes mensajes? Prueba escribiendo a tus amigos!
	</div>
	<% } else { %>
	<% for (var i = 0, c = data.length; i < c; ++i) { %>
	<div class="list-element msg<% if (data[i].unread) { %> unread<% } %>">
		<a href="<?=URL?>/mensajes/leer/<%= data[i].id %>" class="msg-element"></a>
		<a href="<?=URL?>/<%= data[i].nick %>">
			<img class="msg-avatar <% if(data[i].online){ %>online<% }else{ %>offline<% } %>" src="<%= data[i].avatar %>" />
		</a>
		<div class="info-msg">
			<a class="msg-nick" href="<?=URL?>/<%= data[i].nick %>"><%= data[i].nick %></a><br />
			<a class="asunto" style="overflow:hidden" href="<?=URL?>/mensajes/leer/<%= data[i].id %>"><%= data[i].subject %></a>
		</div>
	</div>
	<% } %>
<% } %>
</script>
<script id="lastfavorites_tmpl" type="text/html">
	<% if ( data.length == 0 ) { %>
		<div class="list-element">
			A&uacute;n no tienes favoritos
		</div>
	<% } else { %>
	<% for ( var i = 0; i < data.length; i++ ) { %>
	<div onClick="goToRef('<%= data[i].url %>'); return false;" class="list-element">
		<i class="icon <%= data[i].categoria %>" title="<%= data[i].categoria_name %>"></i>
		<a href="<%= data[i].url %>"><%= data[i].titulo %></a>
	</div>
	<% } %>
<% } %>
</script>
<!-- shouts -->
<script type="text/html" id="template_attach_image_input">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<div class="add-url clearfix">
		<label>URL</label>
		<form>
			<input class="simple" type="text" name="url" tabindex="601" placeholder="URL de la imagen" autocomplete="off" />
			<input class="simple-btn" type="submit"  tabindex="602" value="Agregar" />
		</form>
	</div>
</script>
<script type="text/html" id="template_attach_video_input">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<div class="add-url clearfix">
		<label>ID</label>
		<form>
			<input class="simple" type="text" name="url" tabindex="601" placeholder="ID del video de YouTube" autocomplete="off" />
			<input class="simple-btn" type="submit" tabindex="602" value="Agregar" />
		</form>
	</div>
</script>
<script type="text/html" id="template_attach_link_input">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<div class="add-url clearfix">
		<label>URL</label>
		<form>
			<input class="simple" type="text" name="url" tabindex="601" placeholder="URL del enlace" autocomplete="off" />
			<input class="simple-btn" type="submit" tabindex="602" value="Agregar" />
		</form>
	</div>
</script>
<script type="text/html" id="template_attach_image_preview">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<img src="<%= url %>" />
</script>
<script type="text/html" id="template_attach_video_preview">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<%= html %>
</script>
<script type="text/html" id="template_attach_link_preview">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<div class="link-data" style="width:auto;">
		<h2 class="floatL"><a class="textlimit" style="display:block; max-width:570px; overflow:hidden;" data-width="570" href="<%= url %>"><%= title %></a></h2>
		<p class="link-desc floatL"><%= description %></p>
		<p class="link-desc floatL"><img class="floatL" src="http://www.google.com/s2/favicons?domain=<%= domain %>" style="width:16px; height:16px; margin-right:2px; vertical-align:middle" /><a class="floatL textlimit" data-width="552" style="color:#006595; display:block; max-width:552px; overflow:hidden;" href="<%= url %>"><%= url %></a></p>
	</div>
</script>
<script type="text/html" id="template_attach_progress">
	<a class="cancel-attach"><i class="icon remove-s"></i></a>
	<div class="my-shout-attach-progressBar"></div>
</script>
<script type="text/html" id="template_attach_error">
	<a class="remove-attach"><i class="icon remove-s"></i></a>
	<div class="my-shout-attach-error"><%= message %></div>
</script>
<script id="action_log_item" type="text/html">
<div class="list-element overflow">
	<i class="icon <%=icon%>" style="margin-right:10px"></i>
	<img src="<%=avatar%>" class="avatar-16 floatL" style="margin-right:8px" />
	<%=text%>
	<span><%=date%></span>
</div>
</script>
<? } ?>
<!-- hovercard template -->
<script id="hovercard" type="text/html">
	<div class="tooltip-c compact clearfix">
		<span class="pick"></span>
		<div class="clearfix data-tip">
			<a href="<?=URL?>/<%= nick_full %>" class="avatar-tip"><img src="<%= avatar %>" width="48" height="48" /></a>
			<div class="user-tip">
				<a class="nick" href="<?=URL?>/<%= nick_full %>"><%= nick %></a>
				<img src="<?=URL?>/img/flags/<%= flag %>.png" title="<%= flag_name %>" /> <%= rango %>
			</div>
		</div>
		<div class="view-more"><a>M&aacute;s informaci&oacute;n</a></div>
	</div>
	<div class="tooltip-c extended clearfix" style="word-wrap:break-word; overflow:hidden">
		<span class="pick"></span>
		<div class="clearfix data-tip">
			<a href="<?=URL?>/<%= nick_full %>" class="avatar-tip"><img width="48" height="48" src="<%= avatar %>" /></a>
			<div class="user-tip">
				<a class="nick" href="<?=URL?>/<%= nick_full %>"><%= nick %></a>
				<img src="<?=URL?>/img/flags/<%= flag %>.png" /> <%= rango %>
			</div>
		</div>
		<div class="more-data">
			<strong><b id="mention-<%= id %>-followers"><%= followers %></b> Seguidores</strong>
			<span><%= nameline %></span>
			<%= bio %>
		</div>
		<div class="view-more">
			<%= followButton %>
		</div>
	</div>
</script>