<?php
declare(strict_types=1);
namespace Pslms\Quiz\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\Quiz;
use Pslms\Quiz\Domain\QuizService;
use Pslms\Quiz\Domain\Port\QuizRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class QuizAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly QuizRepositoryInterface $repository,
        private readonly QuizService $quizService,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_quiz/views/templates/admin/quizzes.html.twig',[
            'courseId'=>$courseId,
            'categories'=>$courseId>0?$this->repository->categories($shopId,$courseId):[],
            'questions'=>$courseId>0?$this->repository->questions($shopId,$courseId):[],
            'quizzes'=>$courseId>0?$this->repository->quizzes($shopId,$courseId):[],
        ]);
    }
    public function createCategory(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $this->repository->saveCategory((int)$this->getContext()->shop->id,$courseId,(string)$request->request->get('title'));
        return $this->redirectToRoute('pslms_quiz_admin_index',['course_id'=>$courseId]);
    }
    public function createQuestion(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $options=json_decode((string)$request->request->get('options_json','{}'),true);
        $correct=json_decode((string)$request->request->get('correct_json','{}'),true);
        if (!is_array($options)||!is_array($correct)) { throw new \InvalidArgumentException('Options and correct answer must be valid JSON.'); }
        $this->repository->saveQuestion(new Question((int)$this->getContext()->shop->id,$courseId,(int)$request->request->get('category_id',0),(string)$request->request->get('type'),(string)$request->request->get('title'),(string)$request->request->get('question_text'),$options,$correct,(float)$request->request->get('default_mark',1),(string)$request->request->get('feedback','')));
        return $this->redirectToRoute('pslms_quiz_admin_index',['course_id'=>$courseId]);
    }
    public function createQuiz(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $this->repository->saveQuiz(new Quiz((int)$this->getContext()->shop->id,$courseId,(int)$request->request->get('section_id',0),(string)$request->request->get('title'),(string)$request->request->get('intro',''),(int)$request->request->get('time_limit_minutes',0),(int)$request->request->get('max_attempts',0),(float)$request->request->get('pass_percent',50),(string)$request->request->get('grade_method','highest'),(bool)$request->request->get('shuffle_questions'),true));
        return $this->redirectToRoute('pslms_quiz_admin_index',['course_id'=>$courseId]);
    }
    public function addQuestion(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $quiz=$this->repository->findQuiz($shopId,$id);
        $questionId=(int)$request->request->get('question_id');
        $question=$this->repository->findQuestion($shopId,$questionId);
        $mark=(float)$request->request->get('mark',$question?->defaultMark??1);
        $this->repository->addQuestionToQuiz($shopId,$id,$questionId,$mark,(int)$request->request->get('position',0));
        return $this->redirectToRoute('pslms_quiz_admin_index',['course_id'=>$quiz?->courseId??0]);
    }
    public function gradeEssay(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $attempt=$this->repository->findAttempt($shopId,$id);
        if ($attempt!==null) {
            $quiz=$this->repository->findQuiz($shopId,$attempt->quizId);
            if ($quiz!==null) {
                $this->quizService->gradeEssay($quiz,$attempt,(int)$request->request->get('question_id'),(float)$request->request->get('mark_awarded'),(string)$request->request->get('feedback',''),(int)$this->getContext()->employee->id);
            }
        }
        return $this->redirectToRoute('pslms_quiz_admin_index',['course_id'=>$attempt?->courseId??0]);
    }
}
