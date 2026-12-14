<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
/** Cria as 501 tabelas mdl_* do Moodle 5.3 como estao, sem apagar instalacao antiga. */
final class MoodleCompatInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        $sql=file_get_contents(__DIR__.'/../../../sql/moodle-5.3-schema.sql');
        if ($sql===false) { return false; }
        foreach (array_filter(array_map('trim',explode(";\n",$sql))) as $statement) {
            $statement=preg_replace('/^--.*$/m','',$statement) ?? $statement;
            if (trim($statement)==='') { continue; }
            try { $this->connection->executeStatement($statement); }
            catch (DbalException) { return false; }
        }
        return true;
    }
    public function missingTables(): array {
        $expected=[];
        $sql=(string)file_get_contents(__DIR__.'/../../../sql/moodle-5.3-schema.sql');
        preg_match_all('/CREATE TABLE IF NOT EXISTS `(mdl_[a-z0-9_]+)`/',$sql,$m);
        $expected=$m[1];
        $existing=$this->connection->fetchFirstColumn("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'mdl\\_%'");
        return array_values(array_diff($expected,$existing));
    }
}
