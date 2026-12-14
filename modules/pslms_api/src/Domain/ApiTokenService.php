<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
final class ApiTokenService {
    public const SCOPES=['courses:read','enrolments:read','enrolments:write','students:read','progress:read','grades:read','quizzes:read','media:read','notifications:write','roles:write','reports:read','certificates:read'];
    public function __construct(
        private readonly ApiRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /** @param string[] $scopes @return array{id:int,token:string} token em texto puro so nesta resposta */
    public function create(int $shopId,string $name,array $scopes,int $rateLimit=120,string $allowedIps='',?int $actorId=null): array {
        $scopes=array_values(array_intersect($scopes,self::SCOPES));
        if ($scopes===[]) { throw new ApiException('invalid_scope','At least one valid scope is required.',422); }
        $plain='pslms_'.bin2hex(random_bytes(32));
        $id=$this->repository->saveToken(new ApiToken($shopId,$name,hash('sha256',$plain),$scopes,$rateLimit,$allowedIps));
        $this->audit->log($shopId,'employee',$actorId,'api.token_created','api_token',$id,['name'=>$name,'scopes'=>$scopes]);
        return ['id'=>$id,'token'=>$plain];
    }
    public function authenticate(?string $authorizationHeader,string $requiredScope,string $clientIp=''): ApiToken {
        if ($authorizationHeader===null||!preg_match('/^Bearer\s+(.+)$/i',trim($authorizationHeader),$m)) {
            throw new ApiException('unauthorized','Bearer token is required.',401);
        }
        $token=$this->repository->findTokenByHash(hash('sha256',trim($m[1])));
        if ($token===null||$token->isRevoked()) { throw new ApiException('unauthorized','Invalid or revoked token.',401); }
        if (!$token->hasScope($requiredScope)) { throw new ApiException('forbidden_scope','Token does not have required scope.',403); }
        if (trim($token->allowedIps)!==''&&$clientIp!=='') {
            $allowed=array_map('trim',explode(',',$token->allowedIps));
            if (!in_array($clientIp,$allowed,true)) { throw new ApiException('forbidden_ip','Client IP is not allowed.',403); }
        }
        if ($token->id!==null&&$this->repository->recentRequestCount($token->id,60)>=$token->rateLimitPerMinute) {
            throw new ApiException('rate_limited','Rate limit exceeded.',429);
        }
        if ($token->id!==null) { $this->repository->touchToken($token->id); }
        return $token;
    }
    public function revoke(int $shopId,int $tokenId,?int $actorId=null): void {
        $this->repository->revokeToken($shopId,$tokenId);
        $this->audit->log($shopId,'employee',$actorId,'api.token_revoked','api_token',$tokenId,[]);
    }
}
