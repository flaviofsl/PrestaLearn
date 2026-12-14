<?php
declare(strict_types=1);
namespace Pslms\Ai\Infrastructure\Http;
use Pslms\Ai\Domain\Port\AiProviderInterface;
/**
 * Provedor compativel com chat completions. Cobre OpenAI, DeepSeek, Azure OpenAI compativel,
 * Ollama local e gateway compativel. Anthropic, Gemini e Bedrock entram por gateway compativel
 * ou adaptador dedicado posterior, sem guardar chave em tabela.
 * Ambiente: PSLMS_AI_PROVIDER, PSLMS_AI_BASE_URL, PSLMS_AI_API_KEY, PSLMS_AI_MODEL.
 */
final class OpenAiCompatibleProvider implements AiProviderInterface {
    public function isConfigured(): bool {
        return trim((string)getenv('PSLMS_AI_MODEL'))!=='' && ($this->providerName()==='ollama'||trim((string)getenv('PSLMS_AI_API_KEY'))!=='');
    }
    public function providerName(): string {
        return strtolower(trim((string)getenv('PSLMS_AI_PROVIDER'))) ?: 'openai';
    }
    public function complete(string $systemPrompt,string $userPrompt): string {
        $base=rtrim(trim((string)getenv('PSLMS_AI_BASE_URL')) ?: $this->defaultBaseUrl(),'/');
        $payload=json_encode([
            'model'=>trim((string)getenv('PSLMS_AI_MODEL')),
            'messages'=>[
                ['role'=>'system','content'=>$systemPrompt],
                ['role'=>'user','content'=>$userPrompt],
            ],
            'temperature'=>0.3,
        ],JSON_THROW_ON_ERROR);
        $headers=['Content-Type: application/json'];
        $key=trim((string)getenv('PSLMS_AI_API_KEY'));
        if ($key!=='') { $headers[]='Authorization: Bearer '.$key; }
        $context=stream_context_create(['http'=>['method'=>'POST','header'=>implode("\r\n",$headers),'content'=>$payload,'timeout'=>60,'ignore_errors'=>true]]);
        $response=@file_get_contents($base.'/chat/completions',false,$context);
        if ($response===false) { throw new \DomainException('AI provider request failed.'); }
        $decoded=json_decode($response,true);
        $text=$decoded['choices'][0]['message']['content']??null;
        if (!is_string($text)||trim($text)==='') { throw new \DomainException('AI provider returned no text.'); }
        return trim($text);
    }
    private function defaultBaseUrl(): string {
        return match($this->providerName()) {
            'deepseek'=>'https://api.deepseek.com/v1',
            'ollama'=>'http://localhost:11434/v1',
            default=>'https://api.openai.com/v1',
        };
    }
}
