<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Availability;
final class AvailabilityRule {
    public const TYPE_DATE = 'date';
    public const TYPE_PROFILE = 'profile';
    public const TYPE_COMPLETION = 'completion';
    public const TYPE_GRADE = 'grade';
    public const TYPE_GROUP = 'group';
    public const TYPE_GROUPING = 'grouping';
    /** @param array<string,mixed> $payload */
    public function __construct(
        public readonly string $type,
        public readonly array $payload = [],
    ) {}
    public static function date(?\DateTimeImmutable $from, ?\DateTimeImmutable $until): self {
        return new self(self::TYPE_DATE, [
            'from' => $from?->format(DATE_ATOM),
            'until' => $until?->format(DATE_ATOM),
        ]);
    }
    /** @param array<string,mixed> $expected */
    public static function profile(array $expected): self {
        return new self(self::TYPE_PROFILE, ['expected' => $expected]);
    }
}
