<div class="pslms-product-courses mt-3">
{foreach from=$pslmsProductCourses item=item}
  <article class="pslms-course-card">
    <h3 class="pslms-course-card__title">{$item.course->title|escape:'html':'UTF-8'}</h3>
    {if $item.course->summary}<p>{$item.course->summary|escape:'html':'UTF-8'}</p>{/if}
    <div class="pslms-course-card__meta">
      {if $item.course->workloadMinutes}<span>{$item.course->workloadMinutes} min</span>{/if}
      <span>{$item.course->format|escape:'html':'UTF-8'}</span>
      {if $item.course->accessDays}<span>{$item.course->accessDays} {l s='days of access' d='Modules.Pslmscourse.Shop'}</span>{/if}
      {if $item.enrolled}<span class="pslms-course-card__status">{l s='Already enrolled' d='Modules.Pslmscourse.Shop'}</span>{/if}
    </div>
    {if $item.enrolled}
      <a class="btn btn-primary mt-3" href="{$urls.base_url}meus-cursos/{$item.course->slug|escape:'url'}">{l s='Access course' d='Modules.Pslmscourse.Shop'}</a>
    {/if}
  </article>
{/foreach}
</div>
