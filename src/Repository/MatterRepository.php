<?php

namespace App\Repository;

use App\Entity\Matter;
use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Matter>
 *
 * @method Matter|null find($id, $lockMode = null, $lockVersion = null)
 * @method Matter|null findOneBy(array $criteria, array $orderBy = null)
 * @method Matter[]    findAll()
 * @method Matter[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MatterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Matter::class);
    }

    public function save(Matter $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Matter $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findBySearch(string $search): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.student', 's')
            ->where('m.name LIKE :search')
            ->orWhere('m.professorName LIKE :search')
            ->orWhere('s.firstName LIKE :search')
            ->orWhere('s.lastName LIKE :search')
            ->orWhere('s.email LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('m.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByStudent(?Student $student): array
    {
        if (!$student) {
            return $this->findAll();
        }

        return $this->createQueryBuilder('m')
            ->where('m.student = :student')
            ->setParameter('student', $student)
            ->orderBy('m.dayOfWeek', 'ASC')
            ->addOrderBy('m.schedule', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByDayOfWeek(string $dayOfWeek): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.dayOfWeek = :dayOfWeek')
            ->setParameter('dayOfWeek', $dayOfWeek)
            ->orderBy('m.schedule', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByFiliere(string $filiere): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.student', 's')
            ->where('s.filiere = :filiere')
            ->setParameter('filiere', $filiere)
            ->orderBy('m.dayOfWeek', 'ASC')
            ->addOrderBy('m.schedule', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUniqueFilieres(): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.student', 's')
            ->select('DISTINCT s.filiere as filiere')
            ->where('s.filiere IS NOT NULL')
            ->andWhere('s.filiere != :empty')
            ->setParameter('empty', '')
            ->orderBy('s.filiere', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Matter[] Returns an array of Matter objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Matter
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
