<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) //manager is a container for all the info about databases
    {
        parent::__construct($registry, User::class); //performs a handshake between the user class and the manager registry to track the User Class
    }

    public function add(User $entity, bool $flush = false): void //adds an entity to the database User
    {
        $this->getEntityManager()->persist($entity); //gets the persist method from the getentitymanager and sends it $entity

        if ($flush) {
            $this->getEntityManager()->flush(); //if flush true then sends everything currently persisted without waiting for the rest
        }
    }

    public function remove(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    //searches for users of certain age
    public function searchAge(int $age): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.age = :targetAge')
            ->setParameter('targetAge', $age)
            ->getQuery()
            ->getResult();
    }
}
