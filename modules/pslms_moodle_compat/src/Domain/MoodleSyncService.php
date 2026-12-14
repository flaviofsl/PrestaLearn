<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Domain;
use Doctrine\DBAL\Connection;
/**
 * Liga modulos LMS as tabelas mdl_*: grava curso, usuario, matricula, atividade e nota
 * no schema Moodle como esta, mantendo idempotencia por id externo guardado em idnumber/shortname.
 */
final class MoodleSyncService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function syncCourse(int $pslmsCourseId): int {
        $c=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_course` WHERE id_pslms_course=:id",['id'=>$pslmsCourseId]);
        if (!$c) { throw new \DomainException('Course not found.'); }
        $now=time(); $shortname='pslms-'.$pslmsCourseId;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_course WHERE shortname=:s',['s'=>$shortname]);
        $data=['category'=>0,'sortorder'=>0,'fullname'=>(string)$c['title'],'shortname'=>$shortname,'idnumber'=>(string)$pslmsCourseId,
            'summary'=>(string)($c['summary']??''),'format'=>(string)($c['format']??'topics'),'visible'=>(int)($c['visible']??1),
            'startdate'=>isset($c['start_at'])?strtotime((string)$c['start_at']):$now,'enddate'=>isset($c['end_at'])?strtotime((string)$c['end_at']):0,
            'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_course',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_course',$data);
        return (int)$this->connection->lastInsertId();
    }
    public function syncUser(int $customerId): int {
        $customer=$this->connection->fetchAssociative("SELECT id_customer, firstname, lastname, email FROM `{$this->prefix}customer` WHERE id_customer=:id",['id'=>$customerId]);
        if (!$customer) { throw new \DomainException('Customer not found.'); }
        $now=time(); $username='pslms-'.$customerId;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_user WHERE username=:u',['u'=>$username]);
        $data=['auth'=>'manual','confirmed'=>1,'policyagreed'=>0,'deleted'=>0,'suspended'=>0,'mnethostid'=>1,
            'username'=>$username,'password'=>'','idnumber'=>(string)$customerId,'firstname'=>(string)$customer['firstname'],
            'lastname'=>(string)$customer['lastname'],'email'=>(string)$customer['email'],'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_user',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_user',$data);
        return (int)$this->connection->lastInsertId();
    }
    public function syncEnrolment(int $pslmsEnrolmentId): int {
        $e=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_enrolment` WHERE id_pslms_enrolment=:id",['id'=>$pslmsEnrolmentId]);
        if (!$e) { throw new \DomainException('Enrolment not found.'); }
        $courseId=$this->syncCourse((int)$e['course_id']); $userId=$this->syncUser((int)$e['customer_id']); $now=time();
        $enrolId=$this->connection->fetchOne("SELECT id FROM mdl_enrol WHERE courseid=:c AND enrol='manual'",['c'=>$courseId]);
        if (!$enrolId) {
            $this->connection->insert('mdl_enrol',['enrol'=>'manual','status'=>0,'courseid'=>$courseId,'sortorder'=>0,'timecreated'=>$now,'timemodified'=>$now]);
            $enrolId=(int)$this->connection->lastInsertId();
        }
        $status=($e['status']??'')==='active'?0:1;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_user_enrolments WHERE enrolid=:e AND userid=:u',['e'=>(int)$enrolId,'u'=>$userId]);
        $data=['status'=>$status,'enrolid'=>(int)$enrolId,'userid'=>$userId,
            'timestart'=>isset($e['starts_at'])?strtotime((string)$e['starts_at']):$now,
            'timeend'=>isset($e['ends_at'])&&$e['ends_at']?strtotime((string)$e['ends_at']):2147483647,
            'modifierid'=>0,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_user_enrolments',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_user_enrolments',$data);
        return (int)$this->connection->lastInsertId();
    }
    public function syncAll(int $shopId): array {
        $counts=['courses'=>0,'enrolments'=>0];
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_course FROM `{$this->prefix}pslms_course` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncCourse((int)$id); $counts['courses']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_enrolment FROM `{$this->prefix}pslms_enrolment` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncEnrolment((int)$id); $counts['enrolments']++;
        }
        return $counts;
    }
}
