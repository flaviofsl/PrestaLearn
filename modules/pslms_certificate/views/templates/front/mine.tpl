{extends file='customer/page.tpl'}
{block name='page_title'}{l s='My certificates' d='Modules.Pslmscertificate.Shop'}{/block}
{block name='page_content'}
<ul>{foreach from=$pslmsCertificates item=cert}
<li>{$cert->courseTitle|escape:'html':'UTF-8'} - {$cert->status|escape:'html':'UTF-8'} - {$cert->publicCode|escape:'html':'UTF-8'}
{if $cert->status == 'issued'} <a href="{$urls.base_url}meus-cursos/certificados/{$cert->id}/pdf">{l s='Download PDF' d='Modules.Pslmscertificate.Shop'}</a>{/if}
<a href="{$urls.base_url}certificado/{$cert->publicCode|escape:'url'}">{l s='Verify' d='Modules.Pslmscertificate.Shop'}</a></li>
{foreachelse}<li>{l s='No certificate yet.' d='Modules.Pslmscertificate.Shop'}</li>{/foreach}</ul>
{/block}
