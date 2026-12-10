<?php 
	echo "<option>Select Program</option>";
	foreach($program_list as $single_program){
		echo "<option value='" . $single_program->id . "' >". $single_program->program_name . "</option>";
	}
?>