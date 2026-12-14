<?php
declare(strict_types=1);
namespace Pslms\Api\Command;
use Pslms\Api\Domain\WebhookService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'pslms:api:webhooks:dispatch',description:'Queue and dispatch signed PSLMS webhooks.')]
final class DispatchWebhooksCommand extends Command {
    public function __construct(private readonly WebhookService $webhooks) { parent::__construct(); }
    protected function configure(): void { $this->addArgument('shop_id',InputArgument::REQUIRED,'Shop ID'); }
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $result=$this->webhooks->dispatch((int)$input->getArgument('shop_id'));
        $output->writeln(sprintf('Queued: %d. Sent: %d. Retried: %d. Failed: %d.',$result['queued'],$result['sent'],$result['retried'],$result['failed']));
        return Command::SUCCESS;
    }
}
