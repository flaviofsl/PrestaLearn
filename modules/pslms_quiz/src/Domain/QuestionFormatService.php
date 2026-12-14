<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
use Pslms\Quiz\Domain\Port\QuizRepositoryInterface;
/** Import/export de questoes: GIFT, Moodle XML e Aiken. Outros formatos legados sao recusados com erro claro. */
final class QuestionFormatService {
    public function __construct(private readonly QuizRepositoryInterface $repository) {}
    public function import(int $shopId,int $courseId,int $categoryId,string $format,string $content): int {
        $questions=match(strtolower($format)) {
            'gift'=>$this->parseGift($shopId,$courseId,$categoryId,$content),
            'xml'=>$this->parseXml($shopId,$courseId,$categoryId,$content),
            'aiken'=>$this->parseAiken($shopId,$courseId,$categoryId,$content),
            default=>throw new \InvalidArgumentException('Unsupported question format. Use gift, xml or aiken.'),
        };
        foreach ($questions as $question) { $this->repository->saveQuestion($question); }
        return count($questions);
    }
    public function export(int $shopId,int $courseId,string $format): string {
        $questions=$this->repository->questions($shopId,$courseId);
        return match(strtolower($format)) {
            'gift'=>$this->exportGift($questions),
            'xml'=>$this->exportXml($questions),
            'aiken'=>$this->exportAiken($questions),
            default=>throw new \InvalidArgumentException('Unsupported question format. Use gift, xml or aiken.'),
        };
    }
    /** @return Question[] */
    private function parseGift(int $shopId,int $courseId,int $categoryId,string $content): array {
        $blocks=preg_split('/\n\s*\n/',$content)?:[]; $questions=[];
        foreach ($blocks as $block) {
            $block=trim($block);
            if ($block===''||str_starts_with($block,'//')) { continue; }
            $title='Imported question';
            if (preg_match('/^::(.+?)::\s*/s',$block,$m)) { $title=trim($m[1]); $block=trim(substr($block,strlen($m[0]))); }
            if (!preg_match('/^(.*?)\{(.*)\}\s*$/s',$block,$m)) { continue; }
            $text=trim($m[1]); $answers=trim($m[2]);
            if (in_array(strtoupper($answers),['T','TRUE','F','FALSE'],true)) {
                $questions[]=new Question($shopId,$courseId,$categoryId,'truefalse',$title,$text,[],['value'=>in_array(strtoupper($answers),['T','TRUE'],true)]);
                continue;
            }
            if (preg_match('/^#([0-9.]+)(?::([0-9.]+))?$/',$answers,$nm)) {
                $questions[]=new Question($shopId,$courseId,$categoryId,'numerical',$title,$text,[],['value'=>(float)$nm[1],'tolerance'=>(float)($nm[2]??0)]);
                continue;
            }
            $choices=[]; $correct=[]; $short=[];
            foreach (preg_split('/(?=[=~])/', $answers)?:[] as $part) {
                $part=trim($part); if ($part==='') { continue; }
                $marker=$part[0]; $value=trim(substr($part,1));
                $value=trim(preg_replace('/#.*$/s','',$value) ?? $value);
                if ($value==='') { continue; }
                $index=count($choices); $choices[]=$value;
                if ($marker==='=') { $correct[]=$index; $short[]=$value; }
            }
            if (count($choices)>=2&&$correct!==[]) {
                $questions[]=new Question($shopId,$courseId,$categoryId,'multichoice',$title,$text,['choices'=>$choices,'multiple'=>count($correct)>1],['choices'=>$correct]);
            } elseif ($short!==[]) {
                $questions[]=new Question($shopId,$courseId,$categoryId,'shortanswer',$title,$text,[],['answers'=>$short]);
            }
        }
        return $questions;
    }
    /** @return Question[] */
    private function parseXml(int $shopId,int $courseId,int $categoryId,string $content): array {
        $xml=@simplexml_load_string($content);
        if ($xml===false) { throw new \InvalidArgumentException('Invalid question XML.'); }
        $questions=[];
        foreach ($xml->question as $node) {
            $type=(string)$node['type'];
            $title=trim((string)($node->name->text??'Imported question'));
            $text=trim(strip_tags((string)($node->questiontext->text??'')));
            if ($title===''||$text==='') { continue; }
            if ($type==='truefalse') {
                $correct=false;
                foreach ($node->answer as $answer) { if ((float)$answer['fraction']>0) { $correct=strtolower(trim((string)$answer->text))==='true'; } }
                $questions[]=new Question($shopId,$courseId,$categoryId,'truefalse',$title,$text,[],['value'=>$correct]);
            } elseif ($type==='shortanswer') {
                $answers=[]; foreach($node->answer as $a){$answers[]=trim((string)$a->text);}
                $questions[]=new Question($shopId,$courseId,$categoryId,'shortanswer',$title,$text,[],['answers'=>array_values(array_filter($answers))]);
            } elseif ($type==='numerical') {
                $answer=$node->answer[0]??null;
                $questions[]=new Question($shopId,$courseId,$categoryId,'numerical',$title,$text,[],['value'=>(float)($answer->text??0),'tolerance'=>(float)($answer->tolerance??0)]);
            } elseif ($type==='essay') {
                $questions[]=new Question($shopId,$courseId,$categoryId,'essay',$title,$text,[],[]);
            } else {
                $choices=[];$correct=[];
                foreach($node->answer as $a){$value=trim(strip_tags((string)$a->text));$index=count($choices);$choices[]=$value;if((float)$a['fraction']>0){$correct[]=$index;}}
                if(count($choices)>=2&&$correct!==[]){$questions[]=new Question($shopId,$courseId,$categoryId,'multichoice',$title,$text,['choices'=>$choices,'multiple'=>count($correct)>1],['choices'=>$correct]);}
            }
        }
        return $questions;
    }
    /** @return Question[] */
    private function parseAiken(int $shopId,int $courseId,int $categoryId,string $content): array {
        $blocks=preg_split('/\n\s*\n/',$content)?:[]; $questions=[];
        foreach ($blocks as $block) {
            $lines=array_values(array_filter(array_map('trim',explode("\n",$block))));
            if (count($lines)<3) { continue; }
            $text=array_shift($lines); $choices=[]; $correct=null; $letters=[];
            foreach ($lines as $line) {
                if (preg_match('/^([A-Z])[.)]\s*(.+)$/',$line,$m)) { $letters[$m[1]]=count($choices); $choices[]=trim($m[2]); }
                elseif (preg_match('/^ANSWER:\s*([A-Z])$/i',$line,$m)) { $correct=$letters[strtoupper($m[1])]??null; }
            }
            if ($correct!==null&&count($choices)>=2) {
                $questions[]=new Question($shopId,$courseId,$categoryId,'multichoice',mb_substr($text,0,80),$text,['choices'=>$choices,'multiple'=>false],['choices'=>[$correct]]);
            }
        }
        return $questions;
    }
    /** @param Question[] $questions */
    private function exportGift(array $questions): string {
        $out=[];
        foreach ($questions as $q) {
            if ($q->type==='truefalse') { $out[]='::'.$q->title.':: '.$q->questionText.' {'.(!empty($q->correct['value'])?'T':'F').'}'; }
            elseif ($q->type==='numerical') { $out[]='::'.$q->title.':: '.$q->questionText.' {#'.($q->correct['value']??0).':'.($q->correct['tolerance']??0).'}'; }
            elseif ($q->type==='shortanswer') { $out[]='::'.$q->title.':: '.$q->questionText.' {'.implode(' ',array_map(fn($a)=>'='.$a,$q->correct['answers']??[])).'}'; }
            elseif ($q->type==='multichoice') {
                $parts=[]; foreach($q->options['choices']??[] as $choice){$parts[]=(in_array(array_search($choice,$q->options['choices']??[],true),$q->correct['choices']??[],true)?'=':'~').$choice;}
                $out[]='::'.$q->title.':: '.$q->questionText.' {'.implode(' ',$parts).'}';
            }
        }
        return implode("\n\n",$out)."\n";
    }
    /** @param Question[] $questions */
    private function exportXml(array $questions): string {
        $xml=new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><quiz></quiz>');
        foreach ($questions as $q) {
            $node=$xml->addChild('question'); $node->addAttribute('type',$q->type);
            $node->addChild('name')->addChild('text',$q->title);
            $qt=$node->addChild('questiontext'); $qt->addAttribute('format','html'); $qt->addChild('text',$q->questionText);
            if ($q->type==='multichoice') {
                foreach($q->options['choices']??[] as $choice){$a=$node->addChild('answer');$a->addAttribute('fraction',in_array(array_search($choice,$q->options['choices']??[],true),$q->correct['choices']??[],true)?'100':'0');$a->addChild('text',(string)$choice);}
            } elseif ($q->type==='truefalse') {
                foreach(['true','false'] as $value){$a=$node->addChild('answer');$a->addAttribute('fraction',(($value==='true')===!empty($q->correct['value']))?'100':'0');$a->addChild('text',$value);}
            } elseif ($q->type==='shortanswer') {
                foreach($q->correct['answers']??[] as $answer){$a=$node->addChild('answer');$a->addAttribute('fraction','100');$a->addChild('text',(string)$answer);}
            } elseif ($q->type==='numerical') {
                $a=$node->addChild('answer');$a->addAttribute('fraction','100');$a->addChild('text',(string)($q->correct['value']??0));$a->addChild('tolerance',(string)($q->correct['tolerance']??0));
            }
        }
        return $xml->asXML() ?: '';
    }
    /** @param Question[] $questions */
    private function exportAiken(array $questions): string {
        $out=[];
        foreach ($questions as $q) {
            if ($q->type!=='multichoice') { continue; }
            $lines=[$q->questionText]; $correctLetter='A';
            foreach(array_values($q->options['choices']??[]) as $i=>$choice){$letter=chr(65+$i);$lines[]=$letter.'. '.$choice;if(in_array($i,$q->correct['choices']??[],true)){$correctLetter=$letter;}}
            $lines[]='ANSWER: '.$correctLetter; $out[]=implode("\n",$lines);
        }
        return implode("\n\n",$out)."\n";
    }
}
