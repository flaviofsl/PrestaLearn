<?php
declare(strict_types=1);
namespace Pslms\Identity\Grid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
final class IdentityProfileQueryBuilder extends AbstractDoctrineQueryBuilder {
    public function __construct(Connection $connection,string $dbPrefix,private readonly DoctrineSearchCriteriaApplicatorInterface $applicator) { parent::__construct($connection,$dbPrefix); }
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->base($searchCriteria)->select('x.id_pslms_identity_profile','x.display_name');
        $this->applicator->applySorting($searchCriteria,$builder)->applyPagination($searchCriteria,$builder);
        return $builder;
    }
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder { return $this->base($searchCriteria)->select('COUNT(x.id_pslms_identity_profile)'); }
    private function base(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->connection->createQueryBuilder()->from($this->dbPrefix.'pslms_identity_profile','x');
        $filters=$searchCriteria->getFilters();
        if (!empty($filters['display_name'])) { $builder->andWhere('x.display_name LIKE :filter')->setParameter('filter','%'.$filters['display_name'].'%'); }
        return $builder;
    }
}
