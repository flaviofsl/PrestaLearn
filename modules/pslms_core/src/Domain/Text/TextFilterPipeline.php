<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Text;
final class TextFilterPipeline {
    public function filter(string $html): string {
        $allowed = '<p><br><strong><em><ul><ol><li><a><blockquote><code><pre><h2><h3><h4>';
        $clean = strip_tags($html, $allowed);
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*("|\')\s*javascript:[^"\']*\1/i', 'href="#"', $clean) ?? $clean;
        $clean=$this->emoticons($clean);
        $clean=$this->math($clean);
        $clean=$this->multilang($clean);
        return $this->linkify($clean);
    }
    /** Glossario autolink: termo vira link uma vez por ocorrencia simples. */
    public function glossaryAutolink(string $html,array $terms): string {
        foreach ($terms as $term=>$url) {
            $pattern='/\b('.preg_quote((string)$term,'/').')\b/i';
            $html=preg_replace($pattern,'<a href="'.htmlspecialchars((string)$url,ENT_QUOTES,'UTF-8').'">$1</a>',$html,1) ?? $html;
        }
        return $html;
    }
    private function emoticons(string $html): string {
        return strtr($html,[':)'=>'🙂',':('=>'🙁',';)'=>'😉',':D'=>'😄']);
    }
    private function math(string $html): string {
        $html=preg_replace('/\$\$(.+?)\$\$/s','<span class="pslms-math" data-display="block">$1</span>',$html) ?? $html;
        return preg_replace('/\$(.+?)\$/s','<span class="pslms-math">$1</span>',$html) ?? $html;
    }
    private function multilang(string $html): string {
        $lang=strtolower(trim((string)getenv('PSLMS_CONTENT_LANGUAGE'))) ?: 'pt';
        return preg_replace_callback('/\{mlang\s+([a-z-]+)\}(.*?)\{mlang\}/is',function(array $m) use ($lang): string {
            return str_starts_with(strtolower($m[1]),$lang)?$m[2]:'';
        },$html) ?? $html;
    }
    private function linkify(string $html): string {
        return preg_replace_callback('/(?<!href="|href=\')\bhttps?:\/\/[^\s<]+/i', static function (array $m): string {
            $url = htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8');
            return '<a href="'.$url.'" rel="noopener noreferrer" target="_blank">'.$url.'</a>';
        }, $html) ?? $html;
    }
}
