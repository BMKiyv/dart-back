<div class="flex-box__wrapper">
    <h4>{{$criterion['title']}}</h4>
    <div class="flex-box_item">
        @if(isset($report[$criterion['uuid']]['value']))
            @foreach($report[$criterion['uuid']]['value'] as $option)
                <p>{{ $option['value']['title'] }}</p>
            @endforeach
        @else
            <p>-</p>
        @endif
    </div>
</div>
