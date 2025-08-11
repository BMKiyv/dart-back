<div class="flex-box__wrapper">
    @if($criterion['title'])
        <h4>{{$criterion['title']}}</h4>
    @else
        <br>
    @endif
    <div class="flex-box_item">
        @if(isset($report[$criterion['uuid']]['value']))
            @if(is_array($report[$criterion['uuid']]['value']))
                @foreach($report[$criterion['uuid']]['value'] as $key => $attachment)
                    <p>Додаток #{{ $key + 1 }}: "{{ $attachment['file_name'] }}"</p>
                @endforeach
            @else
                <p>Додаток #1: "{{ $attachment['file_name'] }}"</p>
            @endif
        @else
            <p>-</p>
        @endif
    </div>
</div>
