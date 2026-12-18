<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\ActivityTypeRegistry;
/**
 * Regressao do sync mdl_*: syncActivity monta a tabela como mdl_<tipo>, entao
 * todo tipo do registry precisa ter tabela no schema portado, exceto 'media',
 * que nao existe nas 501 tabelas do Moodle 5.3 e e ignorado pela guarda de
 * existencia em MoodleSyncService::syncActivity (contado como skipped).
 * Se um tipo novo entrar sem tabela, este teste falha antes do sync quebrar
 * num banco real.
 */
final class MoodleSyncSchemaTest extends TestCase {
    public function testEveryActivityTypeExceptMediaHasMdlTable(): void {
        $schema=(string)file_get_contents(__DIR__.'/../../sql/moodle-5.3-schema.sql');
        preg_match_all('/CREATE TABLE IF NOT EXISTS `(mdl_[a-z0-9_]+)`/',$schema,$m);
        $tables=array_flip($m[1]);
        self::assertCount(501,$tables);
        foreach ((new ActivityTypeRegistry())->types() as $type) {
            if ($type==='media') {
                self::assertArrayNotHasKey('mdl_media',$tables);
                continue;
            }
            self::assertArrayHasKey('mdl_'.$type,$tables,'Tipo sem tabela mdl_: '.$type);
        }
    }
}
