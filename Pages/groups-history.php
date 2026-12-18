<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()) {
  	include('./Pages/register.php');
    return;
}
?>
	<h3 style="margin:15px;">Historial de moderación</h3>
    <table class="linksList">
	<thead>
            <tr>
                <th>Comunidad > Tema</th>
                <th>Acci&oacute;n</th>
                <th>Moderador</th>
                <th>Causa</th>
            </tr>
        </thead>
	<tbody>
            <tbody>
            <?php
            $query = mysql_query("SELECT * FROM `groups_history` WHERE type > '3' ORDER BY id DESC LIMIT 20");
            while($h = mysql_fetch_assoc($query)) {
                echo '<tr>
                    <td style="text-align: left;">';
                    if($h['type'] < 8) {
                        if($h['type']%2 == 0) {
                            echo '<span class="titlePost">'.htmlspecialchars($h['title']).'</span>';
                        } else {
                            echo '<a class="titlePost" href="'.htmlspecialchars($h['link']).'">'.htmlspecialchars($h['title']).'</a>';
                        }
                        $g = mysql_fetch_row(mysql_query("SELECT urlname, name FROM `groups` WHERE id = '".$h['group']."'"));
                        echo '<br>En <a href="/comunidades/'.$g[0].'/">'.htmlspecialchars($g[1]).'</a>';
                    } else {
                        if($h['type']%2 == 0) {
                          echo htmlspecialchars($h['title']);
                        } else {
                          echo '<a href="'.htmlspecialchars($h['link']).'">'.htmlspecialchars($h['title']).'</a>';
                        }
                    }
                    echo '</td>
                    <td>
                        <span class="color_'.($h['type']%2==0 ? 'red' : 'green').'">';
                        switch($h['type']) {
                          case '4':
                            echo 'Eliminado';
                          break;
                          case '5':
                            echo 'Reactivado';
                          break;
                          case '6':
                            echo 'Eliminado def.';
                          break;
                          case '7':
                            echo 'Editado';
                          break;
                          case '8':
                            echo 'Eliminada';
                          break;
                          case '9':
                            echo 'Editada';
                          break;
                        }
                        $mod = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$h['mod']."'"));
                        echo '</span>
                    </td>
                    <td>
                    <a href="/perfil/'.$mod[0].'">'.$mod[0].'</a></td>
                    <td>'.(empty($h['reason']) ? '-' : htmlspecialchars($h['reason'])).'</td>
                </tr>';
            }
            ?>
            </tbody>
        </tbody>
    </table>