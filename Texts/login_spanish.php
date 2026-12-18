<?
if(!defined($config['define'])){ header('Location: '.URL.'/index.php'); }
if(isLogged()){
	header('Location: '.URL.($_GET['redirect'] ? $_GET['redirect'] : '/'));
	die;
}
?>