<?php 
    require_once "classe/intervenant.php";
    require_once "classe/seminaire.php";
    require_once "classe/conference.php";
    class ConferenceRepository {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }
    public function findAll() {
        $sql = "SELECT 
            c.idConf,
            c.description,
            c.salle,
            c.nbPlaces,
            i.id AS idIntervenant,
            i.nom AS nomIntervenant,
            i.prenom AS prenomIntervenant,
            cr.heure AS horaire,
            s.id AS idSeminaire,
            s.intitule AS intituleSeminaire
        FROM 
            conference c
        JOIN 
            intervenant i ON c.ref_intervenant = i.id
        JOIN 
            creneau cr ON c.idConf = cr.id
        JOIN 
            seminaire s ON c.idSeminaire = s.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $conferences = $stmt->fetchAll(PDO::FETCH_OBJ);
        $lesconfs = [];
        foreach($conferences as $conf){
            $intervenant = new Intervenant($conf->idIntervenant,$conf->nomIntervenant,$conf->prenomIntervenant);
            $seminaire = new Seminaire($conf->idSeminaire,$conf->intituleSeminaire);
            $conference = new Conference($conf->idConf,
            $conf->description,$conf->salle,$conf->nbPlaces,$intervenant,$conf->horaire,$seminaire);
            $lesconfs[] = $conference;
        }
        
        return($lesconfs);
    }
    // Récupérer la liste des séminaires
    public function getSeminaires() {
        $sql = "SELECT id,intitule FROM seminaire";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $seminaires = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $seminaires;
    }
 
    // Récupérer les conférences d’un séminaire donné
    /* OLD
    public function findBySeminaire($seminaire_id) {
        $sql = "SELECT
    c.idConf,
    c.salle,
    c.nbPlaces,
    c.description,
    cr.heure
    FROM seminaire.seminaire   AS s
    JOIN seminaire.creneau     AS cr ON cr.id_1 = s.id
    JOIN seminaire.conference  AS c  ON c.idConf  = cr.id    
    WHERE s.id = ?                                              
    ORDER BY cr.heure;";
     $stmt = $this->conn->prepare($sql);
     $stmt->bindValue(1, $seminaire_id, PDO::PARAM_INT);
     $stmt->execute();
     
     $seminaire = $stmt->fetchAll(PDO::FETCH_OBJ);
        
     return $seminaire;
    }
     OLD*/

    public function findBySeminaire(int $seminaire_id) {
    $sql = "SELECT
        c.idConf,
        c.salle,
        c.nbPlaces,
        c.participants,
        c.creneau AS horaire,
        c.description,
        
        -- Intervenant
        i.id      AS idIntervenant,
        i.nom     AS nomIntervenant,
        i.prenom  AS prenomIntervenant,

        -- Séminaire
        s.id      AS idSeminaire,
        s.intitule AS intituleSeminaire

    FROM conference c
    JOIN intervenant i ON c.ref_intervenant = i.id
    JOIN seminaire s   ON c.idSeminaire   = s.id

    WHERE c.idSeminaire = ?

    ORDER BY c.creneau";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(1, $seminaire_id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    
}

?>