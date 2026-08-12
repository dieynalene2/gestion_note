  <?php
  require_once dirname(__DIR__)."/models/EvaluationModel.php";
   require_once dirname(__DIR__)."/models/ClasseModel.php";
   require_once dirname(__DIR__)."/models/MatiereModel.php";
   require_once dirname(__DIR__)."/models/PeriodeModel.php";

function afficherNote(){
          $classes = getAllClasse();
          $matieres = getAllMatiere();
          $periodes =  getAllPeriode();
          $resultats =listerev();
    require_once dirname(__DIR__)."/views/note.html.php";
}