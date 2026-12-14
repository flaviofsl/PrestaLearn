<?php
declare(strict_types=1);
namespace Pslms\Grade\Grid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
final class GradeItemQueryBuilder extends AbstractDoctrineQueryBuilder {
    public function __construct(Connection $connection,string $dbPrefix,private readonly DoctrineSearchCriteriaApplicatorInterface $applicator) { parent::__construct($connection,$dbPrefix); }
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->base($searchCriteria)->select('x.id_pslms_grade_item','x.title','x.source_type');
        $this->applicator->applySorting($searchCriteria,$builder)->applyPagination($searchCriteria,$builder);
        return $builder;
    }
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder { return $this->base($searchCriteria)->select('COUNT(x.id_pslms_grade_item)'); }
    private function base(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->connection->createQueryBuilder()->from($this->dbPrefix.'pslms_grade_item','x');
        $filters=$searchCriteria->getFilters();
        if (!empty($filters['title'])) { $builder->andWhere('x.title LIKE :filter')->setParameter('filter','%'.$filters['title'].'%'); }
        return $builder;
    }
}
