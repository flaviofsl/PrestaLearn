<?php
declare(strict_types=1);
namespace Pslms\Repository\Grid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
final class RepositoryFileQueryBuilder extends AbstractDoctrineQueryBuilder {
    public function __construct(Connection $connection,string $dbPrefix,private readonly DoctrineSearchCriteriaApplicatorInterface $applicator) { parent::__construct($connection,$dbPrefix); }
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->base($searchCriteria)->select('x.id_pslms_file','x.original_name','x.scan_status');
        $this->applicator->applySorting($searchCriteria,$builder)->applyPagination($searchCriteria,$builder);
        return $builder;
    }
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder { return $this->base($searchCriteria)->select('COUNT(x.id_pslms_file)'); }
    private function base(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->connection->createQueryBuilder()->from($this->dbPrefix.'pslms_file','x');
        $filters=$searchCriteria->getFilters();
        if (!empty($filters['original_name'])) { $builder->andWhere('x.original_name LIKE :filter')->setParameter('filter','%'.$filters['original_name'].'%'); }
        return $builder;
    }
}
