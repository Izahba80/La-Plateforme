<?php

require('actions/database.php');
//validate the formular
if(isset($_POST['validate'])){
        //les données de la question
    if(!empty($_POST['title']) && !empty($_POST['description']) &&!empty($_POST['content'])){
          
        $question_title=htmlspecialchars($_POST['title']);
        $question_description=nl2br(htmlspecialchars($_POST['description']));
        $question_content=nl2br(htmlspecialchars($_POST['content']));
        $question_date= date('d/m/y');
        $question_id_author = $_SESSION['id'];
        $question_pseudo_author = $_SESSION['pseudo'];
          
         $insertQuestionOnWebsite = $bdd->prepare('INSERT INTO questions(titre, description, contenu, id_auteur, pseudo_auteur, date_publication)VALUES(?,?,?,?,?,?)');
         $insertQuestionOnWebsite->execute(array($question_title, 
         $question_description, 
         $question_content, 
         $question_id_author, 
         $question_pseudo_author, 
         $question_date 
          )
        );
        $successMsg="Votre question a bien été publiée sur la plateform";
    }else{
        $errorMsg="Veuiller completer tous les champs";
    }
}