<?php ob_start(); ?>



<h1>Facture</h1>


<div>
    <strong>Nom :</strong> <?= htmlspecialchars($client->getNom()) ?><br>
    <strong>Adresse :</strong> <?= htmlspecialchars($client->getAdresse()) ?><br>
    <strong>CP :</strong> <?= htmlspecialchars($client->getCp()) ?><br>
    <strong>Ville :</strong> <?= htmlspecialchars($client->getVille()) ?><br>
    <strong>Téléphone :</strong> <?= htmlspecialchars($client->getTel()) ?><br>
</div>


<br>


<table border="1" cellpadding="6">
    <tr>
        <th>ID Facture</th>
        <th>Date</th>
        <th>Référence</th>
        <th>Désignation</th>
        <th>Type</th>
        <th>Quantité</th>
        <th>Total HT</th>
    </tr>

    <?php foreach ($info as $ligne) { ?>
        <tr>
            <td><?= htmlspecialchars($ligne->getId()->getId()) ?></td>
            <td><?= htmlspecialchars($ligne->getDate()->getDate()) ?></td>
            <td><?= htmlspecialchars($ligne->getReference()) ?></td>
            <td><?= htmlspecialchars($ligne->getDesignation()) ?></td>
            <td><?= htmlspecialchars($ligne->getType()) ?></td>
            <td><?= htmlspecialchars($ligne->getQuantite()) ?></td>
            <td><?= htmlspecialchars($ligne->getTotalHt()) ?></td>
        </tr>
    <?php } ?>
</table>

<?php $content = ob_get_clean(); ?>
<?php require("template/layout.php"); ?>
