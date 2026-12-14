<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Enrolment\Application\CohortEnrolHandler;
use Pslms\Enrolment\Domain\Cohort;
use Pslms\Enrolment\Domain\Port\CohortRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class CohortAdminController extends FrameworkBundleAdminController {
    public function __construct(private readonly CohortRepositoryInterface $cohorts, private readonly CohortEnrolHandler $enrolCohort) {}
    public function index(): Response {
        return $this->render('@Modules/pslms_enrolment/views/templates/admin/cohorts.html.twig',['cohorts'=>$this->cohorts->listByShop((int)$this->getContext()->shop->id)]);
    }
    public function create(Request $request): RedirectResponse {
        $this->cohorts->save(new Cohort((int)$this->getContext()->shop->id,(string)$request->request->get('code'),(string)$request->request->get('title')));
        return $this->redirectToRoute('pslms_enrolment_admin_cohorts');
    }
    public function addMember(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $this->cohorts->addMember($shopId,$id,(int)$request->request->get('customer_id'));
        ($this->enrolCohort)($shopId,$id,(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_enrolment_admin_cohorts');
    }
    public function addCourse(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $accessDays=$request->request->get('access_days');
        $this->cohorts->addCourse($shopId,$id,(int)$request->request->get('course_id'),$accessDays===''||$accessDays===null?null:(int)$accessDays);
        ($this->enrolCohort)($shopId,$id,(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_enrolment_admin_cohorts');
    }
}
