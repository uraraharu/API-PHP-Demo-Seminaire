<?php
require_once __DIR__."/../ApiClient.php";


class InscriptionController {
        public function inscriptions() {
            $api = new ApiClient();
            $inscriptions = $api->getInscriptions($_SESSION['user']);
            
            include __DIR__ . '/../views/layout.php';
        }
}
?>