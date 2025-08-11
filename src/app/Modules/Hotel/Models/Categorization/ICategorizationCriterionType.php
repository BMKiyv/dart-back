<?php

namespace App\Modules\Hotel\Models\Categorization;

interface ICategorizationCriterionType
{
    public const TYPE_THE_TEXT = 'text';
    public const TYPE_THE_TEXTAREA = 'textarea';
    public const TYPE_THE_RATING = 'rating';
    public const TYPE_THE_NUMBER = 'number';
    public const TYPE_THE_SWITCHER = 'switcher';
    public const TYPE_THE_SELECT = 'select';
    public const TYPE_THE_IMAGE = 'image';
    public const TYPE_THE_IMAGES = 'images';
    public const TYPE_THE_FILE = 'file';
    public const TYPE_THE_FILES = 'files';
}
