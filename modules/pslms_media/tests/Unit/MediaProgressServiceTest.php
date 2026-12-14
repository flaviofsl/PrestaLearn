<?php
declare(strict_types=1);
namespace Pslms\Media\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Media\Domain\EmbedUrlBuilder;
use Pslms\Media\Domain\MediaItem;
use Pslms\Media\Domain\MediaProgress;
use Pslms\Media\Domain\MediaProgressService;
use Pslms\Media\Domain\Port\AuditLoggerInterface;
use Pslms\Media\Domain\Port\MediaRepositoryInterface;
final class MediaProgressServiceTest extends TestCase {
    public function testProgressResumeAndCompletion(): void {
        $repo=new class implements MediaRepositoryInterface {
            public ?MediaProgress $saved=null; public bool $activityCompleted=false;
            public function saveItem(MediaItem $i): int { return 1; }
            public function findItem(int $s,int $id): ?MediaItem { return null; }
            public function items(int $s,int $c,bool $v=false): array { return []; }
            public function saveCaption(int $s,int $m,string $l,string $label,string $u): int { return 1; }
            public function captions(int $s,int $m): array { return []; }
            public function saveProgress(MediaProgress $p): void { $this->saved=$p; }
            public function findProgress(int $s,int $m,int $c): ?MediaProgress { return $this->saved; }
            public function progressForCustomer(int $s,int $c,int $cu): array { return []; }
            public function courseIdBySlug(int $s,string $slug): ?int { return 5; }
            public function completeLinkedActivity(MediaItem $i,int $c): void { $this->activityCompleted=true; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new MediaProgressService($repo,$audit);
        $item=new MediaItem(1,5,1,30,'Aula','video','url',null,'https://example.com/aula.mp4','',100,90,true,7);
        $first=$service->record($item,10,50,100);
        self::assertSame(50.0,$first->percent);
        self::assertFalse($first->completed);
        $back=$service->record($item,10,10,100);
        self::assertSame(50.0,$back->percent);
        self::assertSame(10.0,$back->positionSeconds);
        $done=$service->record($item,10,95,100);
        self::assertTrue($done->completed);
        self::assertTrue($repo->activityCompleted);
    }
    public function testEmbedUrls(): void {
        $builder=new EmbedUrlBuilder();
        $youtube=new MediaItem(1,5,0,null,'Y','video','youtube',null,'https://www.youtube.com/watch?v=abc123XYZ');
        self::assertStringContainsString('youtube-nocookie.com/embed/abc123XYZ',$builder->embedUrl($youtube) ?? '');
        $vimeo=new MediaItem(1,5,0,null,'V','video','vimeo',null,'https://vimeo.com/123456');
        self::assertSame('https://player.vimeo.com/video/123456',$builder->embedUrl($vimeo));
    }
}
