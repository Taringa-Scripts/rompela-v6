<?php
if(!defined('admin') || !isAllowedTo('notes')) { die; }
$sel = ' .fake-shout:nth-of-type(odd)';
?>
<style type="text/css">
.box.sticky.admin-main{ background-color: #fff!important; }
#my-shout-body-mi{ width: 560px!important; }
.fake-shout .activity-content{ width: 555px!important; }
.fake-shout .shout-footer{
	width: 595px;
	margin-left: 88px!important;
}
#notes<?=$sel?> a.avatar{
	float: right!important;
	margin-left: 24px;
	margin-right: 0;
}
#notes<?=$sel?> .activity-content{ float: right; }
#notes<?=$sel?> .activity-content .dialog{
	background: url(<?=IMG?>/dialog2.png) no-repeat top left;
	left: 595px;
}
#notes<?=$sel?> .shout-footer{
	margin-left: 0!important;
	margin-right: 88px!important;
	float: right;
}
</style>
<div class="emptyData">Hola <?=bbcode('@'.$currentuser['nick'])?>, aqu&iacute; podr&aacute;s dejar notas que solamente el staff podr&aacute; leer. Recuerda que esto no es un chat.</div>
<form action="javascript:admin.notes.add()" id="anf">
	<div class="shout-box clearfix">
		<a href="<?=URL?>/<?=$currentuser['nick']?>" class="avatar" style="z-index:100"><img src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>"></a>
		<div class="my-shout-textarea-mi clearfix" style="position:relative;">
			<span class="dialog"></span>
			<span class="ui-mention-highlighter"></span>
			<textarea id="my-shout-body-mi" class="body ui-corner-all form-input-text box-shadow-soft autogrow" tabindex="700" placeholder="Escribe una nota..." autocomplete="off" data-size="65000"></textarea>
			<span class="dialog" style="background:url(<?=URL?>/img/dialog.png) no-repeat top left"></span>
		</div>
		<div class="my-shout-content-mi">
			<span class="char-count" data-sizelimit="my-shout-body-mi"></span>
			<ul class="mentionsuggest" style="display: none;"></ul>
			<div class="my-shout-attach clearfix"></div>
			<div class="my-shout-footer clearfix">
				<button class="my-shout-add btn a floatR" type="submit" data-sizelimit="my-shout-body-mi" tabindex="703">A&ntilde;adir nota</button>
			</div>
		</div>
	</div>
</form>
<div id="notes">
<?php
$query = mysql_query("SELECT * FROM `admin_notes` ORDER BY time DESC");
echo '<div class="emptyData',(mysql_num_rows($query) ? ' hide' : ''),'">Nada por aqu&iacute;</div>';
while($note = mysql_fetch_assoc($query)){
	if($note['author'] == '0'){
		echo '<div class="emptyData" style="position:relative"><strong>Atenci&oacute;n:</strong> ',htmlspecialchars($note['message']),'<i class="icon remove-s" style="position:absolute;top:2px;right:2px;" onclick="admin.notes.remove2($(this), ',$note['id'],')"></i></div>';
		continue;
	}
	$r = explode(',', $note['read']);
	$e = explode(',', $note['edit']);
	$author = mysql_fetch_assoc(mysql_query("SELECT id, nick, avatar FROM `users` WHERE id = '".$note['author']."'"));
	if(in_array($currentuser['id'], $r)) {
		list($key) = array_keys($r, $currentuser['id']);
		unset($r[$key]);
		mysql_query("UPDATE `admin_notes` SET `read` = '".implode(',', $r)."' WHERE id = '".$note['id']."'") or die('->'.mysql_error());
	}
	if(in_array($currentuser['id'], $e)) {
		list($key) = array_keys($e, $currentuser['id']);
		unset($e[$key]);
		mysql_query("UPDATE `admin_notes` SET `edit` = '".implode(',', $e)."' WHERE id = '".$note['id']."'");
	}
	echo shout(array('body' => $note['message'], 'id' => $note['id'], 'time' => $note['time']), $author, false, $author['id']);
}
?>
</div>
<script type="text/html" id="new_note_tmpl">
	<div class="activity-element clearfix shout fake-shout" id="div_shout_<%= id %>" style="display:none">
		<a href="<?=URL?>/<?=$currentuser['nick']?>" class="avatar">
			<img src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>">
		</a>
		<div class="activity-content">
			<span class="dialog"></span>
			<div class="activity-header clearfix">
				@<a class="hovercard" href="<?=URL?>/<?=$currentuser['nick']?>" data-uid="<?=$currentuser['id']?>"><?=$currentuser['nick']?></a>
				dijo:
			</div>
			<div class="shout-shout-content clearfix">
				<p><%= message %></p>
			</div>
		</div>
		<div class="clearfix shout-footer">
			<div class="date-icon">
				<i class="shout icon"></i>
				<span class="date">Hace instantes</span>
			</div>
		</div>
	</div>
</script>