<?php
declare(strict_types=1);
namespace Pslms\Core\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Core\Domain\Availability\AvailabilityContext;
use Pslms\Core\Domain\Availability\AvailabilityEvaluator;
use Pslms\Core\Domain\Availability\AvailabilityRule;
final class AvailabilityEvaluatorTest extends TestCase {
    public function testDateWindow(): void {
        $evaluator = new AvailabilityEvaluator();
        $rule = AvailabilityRule::date(new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-01-31'));
        self::assertFalse($evaluator->evaluate([$rule], new AvailabilityContext(new \DateTimeImmutable('2025-12-31')))->allowed);
        self::assertTrue($evaluator->evaluate([$rule], new AvailabilityContext(new \DateTimeImmutable('2026-01-15')))->allowed);
        self::assertFalse($evaluator->evaluate([$rule], new AvailabilityContext(new \DateTimeImmutable('2026-02-01')))->allowed);
    }
    public function testProfileRule(): void {
        $evaluator = new AvailabilityEvaluator();
        $rule = AvailabilityRule::profile(['segment' => 'pro']);
        self::assertTrue($evaluator->evaluate([$rule], new AvailabilityContext(new \DateTimeImmutable(), ['segment' => 'pro']))->allowed);
        self::assertFalse($evaluator->evaluate([$rule], new AvailabilityContext(new \DateTimeImmutable(), ['segment' => 'free']))->allowed);
    }
}
