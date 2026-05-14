<?php
class Client {
    private string $nom;
    private string $adresse;
    private string $cp;
    private string $ville;
    private string $tel;

    public function __construct(
        string $nom,
        string $adresse = '',
        string $cp = '',
        string $ville = '',
        string $tel = ''
    ) {
        $this->nom = $nom;
        $this->adresse = $adresse;
        $this->cp = $cp;
        $this->ville = $ville;
        $this->tel = $tel;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getAdresse(): string {
        return $this->adresse;
    }

    public function getCp(): string {
        return $this->cp;
    }

    public function getVille(): string {
        return $this->ville;
    }

    public function getTel(): string {
        return $this->tel;
    }
}
?>
