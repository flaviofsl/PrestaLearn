<?php
declare(strict_types=1);
use Pslms\Activities\Domain\CompletionService;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineActivityRepository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave2Repository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave3Repository;
use Pslms\Activities\Domain\BigBlueButtonSigner;
use Pslms\Activities\Domain\LtiSigner;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineWave4Repository;
use Pslms\Activities\Infrastructure\Doctrine\RepositoryUploadGateway;
class Pslms_ActivitiesViewModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug'); $activityId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineActivityRepository($connection);
        $activity=$repository->find($shopId,$activityId);
        $access=new DoctrineAccessChecker($connection);
        if ($activity===null || $repository->courseIdBySlug($shopId,$slug)!==$activity->courseId) {
            $this->context->smarty->assign(['pslmsDenyReason'=>'activity_not_found']);
            $this->setTemplate('module:pslms_activities/views/templates/front/denied.tpl'); return;
        }
        $denyReason=$access->denyReason($shopId,$activity->courseId,$customerId);
        if ($denyReason!==null || (!$activity->visible && !$access->canReview($shopId,$activity->courseId,$customerId))) {
            $this->context->smarty->assign(['pslmsDenyReason'=>$denyReason ?? 'activity_hidden']);
            $this->setTemplate('module:pslms_activities/views/templates/front/denied.tpl'); return;
        }
        (new CompletionService($repository))->markViewed($activity,$customerId);
        $completion=$repository->findCompletion($shopId,$activityId,$customerId);
        $wave2=new DoctrineWave2Repository($connection);
        $wave3=new DoctrineWave3Repository($connection);
        $wave4=new DoctrineWave4Repository($connection);
        $packageLaunchUrl=null;
        if (!empty($activity->content['package_id'])) {
            $package=(new RepositoryUploadGateway($connection))->packageLaunch($shopId,(int)$activity->content['package_id']);
            if ($package!==null) { $packageLaunchUrl=$this->context->link->getBaseLink().'meus-cursos/pacote/'.(int)$activity->content['package_id'].'/'.$package['launch_path']; }
        }
        $topics=[]; $postsByTopic=[];
        if ($activity->type==='forum') {
            $topics=$wave2->forumTopics($shopId,$activityId,!$access->canReview($shopId,$activity->courseId,$customerId));
            foreach ($topics as $topic) { $postsByTopic[$topic->id]=$wave2->forumPosts($shopId,$topic->id??0,!$access->canReview($shopId,$activity->courseId,$customerId)); }
        }
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,'pslmsActivity'=>$activity,'pslmsCompletion'=>$completion,
            'pslmsChoiceResponse'=>$activity->type==='choice'?$wave2->findChoiceResponse($shopId,$activityId,$customerId):null,
            'pslmsChoiceResults'=>$activity->type==='choice'?$wave2->choiceResults($shopId,$activityId):[],
            'pslmsGlossaryEntries'=>$activity->type==='glossary'?$wave2->glossaryEntries($shopId,$activityId,(string)Tools::getValue('q'),!$access->canReview($shopId,$activity->courseId,$customerId)):[],
            'pslmsForumTopics'=>$topics,'pslmsForumPosts'=>$postsByTopic,
            'pslmsAssignSubmission'=>$activity->type==='assign'?$wave3->findAssignSubmission($shopId,$activityId,$customerId):null,
            'pslmsWorkshopSubmissions'=>$activity->type==='workshop'?$wave3->workshopSubmissions($shopId,$activityId):[],
            'pslmsWorkshopAssessments'=>$activity->type==='workshop'?$wave3->workshopAssessments($shopId,$activityId):[],
            'pslmsWikiPages'=>$activity->type==='wiki'?$wave3->wikiPages($shopId,$activityId):[],
            'pslmsDataEntries'=>$activity->type==='data'?$wave3->dataEntries($shopId,$activityId,!$access->canReview($shopId,$activity->courseId,$customerId)):[],
            'pslmsPackageLaunchUrl'=>$packageLaunchUrl,
            'pslmsTracking'=>in_array($activity->type,['scorm','imscp','h5pactivity','lti','bigbluebuttonbn'],true)?$wave4->findTracking($shopId,$activityId,$customerId):null,
            'pslmsLtiParams'=>$activity->type==='lti'?(new LtiSigner())->signLaunch((string)$activity->content['launch_url'],['resource_link_id'=>(string)$activity->id,'user_id'=>(string)$customerId,'context_id'=>(string)$activity->courseId,'roles'=>$access->canReview($shopId,$activity->courseId,$customerId)?'Instructor':'Learner'],(string)$activity->content['consumer_key'],(string)$activity->content['shared_secret']):[],
            'pslmsBbbJoinUrl'=>$activity->type==='bigbluebuttonbn'?(new BigBlueButtonSigner())->joinUrl($activity,trim((string)$this->context->customer->firstname.' '.(string)$this->context->customer->lastname) ?: 'Aluno',$access->canReview($shopId,$activity->courseId,$customerId)):null,
            'pslmsBbbCreateUrl'=>$activity->type==='bigbluebuttonbn'&&$access->canReview($shopId,$activity->courseId,$customerId)?(new BigBlueButtonSigner())->createMeetingUrl($activity):null,
            'pslmsBbbRecordingsUrl'=>$activity->type==='bigbluebuttonbn'?(new BigBlueButtonSigner())->recordingsUrl($activity):null,
        ]);
        $this->setTemplate('module:pslms_activities/views/templates/front/view.tpl');
    }
}
