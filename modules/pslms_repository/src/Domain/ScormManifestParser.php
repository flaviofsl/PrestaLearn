<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
final class ScormManifestParser {
    /** Retorna href de launch do manifesto, ou null se nao achar. */
    public function launchPath(string $manifestXml): ?string {
        $previous=libxml_use_internal_errors(true);
        $xml=simplexml_load_string($manifestXml);
        libxml_use_internal_errors($previous);
        if ($xml===false) { return null; }
        $resources=[];
        foreach ($xml->xpath('//*[local-name()="resource"]') ?: [] as $resource) {
            $attrs=$resource->attributes();
            $identifier=(string)($attrs['identifier']??'');
            $href=(string)($attrs['href']??'');
            if ($identifier!==''&&$href!=='') { $resources[$identifier]=$href; }
        }
        foreach ($xml->xpath('//*[local-name()="item"]') ?: [] as $item) {
            $attrs=$item->attributes();
            $ref=(string)($attrs['identifierref']??'');
            if ($ref!==''&&isset($resources[$ref])) { return $resources[$ref]; }
        }
        return $resources===[]?null:array_values($resources)[0];
    }
    public function findLaunchInDirectory(string $directory): ?string {
        $manifest=$directory.'/imsmanifest.xml';
        if (is_file($manifest)) {
            $launch=$this->launchPath((string)file_get_contents($manifest));
            if ($launch!==null) { return $launch; }
        }
        foreach (['index.html','index.htm','launch.html','story.html'] as $candidate) {
            if (is_file($directory.'/'.$candidate)) { return $candidate; }
        }
        return null;
    }
}
