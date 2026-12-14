<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
/** LTI 1.1 basic launch, OAuth 1.0 HMAC-SHA1. LTI 1.3 OIDC/JWT fica para quando houver ferramenta que exija. */
final class LtiSigner {
    /**
     * @param array<string,string> $params
     * @return array<string,string> parametros assinados para formulario POST
     */
    public function signLaunch(string $launchUrl,array $params,string $consumerKey,string $sharedSecret,?int $timestamp=null,?string $nonce=null): array {
        $params=array_merge($params,[
            'lti_message_type'=>'basic-lti-launch-request',
            'lti_version'=>'LTI-1p0',
            'oauth_consumer_key'=>$consumerKey,
            'oauth_nonce'=>$nonce ?? bin2hex(random_bytes(16)),
            'oauth_signature_method'=>'HMAC-SHA1',
            'oauth_timestamp'=>(string)($timestamp ?? time()),
            'oauth_version'=>'1.0',
        ]);
        $params['oauth_signature']=$this->signature('POST',$launchUrl,$params,$sharedSecret);
        return $params;
    }
    /** @param array<string,string> $params */
    public function signature(string $method,string $url,array $params,string $sharedSecret): string {
        unset($params['oauth_signature']);
        $encoded=[];
        foreach ($params as $key=>$value) { $encoded[rawurlencode((string)$key)]=rawurlencode((string)$value); }
        ksort($encoded);
        $pairs=[];
        foreach ($encoded as $key=>$value) { $pairs[]=$key.'='.$value; }
        $base=strtoupper($method).'&'.rawurlencode($url).'&'.rawurlencode(implode('&',$pairs));
        $key=rawurlencode($sharedSecret).'&';
        return base64_encode(hash_hmac('sha1',$base,$key,true));
    }
}
