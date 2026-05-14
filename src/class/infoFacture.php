<?php

class infoFacture {	
    private Facture $id;     // 
    private Facture $date;   // 
    private Client $client;  // 
    private string $ref;
    private string $designation;
    private string $type;
    private int $quantite;
    private float $totalHt;

    public function __construct(
        Facture $id,
        Facture $date,
        Client $client,
        string $ref,
        string $designation,
        string $type,
        int $quantite,
        float $totalHt
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->client = $client;
        $this->ref = $ref;
        $this->designation = $designation;
        $this->type = $type;
        $this->quantite = $quantite;
        $this->totalHt = $totalHt;
    }

    // Getters
    public function getId(): Facture { return $this->id; }
    public function getDate(): Facture { return $this->date; }
    public function getClient(): Client { return $this->client; }
    public function getReference(): string { return $this->ref; }
    public function getDesignation(): string { return $this->designation; }
    public function getType(): string { return $this->type; }
    public function getQuantite(): int { return $this->quantite; }
    public function getTotalHt(): float { return $this->totalHt; }
}
