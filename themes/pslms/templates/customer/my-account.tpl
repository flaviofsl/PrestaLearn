{extends file='parent:customer/my-account.tpl'}

{block name='display_customer_account' append}
  <a class="account-menu__link pslms-my-courses-link" id="pslms_my_courses_link" href="{$urls.base_url}meus-cursos">
    <i class="account-menu__icon material-icons" aria-hidden="true">&#xE80C;</i>
    {l s='My courses' d='Modules.Pslms.Theme'}
  </a>
  <a class="list-group-item" href="{$urls.base_url}meus-cursos/mensagens">{l s='Messages' d='Shop.Theme.Customeraccount'}</a>
{/block}
