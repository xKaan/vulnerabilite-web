<?php

namespace App\Repository;

use App\Entity\Atelier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Atelier>
 *
 * @method Atelier|null find($id, $lockMode = null, $lockVersion = null)
 * @method Atelier|null findOneBy(array $criteria, array $orderBy = null)
 * @method Atelier[]    findAll()
 * @method Atelier[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AtelierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Atelier::class);
    }

//    /**
//     * @return Atelier[] Returns an array of Atelier objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Atelier
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function query(string $query) {
        // La recherche est envoyée à la base comme un paramètre lié (:nom, :intervenant),
        // jamais concaténée dans le SQL : elle est toujours traitée comme du texte,
        // donc un ' ou un UNION ne peut plus modifier la requête.
        $sql = "SELECT intervenant, nom, date_debut, date_fin FROM atelier WHERE nom LIKE :nom OR intervenant LIKE :intervenant";

        // Les jokers LIKE (% et _) tapés par l'utilisateur sont cherchés comme de simples caractères
        $motif = '%' . addcslashes($query, '%_\\') . '%';

        $result = $this->getEntityManager()->getConnection()->executeQuery($sql, [
            'nom' => $motif,
            'intervenant' => $motif,
        ]);

        return $result->fetchAllAssociative();
    }
}
