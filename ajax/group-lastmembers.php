<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
if(groupBan($group['id'])) { die('Has sido baneado de esta comunidad'); }
?>
<style type="text/css">
.avatar-list img{
	width: 32px;
	height: 32px;
}

</style>
<ul class="avatar-list clearfix">
<!--<style type="text/css">
.avatarList  {
	margin-bottom: 10px;
}
.avatarList li {
	margin: 2px 1px 2px 2px;
}
.avatarList li img {
	float: left;
	border: 1px solid #CCC;
	padding: 1px;
	background: #FFF;
	width: 16px;
	height: 16px;
	display: block;
}
.avatarList li div.userInfo {
	float: left;
	padding: 4px 0 0 5px;
}
.avatarList li div.userInfo span {
	display: block;
	color: #666
}
</style>-->
	<?php
	$query = mysql_query("SELECT user FROM `group_members` WHERE `group` = '".$group['id']."' ORDER BY time DESC LIMIT 15");
	while($mem = mysql_fetch_array($query)) {
		$u = mysql_fetch_array(mysql_query("SELECT nick, avatar FROM `users` WHERE id = '".$mem['user']."'"));
        $u['nick'] = htmlspecialchars($u['nick']);
        echo '
		<li data-uid="'.$mem['user'].'" class="hovercard">
			<a href="'.URL.'/'.$u['nick'].'"><img onerror="error_avatar(this)" title="'.$u['nick'].'" src="'.AVATAR.'/32/'.$u['avatar'].'"></a>
		</li>';
	}
	?>
</ul>