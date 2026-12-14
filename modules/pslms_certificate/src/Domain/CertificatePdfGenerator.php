<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
/** PDF A4 paisagem minimo, sem biblioteca externa. Modelo visual rico entra depois. */
final class CertificatePdfGenerator {
    public function generate(Certificate $certificate,string $verificationUrl): string {
        $workload=$certificate->workloadMinutes!==null?round($certificate->workloadMinutes/60,2).' hours':'';
        $lines=[
            'Certificate of Completion',
            '',
            $certificate->studentName,
            'completed the course',
            $certificate->courseTitle,
            $workload!==''?'Workload: '.$workload:'',
            'Completed at: '.$certificate->completedAt,
            'Issued at: '.$certificate->issuedAt,
            'Verification code: '.$certificate->publicCode,
            'Verify at: '.$verificationUrl,
            'Status: '.$certificate->status,
        ];
        $content="BT /F1 28 Tf 120 430 Td ";
        foreach ($lines as $index=>$line) {
            if ($index>0) { $content.='0 -34 Td '; }
            $size=$index===0?28:16;
            $content.='/F1 '.$size.' Tf ('.$this->escape($line).') Tj ';
        }
        $content.='ET';
        $objects=[];
        $objects[]='<< /Type /Catalog /Pages 2 0 R >>';
        $objects[]='<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[]='<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>';
        $objects[]='<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[]='<< /Length '.strlen($content).' >>'."\nstream\n".$content."\nendstream";
        $pdf="%PDF-1.4\n"; $offsets=[];
        foreach ($objects as $i=>$object) {
            $offsets[] = strlen($pdf);
            $pdf.=($i+1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref=strlen($pdf);
        $pdf.="xref\n0 ".(count($objects)+1)."\n0000000000 65535 f \n";
        foreach ($offsets as $offset) { $pdf.=sprintf('%010d 00000 n ',$offset)."\n"; }
        $pdf.="trailer\n<< /Size ".(count($objects)+1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
        return $pdf;
    }
    private function escape(string $text): string {
        $ascii=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text);
        return str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$ascii===false?$text:$ascii);
    }
}
