<?php
declare(strict_types=1);
use Pslms\Repository\Domain\PackageExtractor;
use Pslms\Repository\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Repository\Infrastructure\Doctrine\DoctrineFileRepository;
class Pslms_RepositoryPackageModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $packageId=(int)Tools::getValue('id'); $relative=(string)Tools::getValue('path');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineFileRepository($connection);
        $package=$repository->findPackage($shopId,$packageId);
        if ($package===null) { header('HTTP/1.1 404 Not Found'); exit; }
        $file=$repository->findFile($shopId,$package['file_id']);
        if ($file===null) { header('HTTP/1.1 404 Not Found'); exit; }
        $access=new DoctrineAccessChecker($connection);
        if ($access->denyReason($shopId,$file->courseId,$customerId)!==null) { header('HTTP/1.1 403 Forbidden'); exit; }
        try { (new PackageExtractor())->assertSafePath($relative); } catch (Throwable) { header('HTTP/1.1 400 Bad Request'); exit; }
        $root=defined('_PS_ROOT_DIR_')?_PS_ROOT_DIR_:sys_get_temp_dir();
        $base=realpath($root.'/var/pslms_files/'.$package['extracted_path']);
        $path=$base!==false?realpath($base.'/'.$relative):false;
        if ($base===false||$path===false||!str_starts_with($path,$base)||!is_file($path)) { header('HTTP/1.1 404 Not Found'); exit; }
        $extension=strtolower(pathinfo($path,PATHINFO_EXTENSION));
        $mime=match($extension){'html','htm'=>'text/html','css'=>'text/css','js'=>'application/javascript','json'=>'application/json','png'=>'image/png','jpg','jpeg'=>'image/jpeg','gif'=>'image/gif','svg'=>'image/svg+xml','mp3'=>'audio/mpeg','mp4'=>'video/mp4','xml'=>'application/xml',default=>'application/octet-stream'};
        header('Content-Type: '.$mime);
        header('Content-Length: '.filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}
