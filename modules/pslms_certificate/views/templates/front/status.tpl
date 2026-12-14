{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Course completion' d='Modules.Pslmscertificate.Shop'}{/block}
{block name='page_content'}
<p>Activity progress: {$pslmsCompletion->activityPercent|string_format:'%.0f'}%</p>
{if $pslmsCompletion->gradePercent !== null}<p>Grade: {$pslmsCompletion->gradePercent|string_format:'%.0f'}%</p>{/if}
{if $pslmsCompletion->completed}<p>{l s='Course completed.' d='Modules.Pslmscertificate.Shop'}</p>
{if $pslmsCertificate}<p><a class="btn btn-primary" href="{$urls.base_url}meus-cursos/certificados/{$pslmsCertificate->id}/pdf">{l s='Download certificate' d='Modules.Pslmscertificate.Shop'}</a></p>{/if}
{else}<p>{l s='Missing criteria:' d='Modules.Pslmscertificate.Shop'}</p><ul>{foreach from=$pslmsCompletion->missing item=item}<li>{$item|escape:'html':'UTF-8'}</li>{/foreach}</ul>{/if}
{/block}
