<?php
declare(strict_types=1);
namespace Pslms\Activities\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\AssignSubmission;
use Pslms\Activities\Domain\DataEntry;
use Pslms\Activities\Domain\Port\Wave3RepositoryInterface;
use Pslms\Activities\Domain\Wave3Service;
use Pslms\Activities\Domain\WikiPage;
use Pslms\Activities\Domain\WorkshopAssessment;
use Pslms\Activities\Domain\WorkshopSubmission;
final class Wave3ServiceTest extends TestCase {
    public function testAssignWorkshopWikiAndData(): void {
        $repo=new class implements Wave3RepositoryInterface {
            public array $assign=[]; public array $workshop=[]; public array $assessments=[]; public array $wiki=[]; public array $data=[];
            public function saveAssignSubmission(AssignSubmission $s,bool $allowResubmit): int { $this->assign[$s->customerId]=$s; return 1; }
            public function findAssignSubmission(int $s,int $a,int $c): ?AssignSubmission { return $this->assign[$c]??null; }
            public function assignSubmissions(int $s,int $a): array { return array_values($this->assign); }
            public function gradeAssignSubmission(int $s,int $id,float $g,string $f,?int $by): void { foreach($this->assign as $sub){$sub->grade=$g;$sub->feedback=$f;$sub->status='graded';} }
            public function saveWorkshopSubmission(WorkshopSubmission $s): int { $id=count($this->workshop)+1; $this->workshop[$id]=new WorkshopSubmission($s->shopId,$s->activityId,$s->courseId,$s->customerId,$s->title,$s->content,$s->fileUrl,$id); return $id; }
            public function workshopSubmissions(int $s,int $a): array { return array_values($this->workshop); }
            public function findWorkshopSubmission(int $s,int $id): ?WorkshopSubmission { return $this->workshop[$id]??null; }
            public function saveWorkshopAssessment(WorkshopAssessment $a): int { $this->assessments[]=$a; return count($this->assessments); }
            public function workshopAssessments(int $s,int $a): array { return $this->assessments; }
            public function saveWikiPage(WikiPage $p,int $c): int { $this->wiki[$p->title]=$p; return count($this->wiki); }
            public function wikiPages(int $s,int $a): array { return array_values($this->wiki); }
            public function wikiRevisions(int $s,int $p): array { return []; }
            public function saveDataEntry(DataEntry $e): int { $this->data[]=$e; return count($this->data); }
            public function dataEntries(int $s,int $a,bool $onlyApproved=true): array { return $this->data; }
        };
        $service=new Wave3Service($repo);
        $assign=new Activity(1,5,1,'assign','Tarefa','',['intro'=>'Faca','allow_text'=>true,'max_grade'=>10,'due_at'=>'2026-12-31 23:59:00','late_policy'=>'reject'],0,true,'manual',20);
        $service->submitAssignment($assign,10,'Minha entrega','',new \DateTimeImmutable('2026-12-14'));
        $service->gradeAssignment($assign,1,9.5,'Bom',99);
        self::assertSame('graded',$repo->assign[10]->status);
        $workshop=new Activity(1,5,1,'workshop','Workshop','',['intro'=>'Troque','phase'=>'submission','max_grade'=>100],0,true,'manual',21);
        $submissionId=$service->submitWorkshop($workshop,10,'Trabalho','Conteudo','');
        $workshop->content['phase']='assessment';
        $service->assessWorkshop($workshop,$submissionId,11,80,'Legal');
        self::assertCount(1,$repo->assessments);
        $wiki=new Activity(1,5,1,'wiki','Wiki','',['intro'=>'Edite'],0,true,'manual',22);
        $service->editWiki($wiki,10,'Pagina','Texto');
        self::assertArrayHasKey('Pagina',$repo->wiki);
        $data=new Activity(1,5,1,'data','Banco','',['fields'=>[['name'=>'title','label'=>'Titulo','type'=>'text','required'=>true]],'require_approval'=>true],0,true,'manual',23);
        $service->addDataEntry($data,10,['title'=>'Registro']);
        self::assertFalse($repo->data[0]->approved);
    }
}
