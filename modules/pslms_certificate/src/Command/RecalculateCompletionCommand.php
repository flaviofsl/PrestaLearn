<?php
declare(strict_types=1);
namespace Pslms\Certificate\Command;
use Pslms\Certificate\Domain\CertificateService;
use Pslms\Certificate\Domain\Port\CertificateRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'pslms:certificate:recalculate',description:'Recalculate course completion and issue certificates.')]
final class RecalculateCompletionCommand extends Command {
    public function __construct(
        private readonly CertificateRepositoryInterface $repository,
        private readonly CertificateService $service,
    ) { parent::__construct(); }
    protected function configure(): void {
        $this->addArgument('shop_id',InputArgument::REQUIRED,'Shop ID')
            ->addArgument('course_id',InputArgument::REQUIRED,'Course ID');
    }
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $shopId=(int)$input->getArgument('shop_id'); $courseId=(int)$input->getArgument('course_id');
        $completed=0; $total=0;
        foreach ($this->repository->activeStudentIds($shopId,$courseId) as $customerId) {
            $total++;
            $result=$this->service->recalculate($shopId,$courseId,$customerId,'command');
            if ($result['evaluation']->completed) { $completed++; }
        }
        $output->writeln(sprintf('Students checked: %d. Completed: %d.',$total,$completed));
        return Command::SUCCESS;
    }
}
