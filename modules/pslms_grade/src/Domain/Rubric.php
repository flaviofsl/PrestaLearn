<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
/** Rubrica e guia de correcao: criterio com nivel e ponto, ou comentario com ponto maximo. */
final class Rubric {
    /** @param array<int,array{title:string,levels?:array<int,array{label:string,points:float}>,max_points?:float}> $criteria */
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public string $title,
        public string $kind, public array $criteria, public readonly ?int $id=null,
    ) {
        if (!in_array($kind,['rubric','guide'],true)) { throw new \InvalidArgumentException('Invalid grading form kind.'); }
        if (trim($title)===''||$criteria===[]) { throw new \InvalidArgumentException('Rubric title and criteria are required.'); }
    }
    public function maxPoints(): float {
        $sum=0.0;
        foreach ($this->criteria as $criterion) {
            if ($this->kind==='guide') { $sum+=(float)($criterion['max_points']??0); }
            else { $sum+=max(array_map(fn(array $l):float=>(float)$l['points'],$criterion['levels']??[['points'=>0]])); }
        }
        return $sum;
    }
    /** @param array<int,int|float> $selections indice do nivel na rubrica, ponto no guia */
    public function score(array $selections): array {
        $total=0.0; $detail=[];
        foreach ($this->criteria as $index=>$criterion) {
            if ($this->kind==='guide') {
                $points=max(0.0,min((float)($criterion['max_points']??0),(float)($selections[$index]??0)));
                $detail[]=['criterion'=>$criterion['title'],'points'=>$points];
            } else {
                $level=$criterion['levels'][(int)($selections[$index]??0)]??['label'=>'','points'=>0];
                $points=(float)$level['points'];
                $detail[]=['criterion'=>$criterion['title'],'level'=>$level['label'],'points'=>$points];
            }
            $total+=$points;
        }
        return ['points'=>$total,'max_points'=>$this->maxPoints(),'percent'=>$this->maxPoints()>0?round(($total/$this->maxPoints())*100,4):0.0,'detail'=>$detail];
    }
}
