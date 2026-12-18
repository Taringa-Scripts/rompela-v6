<?
if($_GET['sa'] != 'delete' && $_GET['sa'] != 'reactivate' && $_GET['sa'] != 'stick'){ jerror('R u fkn kidding me?'); }
include('../config.php');
include('../functions.php');
if(!isAllowedTo('massive_delete')){ jerror('fk u bitch'); }
include('../class/posts.php');
$post = new Post();
$ids = explode(',', $_POST['ids']);
foreach($ids as $id){
	if(!$post->exists($id)){
		jerror('El post #'.((int) $id).' no existe');
	}
	$post->$_GET['sa']($id) or jerror('Hubo un error al modificar el post #'.(int) $id);
}
jerror('Posts actualizados', 1);
?>