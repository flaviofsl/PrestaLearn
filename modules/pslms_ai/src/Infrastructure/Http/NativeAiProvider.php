<?php
declare(strict_types=1);
namespace Pslms\Ai\Infrastructure\Http;
use Pslms\Ai\Domain\Port\AiProviderInterface;
/** Adaptadores nativos Anthropic e Gemini; Bedrock continua por gateway compativel. */
final class NativeAiProvider implements AiProviderInterface {
    public function isConfigured(): bool {
        return trim((string)getenv('PSLMS_AI_API_KEY'))!==''&&trim((string)getenv('PSLMS_AI_MODEL'))!=='';
    }
    public function providerName(): string {
        return strtolower(trim((string)getenv('PSLMS_AI_PROVIDER'))) ?: 'anthropic';
    }
    public function complete(string $systemPrompt,string $userPrompt): string {
        return match($this->providerName()) {
            'anthropic'=>$this->anthropic($systemPrompt,$userPrompt),
            'gemini'=>$this->gemini($systemPrompt,$userPrompt),
            default=>throw new \DomainException('Native AI provider not supported: '.$this->providerName()),
        };
    }
    private function anthropic(string $system,string $user): string {
        $response=$this->postJson('https://api.anthropic.com/v1/messages',[
            'x-api-key: '.trim((string)getenv('PSLMS_AI_API_KEY')),
            'anthropic-version: 2023-06-01',
        ],[
            'model'=>trim((string)getenv('PSLMS_AI_MODEL')),'max_tokens'=>2048,
            'system'=>$system,'messages'=>[['role'=>'user','content'=>$user]],
        ]);
        $text=$response['content'][0]['text']??null;
        if (!is_string($text)||trim($text)==='') { throw new \DomainException('Anthropic returned no text.'); }
        return trim($text);
    }
    private function gemini(string $system,string $user): string {
        $model=trim((string)getenv('PSLMS_AI_MODEL'));
        $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent';
        $response=$this->postJson($url,['x-goog-api-key: '.trim((string)getenv('PSLMS_AI_API_KEY'))],[
            'system_instruction'=>['parts'=>[['text'=>$system]]],
            'contents'=>[['parts'=>[['text'=>$user]]]],
        ]);
        $text=$response['candidates'][0]['content']['parts'][0]['text']??null;
        if (!is_string($text)||trim($text)==='') { throw new \DomainException('Gemini returned no text.'); }
        return trim($text);
    }
    private function postJson(string $url,array $headers,array $payload): array {
        $context=stream_context_create(['http'=>[
            'method'=>'POST','header'=>implode("\r\n",array_merge(['Content-Type: application/json'],$headers)),
            'content'=>json_encode($payload,JSON_THROW_ON_ERROR),'timeout'=>60,'ignore_errors'=>true,
        ]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('AI provider request failed.'); }
        $decoded=json_decode($response,true);
        return is_array($decoded)?$decoded:[];
    }
}
