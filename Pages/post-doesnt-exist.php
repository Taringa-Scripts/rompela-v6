<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
?>
<div id="main-col">
	<div class="warning" id="full-col">
		<div class="warning-header">
			<h1><span class="orange">Oops!</span> Este post no existe o fue eliminado</h1>
			<p>Pero no pierdas las esperanzas, no todo está perdido!</p>
    	</div>
		<div class="list">
		<?php
		include 'related-posts.php';
		?>
		</div>
	</div>
</div>
<div id="sidebar">
	<img src="<?=IMG?>/404graph.png">
</div>

