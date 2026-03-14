<?php
require_once __DIR__."/../ApiClient.php";

class AuthController {


    public function login(){
        $api = new ApiClient();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!empty($email) && !empty($password)) {
            $result = $api->login($email, $password); // retourne un array exemple :  array (size=2)'success' => string 'true' (length=4)'id' => int 4 
            if ($result['success'] === 'true') {
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                }
                session_regenerate_id(true); // supprimer ancienne session id
                $_SESSION['user'] = $result['id'];
                echo 'Connexion réussie.';

            } 
            else {
            echo 'Identifiants invalides.';
            }
        }

        
        include __DIR__ . '/../views/layout.php';
    }


    public function logout(){
        session_unset();
        session_destroy();
        header("Location: index.php");
    }
    
    public function register(){
        $api = new ApiClient();
        if(!empty($_POST['nom']) &&
        !empty($_POST['prenom']) &&
        !empty($_POST['mail']) &&
        !empty($_POST['password']) &&
        !empty($_POST['ville']) &&
        !empty($_POST['profession'])){
            $api->register($_POST['nom'],$_POST['prenom'],$_POST['mail'],$_POST['password'],
            $_POST['ville'],$_POST['profession']);
        }
        include __DIR__ . '/../views/layout.php';

    }

}
?>