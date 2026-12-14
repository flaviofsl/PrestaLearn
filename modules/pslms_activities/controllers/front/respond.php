<?php
declare(strict_types=1);
use Pslms\Activities\Domain\CompletionService;
use Pslms\Activities\Domain\Wave2Service;
use Pslms\Activities\Domain\Wave3Service;
use Pslms\Activities\Domain\Wave4Service;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineActivityRepository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave2Repository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave3Repository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave4Repository;
use Pslms\Activities\Infrastructure\Doctrine\RepositoryUploadGateway;
class Pslms_ActivitiesRespondModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    private bool $lastTrackingComplete = false;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug'); $activityId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineActivityRepository($connection);
        $activity=$repository->find($shopId,$activityId);
        $access=new DoctrineAccessChecker($connection);
        if ($activity!==null && $access->denyReason($shopId,$activity->courseId,$customerId)===null) {
            $wave2=new Wave2Service(new DoctrineWave2Repository($connection));
            $wave3=new Wave3Service(new DoctrineWave3Repository($connection),$repository);
            $wave4=new Wave4Service(new DoctrineWave4Repository($connection));
            try {
                $result = match($activity->type) {
                    'choice'=>$wave2->vote($activity,$customerId,(int)Tools::getValue('option_index')),
                    'feedback'=>$wave2->submitFeedback($activity,$customerId,$this->feedbackAnswers($activity->content)),
                    'glossary'=>$wave2->addGlossaryEntry($activity,$customerId,(string)Tools::getValue('term'),(string)Tools::getValue('definition')),
                    'forum'=>$this->forum($wave2,$activity,$customerId),
                    'assign'=>$wave3->submitAssignment($activity,$customerId,(string)Tools::getValue('submission_text'),(string)Tools::getValue('file_url'),null,(new RepositoryUploadGateway($connection))->storeAssignUpload($shopId,$activity->courseId,$customerId,$_FILES['submission_file']??[])),
                    'workshop'=>$this->workshop($wave3,$activity,$customerId,$access),
                    'wiki'=>$wave3->editWiki($activity,$customerId,(string)Tools::getValue('title'),(string)Tools::getValue('content')),
                    'data'=>$wave3->addDataEntry($activity,$customerId,$this->dataValues($activity->content)),
                    'scorm','imscp','h5pactivity','lti','bigbluebuttonbn'=>$wave4->recordTracking($activity,$customerId,$this->trackingEvent()),
                    default=>throw new DomainException('Activity does not accept responses.'),
                };
                $this->lastTrackingComplete = $result === true;
                if (!in_array($activity->type,['scorm','h5pactivity','lti','bigbluebuttonbn'],true) || $this->lastTrackingComplete) {
                    (new CompletionService($repository))->complete($activity,$customerId);
                }
            } catch (Throwable $e) {
                $this->errors[]=$e->getMessage();
                $this->setTemplate('module:pslms_activities/views/templates/front/denied.tpl');
                return;
            }
        }
        Tools::redirect($this->context->link->getModuleLink('pslms_activities','view',['slug'=>$slug,'id'=>$activityId]));
    }
    private function workshop(Wave3Service $wave3,$activity,int $customerId,DoctrineAccessChecker $access): int
    {
        $action=(string)Tools::getValue('workshop_action');
        if ($action==='set_phase') {
            if (!$access->canReview($activity->shopId,$activity->courseId,$customerId)) { throw new DomainException('Only teacher or manager can change workshop phase.'); }
            $wave3->setWorkshopPhase($activity,(string)Tools::getValue('phase'));
            return 0;
        }
        if ($action==='assess') {
            return $wave3->assessWorkshop($activity,(int)Tools::getValue('submission_id'),$customerId,(float)Tools::getValue('grade'),(string)Tools::getValue('feedback'));
        }
        return $wave3->submitWorkshop($activity,$customerId,(string)Tools::getValue('title'),(string)Tools::getValue('content'),(string)Tools::getValue('file_url'));
    }
    private function dataValues(array $content): array
    {
        $values=[];
        foreach (($content['fields']??[]) as $field) { $values[(string)$field['name']]=Tools::getValue('data_'.(string)$field['name']); }
        return $values;
    }
    private function trackingEvent(): array
    {
        $raw=(string)Tools::getValue('event_json');
        $decoded=json_decode($raw,true);
        if (is_array($decoded)) { return $decoded; }
        return [
            'status'=>(string)Tools::getValue('status'),
            'score'=>Tools::getValue('score'),
            'max_score'=>Tools::getValue('max_score'),
            'suspend_data'=>(string)Tools::getValue('suspend_data'),
            'action'=>(string)Tools::getValue('action'),
        ];
    }
    private function feedbackAnswers(array $content): array
    {
        $answers=[];
        foreach (($content['questions']??[]) as $index=>$question) { $answers['q'.$index]=Tools::getValue('q'.$index); }
        return $answers;
    }
    private function forum(Wave2Service $wave2,$activity,int $customerId): int
    {
        $topicId=(int)Tools::getValue('topic_id');
        if ($topicId>0) { return $wave2->replyForum($activity,$topicId,$customerId,(string)Tools::getValue('message')); }
        return $wave2->createForumTopic($activity,$customerId,(string)Tools::getValue('subject'),(string)Tools::getValue('message'));
    }
}
