<?php
declare(strict_types=1);
namespace Pslms\Course\Grid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
/** Query builder Doctrine do grid de cursos, parametrizado e com count sem limit/offset. */
final class CourseQueryBuilder extends AbstractDoctrineQueryBuilder {
    public function __construct(Connection $connection,string $dbPrefix,private readonly DoctrineSearchCriteriaApplicatorInterface $applicator) {
        parent::__construct($connection,$dbPrefix);
    }
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->base($searchCriteria)->select('c.id_pslms_course','c.title','c.code','c.visible');
        $this->applicator->applySorting($searchCriteria,$builder)->applyPagination($searchCriteria,$builder);
        return $builder;
    }
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        return $this->base($searchCriteria)->select('COUNT(c.id_pslms_course)');
    }
    private function base(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->connection->createQueryBuilder()->from($this->dbPrefix.'pslms_course','c');
        $filters=$searchCriteria->getFilters();
        if (!empty($filters['title'])) {
            $builder->andWhere('c.title LIKE :title')->setParameter('title','%'.$filters['title'].'%');
        }
        return $builder;
    }
}
