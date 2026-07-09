<?php

namespace App\Repository;

use App\Entity\Publication;
use App\Entity\Artist;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Publication>
 *
 * @method Publication|null find($id, $lockMode = null, $lockVersion = null)
 * @method Publication|null findOneBy(array $criteria, array $orderBy = null)
 * @method Publication[]    findAll()
 * @method Publication[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PublicationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Publication::class);
    }

    public function countPublications(): array
    {

        $em = $this->getEntityManager();

        $rsm = new \Doctrine\ORM\Query\ResultSetMapping();

        $rsm->addEntityResult(Publication::class, 'p')
            ->addEntityResult(Artist::class, 'a', 'p.artist')
            ->addFieldResult('p', 'id', 'id')
            ->addFIeldResult('p', 'artist', 'artist')
            ->addFIeldResult('p', 'title', 'title')
            ->addFIeldResult('p', 'year', 'year')
            ->addFIeldResult('a', 'id', 'id')
            ->addFieldResult('a', 'name', 'name')
        ;

        $query = $em->createNativeQuery(
            'SELECT a.name AS artist_name, COUNT(*) AS total_publications
            FROM publication p
            JOIN artist a ON p.artist_id = a.id
            GROUP BY p.artist_id;'
            ,
            $rsm
        );

        return $query->getResult();
    }

}
