<div class="subgroup">
    @foreach($group['subgroups'] as $subgroup)
        <br>
        @if (! $loop->first)
            <br>
        @endif
        <h2>{{$subgroup['title']}}</h2>

        @include('tour_operator::report_to_pdf.sections.criterion')
    @endforeach
</div>
