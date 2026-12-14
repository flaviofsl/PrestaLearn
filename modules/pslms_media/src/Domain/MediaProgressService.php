<?php
declare(strict_types=1);
namespace Pslms\Media\Domain;
use Pslms\Media\Domain\Port\AuditLoggerInterface;
use Pslms\Media\Domain\Port\MediaRepositoryInterface;
final class MediaProgressService {
    public function __construct(
        private readonly MediaRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /**
     * Grava posicao atual e maior posicao alcancada. Percentual usa a maior posicao,
     * para voltar no video nao apagar progresso. Conclui no limiar do item.
     */
    public function record(MediaItem $item,int $customerId,float $positionSeconds,float $durationSeconds): MediaProgress {
        if ($item->id===null) { throw new \DomainException('Media id is required.'); }
        $duration=$durationSeconds>0?$durationSeconds:(float)$item->durationSeconds;
        $position=max(0.0,$positionSeconds);
        if ($duration>0) { $position=min($position,$duration); }
        $existing=$this->repository->findProgress($item->shopId,$item->id,$customerId);
        $maxPosition=max($position,$existing?->maxPositionSeconds??0.0);
        $percent=$duration>0?round(($maxPosition/$duration)*100,4):0.0;
        $completed=($existing?->completed??false)||$percent>=$item->completionPercent;
        $progress=new MediaProgress($item->shopId,$item->id,$item->courseId,$customerId,$position,$maxPosition,$duration,$percent,$completed,$existing?->id);
        $this->repository->saveProgress($progress);
        if ($completed && !($existing?->completed??false)) {
            $this->repository->completeLinkedActivity($item,$customerId);
            $this->audit->log($item->shopId,'customer',$customerId,'media.completed','media',$item->id,['percent'=>$percent]);
        }
        return $progress;
    }
}
