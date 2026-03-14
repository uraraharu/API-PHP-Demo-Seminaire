<?php
require_once __DIR__."/../ApiClient.php";

class ConferenceController {
    
    public function list() {

        //recupere les confs
        $ApiClient = new ApiClient();

        $seminaires = $ApiClient->getSeminaires();
        $conferences = $ApiClient->getConferences();
        $selectedSeminaireId = isset($_POST['seminaires']) ? $_POST['seminaires'] : null;

    // Charger les conferences filtrees par séminaire si un ID est fourni
    if ($selectedSeminaireId !== null) {
        $conferences = $ApiClient->getConferences($selectedSeminaireId);
    } else {
        $conferences = [];
    }
        
        include __DIR__ . '/../views/layout.php'; //afficher les confs dans la vue
    }

    public function inscrire(){
        if (session_status() !== PHP_SESSION_ACTIVE){session_start();}
        include __DIR__ . '/../views/layout.php';

        $api = new ApiClient();
        $inscriptionStatus = $api->inscrire($_SESSION['user'],$_POST['id_conference']);
        echo $inscriptionStatus;

    }
}
?>