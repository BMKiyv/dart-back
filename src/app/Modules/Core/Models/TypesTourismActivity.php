<?php

namespace App\Modules\Core\Models;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Support\Str;

final class TypesTourismActivity extends BaseModel
{    
    public bool $usePresenter = false;

    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'uuid',
        'name',
    ];

    protected $hidden = [
        'uuid',
        'created_at',
        'updated_at',
    ];

    public static function boot() {
      parent::boot();
  
      static::creating(function($model) {
          $model->uuid = (string) Str::uuid();
      });
  }
}
