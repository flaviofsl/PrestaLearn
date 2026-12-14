<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain;
final class TemplateRenderer {
    /** @param array<string,mixed> $variables */
    public function render(string $template,array $variables): string {
        return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/',function(array $m) use ($variables): string {
            $value=$variables[$m[1]]??'';
            return is_scalar($value)?(string)$value:'';
        },$template) ?? $template;
    }
    /** Templates padrao quando a loja ainda nao cadastrou os dela. */
    public function defaultTemplate(string $eventName,string $channel): ?NotificationTemplate {
        $defaults=[
            'StudentEnrolled'=>['Matricula confirmada','Ola {{customer_name}}, sua matricula no curso {{course_title}} esta ativa. Acesse Meus cursos para comecar.',true],
            'GradePosted'=>['Nova nota lancada','Ola {{customer_name}}, uma nova nota foi lancada no curso {{course_title}}: {{grade}}.',false],
            'QuizGraded'=>['Quiz corrigido','Ola {{customer_name}}, seu quiz {{quiz_title}} foi corrigido com {{percent}}%.',false],
            'AssignDeadlineSoon'=>['Prazo de entrega proximo','Ola {{customer_name}}, a entrega {{activity_title}} vence em {{due_at}}.',false],
            'ForumReply'=>['Nova resposta no forum','Ola {{customer_name}}, houve uma nova resposta no forum {{activity_title}}.',false],
            'CourseCompleted'=>['Curso concluido','Ola {{customer_name}}, voce concluiu o curso {{course_title}}. Parabens!',true],
            'CertificateIssued'=>['Certificado emitido','Ola {{customer_name}}, seu certificado do curso {{course_title}} foi emitido. Codigo {{code}}.',true],
            'ManualMessage'=>['Mensagem do curso','{{body}}',false],
        ];
        if (!isset($defaults[$eventName])) { return null; }
        [$subject,$body,$essential]=$defaults[$eventName];
        return new NotificationTemplate(0,$eventName,$channel,$subject,$body,$essential);
    }
}
