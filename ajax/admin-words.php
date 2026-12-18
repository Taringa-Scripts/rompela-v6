<?php
include('../config.php');
include('../functions.php');
if(!isLogged() || !isAllowedTo('words') || !$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if($_GET['sa'] == 'new') {
  if(!$_GET['word']) { die('0Falta la palabra a censurar'); }
  $regex = ($_GET['regex'] ? '1' : '2');
  $word = ($regex == '1' ? '/'.mysql_clean($_GET['word']).'/i' : mysql_clean($_GET['word']));
  if(mysql_num_rows(mysql_query("SELECT id FROM `words` WHERE word = '".$word."' && type = '".$regex."'"))) { die('0Ya esta censurada esta palabra'); }
  mysql_query("INSERT INTO `words` (word, type) VALUES ('".$word."', '".$regex."')");
  die('1');
} elseif($_GET['sa'] == 'edit') {
  if(!$_GET['id'] || !$_GET['word']) { die('Faltan datos'); }
  if(!mysql_num_rows($q=mysql_query("SELECT type FROM `words` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('No existe la palabra'); }
  $r = mysql_fetch_row($q);
  $word = ($r[0] == '1' ? '/'.mysql_clean($_GET['word']).'/i' : mysql_clean($_GET['word']));
  if(mysql_num_rows(mysql_query("SELECT id FROM `words` WHERE word = '".$word."' && type = '".$r[0]."'"))) { die('Ya esta censurada esta palabra'); }
  mysql_query("UPDATE `words` SET word = '".$word."' WHERE id = '".mysql_clean($_GET['id'])."'");
  die('1');
} elseif($_GET['sa'] == 'delete') {
  if(!$_GET['id']) { die('Faltan datos'); }
  if(!mysql_num_rows(mysql_query("SELECT id FROM `words` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('No existe la palabra'); }
  mysql_query("DELETE FROM `words` WHERE id = '".mysql_clean($_GET['id'])."'");
  die('1');
}
?>