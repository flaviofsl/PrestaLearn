{extends file='customer/page.tpl'}
{block name='page_title'}{$pslmsQuiz->title|escape:'html':'UTF-8'}{/block}
{block name='page_content'}
{if $pslmsQuiz->intro}<p>{$pslmsQuiz->intro|escape:'html':'UTF-8'}</p>{/if}
{if isset($pslmsQuizError) && $pslmsQuizError}<p class="alert alert-warning">{$pslmsQuizError|escape:'html':'UTF-8'}</p>{/if}
{if $pslmsAttempt && $pslmsAttempt->status != 'in_progress'}
<p><strong>Result:</strong> {$pslmsAttempt->grade} / {$pslmsAttempt->maxGrade} ({$pslmsAttempt->percent|string_format:'%.2f'}%)
{if $pslmsAttempt->status == 'submitted'} - waiting manual grading{/if}
{if $pslmsAttempt->passed($pslmsQuiz)} - passed{elseif $pslmsAttempt->status == 'graded'} - not passed{/if}</p>
{foreach from=$pslmsQuizQuestions item=row}
<section><h3>{$row.question->title|escape:'html':'UTF-8'}</h3><p>{$row.question->questionText|escape:'html':'UTF-8'}</p>
{if isset($pslmsAnswers[$row.question->id])}<p>Mark: {$pslmsAnswers[$row.question->id]->markAwarded} / {$row.mark}
{if $pslmsAnswers[$row.question->id]->feedback}<br>{$pslmsAnswers[$row.question->id]->feedback|escape:'html':'UTF-8'}{/if}</p>{/if}</section>
{/foreach}
{elseif $pslmsAttempt}
<form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/quiz/{$pslmsQuiz->id}/entregar">
{foreach from=$pslmsQuizQuestions item=row}
<section class="pslms-quiz-question"><h3>{$row.question->title|escape:'html':'UTF-8'} <small>({$row.mark})</small></h3>
<p>{$row.question->questionText|escape:'html':'UTF-8'}</p>
{if $row.question->type == 'multichoice'}
{foreach from=$row.question->options.choices item=choice key=index}
<label class="d-block"><input type="{if $row.question->options.multiple}checkbox{else}radio{/if}" name="q{$row.question->id}_choices[]" value="{$index}"> {$choice|escape:'html':'UTF-8'}</label>
{/foreach}
{elseif $row.question->type == 'truefalse'}
<label class="d-block"><input type="radio" name="q{$row.question->id}_value" value="1"> True</label>
<label class="d-block"><input type="radio" name="q{$row.question->id}_value" value="0"> False</label>
{elseif $row.question->type == 'shortanswer'}
<input class="form-control" type="text" name="q{$row.question->id}_text">
{elseif $row.question->type == 'numerical'}
<input class="form-control" type="number" step="any" name="q{$row.question->id}_value">
{elseif $row.question->type == 'matching'}
{foreach from=$row.question->correct.pairs item=definition key=term}
<div class="form-group"><label>{$term|escape:'html':'UTF-8'}</label>
<select class="form-control" name="q{$row.question->id}_pairs[{$term|escape:'html':'UTF-8'}]">
{foreach from=$row.question->options.definitions item=option}<option value="{$option|escape:'html':'UTF-8'}">{$option|escape:'html':'UTF-8'}</option>{/foreach}
</select></div>{/foreach}
{elseif $row.question->type == 'calculated' || $row.question->type == 'calculatedsimple'}
<input class="form-control" type="number" step="any" name="q{$row.question->id}_value">
{elseif $row.question->type == 'calculatedmulti'}
{foreach from=$row.question->options.choices item=choice key=index}
<label class="d-block"><input type="radio" name="q{$row.question->id}_choices[]" value="{$index}"> {$choice|escape:'html':'UTF-8'}</label>
{/foreach}
{elseif $row.question->type == 'ordering'}
{foreach from=$row.question->options.items item=item key=index}
<div class="form-group"><label>Position {$index+1}</label><select class="form-control" name="q{$row.question->id}_order[]">
{foreach from=$row.question->options.items item=option}<option value="{$option|escape:'html':'UTF-8'}">{$option|escape:'html':'UTF-8'}</option>{/foreach}
</select></div>{/foreach}
{elseif $row.question->type == 'multianswer'}
{foreach from=$row.question->correct.subquestions item=sub key=index}
<input class="form-control mb-2" type="text" name="q{$row.question->id}_subanswers[{$index}]" placeholder="Answer {$index+1}">
{/foreach}
{elseif $row.question->type == 'ddimageortext' || $row.question->type == 'ddmarker' || $row.question->type == 'ddwtos' || $row.question->type == 'gapselect'}
<p>Placements JSON, for example {"zone1":"Label"} or {"zone1":{"x":0.5,"y":0.5}} for marker.</p>
<textarea class="form-control" name="q{$row.question->id}_placements" rows="3">{}</textarea>
{elseif $row.question->type == 'description'}
<p><em>Information only, not graded.</em></p>
{elseif $row.question->type == 'essay'}
<textarea class="form-control" name="q{$row.question->id}_text" rows="6"></textarea>
{/if}</section>
{/foreach}
<button class="btn btn-primary" type="submit">{l s='Submit quiz' d='Modules.Pslmsquiz.Shop'}</button></form>
{/if}
<h3 class="mt-4">Attempts</h3>
<ul>{foreach from=$pslmsAttempts item=attempt}<li>#{$attempt->attemptNumber} - {$attempt->status|escape:'html':'UTF-8'} - {$attempt->percent|string_format:'%.2f'}%</li>{/foreach}</ul>
{/block}
