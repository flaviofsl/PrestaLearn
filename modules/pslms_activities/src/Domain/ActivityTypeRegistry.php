<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
/** Onda 1 do P1. Os outros 15 tipos do Moodle entram nas ondas seguintes. */
final class ActivityTypeRegistry {
    /** @var array<string,array{label:string,completion:string}> */
    private array $types=[
        'label'=>['label'=>'Label','completion'=>'view'],
        'page'=>['label'=>'Page','completion'=>'view'],
        'resource'=>['label'=>'Resource','completion'=>'view'],
        'url'=>['label'=>'URL','completion'=>'view'],
        'folder'=>['label'=>'Folder','completion'=>'manual'],
        'book'=>['label'=>'Book','completion'=>'manual'],
        'lesson'=>['label'=>'Lesson','completion'=>'manual'],
        'subsection'=>['label'=>'Subsection','completion'=>'none'],
        'choice'=>['label'=>'Choice','completion'=>'manual'],
        'feedback'=>['label'=>'Feedback','completion'=>'manual'],
        'glossary'=>['label'=>'Glossary','completion'=>'manual'],
        'forum'=>['label'=>'Forum','completion'=>'manual'],
        'assign'=>['label'=>'Assignment','completion'=>'manual'],
        'workshop'=>['label'=>'Workshop','completion'=>'manual'],
        'wiki'=>['label'=>'Wiki','completion'=>'manual'],
        'data'=>['label'=>'Database','completion'=>'manual'],
        'scorm'=>['label'=>'SCORM package','completion'=>'manual'],
        'imscp'=>['label'=>'IMS content package','completion'=>'view'],
        'h5pactivity'=>['label'=>'H5P','completion'=>'manual'],
        'lti'=>['label'=>'External tool (LTI)','completion'=>'manual'],
        'bigbluebuttonbn'=>['label'=>'BigBlueButton','completion'=>'manual'],
        'media'=>['label'=>'Media','completion'=>'manual'],
    ];
    /** @return string[] */
    public function types(): array { return array_keys($this->types); }
    public function supports(string $type): bool { return isset($this->types[$type]); }
    public function defaultCompletionMode(string $type): string {
        if (!$this->supports($type)) { throw new \InvalidArgumentException('Unsupported activity type in this wave: '.$type); }
        return $this->types[$type]['completion'];
    }
    /** @param array<string,mixed> $content */
    public function validateContent(string $type,array $content): void {
        if (!$this->supports($type)) { throw new \InvalidArgumentException('Unsupported activity type in this wave: '.$type); }
        match($type){
            'label'=>$this->requireText($content,'text'),
            'page'=>$this->requireText($content,'content_html'),
            'resource'=>$this->requireUrlOrFileId($content,'file_url'),
            'url'=>$this->requireUrl($content,'url'),
            'folder'=>$this->requireItems($content,'items'),
            'book'=>$this->requireItems($content,'chapters'),
            'lesson'=>$this->requireItems($content,'pages'),
            'subsection'=>null,
            'choice'=>$this->requireChoice($content),
            'feedback'=>$this->requireFeedback($content),
            'glossary'=>$this->requireGlossary($content),
            'forum'=>$this->requireForum($content),
            'assign'=>$this->requireAssign($content),
            'workshop'=>$this->requireWorkshop($content),
            'wiki'=>$this->requireWiki($content),
            'data'=>$this->requireData($content),
            'scorm'=>$this->requireScorm($content),
            'imscp'=>$this->requireUrlOrPackageId($content,'launch_url'),
            'h5pactivity'=>$this->requireUrlOrPackageId($content,'embed_url'),
            'lti'=>$this->requireLti($content),
            'bigbluebuttonbn'=>$this->requireBigBlueButton($content),
            'media'=>$this->requireMedia($content),
            default=>throw new \InvalidArgumentException('Unsupported activity type.'),
        };
    }
    private function requireChoice(array $content): void {
        $this->requireText($content,'question');
        if (!isset($content['options'])||!is_array($content['options'])||count($content['options'])<2) { throw new \InvalidArgumentException('Choice requires at least two options.'); }
        foreach ($content['options'] as $option) { if (trim((string)$option)==='') { throw new \InvalidArgumentException('Choice options cannot be empty.'); } }
    }
    private function requireFeedback(array $content): void {
        if (!isset($content['questions'])||!is_array($content['questions'])||$content['questions']==[]) { throw new \InvalidArgumentException('Feedback requires questions.'); }
        foreach ($content['questions'] as $q) {
            if (!is_array($q)||trim((string)($q['label']??''))==='') { throw new \InvalidArgumentException('Each feedback question requires a label.'); }
            if (!in_array((string)($q['type']??'text'),['text','textarea','scale','choice'],true)) { throw new \InvalidArgumentException('Invalid feedback question type.'); }
            if (($q['type']??'')==='choice' && (empty($q['options'])||!is_array($q['options']))) { throw new \InvalidArgumentException('Choice feedback question requires options.'); }
        }
    }
    private function requireGlossary(array $content): void {
        if (isset($content['entries']) && !is_array($content['entries'])) { throw new \InvalidArgumentException('Glossary entries must be a list.'); }
        foreach (($content['entries']??[]) as $entry) {
            if (!is_array($entry)||trim((string)($entry['term']??''))===''||trim((string)($entry['definition']??''))==='') { throw new \InvalidArgumentException('Each glossary entry requires term and definition.'); }
        }
    }
    private function requireForum(array $content): void {
        $this->requireText($content,'intro');
    }
    private function requireAssign(array $content): void {
        $this->requireText($content,'intro');
        if (empty($content['allow_text']) && empty($content['allow_file_url'])) { throw new \InvalidArgumentException('Assignment requires text or file URL submission.'); }
        if (isset($content['max_grade']) && (float)$content['max_grade']<=0) { throw new \InvalidArgumentException('Assignment max_grade must be positive.'); }
        if (isset($content['due_at']) && $content['due_at']!=='' && strtotime((string)$content['due_at'])===false) { throw new \InvalidArgumentException('Assignment due_at is invalid.'); }
        if (isset($content['late_policy']) && !in_array((string)$content['late_policy'],['reject','allow'],true)) { throw new \InvalidArgumentException('Invalid late_policy.'); }
    }
    private function requireWorkshop(array $content): void {
        $this->requireText($content,'intro');
        if (isset($content['phase']) && !in_array((string)$content['phase'],['setup','submission','assessment','closed'],true)) { throw new \InvalidArgumentException('Invalid workshop phase.'); }
        if (isset($content['max_grade']) && (float)$content['max_grade']<=0) { throw new \InvalidArgumentException('Workshop max_grade must be positive.'); }
    }
    private function requireWiki(array $content): void {
        $this->requireText($content,'intro');
    }
    private function requireData(array $content): void {
        if (!isset($content['fields'])||!is_array($content['fields'])||$content['fields']==[]) { throw new \InvalidArgumentException('Database activity requires fields.'); }
        foreach ($content['fields'] as $field) {
            if (!is_array($field)||trim((string)($field['name']??''))===''||trim((string)($field['label']??''))==='') { throw new \InvalidArgumentException('Each data field requires name and label.'); }
            if (!in_array((string)($field['type']??'text'),['text','textarea','number','choice','url'],true)) { throw new \InvalidArgumentException('Invalid data field type.'); }
            if (($field['type']??'')==='choice' && (empty($field['options'])||!is_array($field['options']))) { throw new \InvalidArgumentException('Choice data field requires options.'); }
        }
    }
    private function requireScorm(array $content): void {
        $this->requireUrlOrPackageId($content,'launch_url');
        if (isset($content['version']) && !in_array((string)$content['version'],['1.2','2004'],true)) { throw new \InvalidArgumentException('SCORM version must be 1.2 or 2004.'); }
    }
    private function requireLti(array $content): void {
        $this->requireUrl($content,'launch_url');
        $this->requireText($content,'consumer_key');
        $this->requireText($content,'shared_secret');
    }
    private function requireBigBlueButton(array $content): void {
        $this->requireUrl($content,'server_url');
        $this->requireText($content,'shared_secret');
        $this->requireText($content,'meeting_id');
    }
    private function requireUrlOrFileId(array $content,string $key): void {
        if (!empty($content['file_id'])) { return; }
        $this->requireUrl($content,$key);
    }
    private function requireUrlOrPackageId(array $content,string $key): void {
        if (!empty($content['package_id'])) { return; }
        $this->requireUrl($content,$key);
    }
    private function requireMedia(array $content): void {
        if (empty($content['media_id'])) { throw new \InvalidArgumentException('Media activity requires media_id from pslms_media.'); }
    }
    private function requireText(array $content,string $key): void {
        if (!isset($content[$key])||trim((string)$content[$key])==='') { throw new \InvalidArgumentException('Activity content requires '.$key.'.'); }
    }
    private function requireUrl(array $content,string $key): void {
        $url=(string)($content[$key]??'');
        if (!preg_match('#^https?://#i',$url)) { throw new \InvalidArgumentException('Activity content requires a valid http/https '.$key.'.'); }
    }
    private function requireItems(array $content,string $key): void {
        if (!isset($content[$key])||!is_array($content[$key])||$content[$key]===[]) { throw new \InvalidArgumentException('Activity content requires non-empty '.$key.'.'); }
        foreach ($content[$key] as $item) {
            if (!is_array($item)||trim((string)($item['title']??''))==='') { throw new \InvalidArgumentException('Each '.$key.' item requires a title.'); }
            if ($key==='items' && empty($item['file_id']) && !preg_match('#^https?://#i',(string)($item['url']??''))) { throw new \InvalidArgumentException('Each folder item requires a valid url or file_id.'); }
            if (($key==='chapters'||$key==='pages') && trim((string)($item['content_html']??''))==='') { throw new \InvalidArgumentException('Each '.$key.' item requires content_html.'); }
        }
    }
}
