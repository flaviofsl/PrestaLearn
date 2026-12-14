<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
/** Profundidade de atividade: correcao em lote, alocacao, preset, relatorio e anonimato. */
final class ActivityDepthService {
    /** Assign: nota em lote com validacao de faixa. */
    public function bulkGrade(array $submissions,float $maxGrade): array {
        $graded=[];
        foreach ($submissions as $submission) {
            $grade=(float)($submission['grade']??0);
            if ($grade<0||$grade>$maxGrade) { throw new \DomainException('Grade outside range.'); }
            $graded[]=['submission_id'=>(int)$submission['id'],'customer_id'=>(int)$submission['customer_id'],'grade'=>$grade,'feedback'=>(string)($submission['feedback']??'')];
        }
        return $graded;
    }
    /** Workshop: alocacao circular sem autoavaliacao. */
    public function allocateWorkshop(array $customerIds,int $reviewsPerSubmission=2): array {
        $customerIds=array_values(array_unique(array_map('intval',$customerIds)));
        if (count($customerIds)<2) { return []; }
        $allocations=[];
        foreach ($customerIds as $index=>$authorId) {
            $reviewers=[];
            for ($offset=1;$offset<=min($reviewsPerSubmission,count($customerIds)-1);$offset++) {
                $reviewers[]=$customerIds[($index+$offset)%count($customerIds)];
            }
            $allocations[$authorId]=$reviewers;
        }
        return $allocations;
    }
    /** Feedback/choice: relatorio com anonimato opcional. */
    public function responseReport(array $responses,bool $anonymous=false): array {
        $byAnswer=[];
        foreach ($responses as $response) {
            $answer=(string)($response['answer']??'');
            $byAnswer[$answer]=($byAnswer[$answer]??0)+1;
        }
        return [
            'total'=>count($responses),
            'by_answer'=>$byAnswer,
            'respondents'=>$anonymous?[]:array_values(array_unique(array_map(fn(array $r):int=>(int)($r['customer_id']??0),$responses))),
        ];
    }
    /** Data: preset simples e importacao CSV para entrada. */
    public function dataPreset(string $name): array {
        return match($name) {
            'gallery'=>['fields'=>[['name'=>'title','type'=>'text'],['name'=>'image_url','type'=>'url'],['name'=>'description','type'=>'textarea']]],
            'glossary'=>['fields'=>[['name'=>'term','type'=>'text'],['name'=>'definition','type'=>'textarea']]],
            default=>['fields'=>[['name'=>'title','type'=>'text'],['name'=>'description','type'=>'textarea']]],
        };
    }
    public function importDataCsv(string $content): array {
        $lines=array_values(array_filter(array_map('trim',explode("\n",$content))));
        if ($lines===[]) { return []; }
        $header=array_map('trim',str_getcsv(array_shift($lines)));
        $rows=[];
        foreach ($lines as $line) {
            $row=array_combine($header,str_getcsv($line));
            if ($row!==false) { $rows[]=$row; }
        }
        return $rows;
    }
    /** Lesson: proxima pagina por resposta e relatorio de tentativa. */
    public function lessonNextPage(array $pages,int $currentPageId,?string $answer=null): ?int {
        foreach ($pages as $page) {
            if ((int)$page['id']===$currentPageId) {
                if ($answer!==null&&isset($page['jumps'][$answer])) { return (int)$page['jumps'][$answer]; }
                return isset($page['next'])?(int)$page['next']:null;
            }
        }
        return null;
    }
    /** Forum: busca simples e assinatura. */
    public function forumSearch(array $posts,string $query): array {
        $query=mb_strtolower(trim($query));
        if ($query==='') { return $posts; }
        return array_values(array_filter($posts,fn(array $post):bool=>
            str_contains(mb_strtolower((string)($post['subject']??'').' '.(string)($post['body']??'')),$query)
        ));
    }
}
