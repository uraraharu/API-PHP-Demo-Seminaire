<?php
header("Content-Type: application/json; charset=UTF-8");
 
require_once "config/database.php";
require_once "repository/conferenceRepository.php";
require_once "repository/participantRepository.php";
 
$database = new Database();
$db = $database->getConnection();
 
$endpoint = $_GET["endpoint"] ?? "";
$method = $_SERVER["REQUEST_METHOD"];

 
switch ($endpoint) {
    case "conferences":
        $repo = new ConferenceRepository($db);
        if($method === 'GET'){
            $confs = $repo->findAll();
            echo json_encode($confs, JSON_PRETTY_PRINT);
        }elseif($method === 'POST'){
            $body = json_decode(file_get_contents("php://input"), true);
            $seminaireId = $body['seminaire_id'] ?? null;
            $confs = $repo->findBySeminaire($seminaireId);
            echo json_encode($confs, JSON_PRETTY_PRINT);
        }
        
        break;
    case "seminaires":
        $repo = new ConferenceRepository($db);
        $sem = $repo->getSeminaires();
        echo json_encode($sem, JSON_PRETTY_PRINT);
        break;

    case "inscription":
        $repo = new ParticipantRepository($db);
        $body = json_decode(file_get_contents("php://input"), true);
        try{$inscr = $repo->inscrire($body['participant_id'],$body['conference_id']);
            $message = "Inscription réussie";
            echo json_encode($message, JSON_PRETTY_PRINT);
        } catch(Exception $ex) {
            $message = $ex;
            echo json_encode($message, JSON_PRETTY_PRINT);

        }
            
        
        break;

    case "desinscription":
        $repo = new ParticipantRepository($db);
        $body = json_decode(file_get_contents("php://input"), true);
        try {
            $repo->desinscrire($body['participant_id'], $body['conference_id']);
            $message = "Désinscription réussie";
            echo json_encode($message, JSON_PRETTY_PRINT);
        } catch (Exception $ex) {
            $message = $ex->getMessage();
            echo json_encode($message, JSON_PRETTY_PRINT);
        }
        break;

    case "login":
        $repo = new ParticipantRepository($db);
        $body = json_decode(file_get_contents("php://input"), true);
        try{
            $login = $repo->login($body);
            echo json_encode($login,JSON_PRETTY_PRINT);
        }
        catch(Exception $ex){
            $message = $ex;
            echo json_encode($message, JSON_PRETTY_PRINT);
        }

        break;
    
    case "register":
        $repo = new ParticipantRepository($db);
        $body = json_decode(file_get_contents("php://input"), true);
        try{$regist = $repo->register(
            $body
            );
            $message = "Enregistré avec succès";
            echo json_encode($message,JSON_PRETTY_PRINT);

        } catch(Exception $ex){
            echo json_encode($ex,JSON_PRETTY_PRINT);
        }
        
        break;

    case "mesinscriptions":
        $repo = new ParticipantRepository($db);
        $body = json_decode(file_get_contents("php://input"), true);
        try{$getinscr = $repo->getInscriptions($body);
            echo json_encode($getinscr, JSON_PRETTY_PRINT);

        }catch(Exception $ex){
            echo json_encode($ex,JSON_PRETTY_PRINT);
        }
        break;
        
}
?>