<div class="flex-box__wrapper">
    <h4>{{$criterion['title']}}</h4>
    <div class="flex-box_item">
        @if(isset($categorizationApplication[$criterion['uuid']]['value']))
            @foreach($categorizationApplication[$criterion['uuid']]['value'] as $option)
                <p>{{ $option['value']['title'] }}</p>
            @endforeach
        @else
            <p>-</p>
        @endif
    </div>
</div>
