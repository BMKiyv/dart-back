<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters;

final class GuardOfFilteringForSTD
{
    public bool $isFiltration;
    private bool $notOneSTDIsSelected;

    private bool $isSelectedTypeSTDTheHotel;
    private bool $isSelectedTypeSTDTheTourOperator;

    public function __construct()
    {
        $filtersFromRequest = array_keys(request('filter', []));

        $filtersOfSTDTheHotel = [
            'hotel',
            'hotel_star_category',
            'hotel_total_beds_quantity',
            'hotel_total_sum_number_rooms',
            'hotel_number_of_conference_halls',
            'hotel_capacity_of_conference_halls',
        ];

        $filtersOfSTDTheTourOperator = [
            'tour_operator',
            'tour_operator_type_of_activity',
        ];

        $this->isFiltration = !empty($filtersFromRequest);
        $this->isSelectedTypeSTDTheHotel = $this->arrayIntersect($filtersFromRequest, $filtersOfSTDTheHotel);
        $this->isSelectedTypeSTDTheTourOperator = $this->arrayIntersect($filtersFromRequest, $filtersOfSTDTheTourOperator);

        $this->notOneSTDIsSelected = (!$this->isSelectedTypeSTDTheHotel and !$this->isSelectedTypeSTDTheTourOperator);
    }

    private function arrayIntersect(array $arrayFirst, array $arraySecond): bool
    {
        return count(array_intersect($arrayFirst, $arraySecond)) > 0;
    }

    public function isAllowedFilteringForSTDTheHotel(): bool
    {
        if ($this->notOneSTDIsSelected) {
            return true;
        } else {
            return $this->isSelectedTypeSTDTheHotel;
        }
    }

    public function isAllowedFilteringForSTDTheTourOperator(): bool
    {
        if ($this->notOneSTDIsSelected) {
            return true;
        } else {
            return $this->isSelectedTypeSTDTheTourOperator;
        }
    }
}
