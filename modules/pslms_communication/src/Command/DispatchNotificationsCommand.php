<?php
declare(strict_types=1);
namespace Pslms\Communication\Command;
use Pslms\Communication\Domain\NotificationDispatcher;
use Pslms\Communication\Infrastructure\Doctrine\DeadlineReminderScanner;
use Pslms\Communication\Infrastructure\Doctrine\OutboxConsumer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'pslms:communication:dispatch',description:'Consume LMS outbox, scan deadlines and dispatch notifications.')]
final class DispatchNotificationsCommand extends Command {
    public function __construct(
        private readonly OutboxConsumer $outboxConsumer,
        private readonly DeadlineReminderScanner $deadlineScanner,
        private readonly NotificationDispatcher $dispatcher,
    ) { parent::__construct(); }
    protected function configure(): void { $this->addArgument('shop_id',InputArgument::REQUIRED,'Shop ID'); }
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $shopId=(int)$input->getArgument('shop_id');
        $consumed=$this->outboxConsumer->consume($shopId);
        $reminders=$this->deadlineScanner->scan($shopId);
        $result=$this->dispatcher->dispatch($shopId);
        $output->writeln(sprintf('Outbox consumed: %d. Deadline reminders queued: %d. Sent: %d. Failed: %d. Skipped: %d.',$consumed,$reminders,$result['sent'],$result['failed'],$result['skipped']));
        return Command::SUCCESS;
    }
}
