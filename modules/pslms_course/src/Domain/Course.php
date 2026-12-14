<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
final class Course {
    public const FORMATS=['topics','weeks','singleactivity','social'];
    public function __construct(
        public readonly int $shopId,
        public readonly string $code,
        public string $slug,
        public string $title,
        public string $summary='',
        public string $format='topics',
        public bool $visible=true,
        public ?\DateTimeImmutable $startAt=null,
        public ?\DateTimeImmutable $endAt=null,
        public ?int $workloadMinutes=null,
        public ?int $accessDays=null,
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||trim($code)===''||trim($title)==='') { throw new \InvalidArgumentException('Shop, code and title are required.'); }
        if (!in_array($format,self::FORMATS,true)) { throw new \InvalidArgumentException('Invalid course format.'); }
        $this->slug=self::slugify($slug!==''?$slug:$title);
        if ($accessDays!==null&&$accessDays<=0) { throw new \InvalidArgumentException('Access days must be positive.'); }
        if ($workloadMinutes!==null&&$workloadMinutes<0) { throw new \InvalidArgumentException('Workload cannot be negative.'); }
        if ($startAt!==null&&$endAt!==null&&$endAt<$startAt) { throw new \InvalidArgumentException('Course end cannot be before start.'); }
    }
    public static function slugify(string $value): string {
        $value=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value)?:$value;
        $value=strtolower(trim($value));
        $value=preg_replace('/[^a-z0-9]+/','-',$value)??'';
        return trim($value,'-')!==''?trim($value,'-'):'course';
    }
    public function archive(): void { $this->visible=false; }
}
