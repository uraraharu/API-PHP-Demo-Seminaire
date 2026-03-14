<?php
if (!empty($inscriptions)) {
    echo '<table border="1" cellpadding="6" cellspacing="0">';
    echo '<thead><tr>';
    echo '<th>#</th><th>Salle</th><th>Créneau</th><th>Description</th>';
    echo '</tr></thead>';
    echo '<tbody>';

    foreach ($inscriptions as $i => $inscr) {
        echo '<tr>';
        echo '<td>' . ($i + 1) . '</td>';
        echo '<td>' . $inscr['salle'] . '</td>';
        echo '<td>' . $inscr['creneau'] . '</td>';
        echo '<td>' . $inscr['description'] . '</td>';
        echo '</tr>';
        //var_dump($inscr);
        //var_dump($_SESSION['user']);
    }

    echo '</tbody>';
    echo '</table>';
} else {
    echo '<p>Aucune inscription.</p>';
}
?>