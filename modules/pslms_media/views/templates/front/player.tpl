{extends file='customer/page.tpl'}
{block name='page_title'}{$pslmsMedia->title|escape:'html':'UTF-8'}{/block}
{block name='page_content'}
{if $pslmsMediaProgress}<p>Progress: <span id="pslms-media-percent">{$pslmsMediaProgress->percent|string_format:'%.0f'}%</span>{if $pslmsMediaProgress->completed} - completed{/if}</p>
{else}<p>Progress: <span id="pslms-media-percent">0%</span></p>{/if}
{if $pslmsMediaEmbedUrl}
<iframe id="pslms-media-embed" src="{$pslmsMediaEmbedUrl|escape:'html':'UTF-8'}" style="width:100%;aspect-ratio:16/9;border:0" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture"></iframe>
<p>Embed progress is reported by the provider player when available. Use the button below after watching if your provider does not report progress.</p>
<button class="btn btn-outline-primary" id="pslms-media-mark-watched" type="button">Mark watched</button>
{elseif $pslmsMedia->kind == 'audio'}
<audio id="pslms-media-element" controls preload="metadata" src="{$pslmsMediaSourceUrl|escape:'html':'UTF-8'}" style="width:100%"></audio>
{else}
<video id="pslms-media-element" controls preload="metadata" playsinline {if $pslmsMedia->posterUrl}poster="{$pslmsMedia->posterUrl|escape:'html':'UTF-8'}"{/if} style="width:100%;max-height:80vh;background:#000">
<source src="{$pslmsMediaSourceUrl|escape:'html':'UTF-8'}">
{foreach from=$pslmsMediaCaptions item=caption}<track kind="captions" srclang="{$caption.language|escape:'html':'UTF-8'}" label="{$caption.label|escape:'html':'UTF-8'}" src="{$caption.vtt_url|escape:'html':'UTF-8'}">{/foreach}
</video>
{/if}
<script>
(function(){
  var endpoint='{$urls.base_url}meus-cursos/{$pslmsCourseSlug|escape:'url'}/midia/{$pslmsMedia->id}/progresso';
  var resume={if $pslmsMediaProgress}{$pslmsMediaProgress->positionSeconds}{else}0{/if};
  var durationHint={$pslmsMedia->durationSeconds};
  function send(position,duration){
    var body=new URLSearchParams(); body.set('position',position); body.set('duration',duration||durationHint||0);
    fetch(endpoint,{method:'POST',body:body,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(data){
      var el=document.getElementById('pslms-media-percent'); if(el&&data.percent!==undefined){el.textContent=Math.round(data.percent)+'%'+(data.completed?' - completed':'');}
    }).catch(function(){});
  }
  var media=document.getElementById('pslms-media-element');
  if(media){
    var lastSent=0;
    media.addEventListener('loadedmetadata',function(){ if(resume>0 && resume<media.duration){media.currentTime=resume;} });
    media.addEventListener('timeupdate',function(){
      var now=Date.now(); if(now-lastSent>10000){lastSent=now;send(media.currentTime,media.duration);}
    });
    media.addEventListener('pause',function(){send(media.currentTime,media.duration);});
    media.addEventListener('ended',function(){send(media.duration,media.duration);});
  }
  var button=document.getElementById('pslms-media-mark-watched');
  if(button){button.addEventListener('click',function(){send(durationHint||100,durationHint||100);});}
})();
</script>
{/block}
