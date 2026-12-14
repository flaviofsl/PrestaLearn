<?php
declare(strict_types=1);
namespace Pslms\Activities\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\ChoiceResponse;
use Pslms\Activities\Domain\FeedbackResponse;
use Pslms\Activities\Domain\ForumPost;
use Pslms\Activities\Domain\ForumTopic;
use Pslms\Activities\Domain\GlossaryEntry;
use Pslms\Activities\Domain\Port\Wave2RepositoryInterface;
use Pslms\Activities\Domain\Wave2Service;
final class Wave2ServiceTest extends TestCase {
    public function testChoiceFeedbackGlossaryAndForum(): void {
        $repo=new class implements Wave2RepositoryInterface {
            public array $choices=[]; public array $feedback=[]; public array $entries=[]; public array $topics=[]; public array $posts=[];
            public function saveChoiceResponse(ChoiceResponse $r,bool $allowChange): void {
                $key=$r->activityId.'-'.$r->customerId;
                if (isset($this->choices[$key])&&!$allowChange) { throw new \DomainException('already'); }
                $this->choices[$key]=$r;
            }
            public function findChoiceResponse(int $s,int $a,int $c): ?ChoiceResponse { return $this->choices[$a.'-'.$c]??null; }
            public function choiceResults(int $s,int $a): array { return [0=>1]; }
            public function saveFeedbackResponse(FeedbackResponse $r,bool $allowMultiple): void {
                if (!$allowMultiple&&$this->countFeedbackResponses($r->shopId,$r->activityId,$r->customerId)>0) { throw new \DomainException('already'); }
                $this->feedback[]=$r;
            }
            public function countFeedbackResponses(int $s,int $a,int $c): int { return count(array_filter($this->feedback,fn($r)=>$r->activityId===$a&&$r->customerId===$c)); }
            public function saveGlossaryEntry(GlossaryEntry $e): int { $this->entries[]=$e; return count($this->entries); }
            public function glossaryEntries(int $s,int $a,string $search='',bool $onlyApproved=true): array { return $this->entries; }
            public function saveForumTopic(ForumTopic $t,string $m): int { $this->topics[]=$t; $this->posts[]=new ForumPost($t->shopId,$t->activityId,1,$t->customerId,$m); return 1; }
            public function saveForumPost(ForumPost $p): int { $this->posts[]=$p; return count($this->posts); }
            public function forumTopics(int $s,int $a,bool $onlyVisible=true): array { return $this->topics; }
            public function forumPosts(int $s,int $t,bool $onlyVisible=true): array { return $this->posts; }
            public function hideForumTopic(int $s,int $t): void {}
            public function hideForumPost(int $s,int $p): void {}
        };
        $service=new Wave2Service($repo);
        $choice=new Activity(1,5,1,'choice','Enquete','',['question'=>'Qual?','options'=>['A','B']],0,true,'manual',9);
        $service->vote($choice,10,1);
        self::assertSame(1,$repo->choices['9-10']->optionIndex);
        $feedback=new Activity(1,5,1,'feedback','Feedback','',['questions'=>[['label'=>'Nota','type'=>'scale','required'=>true]]],0,true,'manual',10);
        $service->submitFeedback($feedback,10,['q0'=>5]);
        self::assertCount(1,$repo->feedback);
        $glossary=new Activity(1,5,1,'glossary','Glossario','',['allow_student_entries'=>true,'require_approval'=>true],0,true,'manual',11);
        $service->addGlossaryEntry($glossary,10,'Termo','Definicao');
        self::assertFalse($repo->entries[0]->approved);
        $forum=new Activity(1,5,1,'forum','Forum','',['intro'=>'Discuta'],0,true,'manual',12);
        $topicId=$service->createForumTopic($forum,10,'Assunto','Mensagem');
        $service->replyForum($forum,$topicId,11,'Resposta');
        self::assertCount(2,$repo->posts);
    }
}
