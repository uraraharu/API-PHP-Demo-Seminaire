<?php
class ParticipantRepository {
    private $conn;
    public function __construct($db) {
       $this->conn = $db;
    }
 
    // Inscription à une conférence
    public function inscrire($participant_id, $conference_id) {
        $sql = "INSERT INTO participer VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->BindValue(1, $conference_id);
        $stmt->BindValue(2, $participant_id);
        $stmt->execute();
    }
 
    // Authentification
    public function login($data) {
        $sql = "SELECT id,email,mdp,nom FROM participants WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $email = $data['mail'] ?? null;
        $mdp = $data['password'] ?? null;
        $stmt->bindValue(1, $email, PDO::PARAM_STR);
        $stmt->execute();
        
        $logins = $stmt->fetch(PDO::FETCH_ASSOC);
        if($logins && password_verify($mdp, $logins['mdp'])){ 
            return ['success' => 'true', 'id' => $logins['id']];
        }
        return ['success' => 'false'];
        
    }
 
    // Inscription d'un nouveau participant
    public function register($data) {
    $nom = $data['nom'] ?? null;
    $prenom = $data['prenom'] ?? null;
    $email = $data['mail'] ?? null;
    $mdp = $data['password'] ?? null;
    $ville = $data['ville'] ?? null;
    $profession = $data['profession'];
    var_dump($data);
    
    if (!$nom || !$prenom || !$email || !$mdp || !$ville || !$profession) {
        return false; 
    }
    
    $hashedmdp = password_hash($mdp, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO participants (nom, prenom, email, mdp, ville, profession) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(1, $nom, PDO::PARAM_STR);
    $stmt->bindValue(2, $prenom, PDO::PARAM_STR);
    $stmt->bindValue(3, $email, PDO::PARAM_STR);
    $stmt->bindValue(4, $hashedmdp, PDO::PARAM_STR);
    $stmt->bindValue(5, $ville, PDO::PARAM_STR);
    $stmt->bindValue(6, $profession, PDO::PARAM_STR);

    // Exécution et retour
    return $stmt->execute();
    }
 
    // Récupérer les inscriptions d’un participant
    public function getInscriptions($data) {
        $sql = "SELECT c.idConf, c.salle, c.creneau, c.description  FROM conference c JOIN participer p ON c.idConf = p.idConf WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, $data['participant_id']);
        $stmt->execute();
        $confs = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $confs;

    }

    // Désinscription d'une conférence
    public function desinscrire($participant_id, $conference_id) {
        $sql = "DELETE FROM participer WHERE idConf = ? AND id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->BindValue(1, $conference_id);
        $stmt->BindValue(2, $participant_id);
        return $stmt->execute();
    }
 
}

?>