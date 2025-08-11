<div class="flex-box__wrapper">
    <h4>{{$criterion['title']}}</h4>
    <div class="flex-box_item">
        @if(isset($categorizationApplication[$criterion['uuid']]['value']))
            <p>{{ $categorizationApplication[$criterion['uuid']]['value']}}</p>
        @else
            <p>-</p>
        @endif
    </div>
</div>
