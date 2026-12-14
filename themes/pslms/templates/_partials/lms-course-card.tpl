{*
  Card de curso. Recebe DTO pronto em $pslmsCourse, sem consulta e sem regra.
  Campos esperados: title, url, workloadLabel, formatLabel, accessLabel, statusLabel, coverUrl, coverAlt.
*}
<article class="pslms-course-card">
  {if isset($pslmsCourse.coverUrl) && $pslmsCourse.coverUrl}
    <img class="pslms-course-card__cover img-fluid" src="{$pslmsCourse.coverUrl|escape:'html':'UTF-8'}" alt="{$pslmsCourse.coverAlt|default:''|escape:'html':'UTF-8'}" loading="lazy">
  {/if}
  <h3 class="pslms-course-card__title">{$pslmsCourse.title|escape:'html':'UTF-8'}</h3>
  <div class="pslms-course-card__meta">
    {if isset($pslmsCourse.workloadLabel) && $pslmsCourse.workloadLabel}<span>{$pslmsCourse.workloadLabel|escape:'html':'UTF-8'}</span>{/if}
    {if isset($pslmsCourse.formatLabel) && $pslmsCourse.formatLabel}<span>{$pslmsCourse.formatLabel|escape:'html':'UTF-8'}</span>{/if}
    {if isset($pslmsCourse.accessLabel) && $pslmsCourse.accessLabel}<span>{$pslmsCourse.accessLabel|escape:'html':'UTF-8'}</span>{/if}
    {if isset($pslmsCourse.statusLabel) && $pslmsCourse.statusLabel}<span class="pslms-course-card__status">{$pslmsCourse.statusLabel|escape:'html':'UTF-8'}</span>{/if}
  </div>
  {if isset($pslmsCourse.url) && $pslmsCourse.url}
    <a class="btn btn-primary mt-3" href="{$pslmsCourse.url|escape:'html':'UTF-8'}">{l s='Access course' d='Modules.Pslms.Theme'}</a>
  {/if}
</article>
