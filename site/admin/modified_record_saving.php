<?php
//some pseudo code *not tested*
// load and decode json
// check if $_GET
foreach($json as &$record){
	if($record->id == $_GET['id']){
		// match. update records
		$record->name = $_GET['name'];
		$record->password = $_GET['password'];
	}	
}
// encode and save json
// notes
// the & sign on $record is important since it creates a pointer to the data already 
// stored in $json instead of creating a copy of it in memory. 
// note that json_decode creates a standard Object, not a named array which 
// is why im using the object property accessor -> 