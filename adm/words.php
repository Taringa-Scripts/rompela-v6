<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('words')) { die; }
?>
<style type="text/css">
#word_table input {
  width: 95%;
  height: 16px;
}
</style>
<div class="filterBy">
	<label>Palabra: <input type="text" id="nw_val" class="search-input ui-corner-all form-input-text box-shadow-soft" name="newword" /></label>
	<label<? if($currentuser['rank'] != '8'){ echo ' style="display:none"'; } ?>>REGEX: <input type="checkbox" name="newregex" id="nw_regex" /></label>
	<input type="button" name="newsubmit" value="Agregar" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.censor.add(this, $('#nw_val'), $('#nw_regex'));" />
</div>
<table class="linksList">
		<thead>
			<tr>
				<th width="540"><a class="here" href="#" onclick="return false;">Palabra</a></th>
                <th width="80"><a class="here" href="#" onclick="return false;">REGEX</a></th>
                <th width="80"><a class="here" href="#" onclick="return false;">Acciones</a></th>
			</tr>
		</thead>
	<tbody>
		<tbody id="word_table">
        <?php
        $query = mysql_query("SELECT * FROM `words` ORDER BY id ASC");
        while($word = mysql_fetch_row($query)) {
          if($word[2] == '1') { $word[1] = substr($word[1], 1, strlen($word[1])-3); }
          echo '<tr>
				<td width="540" class="word_'.$word[0].'">'.htmlspecialchars($word[1]).'</th>
                <td width="80">'.($word[2] == '2' ? 'No' : 'S&iacute;').'</td>
                <td width="80"><a href="#" onclick="admin.censor.edit('.$word[0].', this);return false;">Editar</a><br /><a href="#" onclick="admin.censor.remove('.$word[0].', $(this).parent().parent());return false;">Borrar</a></td>
			</tr>';
        }
        ?>
        </tbody>
    </tbody>
</table>