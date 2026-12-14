<?php
declare(strict_types=1);
namespace Pslms\Media\Domain;
final class EmbedUrlBuilder {
    public function embedUrl(MediaItem $item): ?string {
        if ($item->sourceType==='youtube') {
            $id=$this->youtubeId($item->sourceUrl);
            return $id!==null?'https://www.youtube-nocookie.com/embed/'.$id.'?enablejsapi=1&rel=0':null;
        }
        if ($item->sourceType==='vimeo') {
            if (preg_match('#vimeo\.com/(?:video/)?(\d+)#',$item->sourceUrl,$m)) {
                return 'https://player.vimeo.com/video/'.$m[1];
            }
            return null;
        }
        return null;
    }
    public function youtubeId(string $url): ?string {
        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#',$url,$m)) { return $m[1]; }
        return null;
    }
}
