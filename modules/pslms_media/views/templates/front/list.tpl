{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Media' d='Modules.Pslmsmedia.Shop'}{/block}
{block name='page_content'}
<ul>{foreach from=$pslmsMediaItems item=item}
<li><a href="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/midia/{$item->id}">{$item->title|escape:'html':'UTF-8'}</a>
{if isset($pslmsMediaProgress[$item->id])} - {$pslmsMediaProgress[$item->id]->percent|string_format:'%.0f'}%{if $pslmsMediaProgress[$item->id]->completed} - completed{/if}{/if}</li>
{foreachelse}<li>{l s='No media yet.' d='Modules.Pslmsmedia.Shop'}</li>{/foreach}</ul>
{/block}
