<?php

require_once dirname(__DIR__) ."/core/database.php";
function listerev(){
    connexionDB();
    $sql="SELECT e.id ,e.nom,e.prenom, ev.Devoir1 AS devoir1,ev.Devoir2 AS devoir2,ev.composition AS composition,  

  ROUND(((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) ) / 2 + COALESCE(ev.composition, 0)) / 2,2) AS moyenneEleveV2,
      CASE 
        WHEN ((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) ) / 2 + COALESCE(ev.composition, 0)) / 2 >= 17 THEN  'tres_bien'
        WHEN ((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) ) / 2 + COALESCE(ev.composition, 0)) / 2 >= 14 THEN 'bien'
        WHEN((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) ) / 2 + COALESCE(ev.composition, 0))  / 2 >=12 THEN  'Assez bien'
        ELSE 'Passable'
    END AS appreciation 
  
FROM evaluations ev
INNER JOIN inscriptions i ON i.id=ev.inscription_id
INNER JOIN eleves e ON e.id = i.eleve_id
GROUP BY e.id, e.nom,e.prenom ,ev.Devoir1, ev.Devoir2, ev.composition;";
    $resultats= query($pdo, $sql, false);
    $pdo = null;
    return  $resultats;
}