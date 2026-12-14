{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Quizzes' d='Modules.Pslmsquiz.Shop'}{/block}
{block name='page_content'}
<ul>{foreach from=$pslmsQuizzes item=quiz}
<li><a href="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/quiz/{$quiz->id}">{$quiz->title|escape:'html':'UTF-8'}</a>
{if $quiz->maxAttempts} - max {$quiz->maxAttempts} attempts{/if}{if $quiz->timeLimitMinutes} - {$quiz->timeLimitMinutes} min{/if}</li>
{foreachelse}<li>{l s='No quiz yet.' d='Modules.Pslmsquiz.Shop'}</li>{/foreach}</ul>
{/block}
