<?php
declare(strict_types=1);
namespace Pslms\Engagement\Domain;
use Pslms\Engagement\Infrastructure\Doctrine\DoctrineEngagementRepository;
final class EngagementService {
    public function __construct(private readonly DoctrineEngagementRepository $repository) {}
    public function createEvent(int $shopId,?int $courseId,?int $customerId,?int $groupId,string $title,string $description,string $type,\DateTimeImmutable $startsAt,?\DateTimeImmutable $endsAt=null): int {
        if (trim($title)==='') { throw new \InvalidArgumentException('Event title is required.'); }
        if ($endsAt!==null&&$endsAt<$startsAt) { throw new \InvalidArgumentException('Event end must be after start.'); }
        return $this->repository->saveEvent($shopId,$courseId,$customerId,$groupId,$title,$description,$type,$startsAt,$endsAt);
    }
    /** Eventos visiveis: curso matriculado, grupo do aluno e evento pessoal. */
    public function upcomingForCustomer(int $shopId,int $customerId,int $days=30): array {
        return $this->repository->upcomingForCustomer($shopId,$customerId,$days);
    }
    public function createGroup(int $shopId,int $courseId,string $title,string $grouping='',string $description=''): int {
        if (trim($title)==='') { throw new \InvalidArgumentException('Group title is required.'); }
        return $this->repository->saveGroup($shopId,$courseId,$title,$grouping,$description);
    }
    public function addGroupMember(int $shopId,int $groupId,int $customerId): void {
        $this->repository->addGroupMember($shopId,$groupId,$customerId);
    }
    public function createBadge(int $shopId,?int $courseId,string $title,string $description,string $criteriaType='manual',string $criteriaValue=''): int {
        if (!in_array($criteriaType,['manual','course_completed','activity_completed','grade_percent'],true)) {
            throw new \InvalidArgumentException('Invalid badge criteria.');
        }
        return $this->repository->saveBadge($shopId,$courseId,$title,$description,$criteriaType,$criteriaValue);
    }
    public function awardBadge(int $shopId,int $badgeId,int $customerId,string $evidence=''): bool {
        return $this->repository->awardBadge($shopId,$badgeId,$customerId,$evidence);
    }
    /** Concede badges automaticos a partir de fato conhecido: conclusao, atividade ou nota. */
    public function awardAutomatic(int $shopId,int $customerId,string $criteriaType,string $criteriaValue): int {
        $count=0;
        foreach ($this->repository->badgesByCriteria($shopId,$criteriaType,$criteriaValue) as $badge) {
            if ($this->repository->awardBadge($shopId,(int)$badge['id_pslms_badge'],$customerId,$criteriaType.':'.$criteriaValue)) { $count++; }
        }
        return $count;
    }
    public function createCompetency(int $shopId,?int $courseId,?int $parentId,string $code,string $title,string $description=''): int {
        if (trim($code)===''||trim($title)==='') { throw new \InvalidArgumentException('Competency code and title are required.'); }
        return $this->repository->saveCompetency($shopId,$courseId,$parentId,$code,$title,$description);
    }
    public function rateCompetency(int $shopId,int $competencyId,int $customerId,string $rating,string $evidence='',?int $actorId=null): void {
        if (!in_array($rating,['not_yet','developing','competent','proficient'],true)) {
            throw new \InvalidArgumentException('Invalid competency rating.');
        }
        $this->repository->rateCompetency($shopId,$competencyId,$customerId,$rating,$evidence,$actorId);
    }
    /** Plano de aprendizagem simples: competencia, avaliacao atual e proxima acao. */
    public function learningPlan(int $shopId,int $customerId,?int $courseId=null): array {
        $plan=[];
        foreach ($this->repository->competencies($shopId,$courseId) as $competency) {
            $rating=$this->repository->rating($shopId,(int)$competency['id_pslms_competency'],$customerId);
            $plan[]=[
                'competency'=>$competency,
                'rating'=>$rating['rating']??'not_yet',
                'next_action'=>match($rating['rating']??'not_yet') {
                    'proficient'=>'Maintain and mentor others.',
                    'competent'=>'Practice in a real project.',
                    'developing'=>'Complete the next activity and ask for feedback.',
                    default=>'Start the linked course activity.',
                },
            ];
        }
        return $plan;
    }
}
