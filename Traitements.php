<?php
function valedation($aa,$bb){
    $k=0;
    if($aa=="dev101" && $bb=2005){
        $k=1;
        
    };
    
        return $k;
};

function Enregestch($nom, $prenom, $ville,  $namephoto){

    $fp = fopen("students.txt", "a");

    $en = "$nom-$prenom-$ville-$namephoto"; 

    fwrite($fp, $en);
    fwrite($fp, "\r\n");

    fclose($fp);
}

function affeche(){
    echo "<table border='1'>";
    
    echo "<tr>";
    echo "<td>nom</td>";
    echo "<td>prenom</td>";
    echo "<td>ville</td>";
    echo "<td>photo</td>";
    echo "</tr>";

    $fp = fopen("students.txt", "r");

    while(($en = fgets($fp)) !== false){
        $en = trim($en);
        $inf = explode("-", $en);

            echo "<tr>";
            echo "<td>".$inf[0]."</td>";
            echo "<td>".$inf[1]."</td>";
            echo "<td>".$inf[2]."</td>";
            echo "<td><img src='$inf[3]' withe='100'></td>";
            echo "</tr>";

    }

    fclose($fp);

    echo "</table>";
}



?>
