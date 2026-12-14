<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
/** LTI 1.3: login OIDC, launch JWT RS256, deep linking e nota AGS por endpoint do provedor. */
final class Lti13Service {
    public function loginUrl(string $authUrl,string $clientId,string $deploymentId,string $targetLinkUri,string $loginHint,string $state,string $nonce): string {
        return $authUrl.'?'.http_build_query([
            'scope'=>'openid','response_type'=>'id_token','response_mode'=>'form_post',
            'prompt'=>'none','client_id'=>$clientId,'redirect_uri'=>$targetLinkUri,
            'login_hint'=>$loginHint,'state'=>$state,'nonce'=>$nonce,
            'lti_deployment_id'=>$deploymentId,
        ]);
    }
    /** Verifica assinatura RS256 com chave publica PEM do provedor e claims basicas. */
    public function verifyLaunch(string $jwt,string $publicKeyPem,string $expectedIssuer,string $expectedAudience,string $expectedNonce): array {
        $parts=explode('.',$jwt);
        if (count($parts)!==3) { throw new \DomainException('Invalid LTI JWT.'); }
        [$header64,$payload64,$signature64]=$parts;
        $header=json_decode($this->base64UrlDecode($header64),true);
        if (($header['alg']??'')!=='RS256') { throw new \DomainException('LTI JWT must use RS256.'); }
        $verified=openssl_verify($header64.'.'.$payload64,$this->base64UrlDecode($signature64),$publicKeyPem,OPENSSL_ALGO_SHA256);
        if ($verified!==1) { throw new \DomainException('Invalid LTI JWT signature.'); }
        $claims=json_decode($this->base64UrlDecode($payload64),true);
        if (!is_array($claims)) { throw new \DomainException('Invalid LTI claims.'); }
        if (($claims['iss']??'')!==$expectedIssuer) { throw new \DomainException('Invalid LTI issuer.'); }
        $aud=$claims['aud']??'';
        if ($aud!==$expectedAudience&&!(is_array($aud)&&in_array($expectedAudience,$aud,true))) {
            throw new \DomainException('Invalid LTI audience.');
        }
        if (($claims['nonce']??'')!==$expectedNonce) { throw new \DomainException('Invalid LTI nonce.'); }
        if ((int)($claims['exp']??0)<time()) { throw new \DomainException('Expired LTI JWT.'); }
        return $claims;
    }
    public function deepLinkingResponse(array $items): array {
        return [
            'https://purl.imsglobal.org/spec/lti-dl/claim/content_items'=>array_map(fn(array $item):array=>[
                'type'=>'ltiResourceLink','title'=>(string)($item['title']??'Resource'),'url'=>(string)($item['url']??''),
            ],$items),
        ];
    }
    private function base64UrlDecode(string $value): string {
        $value=strtr($value,'-_','+/');
        $value.=str_repeat('=',(4-strlen($value)%4)%4);
        return base64_decode($value,true) ?: '';
    }
}
