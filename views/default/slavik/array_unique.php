<?php 
$routes = array(
	array('url' => '#^$|^\?#', 'view' => 'category'),
	array('url' => '#^$|^\?#', 'view' => 'category')
);

function print_arr($array){
	echo "<pre>" . print_r($array, true) . "</pre>";
}

$array = Array (

	Array (
		'products_id' => '9087' ,
		'products_title' => 'Buzzer iPod Nano 5G'
	),
	Array (
		'products_id' => '9097' ,
		'products_title' => 'iPod 5G'
	),
	Array (
		'products_id' => '907' ,
		'products_title' => 'iPod Nano 5G'
	),
	Array (
		'products_id' => '9087' ,
		'products_title' => 'Buzzer iPod Nano 5G'
	),
	Array (
		'products_id' => '9087' ,
		'products_title' => 'Buzzer iPod Nano 5G'
	)

);

function unique_multidim_array($array, $key) { 
    $temp_array = array(); 
    $i = 0; 
    $key_array = array(); 
    
    foreach($array as $val) { 
        if (!in_array($val[$key], $key_array)) { 
            $key_array[$i] = $val[$key]; 
            $temp_array[$i] = $val; 
        } 
        $i++; 
    } 
    return $temp_array; 
} 

$array = unique_multidim_array($array,'products_id');

echo "<br>";

$array = count($array);

print_arr($array);

?>

