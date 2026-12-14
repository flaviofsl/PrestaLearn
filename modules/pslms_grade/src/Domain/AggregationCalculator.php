<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
final class AggregationCalculator {
    /**
     * @param GradeItem[] $items
     * @param array<int,Grade> $gradesByItemId
     */
    public function categoryPercent(string $aggregation,array $items,array $gradesByItemId): ?float {
        $rows=[];
        foreach ($items as $item) {
            if ($item->id===null||!isset($gradesByItemId[$item->id])) { continue; }
            $rows[]=['item'=>$item,'grade'=>$gradesByItemId[$item->id]];
        }
        if ($rows===[]) { return null; }
        if ($aggregation==='sum') {
            $gradeSum=0.0; $maxSum=0.0;
            foreach ($rows as $row) { $gradeSum+=$row['grade']->grade; $maxSum+=$row['item']->maxGrade; }
            return $maxSum>0?($gradeSum/$maxSum)*100:null;
        }
        if ($aggregation==='weighted_mean') {
            $weighted=0.0; $weightSum=0.0;
            foreach ($rows as $row) {
                $weight=$row['item']->weight>0?$row['item']->weight:1.0;
                $weighted+=$row['grade']->percent($row['item'])*$weight;
                $weightSum+=$weight;
            }
            return $weightSum>0?$weighted/$weightSum:null;
        }
        $sum=0.0;
        foreach ($rows as $row) { $sum+=$row['grade']->percent($row['item']); }
        return $sum/count($rows);
    }
    /**
     * @param array<int,array{category:GradeCategory,percent:?float}> $categoryPercents
     */
    public function coursePercent(array $categoryPercents): ?float {
        $weighted=0.0; $weightSum=0.0;
        foreach ($categoryPercents as $row) {
            if ($row['percent']===null) { continue; }
            $weight=$row['category']->weight>0?$row['category']->weight:1.0;
            $weighted+=$row['percent']*$weight; $weightSum+=$weight;
        }
        return $weightSum>0?$weighted/$weightSum:null;
    }
    /** @param array<int,array{letter:string,min_percent:float}> $letters */
    public function letterFor(?float $percent,array $letters): ?string {
        if ($percent===null) { return null; }
        usort($letters,fn(array $a,array $b):int=>$b['min_percent']<=>$a['min_percent']);
        foreach ($letters as $letter) { if ($percent>=$letter['min_percent']) { return $letter['letter']; } }
        return null;
    }
}
