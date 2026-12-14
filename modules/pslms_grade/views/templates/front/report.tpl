{extends file='customer/page.tpl'}
{block name='page_title'}{l s='My grades' d='Modules.Pslmsgrade.Shop'}{/block}
{block name='page_content'}
{if $pslmsGradeReport.course_percent !== null}
<p><strong>{l s='Course total' d='Modules.Pslmsgrade.Shop'}:</strong> {$pslmsGradeReport.course_percent|string_format:'%.2f'}%{if $pslmsGradeReport.letter} ({$pslmsGradeReport.letter|escape:'html':'UTF-8'}){/if}</p>
{/if}
{foreach from=$pslmsGradeReport.categories item=row}
<section class="pslms-grade-category">
<h3>{$row.category->title|escape:'html':'UTF-8'}{if $row.percent !== null} - {$row.percent|string_format:'%.2f'}%{/if}</h3>
<table class="table"><thead><tr><th>Item</th><th>Grade</th><th>Max</th><th>Percent</th><th>Feedback</th></tr></thead><tbody>
{foreach from=$row.items item=item}
<tr><td>{$item->title|escape:'html':'UTF-8'}</td>
{if isset($pslmsGradeReport.grades[$item->id])}
<td>{$pslmsGradeReport.grades[$item->id]->grade}</td><td>{$item->maxGrade}</td>
<td>{($pslmsGradeReport.grades[$item->id]->grade / $item->maxGrade * 100)|string_format:'%.2f'}%</td>
<td>{$pslmsGradeReport.grades[$item->id]->feedback|escape:'html':'UTF-8'}</td>
{else}<td>-</td><td>{$item->maxGrade}</td><td>-</td><td></td>{/if}</tr>
{foreachelse}<tr><td colspan="5">No item.</td></tr>{/foreach}
</tbody></table></section>
{foreachelse}<p>{l s='No grade yet.' d='Modules.Pslmsgrade.Shop'}</p>{/foreach}
{/block}
