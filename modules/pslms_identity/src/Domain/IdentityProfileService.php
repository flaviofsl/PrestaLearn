<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
use Pslms\Identity\Domain\Port\ProfileRepositoryInterface;
final class IdentityProfileService {
    public function __construct(private readonly ProfileRepositoryInterface $profiles) {}
    public function ensureProfile(int $shopId, int $customerId, string $fallbackDisplayName): IdentityProfile {
        $existing = $this->profiles->find($shopId, $customerId);
        if ($existing !== null) { return $existing; }
        $profile = new IdentityProfile($shopId, $customerId, trim($fallbackDisplayName) !== '' ? trim($fallbackDisplayName) : 'Aluno');
        $this->profiles->save($profile);
        return $profile;
    }
    public function updateProfile(IdentityProfile $profile, string $displayName, string $bio, string $timezone, string $locale): IdentityProfile {
        $updated = new IdentityProfile($profile->shopId, $profile->customerId, trim($displayName), trim($bio), trim($timezone), trim($locale));
        $this->profiles->save($updated);
        return $updated;
    }
}
