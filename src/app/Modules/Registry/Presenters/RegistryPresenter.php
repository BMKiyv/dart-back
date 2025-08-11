<?php

namespace App\Modules\Registry\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class RegistryPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'type',
        'name',
        'short_name',
        'state',
        'settlement',
        'code_edrpou',
        'created_at',
        'updated_at',
    ];

    public function getShortNamePresent(): string
    {
        $replacements = [
            'ТОВАРИСТВО З ОБМЕЖЕНОЮ ВІДПОВІДАЛЬНІСТЮ' => 'ТОВ',
            'ПРИВАТНЕ ПІДПРИЄМСТВО' => 'ПП',
            'ПРИВАТНЕ АКЦІОНЕРНЕ ТОВАРИСТВО' => 'ПАТ',
            'МАЛЕ ПРИВАТНЕ ПІДПРИЄМСТВО' => 'МПП'
        ];

        $name = $this->model->name;
        foreach ($replacements as $search => $replace) {
            $name = str_replace($search, $replace, $name);
        }

        return $name;
    }
}
