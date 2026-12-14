<?php
declare(strict_types=1);
namespace Pslms\Activities\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\ActivityTypeRegistry;
final class ActivityTypeRegistryTest extends TestCase {
    public function testWaveOneTypesAndValidation(): void {
        $registry=new ActivityTypeRegistry();
        self::assertSame(['label','page','resource','url','folder','book','lesson','subsection','choice','feedback','glossary','forum','assign','workshop','wiki','data','scorm','imscp','h5pactivity','lti','bigbluebuttonbn','media'],$registry->types());
        $registry->validateContent('page',['content_html'=>'<p>Oi</p>']);
        $registry->validateContent('book',['chapters'=>[['title'=>'Cap 1','content_html'=>'<p>Texto</p>']]]);
        $this->expectException(\InvalidArgumentException::class);
        $registry->validateContent('url',['url'=>'javascript:alert(1)']);
    }
    public function testQuizIsNotInWaveOne(): void {
        $this->expectException(\InvalidArgumentException::class);
        (new ActivityTypeRegistry())->validateContent('quiz',[]);
    }
}
