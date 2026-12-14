{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Notification preferences' d='Modules.Pslmscommunication.Shop'}{/block}
{block name='page_content'}
<form method="post">
<label class="d-block"><input type="checkbox" name="pref_email" value="1" {if $pslmsPreferences.email}checked{/if}> Email</label>
<label class="d-block"><input type="checkbox" name="pref_whatsapp" value="1" {if $pslmsPreferences.whatsapp}checked{/if}> WhatsApp</label>
<label class="d-block"><input type="checkbox" name="pref_internal" value="1" {if $pslmsPreferences.internal}checked{/if}> Internal messages</label>
<p>Essential notices, such as enrolment confirmation, are always sent.</p>
<button class="btn btn-primary" type="submit" name="save_preferences" value="1">{l s='Save' d='Modules.Pslmscommunication.Shop'}</button>
</form>
{/block}
