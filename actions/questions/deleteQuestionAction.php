<?php

session_start();

if(!isset($_SESSION['auth'])){
    header('Location: ../../login.php');
}
require('../database.php');
 
if(isset($_GET['id']) && !empty($_GET['id'])){

         $idOfThequestion=$_GET['id'];

         $checkIfQuestionExists = $bdd->prepare('SELECT id_auteur FROM questions WHERE id = ?');
         $checkIfQuestionExists->execute(array($idOfThequestion));

         if($checkIfQuestionExists->rowCount() > 0){
            
            $questionsInfos=$checkIfQuestionExists->fetch();
            if($questionsInfos['id_auteur']== $_SESSION['id']){

                $deleteThisQuestion=$bdd->prepare('DELETE FROM questions WHERE id=?');
                $deleteThisQuestion->execute(array($idOfThequestion));

                header('Location: ../../my-questions.php');

            }else{
               echo "Attention!!! vous ne pouvez pas supprimer cette question";
            }

         }else{
            echo "Aucune question trouvée";
         }

}else{
    echo "Aucune question correspondante";
}
