<?php ob_start(); ?>

<h1>Liste des factures</h1>



<table border="1" cellpadding="6">
    <tr>
        <th>ID Facture</th>
        <th>Date</th>
        <th>Client</th>
    </tr>

    <?php foreach ($tabFact as $facture) { ?>
        <tr>
            <td><?= htmlspecialchars($facture->getId()); ?></td>
            <td><?= htmlspecialchars($facture->getDate()); ?></td>
            <td><?= htmlspecialchars($facture->getClient()->getNom()); ?><a href="index2.php?id_facture=<?= $facture->getId(); ?>">details</a>
</td>
        </tr>
    <?php } ?>

</table>

<?php $content = ob_get_clean(); ?>

<?php require "template/layout.php"; ?>
