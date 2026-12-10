<?php 
	echo "<option>Select Session</option>";
	foreach($sessions_list as $single){
		echo "<option value='" . $single->id . "' >". $single->name . "</option>";
	}
?>