{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Media' d='Modules.Pslmsmedia.Shop'}{/block}
{block name='page_content'}
<p>{l s='You do not have active access to this media.' d='Modules.Pslmsmedia.Shop'}</p>
<a class="btn btn-primary" href="{$urls.base_url}meus-cursos">{l s='My courses' d='Modules.Pslmsmedia.Shop'}</a>
{/block}
