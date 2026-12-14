{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Quiz' d='Modules.Pslmsquiz.Shop'}{/block}
{block name='page_content'}
<p>{l s='You do not have active access to this quiz.' d='Modules.Pslmsquiz.Shop'}</p>
{if isset($pslmsDenyReason) && $pslmsDenyReason}<p>{$pslmsDenyReason|escape:'html':'UTF-8'}</p>{/if}
<a class="btn btn-primary" href="{$urls.base_url}meus-cursos">{l s='My courses' d='Modules.Pslmsquiz.Shop'}</a>
{/block}
