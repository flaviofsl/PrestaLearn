<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Command;
use Pslms\Enrolment\Application\ExpireEnrolmentsHandler;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name: 'pslms:enrolment:expire', description: 'Expire overdue LMS enrolments')]
final class ExpireEnrolmentsCommand extends Command {
    public function __construct(private readonly ExpireEnrolmentsHandler $handler) { parent::__construct(); }
    protected function execute(InputInterface $input, OutputInterface $output): int {
        $count = ($this->handler)();
        $output->writeln(sprintf('Expired %d enrolment(s).', $count));
        return Command::SUCCESS;
    }
}
