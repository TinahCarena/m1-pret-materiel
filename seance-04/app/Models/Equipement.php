<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): ?array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $equipement = $stmt->fetch();
        return $equipement ?: null;
    }

    public static function tous(string $recherche = ''): array
    {
        $pdo = Database::connexion();

        if ($recherche !== '') {
            $stmt = $pdo->prepare(
                'SELECT * FROM equipements
                WHERE reference LIKE :recherche
                OR designation LIKE :recherche
                ORDER BY reference'
            );

            $stmt->execute([
                'recherche' => '%' . $recherche . '%'
            ]);

            return $stmt->fetchAll();
        }

        return $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();
    }

    public static function disponibles(): array
    {
        $pdo = Database::connexion();

        return $pdo->query(
            "SELECT * FROM equipements
            WHERE etat = 'Disponible'
            ORDER BY reference"
        )->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $equipement = self::trouver($id);

        return $equipement !== null
            && $equipement['etat'] === 'Disponible';
    }
    
    public static function decompte(): array
    {
        $pdo = Database::connexion();

        $stmt = $pdo->query(
            'SELECT etat, COUNT(*) AS total
            FROM equipements
            GROUP BY etat'
        );

        return $stmt->fetchAll();
    }
}
