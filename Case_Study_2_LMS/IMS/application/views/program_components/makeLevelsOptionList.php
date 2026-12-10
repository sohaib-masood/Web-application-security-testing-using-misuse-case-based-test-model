<?php 
	echo "<option value='0'>Select Level</option>";
	foreach($levels_list as $single_level){
		echo "<option value='" . $single_level->id . "' >". $single_level->program_level_name . "</option>";
	}
?>