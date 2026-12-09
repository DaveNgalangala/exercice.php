<?php 
$banaClass = [
    [
        "Nom" => "Ngalangala",
        "Notes" => [20,12,19]
    ],
    [
        "Nom" => "Kamanda",
        "Notes" => [18,15,6]
    ],
    [
        "Nom" => "Furah",
        "Notes" => [19,20,11]
    ]
];
$gmoy = 0 ;

foreach($banaClass as $class ){

    $class['Notes'];
    $sum = array_sum($class['Notes']);
    $moy =  $sum / count($class['Notes']);
  
    echo $class['Nom']."  ". $moy ."\n";
    
    if($gmoy < $moy) $gmoy = $moy;
    
}
    echo $gmoy;
