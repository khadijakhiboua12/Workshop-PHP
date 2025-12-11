<!-- 
Challenge 1.1 : Calculateur de Notes
Crée un script qui :

Demande à l'utilisateur de saisir 5 notes (entre 0 et 20) 

Calcule la moyenne

Détermine la note minimale et maximale

Affiche la mention correspondante :

< 10 : Échec

10-12 : Passable

12-14 : Assez bien

14-16 : Bien

16-18 : Très bien

18-20 : Excellent -->
<?php
echo"entez 5 note\n";
 for($i=0;$i<5;$i++){
       $note[$i]=readline("note ".($i+1). ":");
 }
    for($i=0;$i<5;$i++){
    echo"$note[$i]\n";

    }
$min=min($note);
$max=max($note);
$moyenne=array_sum($note)/count($note);
   echo"le min est $min\n";
   echo"le max est $max\n";
   echo"la moyenne est  $moyenne\m";

if($moyenne<10){
     echo"echec";
}elseif($moyenne>=10 && $moyenne<12){
      echo"passable";
}elseif($moyenne>=12 && $moyenne<14){
       echo"assez bien";
}elseif($moyenne>=14 && $moyenne<16){
    echo"bien";
}elseif($moyenne>=16 && $moyenne<18){
     echo"tres bien";
}else{
      echo"execlennet";
}

  

?>