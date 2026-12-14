<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
final class DownloadAuthorizer {
    public function canDownload(FileRecord $file,int $customerId,bool $enrolledOrReviewer,bool $canReview): bool {
        if ($file->scanStatus==='infected') { return false; }
        if ($canReview) { return true; }
        if ($file->context==='assign_submission') {
            return $file->ownerCustomerId!==null && $file->ownerCustomerId===$customerId;
        }
        if ($file->scanStatus==='pending' && $file->ownerCustomerId!==null && $file->ownerCustomerId!==$customerId && $file->context==='general') { return false; }
        return $enrolledOrReviewer;
    }
}
