<?php
declare(strict_types=1);
use Pslms\Media\Domain\MediaProgressService;
use Pslms\Media\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Media\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Media\Infrastructure\Doctrine\DoctrineMediaRepository;
class Pslms_MediaProgressModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $mediaId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineMediaRepository($connection);
        $item=$repository->findItem($shopId,$mediaId);
        $access=new DoctrineAccessChecker($connection);
        header('Content-Type: application/json');
        if ($item===null || $access->denyReason($shopId,$item->courseId,$customerId)!==null) {
            http_response_code(403);
            echo json_encode(['error'=>'access_denied']);
            exit;
        }
        $progress=(new MediaProgressService($repository,new DoctrineAuditLogger($connection)))->record(
            $item,$customerId,(float)Tools::getValue('position'),(float)Tools::getValue('duration')
        );
        echo json_encode(['percent'=>$progress->percent,'completed'=>$progress->completed,'position'=>$progress->positionSeconds]);
        exit;
    }
}
