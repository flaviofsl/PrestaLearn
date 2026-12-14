<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
/** Decisao pura da pagina do curso: papel teacher/manager ou matricula ativa. */
final class CoursePageAccess {
    /** @return ?string null quando permitido; senao o motivo da negacao */
    public static function denyReason(?string $enrolmentStatus,?\DateTimeImmutable $startsAt,?\DateTimeImmutable $endsAt,bool $hasTeachingRole,\DateTimeImmutable $now): ?string {
        if ($hasTeachingRole) { return null; }
        if ($enrolmentStatus===null) { return 'not_enrolled'; }
        if ($enrolmentStatus!=='active') { return 'enrolment_'.$enrolmentStatus; }
        if ($startsAt!==null && $now<$startsAt) { return 'enrolment_not_started'; }
        if ($endsAt!==null && $now>$endsAt) { return 'enrolment_expired'; }
        return null;
    }
}
