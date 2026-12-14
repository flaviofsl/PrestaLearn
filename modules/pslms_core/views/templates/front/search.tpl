{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Search my courses' d='Modules.Pslmscore.Shop'}{/block}
{block name='page_content'}
<form method="get"><input type="search" name="q" value="{$pslmsQuery|escape:'html'}" minlength="2" required><button type="submit">{l s='Search' d='Modules.Pslmscore.Shop'}</button></form>
<ul>{foreach $pslmsResults as $result}<li>{$result.type|escape:'html'}: {$result.title|escape:'html'} <small>{$result.detail|escape:'html'}</small></li>{foreachelse}<li>{l s='No results.' d='Modules.Pslmscore.Shop'}</li>{/foreach}</ul>
{/block}
