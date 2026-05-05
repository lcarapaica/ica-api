<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 *
 * @method Product|null find($id, $lockMode = null, $lockVersion = null)
 * @method Product|null findOneBy(array $criteria, array $orderBy = null)
 * @method Product[]    findAll()
 * @method Product[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function add(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    //function handling search field and pagination
    public function getSearchQuery($term)
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.deletedAt IS NULL')
            ->orderby('p.id', 'DESC');

        if ($term) {
            $qb->andWhere('p.nombre LIKE :term OR p.category LIKE :Term OR p.brand LIKE :term OR p.model LIKE :term OR p.caracteristics LIKE :term OR p.color LIKE :term OR p.serial LIKE :term or p.quality LIKE :Term or p.location OR p.in_stock LIKE :Term')
                ->setParameter('term', '%' . $term . '%');
        }
        return $qb;
    }
}
