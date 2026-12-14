<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Domain;
use Doctrine\DBAL\Connection;
/** Ponte de compatibilidade: le instalacao antiga mdl_* e expoe contagem/curso/usuario sem migrar dado a forca. */
final class MoodleBridgeService {
    public function __construct(private readonly Connection $connection) {}
    public function counts(): array {
        $out=[];
        foreach (['mdl_course','mdl_user','mdl_enrol','mdl_user_enrolments','mdl_course_modules','mdl_grade_items','mdl_quiz'] as $table) {
            try { $out[$table]=(int)$this->connection->fetchOne("SELECT COUNT(*) FROM `{$table}`"); }
            catch (\Doctrine\DBAL\Exception) { $out[$table]=null; }
        }
        return $out;
    }
    public function courses(int $limit=100): array {
        return $this->connection->fetchAllAssociative('SELECT id, category, fullname, shortname, visible, startdate, enddate FROM mdl_course ORDER BY sortorder LIMIT '.max(1,min(500,$limit)));
    }
    public function users(int $limit=100): array {
        return $this->connection->fetchAllAssociative('SELECT id, username, firstname, lastname, email, suspended, deleted FROM mdl_user WHERE deleted=0 ORDER BY id LIMIT '.max(1,min(500,$limit)));
    }
}
