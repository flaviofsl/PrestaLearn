<?php
declare(strict_types=1);
namespace Pslms\Admin\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Admin\Domain\AdminDashboardService;
use Pslms\Admin\Domain\AdminReportService;
use Pslms\Admin\Domain\Port\AdminRepositoryInterface;
use Pslms\Admin\Domain\Port\AuditLoggerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class DashboardAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly AdminDashboardService $dashboardService,
        private readonly AdminReportService $reportService,
        private readonly AdminRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function index(): Response {
        $shopId=(int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_admin/views/templates/admin/dashboard.html.twig',[
            'dashboard'=>$this->dashboardService->dashboard($shopId),
            'health'=>$this->dashboardService->health($shopId),
            'reports'=>AdminReportService::REPORTS,
        ]);
    }
    public function search(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $term=(string)$request->query->get('q','');
        return $this->render('@Modules/pslms_admin/views/templates/admin/search.html.twig',[
            'term'=>$term,
            'results'=>$this->dashboardService->search($shopId,$term),
        ]);
    }
    public function report(string $report,Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        $csv=$this->reportService->csv($shopId,$report,$courseId>0?$courseId:null);
        $this->audit->log($shopId,'employee',(int)($this->getContext()->employee->id??0),'admin.report_exported','report',null,['report'=>$report,'course_id'=>$courseId]);
        return new Response($csv,200,[
            'Content-Type'=>'text/csv; charset=UTF-8',
            'Content-Disposition'=>'attachment; filename="pslms-'.$report.'.csv"',
        ]);
    }
    public function task(string $task): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $employeeId=(int)($this->getContext()->employee->id??0);
        $message='Task not available. Install the related module first.';
        if ($task==='expire-enrolments') {
            $count=$this->repository->expireEnrolments($shopId);
            $message='Expired enrolments: '.$count;
        } elseif ($task==='dispatch-notifications') {
            $message=$this->dispatchNotifications($shopId);
        } elseif ($task==='sync-grades') {
            $message=$this->syncGrades($shopId,$employeeId);
        }
        $this->audit->log($shopId,'employee',$employeeId,'admin.task_run','task',null,['task'=>$task,'result'=>$message]);
        $this->addFlash('success',$message);
        return $this->redirectToRoute('pslms_admin_dashboard');
    }
    private function dispatchNotifications(int $shopId): string {
        $consumer='Pslms\\Communication\\Infrastructure\\Doctrine\\OutboxConsumer';
        $scanner='Pslms\\Communication\\Infrastructure\\Doctrine\\DeadlineReminderScanner';
        $dispatcher='Pslms\\Communication\\Domain\\NotificationDispatcher';
        if (!$this->container->has($consumer)||!$this->container->has($dispatcher)) { return 'Communication module is not available.'; }
        $consumed=$this->container->get($consumer)->consume($shopId);
        $reminders=$this->container->has($scanner)?$this->container->get($scanner)->scan($shopId):0;
        $result=$this->container->get($dispatcher)->dispatch($shopId);
        return sprintf('Outbox %d, reminders %d, sent %d, failed %d, skipped %d.',$consumed,$reminders,$result['sent'],$result['failed'],$result['skipped']);
    }
    private function syncGrades(int $shopId,int $employeeId): string {
        $service='Pslms\\Grade\\Domain\\GradeSyncService';
        if (!$this->container->has($service)) { return 'Grade module is not available.'; }
        $count=$this->container->get($service)->sync($shopId,$employeeId);
        return 'Grades synchronized: '.$count;
    }
}
