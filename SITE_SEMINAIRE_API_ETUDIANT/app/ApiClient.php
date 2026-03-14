<?php
// Classe à compléter pour communiquer avec l’API REST
class ApiClient {
    private $baseUrl = "http://localhost/API/api.php?endpoint="; // http://api-seminaire/api.php?endpoint=

    
    private function request($endpoint, $method = "GET", $data = null) {
        $url = $this->baseUrl . $endpoint;

        $curl = curl_init();

        
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        
        if ($method !== "GET") {
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);

            
            if (!empty($data)) {
                $jsonData = json_encode($data);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
            }
        }

        
        $response = curl_exec($curl);

        curl_close($curl);
        // Retourner la réponse décodée (json_decode)
        return json_decode($response, true);
    }

    
    public function login($mail, $password) {
        // Appeler $this->request avec l’endpoint "login" et la méthode POST
        $data = ["mail" => $mail,"password" => $password];
        $log = $this->request("login","POST",$data);
        return $log;

    }

    
    public function getConferences($seminaire_id = '') {
        if($seminaire_id !== null && $seminaire_id !== ''){
            $confs = $this->request("conferences","POST",['seminaire_id' => (int)$seminaire_id]);
        } else{
            $confs = $this->request("conferences","GET");
        }
        // Appeler $this->request avec l’endpoint "conferences"
        // Si $seminaire_id est renseigné, l’envoyer en POST
        return $confs;
    }

    
    public function inscrire($participant_id, $conference_id) {
        // Appeler $this->request avec l’endpoint "inscription" et la méthode POST
        $data = [
            "participant_id" => $participant_id,
            "conference_id" => $conference_id
        ];
        $inscr = $this->request("inscription","POST",$data);
        if ($inscr != 'Inscription réussie'){
            $inscr = "Vous etes deja inscrit a cette conférence";
        }
        return $inscr;
    }

    
    public function getInscriptions($participant_id) {
        $data = ["participant_id" => $participant_id];
        $inscr = $this->request("mesinscriptions","POST",$data);
        return $inscr;
    }
    
    
    public function register($nom,$prenom,$mail,$password,$ville,$profession){
        $data = [
            "nom" => $nom,
            "prenom" => $prenom,
            "mail" => $mail,
            "password" => $password,
            "ville" => $ville,
            "profession" => $profession
        ];
        $this->request("register","POST",$data);
    }

    
    public function getSeminaires(){
        $sem = $this->request("seminaires","GET");
        return $sem;
    }

}