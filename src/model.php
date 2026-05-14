<?php




function getFactures(): array {
    try {
        $conn = new PDO(
            'pgsql:host=' . $GLOBALS['HOST'] . ';dbname=' . $GLOBALS['DBNAME'],
            $GLOBALS['USER'],
            $GLOBALS['PASS']
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }

    $factures = [];
    $sql = "SELECT * FROM listeFacture";
    $stmt = $conn->query($sql);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $client = new Client($row['nom']);
        $facture = new Facture($row['id_facture'], $row['date_facture'], $client);
        $factures[] = $facture;
    }

    $stmt->closeCursor();
    return $factures;
}


function getinfoFactures(int $id_facture): array {
    try {
        $conn = new PDO(
            'pgsql:host=' . $GLOBALS['HOST'] . ';dbname=' . $GLOBALS['DBNAME'],
            $GLOBALS['USER'],
            $GLOBALS['PASS']
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Échec de la connexion : " . $e->getMessage());
    }

    $infos = [];

    $sql = "SELECT * FROM infoFacture WHERE id_facture = $id_facture ORDER BY id_facture";
    $stmt = $conn->query($sql);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Création de l'instance Client
        $clientObj = getinfoNom($row['nom']); 

       
        $idFactureObj = new Facture($row['id_facture'], '', $clientObj);
        $dateFactureObj = new Facture(0, $row['date_facture'], $clientObj);

        // Création de l'objet infoFacture
        $ligne = new infoFacture(
            $idFactureObj,
            $dateFactureObj,
            $clientObj,
            $row['reference'],
            $row['designation'],
            $row['type'],
            $row['quantite'],
            $row['total_ligne_ht']
        );

        $infos[] = $ligne;
    }

    return $infos;
}

function getinfoNom($nomClient) {
    try {
        $conn = new PDO(
            'pgsql:host=' . $GLOBALS['HOST'] . ';dbname=' . $GLOBALS['DBNAME'],
            $GLOBALS['USER'],
            $GLOBALS['PASS']
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Échec de la connexion : " . $e->getMessage());
    }

    // Récupération du client avec toutes les infos
    $sql = "SELECT * FROM Client WHERE nom = :nomClient";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['nomClient' => $nomClient]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        return new Client(
            $row['nom'],
            $row['adresse'],
            $row['cp'],
            $row['ville'],
            $row['tel']
        );
    }


}
