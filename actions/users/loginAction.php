<?php
session_start();
require('actions/database.php');
//validation du formulaire
if(isset($_POST['validate'])){
    //verifier si l'user a bien complete tous les champs
    if(!empty($_POST['pseudo']) && !empty($_POST['password'])){
      //les données de l'user
         $user_pseudo = htmlspecialchars($_POST['pseudo']);
         $user_password = htmlspecialchars($_POST['password']);
          //verifier si l'user existe et ou le pseudo est correct
          $checkIfUserExists = $bdd->prepare('SELECT * FROM users WHERE pseudo=?');
          $checkIfUserExists->execute(array($user_pseudo));

          if($checkIfUserExists->rowCount()>0){
              //recuperer les données de l'user
              $usersInfos=$checkIfUserExists->fetch();
              //verifier si le mot de passe existe
             if(password_verify($user_password, $usersInfos['mdp'])){
         
                //authentifier l'user sur le site et recuperer ses données
                $_SESSION['auth']=true;
                $_SESSION['id'] = $usersInfos['id'];
                $_SESSION['lastname'] = $usersInfos['nom'];
                $_SESSION['firstname'] = $usersInfos['prenom'];
                $_SESSION['pseudo'] = $usersInfos['pseudo'];
                 //rediriger l'user vers la page d'accueil
                header('Location: index.php');

             }else{
                $errorMsg="Votre mot de passe est incorrect";
             }

          }else{
            $errorMsg="Votre pseudo est incorrecte";
          }
         

    }else{
        $errorMsg="Veuiller completer tous les champs!";
    }

}