<?php
session_start();
require('actions/database.php');
//validation du formulaire
if(isset($_POST['validate'])){
    //verifier si l'user a bien complete tous les champs
    if(!empty($_POST['pseudo']) && !empty($_POST['lastname']) && !empty($_POST['firstname']) && !empty($_POST['password'])){
      //les données de l'user
         $user_pseudo = htmlspecialchars($_POST['pseudo']);
         $user_lastname = htmlspecialchars($_POST['lastname']);
         $user_firstname = htmlspecialchars($_POST['firstname']);
         $user_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
          //verifier si l'user existe deja ur le site
         $checkIfUserAlreadyExists = $bdd->prepare('SELECT pseudo FROM users WHERE pseudo = ?');
         $checkIfUserAlreadyExists->execute(array($user_pseudo));

           if($checkIfUserAlreadyExists->rowCount() == 0){
            //inserer l'user dans la base de donnée
                $insertUserOnWebsite = $bdd->prepare('INSERT INTO  users(pseudo, nom, prenom, mdp)VALUE(?,?,?,?)');
                $insertUserOnWebsite->execute(array($user_pseudo, $user_lastname, $user_firstname, $user_password));
                  //recuprer les infos de l'user
                 $getInfosOfThisUserReq = $bdd->prepare('SELECT id, pseudo, nom,prenom FROM users WHERE nom=?&&  prenom=? && pseudo=?');
                 $getInfosOfThisUserReq->execute(array($user_firstname, $user_lastname, $user_pseudo));

                  $usersInfos= $getInfosOfThisUserReq->fetch();
                  //authentifier l'user sur le site et recuperer ses données
                    $_SESSION['auth']=true;
                    $_SESSION['id'] = $usersInfos['id'];
                    $_SESSION['lastname'] = $usersInfos['nom'];
                    $_SESSION['firstname'] = $usersInfos['prenom'];
                    $_SESSION['pseudo'] = $usersInfos['pseudo'];
                      //rediriger l'user vers la page d'acueil
                    header('Location: index.php');
 
           }else{
            $errorMsg= "L'utilisateur existe déjà sur la plateform";
           }

    }else{
        $errorMsg="Veuiller completer tous les champs!";
    }

}