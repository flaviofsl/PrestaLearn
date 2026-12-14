<?php
declare(strict_types=1);
namespace Pslms\Course\Application;
use Pslms\Course\Domain\Course;
use Pslms\Course\Domain\CourseCategory;
use Pslms\Course\Domain\CourseSection;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
/** Queries do modulo: admin, widget do produto, pagina do aluno e categorias. */
final class CourseQueries {
    public function __construct(private readonly CourseRepositoryInterface $courses) {}
    /** GetCourseForAdminQuery */
    public function courseForAdmin(int $shopId,int $courseId): ?Course { return $this->courses->findById($shopId,$courseId); }
    /** ListCoursesForAdminQuery @return Course[] */
    public function listForAdmin(int $shopId): array { return $this->courses->listByShop($shopId); }
    /** GetCourseByProductQuery @return Course[] */
    public function byProduct(int $shopId,int $productId,int $productAttributeId=0): array {
        return $this->courses->coursesByProduct($shopId,$productId,$productAttributeId);
    }
    /** ListCourseCategoriesQuery @return CourseCategory[] */
    public function categories(int $shopId): array { return $this->courses->categories($shopId); }
    /**
     * GetCoursePageQuery: devolve curso e secoes visiveis somente com acesso;
     * sem acesso devolve o motivo, sem vazar secao.
     * @return array{course:?Course,sections:CourseSection[],denyReason:?string}
     */
    public function coursePage(int $shopId,string $slug,?string $denyReason,\DateTimeImmutable $now): array {
        $course=$this->courses->findBySlug($shopId,$slug);
        if ($course===null) { return ['course'=>null,'sections'=>[],'denyReason'=>'course_not_found']; }
        if ($denyReason!==null) { return ['course'=>$course,'sections'=>[],'denyReason'=>$denyReason]; }
        $sections=array_values(array_filter(
            $this->courses->sections($shopId,(int)$course->id,true),
            static fn(CourseSection $s):bool=>$s->isAvailableAt($now)
        ));
        return ['course'=>$course,'sections'=>$sections,'denyReason'=>null];
    }
}
