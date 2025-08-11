<div class="group">
    @foreach($structure as $group)
        @if($group['title'])
            <h1>{{ $group['title'] }}</h1>
        @endif

            @include('hotel::categorization_application_to_pdf.sections.subgroup')

            @if (! $loop->last)
                <div class="page-break"></div>
            @endif
    @endforeach
</div>
