{extends file='customer/page.tpl'}
{block name='page_title'}{l s='Self enrolment' d='Modules.Pslmsenrolment.Shop'}{/block}
{block name='page_content'}
<form method="post">
  <div class="form-group"><label for="pslms_course_id">{l s='Course ID' d='Modules.Pslmsenrolment.Shop'}</label>
  <input id="pslms_course_id" class="form-control" type="number" name="course_id" required></div>
  <div class="form-group"><label for="pslms_enrolment_key">{l s='Enrolment key' d='Modules.Pslmsenrolment.Shop'}</label>
  <input id="pslms_enrolment_key" class="form-control" type="text" name="enrolment_key"></div>
  <button class="btn btn-primary" type="submit" name="submitPslmsSelfEnrol" value="1">{l s='Enrol' d='Modules.Pslmsenrolment.Shop'}</button>
</form>
{/block}
