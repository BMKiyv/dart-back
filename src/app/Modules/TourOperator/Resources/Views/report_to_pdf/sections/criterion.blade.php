<div class="criterion">
    @foreach($subgroup['criterias'] as $criterion)
        @if(
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_IMAGES or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_IMAGE or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_FILE or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_FILES
        )
            @include('tour_operator::report_to_pdf.sections.criterion.attachment')
        @elseif(
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_TEXT or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_TEXTAREA or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_NUMBER or
            $criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_RATING
        )
            @include('tour_operator::report_to_pdf.sections.criterion.text')
        @elseif($criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_SELECT)
            @include('tour_operator::report_to_pdf.sections.criterion.select')
        @elseif($criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_SWITCHER)
            @include('tour_operator::report_to_pdf.sections.criterion.switcher')
        @elseif($criterion['type'] == \App\Modules\TourOperator\Models\Report\ReportCriterion::TYPE_THE_SELECT)
            @include('tour_operator::report_to_pdf.sections.criterion.select')
        @endif
    @endforeach
</div>
