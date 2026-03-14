<?php
// $seminaires et $conferences sont fournis par le controller
$selectedSeminaireId = isset($_POST['seminaires']) ? (int)$_POST['seminaires'] : null;
$inscriptions = [];
if (isset($_SESSION['user']) && isset($ApiClient)) {
    $inscriptionsData = $ApiClient->getInscriptions($_SESSION['user']);
    if (is_array($inscriptionsData)) {
        foreach ($inscriptionsData as $inscr) {
            $inscrId = is_array($inscr) ? ($inscr['idConf'] ?? null) : ($inscr->idConf ?? null);
            if ($inscrId !== null) {
                $inscriptions[] = $inscrId;
            }
        }
    }
}

echo "<form action='' method='POST'>";
echo "<label for='sem-select'>Sélectionner un séminaire : </label>";
echo "<select name='seminaires' id='sem-select'>";



foreach ($seminaires as $sem) {
    // $sem peut être objet (PDO::FETCH_OBJ) ou tableau associatif : on couvre les deux cas
    $semId       = is_array($sem) ? $sem['id']       : $sem->id;
    $semIntitule = is_array($sem) ? $sem['intitule'] : $sem->intitule;
    $selected    = ($selectedSeminaireId !== null && (int)$semId === $selectedSeminaireId) ? "selected" : "";
    echo "<option value='{$semId}' {$selected}>".htmlspecialchars($semIntitule)."</option>";
}
echo "</select> ";
echo "<input type='submit' value='Chercher'>";
echo "</form>";

// Affichage des conférences si un séminaire a été choisi
if ($selectedSeminaireId !== null) {

    if (empty($conferences)) {
        echo "<p>Aucune conférence trouvée pour ce séminaire.</p>";
    } else {
        echo "<h3>Conférences du séminaire sélectionné</h3>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr>
                <th>Description</th>
                <th>Intervenant</th>
                <th>Salle</th>
                <th>Horaire</th>";
        if (!empty($_SESSION['user'])) {
            echo "<th>Action</th>";
        }
        echo "</tr>";

        foreach ($conferences as $conf) {
            // Couvrir objet / tableau
            $confId       = is_array($conf) ? ($conf['idConf'] ?? $conf['id'] ?? null) : ($conf->idConf ?? $conf->id ?? null);
            $confDesc     = is_array($conf) ? ($conf['description'] ?? '')           : ($conf->description ?? '');
            $confSalle    = is_array($conf) ? ($conf['salle'] ?? '')                  : ($conf->salle ?? '');
            $confHoraire  = is_array($conf) ? ($conf['horaire'] ?? $conf['creneau'] ?? '') : ($conf->horaire ?? $conf->creneau ?? '');


            if (is_array($conf) && isset($conf['intervenant']) && is_array($conf['intervenant'])) {
                $interPrenom = $conf['intervenant']['prenom'] ?? '';
                $interNom    = $conf['intervenant']['nom'] ?? '';
            } elseif (!is_array($conf) && isset($conf->intervenant) && is_object($conf->intervenant)) {
                $interPrenom = $conf->intervenant->prenom ?? '';
                $interNom    = $conf->intervenant->nom ?? '';
            } else {

                $interPrenom = is_array($conf) ? ($conf['prenomIntervenant'] ?? '') : ($conf->prenomIntervenant ?? '');
                $interNom    = is_array($conf) ? ($conf['nomIntervenant'] ?? '')    : ($conf->nomIntervenant ?? '');
            }

            echo "<tr>";
            echo "<td>" . htmlspecialchars($confDesc) . "</td>";
            echo "<td>" . htmlspecialchars(trim($interPrenom . ' ' . $interNom)) . "</td>";
            echo "<td>" . htmlspecialchars($confSalle) . "</td>";
            echo "<td>" . htmlspecialchars($confHoraire) . "</td>";

            if (!empty($_SESSION['user']) && $confId !== null) {
                if (!in_array($confId, $inscriptions)) {
                    echo "<td>
                            <form method='POST' action='index.php?c=conference&a=inscrire'>
                                <input type='hidden' name='id_conference' value='" . htmlspecialchars($confId) . "'>
                                <input type='submit' value=\"S'inscrire\">
                            </form>
                          </td>";
                } else {
                    echo "<td></td>";
                }
            }

            echo "</tr>";
        }
        echo "</table>";
    }
}

//var_dump($conferences);
?>
