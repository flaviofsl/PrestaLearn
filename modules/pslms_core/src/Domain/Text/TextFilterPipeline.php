<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Text;
final class TextFilterPipeline {
    public function filter(string $html): string {
        $allowed = '<p><br><strong><em><ul><ol><li><a><blockquote><code><pre><h2><h3><h4>';
        $clean = strip_tags($html, $allowed);
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*("|\')\s*javascript:[^"\']*\1/i', 'href="#"', $clean) ?? $clean;
        return $this->linkify($clean);
    }
    private function linkify(string $html): string {
        return preg_replace_callback('/(?<!href="|href=\')\bhttps?:\/\/[^\s<]+/i', static function (array $m): string {
            $url = htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8');
            return '<a href="'.$url.'" rel="noopener noreferrer" target="_blank">'.$url.'</a>';
        }, $html) ?? $html;
    }
}
