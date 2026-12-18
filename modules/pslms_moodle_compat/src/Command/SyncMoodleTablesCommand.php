<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Command;
use Pslms\MoodleCompat\Domain\MoodleSyncService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'pslms:moodle-compat:sync',description:'Sync PSLMS courses, enrolments, activities, grades, quiz and child rows into the mdl_ Moodle tables.')]
final class SyncMoodleTablesCommand extends Command {
    public function __construct(private readonly MoodleSyncService $syncService) { parent::__construct(); }
    protected function configure(): void { $this->addArgument('shop_id',InputArgument::REQUIRED,'Shop ID'); }
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $counts=$this->syncService->syncAll((int)$input->getArgument('shop_id'));
        foreach ($counts as $name=>$count) { $output->writeln(sprintf('%s: %d',$name,$count)); }
        return Command::SUCCESS;
    }
}
