<?php

namespace App\Modules\WebSite\Presenters\Registry;

use Carbon\Carbon;
use Yaro\Presenter\AbstractPresenter;
use App\Modules\Hotel\Models\Hotel;

final class TableOfRegistryPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'type',
        'type_en',
        'name',
        'state',
        'settlement',
        'code_edrpou',
        'data',
        'star_category',
    ];

    public function getNamePresent(): string
    {
        $replacements = [
            'ТОВАРИСТВО З ОБМЕЖЕНОЮ ВІДПОВІДАЛЬНІСТЮ' => 'ТОВ',
            'ПРИВАТНЕ ПІДПРИЄМСТВО' => 'ПП',
            'ПРИВАТНЕ АКЦІОНЕРНЕ ТОВАРИСТВО' => 'ПАТ',
            'МАЛЕ ПРИВАТНЕ ПІДПРИЄМСТВО' => 'Мале ПП',
            'КОЛЕКТИВНЕ ПІДПРИЄМСТВО' => 'КП',
        ];

        $name = $this->model->name;
        foreach ($replacements as $search => $replace) {
            $name = str_replace($search, $replace, $name);
        }

        return trim($name);
    }

    public function getTypePresent(): string
    {
        return __('registry.type.' . $this->model->type);
    }

    public function getTypeEnPresent(): string
    {
        return $this->model->type;
    }

    public function getDataPresent(): array
    {
        if ($this->model->type == 'tour_operator') {
            return [
                'financial_support_guarantee_expired' => $this->model->STD->financial_support_guarantee_expiry_date && Carbon::parse($this->model->STD->financial_support_guarantee_expiry_date)->isPast(),
            ];
        }

        return [];
    }

    public function getStarCategoryPresent()
    {
        $value = null;

        if($this->model->type === 'hotel') {
            $hotel = Hotel::find($this->model->uuid);

            $value = $hotel->star_category;
        }

        return $value;
    }
}
