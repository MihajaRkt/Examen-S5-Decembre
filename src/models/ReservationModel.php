<?php
namespace src\models;

use Flight;
use PDO;

class ReservationModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getReservations()
    {
        $stmt = $this->db->prepare("select * from reservation");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        return $reservation ?: null;
    }

    public function getFermetures(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_bungalow, debut AS arrivee, fin AS depart FROM fermeture'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findReservationsTermine(string $dateJour, string $email): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, b.nom AS bungalow
         FROM reservation r
         JOIN bungalow b ON b.id = r.id_bungalow
         WHERE r.depart < :date_jour AND r.email = :email
         ORDER BY r.depart DESC, r.id DESC'
        );
        $stmt->execute([':date_jour' => $dateJour, ':email' => $email]);
        return $stmt->fetchAll();
    }

    public function creer(array $reservation): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                 net, taxe, adultes_taxables, nuits_taxables, verse, cree_le)
             VALUES
                (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                 :net, :taxe, :adultes_taxables, :nuits_taxables, :verse, :cree_le)'
        );
        $stmt->execute([
            ':id_bungalow' => $reservation['id_bungalow'],
            ':nom_client' => $reservation['nom_client'],
            ':email' => $reservation['email'],
            ':arrivee' => $reservation['arrivee'],
            ':depart' => $reservation['depart'],
            ':adultes' => $reservation['adultes'],
            ':enfants' => $reservation['enfants'],
            ':net' => $reservation['net'],
            ':taxe' => $reservation['taxe'],
            ':adultes_taxables' => $reservation['adultes_taxables'],
            ':nuits_taxables' => $reservation['nuits_taxables'],
            ':verse' => $reservation['verse'],
            ':cree_le' => $reservation['cree_le'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function annuler(
        int $id,
        string $date,
        int $penalite,
        int $remboursement
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annulee_le
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $stmt->execute([
            ':penalite' => $penalite,
            ':remboursement' => $remboursement,
            ':annulee_le' => $date,
            ':id' => $id,
        ]);
        return $stmt->rowCount() === 1;
    }

}
?>
