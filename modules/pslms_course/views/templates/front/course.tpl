{extends file='customer/page.tpl'}
{block name='page_title'}{$pslmsCourse->title|escape:'html':'UTF-8'}{/block}
{block name='page_content'}
  {if $pslmsCourse->summary}<p>{$pslmsCourse->summary|escape:'html':'UTF-8'}</p>{/if}
  <p><a class="btn btn-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourse->slug|escape:'url'}/atividades">{l s='Course activities' d='Modules.Pslmscourse.Shop'}</a> <a class="btn btn-outline-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourse->slug|escape:'url'}/notas">{l s='My grades' d='Modules.Pslmscourse.Shop'}</a> <a class="btn btn-outline-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourse->slug|escape:'url'}/quizzes">{l s='Quizzes' d='Modules.Pslmscourse.Shop'}</a> <a class="btn btn-outline-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourse->slug|escape:'url'}/midias">{l s='Media' d='Modules.Pslmscourse.Shop'}</a> <a class="btn btn-outline-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourse->slug|escape:'url'}/conclusao">{l s='Completion' d='Modules.Pslmscourse.Shop'}</a></p>
  {if $pslmsSections|count}
    <ol class="pslms-course-sections">
    {foreach from=$pslmsSections item=section}
      {if $section->visible}
        <li class="pslms-course-section">
          <h3>{$section->title|escape:'html':'UTF-8'}</h3>
          {if $section->summary}<p>{$section->summary|escape:'html':'UTF-8'}</p>{/if}
        </li>
      {/if}
    {/foreach}
    </ol>
  {else}
    <p>{l s='Course content will be available soon.' d='Modules.Pslmscourse.Shop'}</p>
  {/if}
{/block}
