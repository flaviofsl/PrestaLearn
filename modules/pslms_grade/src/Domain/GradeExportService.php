<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
/** Exportacao de nota CSV, TXT, XML e XLS/ODS como tabela HTML compativel. */
final class GradeExportService {
    public function export(array $rows,string $format): string {
        return match(strtolower($format)) {
            'csv'=>$this->delimited($rows,','),
            'txt'=>$this->delimited($rows,"\t"),
            'xml'=>$this->xml($rows),
            'xls','ods','html'=>$this->htmlTable($rows),
            default=>throw new \InvalidArgumentException('Unsupported grade export format.'),
        };
    }
    private function delimited(array $rows,string $delimiter): string {
        if ($rows===[]) { return ''; }
        $out=fopen('php://temp','r+');
        fputcsv($out,array_keys($rows[0]),$delimiter);
        foreach ($rows as $row) { fputcsv($out,array_values($row),$delimiter); }
        rewind($out);
        return stream_get_contents($out) ?: '';
    }
    private function xml(array $rows): string {
        $xml=new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><grades></grades>');
        foreach ($rows as $row) {
            $node=$xml->addChild('grade');
            foreach ($row as $key=>$value) { $node->addChild((string)$key,(string)$value); }
        }
        return $xml->asXML() ?: '';
    }
    private function htmlTable(array $rows): string {
        if ($rows===[]) { return '<table></table>'; }
        $html='<table><thead><tr>';
        foreach (array_keys($rows[0]) as $key) { $html.='<th>'.htmlspecialchars((string)$key,ENT_QUOTES,'UTF-8').'</th>'; }
        $html.='</tr></thead><tbody>';
        foreach ($rows as $row) {
            $html.='<tr>';
            foreach ($row as $value) { $html.='<td>'.htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8').'</td>'; }
            $html.='</tr>';
        }
        return $html.'</tbody></table>';
    }
}
