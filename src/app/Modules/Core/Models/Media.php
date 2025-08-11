<?php

namespace App\Modules\Core\Models;

use Illuminate\Support\Str;
use App\Modules\Core\Traits\Eloquent\Presenter;
use App\Modules\Core\Presenter\BaseMediaPresenter;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;

/**
 * Class Media
 *
 * @property string $id UUID
 *
 * @package App\Modules\Core\Model
 */
final class Media extends BaseMedia
{
    use Presenter;

    protected string $presenter = BaseMediaPresenter::class;

    public $incrementing = false;

    protected static function boot(): void
    {
        parent::boot();

        static::creating(static function (Media $model) {
            if (is_null($model->getOriginal('id'))) {
                $model->id = Str::uuid()->toString();
            }
        });
    }
}
