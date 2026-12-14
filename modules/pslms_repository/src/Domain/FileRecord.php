<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
final class FileRecord {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly ?int $ownerCustomerId,
        public string $context, public string $originalName, public string $storedName,
        public string $mimeType, public int $sizeBytes, public string $sha256,
        public string $scanStatus='pending', public readonly ?int $id=null,
    ) {
        if (!in_array($context,['course_material','assign_submission','scorm_package','h5p_package','general'],true)) { throw new \InvalidArgumentException('Invalid file context.'); }
        if (!in_array($scanStatus,['pending','clean','infected'],true)) { throw new \InvalidArgumentException('Invalid scan status.'); }
    }
}
