{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Learning profile' d='Modules.Pslmsidentity.Shop'}{/block}
{block name='page_content'}
  <form method="post" class="pslms-profile-form">
    <div class="form-group">
      <label for="pslms_display_name">{l s='Display name' d='Modules.Pslmsidentity.Shop'}</label>
      <input id="pslms_display_name" class="form-control" type="text" name="display_name" required value="{$pslmsProfile->displayName|escape:'html':'UTF-8'}">
    </div>
    <div class="form-group">
      <label for="pslms_bio">{l s='Bio' d='Modules.Pslmsidentity.Shop'}</label>
      <textarea id="pslms_bio" class="form-control" name="bio" rows="4">{$pslmsProfile->bio|escape:'html':'UTF-8'}</textarea>
    </div>
    <div class="form-group">
      <label for="pslms_timezone">{l s='Timezone' d='Modules.Pslmsidentity.Shop'}</label>
      <input id="pslms_timezone" class="form-control" type="text" name="timezone" required value="{$pslmsProfile->timezone|escape:'html':'UTF-8'}">
    </div>
    <div class="form-group">
      <label for="pslms_locale">{l s='Locale' d='Modules.Pslmsidentity.Shop'}</label>
      <input id="pslms_locale" class="form-control" type="text" name="locale" required value="{$pslmsProfile->locale|escape:'html':'UTF-8'}">
    </div>
    <button class="btn btn-primary" type="submit" name="submitPslmsProfile" value="1">{l s='Save' d='Shop.Theme.Actions'}</button>
  </form>
{/block}
