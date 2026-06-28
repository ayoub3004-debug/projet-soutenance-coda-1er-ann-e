<?php
$statuts = [
    'en_attente' => ['label' => 'En attente', 'class' => 'badge-warning'],
    'confirmee'  => ['label' => 'Confirmée',  'class' => 'badge-success'],
    'annulee'    => ['label' => 'Annulée',    'class' => 'badge-danger'],
    'terminee'   => ['label' => 'Terminée',   'class' => 'badge-secondary'],
    'paye'       => ['label' => 'Payé',       'class' => 'badge-success'],
    'rembourse'  => ['label' => 'Remboursé',  'class' => 'badge-info'],
];
$s = $statuts[$r['statut']] ?? ['label' => $r['statut'], 'class' => 'badge-secondary'];
echo "<span class='badge {$s['class']}'>{$s['label']}</span>";
?>
