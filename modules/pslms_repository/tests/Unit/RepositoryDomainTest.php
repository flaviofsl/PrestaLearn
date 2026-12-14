<?php
declare(strict_types=1);
namespace Pslms\Repository\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Repository\Domain\DownloadAuthorizer;
use Pslms\Repository\Domain\FileRecord;
use Pslms\Repository\Domain\PackageExtractor;
use Pslms\Repository\Domain\ScormManifestParser;
use Pslms\Repository\Domain\UploadValidator;
final class RepositoryDomainTest extends TestCase {
    public function testUploadValidatorBlocksExecutableAndMimeMismatch(): void {
        $validator=new UploadValidator(1024);
        self::assertSame('pdf',$validator->validate('aula.pdf','application/pdf',100));
        try { $validator->validate('shell.php','application/pdf',100); self::fail('php should be blocked'); }
        catch (\DomainException) { self::assertTrue(true); }
        try { $validator->validate('aula.pdf','text/html',100); self::fail('mime mismatch should be blocked'); }
        catch (\DomainException) { self::assertTrue(true); }
    }
    public function testManifestParserAndPathTraversal(): void {
        $xml='<?xml version="1.0"?><manifest><organizations><organization><item identifierref="RES1"/></organization></organizations><resources><resource identifier="RES1" href="launch/index.html"/></resources></manifest>';
        self::assertSame('launch/index.html',(new ScormManifestParser())->launchPath($xml));
        $this->expectException(\DomainException::class);
        (new PackageExtractor())->assertSafePath('../secret.txt');
    }
    public function testDownloadAuthorizer(): void {
        $authorizer=new DownloadAuthorizer();
        $material=new FileRecord(1,5,null,'course_material','a.pdf','hash.pdf','application/pdf',10,str_repeat('a',64),'clean',1);
        self::assertTrue($authorizer->canDownload($material,10,true,false));
        self::assertFalse($authorizer->canDownload($material,10,false,false));
        $submission=new FileRecord(1,5,10,'assign_submission','a.pdf','hash.pdf','application/pdf',10,str_repeat('b',64),'pending',2);
        self::assertTrue($authorizer->canDownload($submission,10,false,false));
        self::assertFalse($authorizer->canDownload($submission,11,true,false));
        self::assertTrue($authorizer->canDownload($submission,99,false,true));
    }
}
