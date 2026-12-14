{extends file='customer/page.tpl'}
{block name='page_title'}{l s='My courses' d='Modules.Pslmsenrolment.Shop'}{/block}
{block name='page_content'}
  {if $pslmsEnrolments|count}
    <div class="row">
    {foreach from=$pslmsEnrolments item=item}
      <div class="col-md-6 mb-3">
        <article class="pslms-course-card">
          <h3 class="pslms-course-card__title">{$item.course.title|default:'Course'|escape:'html':'UTF-8'}</h3>
          <div class="pslms-course-card__meta">
            <span class="pslms-course-card__status">{$item.enrolment->status|escape:'html':'UTF-8'}</span>
            {if $item.enrolment->endsAt}<span>{l s='Until' d='Modules.Pslmsenrolment.Shop'} {$item.enrolment->endsAt|date_format:'%d/%m/%Y'}</span>{/if}
          </div>
          {if !$item.denyReason && $item.course}
            <a class="btn btn-primary mt-3" href="{$urls.base_url}meus-cursos/{$item.course.slug|escape:'url'}">{l s='Access course' d='Modules.Pslmsenrolment.Shop'}</a>
          {elseif $item.denyReason}
            <p class="mt-3">{$item.denyReason|escape:'html':'UTF-8'}</p>
          {/if}
        </article>
      </div>
    {/foreach}
    </div>
  {else}
    <p>{l s='You are not enrolled in any course yet.' d='Modules.Pslmsenrolment.Shop'}</p>
  {/if}
{/block}
