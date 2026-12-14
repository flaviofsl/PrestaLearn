{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Course activities' d='Modules.Pslmsactivities.Shop'}{/block}
{block name='page_content'}
<p>{l s='Progress' d='Modules.Pslmsactivities.Shop'}: {$pslmsProgressPercent}%</p>
{if $pslmsActivities|count}
<ul class="pslms-activity-list">
{foreach from=$pslmsActivities item=activity}
  <li class="pslms-activity-item">
    {if isset($pslmsSections[$activity->sectionId])}<small>{$pslmsSections[$activity->sectionId].title|escape:'html':'UTF-8'}</small><br>{/if}
    {if $activity->type == 'label'}
      <strong>{$activity->title|escape:'html':'UTF-8'}</strong>
      <p>{$activity->content.text|default:''|escape:'html':'UTF-8'}</p>
    {elseif $activity->type == 'subsection'}
      <strong>{$activity->title|escape:'html':'UTF-8'}</strong>
      {if $activity->summary}<p>{$activity->summary|escape:'html':'UTF-8'}</p>{/if}
    {else}
      <a href="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$activity->id}">{$activity->title|escape:'html':'UTF-8'}</a>
      <span>({$activity->type|escape:'html':'UTF-8'})</span>
    {/if}
    {if isset($pslmsCompletions[$activity->id]) && $pslmsCompletions[$activity->id]->isCompleted()}
      <span class="badge badge-success">{l s='Completed' d='Modules.Pslmsactivities.Shop'}</span>
    {/if}
  </li>
{/foreach}
</ul>
{else}<p>{l s='No activity yet.' d='Modules.Pslmsactivities.Shop'}</p>{/if}
{/block}
