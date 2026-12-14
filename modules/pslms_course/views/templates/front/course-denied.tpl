{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Course access' d='Modules.Pslmscourse.Shop'}{/block}
{block name='page_content'}
  <p>{l s='You do not have active access to this course.' d='Modules.Pslmscourse.Shop'}</p>
  {if isset($pslmsDenyReason) && $pslmsDenyReason}<p>{$pslmsDenyReason|escape:'html':'UTF-8'}</p>{/if}
  <a class="btn btn-primary" href="{$urls.base_url}meus-cursos">{l s='My courses' d='Modules.Pslmscourse.Shop'}</a>
{/block}
