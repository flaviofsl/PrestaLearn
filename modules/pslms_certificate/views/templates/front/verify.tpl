{extends file='page.tpl'}
{block name='page_title'}{l s='Certificate verification' d='Modules.Pslmscertificate.Shop'}{/block}
{block name='page_content'}
{if $pslmsCertificate}
<p><strong>{$pslmsCertificate->status|escape:'html':'UTF-8'}</strong></p>
<p>{$pslmsCertificate->studentName|escape:'html':'UTF-8'}</p>
<p>{$pslmsCertificate->courseTitle|escape:'html':'UTF-8'}</p>
{if $pslmsCertificate->workloadMinutes}<p>Workload: {$pslmsCertificate->workloadMinutes} minutes</p>{/if}
<p>Completed at: {$pslmsCertificate->completedAt|escape:'html':'UTF-8'}</p>
<p>Issued at: {$pslmsCertificate->issuedAt|escape:'html':'UTF-8'}</p>
<p>Code: {$pslmsCertificate->publicCode|escape:'html':'UTF-8'}</p>
{else}<p>{l s='Certificate not found.' d='Modules.Pslmscertificate.Shop'}</p>{/if}
{/block}
