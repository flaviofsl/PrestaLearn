<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
/** Exportacao geral CSV, JSON, HTML, XLS/ODS compativel e PDF simples sem biblioteca. */
final class DataFormatExporter {
    public function export(array $rows,string $format,string $title='Export'): string {
        return match(strtolower($format)) {
            'csv'=>$this->csv($rows),
            'json'=>json_encode($rows,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR),
            'html','xls','ods','excel'=>$this->html($rows,$title),
            'pdf'=>$this->pdf($rows,$title),
            default=>throw new \InvalidArgumentException('Unsupported data format.'),
        };
    }
    private function csv(array $rows): string {
        if ($rows===[]) { return ''; }
        $out=fopen('php://temp','r+');
        fputcsv($out,array_keys($rows[0]));
        foreach ($rows as $row) { fputcsv($out,array_values($row)); }
        rewind($out);
        return stream_get_contents($out) ?: '';
    }
    private function html(array $rows,string $title): string {
        $html='<!doctype html><html><head><meta charset="utf-8"><title>'.htmlspecialchars($title,ENT_QUOTES,'UTF-8').'</title></head><body><h1>'.htmlspecialchars($title,ENT_QUOTES,'UTF-8').'</h1><table border="1">';
        if ($rows!==[]) {
            $html.='<thead><tr>';
            foreach (array_keys($rows[0]) as $key) { $html.='<th>'.htmlspecialchars((string)$key,ENT_QUOTES,'UTF-8').'</th>'; }
            $html.='</tr></thead><tbody>';
            foreach ($rows as $row) {
                $html.='<tr>';
                foreach ($row as $value) { $html.='<td>'.htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8').'</td>'; }
                $html.='</tr>';
            }
            $html.='</tbody>';
        }
        return $html.'</table></body></html>';
    }
    private function pdf(array $rows,string $title): string {
        $lines=[$title];
        foreach ($rows as $row) { $lines[]=implode(' | ',array_map(fn($v):string=>(string)$v,array_values($row))); }
        $text='';
        $y=800;
        foreach (array_slice($lines,0,45) as $line) {
            $escaped=str_replace(['\\','(',')'],['\\\\','\\(','\\)'],mb_substr($line,0,110));
            $text.="BT /F1 10 Tf 40 {$y} Td ({$escaped}) Tj ET\n";
            $y-=16;
        }
        $objects=[];
        $objects[]='<< /Type /Catalog /Pages 2 0 R >>';
        $objects[]='<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[]='<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>';
        $objects[]='<< /Length '.strlen($text).' >> stream'."\n".$text.'endstream';
        $objects[]='<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $pdf="%PDF-1.4\n"; $offsets=[];
        foreach ($objects as $index=>$object) {
            $offsets[] = strlen($pdf);
            $pdf.=($index+1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref=strlen($pdf);
        $pdf.="xref\n0 ".(count($objects)+1)."\n0000000000 65535 f \n";
        foreach ($offsets as $offset) { $pdf.=sprintf("%010d 00000 n \n",$offset); }
        $pdf.="trailer << /Size ".(count($objects)+1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
        return $pdf;
    }
}
