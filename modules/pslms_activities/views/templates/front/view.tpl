{extends file='customer/page.tpl'}
{block name='page_title'}{$pslmsActivity->title|escape:'html':'UTF-8'}{/block}
{block name='page_content'}
{if $pslmsActivity->summary}<p>{$pslmsActivity->summary|escape:'html':'UTF-8'}</p>{/if}
{if $pslmsActivity->type == 'page'}
  <div class="pslms-activity-content">{$pslmsActivity->content.content_html nofilter}</div>
{elseif $pslmsActivity->type == 'url'}
  <p><a href="{$pslmsActivity->content.url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">{$pslmsActivity->content.url|escape:'html':'UTF-8'}</a></p>
{elseif $pslmsActivity->type == 'resource'}
  {if $pslmsActivity->content.file_id}<p><a href="{$urls.base_url}meus-cursos/arquivo/{$pslmsActivity->content.file_id}">{$pslmsActivity->content.file_name|default:$pslmsActivity->title|escape:'html':'UTF-8'}</a></p>
  {else}<p><a href="{$pslmsActivity->content.file_url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">{$pslmsActivity->content.file_name|default:$pslmsActivity->title|escape:'html':'UTF-8'}</a></p>{/if}
{elseif $pslmsActivity->type == 'folder'}
  <ul>{foreach from=$pslmsActivity->content.items item=item}<li>{if $item.file_id}<a href="{$urls.base_url}meus-cursos/arquivo/{$item.file_id}">{$item.title|escape:'html':'UTF-8'}</a>{else}<a href="{$item.url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">{$item.title|escape:'html':'UTF-8'}</a>{/if}</li>{/foreach}</ul>
{elseif $pslmsActivity->type == 'book'}
  {foreach from=$pslmsActivity->content.chapters item=chapter}<section><h3>{$chapter.title|escape:'html':'UTF-8'}</h3><div>{$chapter.content_html nofilter}</div></section>{/foreach}
{elseif $pslmsActivity->type == 'lesson'}
  {foreach from=$pslmsActivity->content.pages item=page}<section><h3>{$page.title|escape:'html':'UTF-8'}</h3><div>{$page.content_html nofilter}</div></section>{/foreach}
{elseif $pslmsActivity->type == 'label'}
  <p>{$pslmsActivity->content.text|escape:'html':'UTF-8'}</p>
{/if}

{elseif $pslmsActivity->type == 'choice'}
  <p>{$pslmsActivity->content.question|escape:'html':'UTF-8'}</p>
  <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  {foreach from=$pslmsActivity->content.options item=option key=index}
    <label class="d-block"><input type="radio" name="option_index" value="{$index}" {if $pslmsChoiceResponse && $pslmsChoiceResponse->optionIndex == $index}checked{/if}> {$option|escape:'html':'UTF-8'} {if isset($pslmsChoiceResults[$index])}({$pslmsChoiceResults[$index]}){/if}</label>
  {/foreach}
  <button class="btn btn-primary" type="submit">{l s='Vote' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'feedback'}
  <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  {foreach from=$pslmsActivity->content.questions item=question key=index}
    <div class="form-group"><label>{$question.label|escape:'html':'UTF-8'}</label>
    {if $question.type == 'textarea'}<textarea class="form-control" name="q{$index}" {if $question.required}required{/if}></textarea>
    {elseif $question.type == 'scale'}<input class="form-control" type="number" name="q{$index}" min="1" max="5" {if $question.required}required{/if}>
    {elseif $question.type == 'choice'}<select class="form-control" name="q{$index}">{foreach from=$question.options item=option}<option value="{$option|escape:'html':'UTF-8'}">{$option|escape:'html':'UTF-8'}</option>{/foreach}</select>
    {else}<input class="form-control" type="text" name="q{$index}" {if $question.required}required{/if}>{/if}</div>
  {/foreach}
  <button class="btn btn-primary" type="submit">{l s='Submit feedback' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'glossary'}
  {if $pslmsActivity->content.intro}<p>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</p>{/if}
  {if isset($pslmsActivity->content.entries)}{foreach from=$pslmsActivity->content.entries item=entry}<p><strong>{$entry.term|escape:'html':'UTF-8'}</strong>: {$entry.definition|escape:'html':'UTF-8'}</p>{/foreach}{/if}
  {foreach from=$pslmsGlossaryEntries item=entry}<p><strong>{$entry->term|escape:'html':'UTF-8'}</strong>: {$entry->definition|escape:'html':'UTF-8'}{if !$entry->approved} <span class="badge badge-warning">pending</span>{/if}</p>{/foreach}
  {if $pslmsActivity->content.allow_student_entries}
  <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  <input class="form-control mb-2" name="term" required placeholder="Term"><textarea class="form-control mb-2" name="definition" required placeholder="Definition"></textarea>
  <button class="btn btn-primary" type="submit">{l s='Add entry' d='Modules.Pslmsactivities.Shop'}</button></form>{/if}
{elseif $pslmsActivity->type == 'forum'}
  <p>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</p>
  {foreach from=$pslmsForumTopics item=topic}
    <section class="pslms-forum-topic"><h3>{$topic->subject|escape:'html':'UTF-8'}</h3>
    {foreach from=$pslmsForumPosts[$topic->id] item=post}<p>{$post->message|escape:'html':'UTF-8'}</p>{/foreach}
    <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
    <input type="hidden" name="topic_id" value="{$topic->id}"><textarea class="form-control mb-2" name="message" required placeholder="Reply"></textarea>
    <button class="btn btn-outline-primary" type="submit">{l s='Reply' d='Modules.Pslmsactivities.Shop'}</button></form></section>
  {/foreach}
  <form method="post" class="mt-4" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  <input class="form-control mb-2" name="subject" required placeholder="Subject"><textarea class="form-control mb-2" name="message" required placeholder="Message"></textarea>
  <button class="btn btn-primary" type="submit">{l s='New topic' d='Modules.Pslmsactivities.Shop'}</button></form>

{elseif $pslmsActivity->type == 'assign'}
  <div>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</div>
  {if $pslmsActivity->content.due_at}<p>Due: {$pslmsActivity->content.due_at|escape:'html':'UTF-8'}</p>{/if}
  {if $pslmsAssignSubmission}<p>Status: {$pslmsAssignSubmission->status|escape:'html':'UTF-8'}{if $pslmsAssignSubmission->grade !== null} | Grade: {$pslmsAssignSubmission->grade}{/if}</p>
  {if $pslmsAssignSubmission->feedback}<p>Feedback: {$pslmsAssignSubmission->feedback|escape:'html':'UTF-8'}</p>{/if}{/if}
  <form method="post" enctype="multipart/form-data" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  {if $pslmsActivity->content.allow_text}<textarea class="form-control mb-2" name="submission_text" placeholder="Submission text">{$pslmsAssignSubmission->text|default:''|escape:'html':'UTF-8'}</textarea>{/if}
  {if $pslmsActivity->content.allow_file_url}<input class="form-control mb-2" name="file_url" placeholder="File URL" value="{$pslmsAssignSubmission->fileUrl|default:''|escape:'html':'UTF-8'}"><input class="form-control mb-2" type="file" name="submission_file">{if $pslmsAssignSubmission && $pslmsAssignSubmission->fileId}<p><a href="{$urls.base_url}meus-cursos/arquivo/{$pslmsAssignSubmission->fileId}">Submitted file</a></p>{/if}{/if}
  <button class="btn btn-primary" type="submit">{l s='Submit assignment' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'workshop'}
  <p>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</p>
  <p>Phase: {$pslmsActivity->content.phase|default:'submission'|escape:'html':'UTF-8'}</p>
  {foreach from=$pslmsWorkshopSubmissions item=submission}
    <section><h3>{$submission->title|escape:'html':'UTF-8'}</h3><p>{$submission->content|escape:'html':'UTF-8'}</p>
    {if $submission->fileUrl}<p><a href="{$submission->fileUrl|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">File</a></p>{/if}
    <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
    <input type="hidden" name="workshop_action" value="assess"><input type="hidden" name="submission_id" value="{$submission->id}">
    <input class="form-control mb-2" type="number" step="0.01" name="grade" placeholder="Grade">
    <textarea class="form-control mb-2" name="feedback" placeholder="Feedback"></textarea>
    <button class="btn btn-outline-primary" type="submit">{l s='Assess' d='Modules.Pslmsactivities.Shop'}</button></form></section>
  {/foreach}
  <form method="post" class="mt-4" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  <input class="form-control mb-2" name="title" placeholder="Submission title">
  <textarea class="form-control mb-2" name="content" placeholder="Submission content"></textarea>
  <input class="form-control mb-2" name="file_url" placeholder="File URL">
  <button class="btn btn-primary" type="submit">{l s='Submit workshop work' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'wiki'}
  <p>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</p>
  {foreach from=$pslmsWikiPages item=page}<section><h3>{$page->title|escape:'html':'UTF-8'} <small>v{$page->version}</small></h3><div>{$page->content|escape:'html':'UTF-8'|nl2br}</div></section>{/foreach}
  <form method="post" class="mt-4" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  <input class="form-control mb-2" name="title" required placeholder="Page title">
  <textarea class="form-control mb-2" name="content" required placeholder="Page content"></textarea>
  <button class="btn btn-primary" type="submit">{l s='Save wiki page' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'data'}
  {foreach from=$pslmsDataEntries item=entry}<div class="pslms-data-entry">
    {foreach from=$pslmsActivity->content.fields item=field}<p><strong>{$field.label|escape:'html':'UTF-8'}</strong>: {$entry->values[$field.name]|default:''|escape:'html':'UTF-8'}</p>{/foreach}
    {if !$entry->approved}<span class="badge badge-warning">pending</span>{/if}</div>
  {/foreach}
  <form method="post" class="mt-4" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  {foreach from=$pslmsActivity->content.fields item=field}
    <div class="form-group"><label>{$field.label|escape:'html':'UTF-8'}</label>
    {if $field.type == 'textarea'}<textarea class="form-control" name="data_{$field.name|escape:'html':'UTF-8'}" {if $field.required}required{/if}></textarea>
    {elseif $field.type == 'choice'}<select class="form-control" name="data_{$field.name|escape:'html':'UTF-8'}">{foreach from=$field.options item=option}<option value="{$option|escape:'html':'UTF-8'}">{$option|escape:'html':'UTF-8'}</option>{/foreach}</select>
    {elseif $field.type == 'number'}<input class="form-control" type="number" step="any" name="data_{$field.name|escape:'html':'UTF-8'}" {if $field.required}required{/if}>
    {else}<input class="form-control" type="text" name="data_{$field.name|escape:'html':'UTF-8'}" {if $field.required}required{/if}>{/if}</div>
  {/foreach}
  <button class="btn btn-primary" type="submit">{l s='Add entry' d='Modules.Pslmsactivities.Shop'}</button></form>

{elseif $pslmsActivity->type == 'scorm' || $pslmsActivity->type == 'imscp'}
  {if $pslmsTracking}<p>Status: {$pslmsTracking->status|escape:'html':'UTF-8'}{if $pslmsTracking->score !== null} | Score: {$pslmsTracking->score}{if $pslmsTracking->maxScore} / {$pslmsTracking->maxScore}{/if}{/if}</p>{/if}
  <iframe class="pslms-external-frame" src="{if $pslmsPackageLaunchUrl}{$pslmsPackageLaunchUrl|escape:'html':'UTF-8'}{else}{$pslmsActivity->content.launch_url|escape:'html':'UTF-8'}{/if}" style="width:100%;min-height:640px;border:0" allowfullscreen></iframe>
  <script>
  (function(){
    var values={};
    function send(){
      var body=new URLSearchParams();
      body.set('event_json',JSON.stringify({status:values['cmi.core.lesson_status']||values['cmi.completion_status']||values['cmi.success_status']||'',score:values['cmi.core.score.raw']||values['cmi.score.raw']||'',max_score:values['cmi.core.score.max']||values['cmi.score.max']||'',suspend_data:values['cmi.suspend_data']||''}));
      fetch('{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder',{method:'POST',body:body,credentials:'same-origin'});
    }
    window.API={LMSInitialize:function(){return 'true';},LMSFinish:function(){send();return 'true';},LMSGetValue:function(k){return values[k]||'';},LMSSetValue:function(k,v){values[k]=v;return 'true';},LMSCommit:function(){send();return 'true';},LMSGetLastError:function(){return '0';},LMSGetErrorString:function(){return '';},LMSGetDiagnostic:function(){return '';}};
    window.API_1484_11={Initialize:function(){return 'true';},Terminate:function(){send();return 'true';},GetValue:function(k){return values[k]||'';},SetValue:function(k,v){values[k]=v;return 'true';},Commit:function(){send();return 'true';},GetLastError:function(){return '0';},GetErrorString:function(){return '';},GetDiagnostic:function(){return '';}};
  })();
  </script>
{elseif $pslmsActivity->type == 'h5pactivity'}
  {if $pslmsTracking}<p>Status: {$pslmsTracking->status|escape:'html':'UTF-8'}{if $pslmsTracking->score !== null} | Score: {$pslmsTracking->score}{if $pslmsTracking->maxScore} / {$pslmsTracking->maxScore}{/if}{/if}</p>{/if}
  <iframe class="pslms-external-frame" src="{if $pslmsPackageLaunchUrl}{$pslmsPackageLaunchUrl|escape:'html':'UTF-8'}{else}{$pslmsActivity->content.embed_url|escape:'html':'UTF-8'}{/if}" style="width:100%;min-height:640px;border:0" allowfullscreen></iframe>
  <script>
  window.addEventListener('message',function(event){
    var data=event.data||{};
    var statement=data.statement||data;
    var verb=statement.verb&&(statement.verb.id||statement.verb.display&&statement.verb.display['en-US'])||'';
    var result=statement.result||{};
    if(!verb && !result.completion && result.score===undefined){return;}
    var body=new URLSearchParams();
    body.set('event_json',JSON.stringify({status:result.success?'passed':(result.completion?'completed':String(verb)),completed:!!result.completion,score:result.score&&result.score.raw,max_score:result.score&&result.score.max}));
    fetch('{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder',{method:'POST',body:body,credentials:'same-origin'});
  });
  </script>
{elseif $pslmsActivity->type == 'lti'}
  {if $pslmsTracking}<p>Status: {$pslmsTracking->status|escape:'html':'UTF-8'}{if $pslmsTracking->score !== null} | Score: {$pslmsTracking->score}{/if}</p>{/if}
  <form method="post" action="{$pslmsActivity->content.launch_url|escape:'html':'UTF-8'}" target="_blank">
  {foreach from=$pslmsLtiParams item=value key=name}<input type="hidden" name="{$name|escape:'html':'UTF-8'}" value="{$value|escape:'html':'UTF-8'}">{/foreach}
  <button class="btn btn-primary" type="submit">{l s='Open external tool' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsActivity->type == 'bigbluebuttonbn'}
  {if $pslmsActivity->content.intro}<p>{$pslmsActivity->content.intro|escape:'html':'UTF-8'}</p>{/if}
  {if $pslmsBbbCreateUrl}<p><a href="{$pslmsBbbCreateUrl|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">Create meeting</a></p>{/if}
  <p><a class="btn btn-primary" href="{$pslmsBbbJoinUrl|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">{l s='Join live class' d='Modules.Pslmsactivities.Shop'}</a></p>
  <form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/responder">
  <input type="hidden" name="action" value="join"><button class="btn btn-outline-primary" type="submit">{l s='Mark attendance' d='Modules.Pslmsactivities.Shop'}</button></form>
  <p class="mt-3"><a href="{$pslmsBbbRecordingsUrl|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer">Recordings</a></p>

{elseif $pslmsActivity->type == 'media'}
  <p><a class="btn btn-primary" href="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/midia/{$pslmsActivity->content.media_id}">{l s='Open media player' d='Modules.Pslmsactivities.Shop'}</a></p>
  <p>Completion is recorded by the media player at the configured watched percent.</p>
{/if}
{if $pslmsActivity->completionMode == 'manual'    && !in_array($pslmsActivity->type, ['choice','feedback','glossary','forum','assign','workshop','wiki','data','scorm','h5pactivity','lti','bigbluebuttonbn','media']) && (!$pslmsCompletion || !$pslmsCompletion->isCompleted())}
<form method="post" action="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividade/{$pslmsActivity->id}/concluir">
<button class="btn btn-primary" type="submit">{l s='Mark as completed' d='Modules.Pslmsactivities.Shop'}</button></form>
{elseif $pslmsCompletion && $pslmsCompletion->isCompleted()}
<p><span class="badge badge-success">{l s='Completed' d='Modules.Pslmsactivities.Shop'}</span></p>
{/if}
<p class="mt-3"><a href="{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/atividades">{l s='Back to activities' d='Modules.Pslmsactivities.Shop'}</a></p>
{/block}
