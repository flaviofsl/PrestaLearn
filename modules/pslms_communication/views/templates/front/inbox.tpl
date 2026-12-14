{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Messages' d='Modules.Pslmscommunication.Shop'}{/block}
{block name='page_content'}
{foreach from=$pslmsMessages item=message}
<article class="pslms-message{if !$message.read_at} unread{/if}">
<h3>{$message.subject|escape:'html':'UTF-8'}</h3>
<p>{$message.body|escape:'html':'UTF-8'|nl2br}</p>
<small>{$message.created_at|escape:'html':'UTF-8'}</small>
{if !$message.read_at}<p><a href="{$urls.base_url}meus-cursos/mensagens?read={$message.id}">{l s='Mark as read' d='Modules.Pslmscommunication.Shop'}</a></p>{/if}
</article>
{foreachelse}<p>{l s='No message yet.' d='Modules.Pslmscommunication.Shop'}</p>{/foreach}
<p class="mt-3"><a href="{$urls.base_url}meus-cursos/mensagens/preferencias">{l s='Notification preferences' d='Modules.Pslmscommunication.Shop'}</a></p>
{/block}
