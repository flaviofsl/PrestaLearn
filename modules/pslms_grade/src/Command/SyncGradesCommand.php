<?php
declare(strict_types=1);
namespace Pslms\Grade\Command;
use Pslms\Grade\Domain\GradeSyncService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'pslms:grade:sync',description:'Sync assign and workshop grades into the PSLMS gradebook.')]
final class SyncGradesCommand extends Command {
    public function __construct(private readonly GradeSyncService $syncService) { parent::__construct(); }
    protected function configure(): void { $this->addArgument('shop_id',InputArgument::REQUIRED,'Shop ID'); }
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $count=$this->syncService->sync((int)$input->getArgument('shop_id'));
        $output->writeln(sprintf('Synced %d grades.',$count));
        return Command::SUCCESS;
    }
}
