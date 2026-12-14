<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
use Pslms\Identity\Domain\Port\ExternalIdentityRepositoryInterface;
/**
 * Identidade externa: OAuth2/OIDC por ambiente, LDAP e Shibboleth por cabecalho confiavel do proxy.
 * Nao vincula por e-mail sozinho: login externo so resolve cliente ja vinculado.
 */
final class ExternalAuthService {
    public function __construct(private readonly ExternalIdentityRepositoryInterface $repository) {}
    public function authorizationUrl(string $provider,string $redirectUri,string $state): string {
        $base=trim((string)getenv('PSLMS_OAUTH2_AUTHORIZATION_URL'));
        $clientId=trim((string)getenv('PSLMS_OAUTH2_CLIENT_ID'));
        if ($base===''||$clientId==='') { throw new \DomainException('OAuth2 provider is not configured.'); }
        return $base.'?'.http_build_query([
            'response_type'=>'code','client_id'=>$clientId,'redirect_uri'=>$redirectUri,
            'scope'=>trim((string)getenv('PSLMS_OAUTH2_SCOPE')) ?: 'openid email profile',
            'state'=>$state,
        ]);
    }
    /** Troca code por token e le userinfo; retorna identidade externa sem vincular. */
    public function identityFromOAuthCode(int $shopId,string $provider,string $code,string $redirectUri): array {
        $tokenUrl=trim((string)getenv('PSLMS_OAUTH2_TOKEN_URL'));
        $userInfoUrl=trim((string)getenv('PSLMS_OAUTH2_USERINFO_URL'));
        $clientId=trim((string)getenv('PSLMS_OAUTH2_CLIENT_ID'));
        $clientSecret=trim((string)getenv('PSLMS_OAUTH2_CLIENT_SECRET'));
        if ($tokenUrl===''||$userInfoUrl===''||$clientId===''||$clientSecret==='') {
            throw new \DomainException('OAuth2 provider is not configured.');
        }
        $token=$this->postForm($tokenUrl,[
            'grant_type'=>'authorization_code','code'=>$code,'redirect_uri'=>$redirectUri,
            'client_id'=>$clientId,'client_secret'=>$clientSecret,
        ]);
        $accessToken=(string)($token['access_token']??'');
        if ($accessToken==='') { throw new \DomainException('OAuth2 token response has no access token.'); }
        $profile=$this->getJson($userInfoUrl,['Authorization: Bearer '.$accessToken]);
        $externalId=(string)($profile['sub']??$profile['id']??'');
        if ($externalId==='') { throw new \DomainException('OAuth2 userinfo has no subject.'); }
        return ['provider'=>$provider,'external_id'=>$externalId,'email'=>(string)($profile['email']??''),'profile'=>$profile];
    }
    /** LDAP/Shibboleth atras de proxy confiavel: cabecalho so vale com segredo de proxy. */
    public function identityFromTrustedHeaders(array $headers): ?array {
        $secret=trim((string)getenv('PSLMS_EXTERNAL_AUTH_PROXY_SECRET'));
        if ($secret===''||!hash_equals($secret,(string)($headers['x-pslms-proxy-secret']??''))) {
            return null;
        }
        $provider=strtolower(trim((string)($headers['x-pslms-auth-provider']??'')));
        $externalId=trim((string)($headers['x-pslms-external-id']??''));
        if (!in_array($provider,['ldap','shibboleth'],true)||$externalId==='') { return null; }
        return ['provider'=>$provider,'external_id'=>$externalId,'email'=>trim((string)($headers['x-pslms-email']??''))];
    }
    public function resolveCustomerId(int $shopId,string $provider,string $externalId): ?int {
        return $this->repository->findByProvider($shopId,$provider,$externalId)?->customerId;
    }
    private function postForm(string $url,array $fields): array {
        $context=stream_context_create(['http'=>[
            'method'=>'POST','header'=>"Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json",
            'content'=>http_build_query($fields),'timeout'=>20,'ignore_errors'=>true,
        ]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('OAuth2 token request failed.'); }
        $decoded=json_decode($response,true);
        return is_array($decoded)?$decoded:[];
    }
    private function getJson(string $url,array $headers): array {
        $context=stream_context_create(['http'=>['method'=>'GET','header'=>implode("\r\n",$headers),'timeout'=>20,'ignore_errors'=>true]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('OAuth2 userinfo request failed.'); }
        $decoded=json_decode($response,true);
        return is_array($decoded)?$decoded:[];
    }
}
