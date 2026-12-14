<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain\Port;
interface ActivityGradeSourceInterface {
    /**
     * @return array<int,array{activity_id:int,course_id:int,type:string,title:string,max_grade:float,customer_id:int,grade:float,feedback:string}>
     */
    public function gradedActivities(int $shopId): array;
}
