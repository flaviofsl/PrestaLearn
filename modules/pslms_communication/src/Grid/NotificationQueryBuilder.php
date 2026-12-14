<?php
declare(strict_types=1);
namespace Pslms\Communication\Grid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
final class NotificationQueryBuilder extends AbstractDoctrineQueryBuilder {
    public function __construct(Connection $connection,string $dbPrefix,private readonly DoctrineSearchCriteriaApplicatorInterface $applicator) { parent::__construct($connection,$dbPrefix); }
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->base($searchCriteria)->select('x.id_pslms_notification','x.event_name','x.channel','x.status');
        $this->applicator->applySorting($searchCriteria,$builder)->applyPagination($searchCriteria,$builder);
        return $builder;
    }
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder { return $this->base($searchCriteria)->select('COUNT(x.id_pslms_notification)'); }
    private function base(SearchCriteriaInterface $searchCriteria): QueryBuilder {
        $builder=$this->connection->createQueryBuilder()->from($this->dbPrefix.'pslms_notification','x');
        $filters=$searchCriteria->getFilters();
        if (!empty($filters['event_name'])) { $builder->andWhere('x.event_name LIKE :filter')->setParameter('filter','%'.$filters['event_name'].'%'); }
        return $builder;
    }
}
