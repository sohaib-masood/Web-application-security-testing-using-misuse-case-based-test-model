<?php 
	echo "<option>Select Degree</option>";
	foreach($degree_list as $single_degree){
		echo "<option value='" . $single_degree->degree . "' >". $single_degree->degree . "</option>";
	}
?>