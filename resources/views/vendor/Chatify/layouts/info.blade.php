{{-- user info and avatar --}}
<div class="avatar av-l chatify-d-flex"></div>
<p class="info-name">{{ config('chatify.name') }}</p>
<div class="messenger-infoView-btns">
    {{-- <a href="#" class="default"><i class="fas fa-camera"></i> default</a> --}}
    @can('derechos-list','divulgacion-list','defensoria-list','probi-list','fomento-list','culturales-list','medicina-list')
    <a href="#" class="danger delete-conversation"><i class="fas fa-trash-alt"></i> Borrar Conversación</a>
    @endcan
</div>
{{-- shared photos --}}
<div class="messenger-infoView-shared">
    <p class="messenger-title">imagenes compartidas</p>
    <div class="shared-photos-list"></div>
</div>
