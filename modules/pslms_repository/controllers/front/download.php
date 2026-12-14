<?php
declare(strict_types=1);
use Pslms\Repository\Domain\DownloadAuthorizer;
use Pslms\Repository\Domain\PackageExtractor;
use Pslms\Repository\Domain\RepositoryService;
use Pslms\Repository\Domain\ScormManifestParser;
use Pslms\Repository\Domain\UploadValidator;
use Pslms\Repository\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Repository\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Repository\Infrastructure\Doctrine\DoctrineFileRepository;
class Pslms_RepositoryDownloadModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $fileId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineFileRepository($connection);
        $file=$repository->findFile($shopId,$fileId);
        if ($file===null) { header('HTTP/1.1 404 Not Found'); exit; }
        $access=new DoctrineAccessChecker($connection);
        $canReview=$access->canReview($shopId,$file->courseId,$customerId);
        $enrolled=$access->denyReason($shopId,$file->courseId,$customerId)===null;
        if (!(new DownloadAuthorizer())->canDownload($file,$customerId,$enrolled,$canReview)) { header('HTTP/1.1 403 Forbidden'); exit; }
        $service=new RepositoryService($repository,new UploadValidator(),new PackageExtractor(),new ScormManifestParser(),new DoctrineAuditLogger($connection));
        $path=$service->absolutePath($file);
        if (!is_file($path)) { header('HTTP/1.1 404 Not Found'); exit; }
        header('Content-Type: '.$file->mimeType);
        header('Content-Length: '.filesize($path));
        header('Content-Disposition: attachment; filename="'.addslashes($file->originalName).'"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}
