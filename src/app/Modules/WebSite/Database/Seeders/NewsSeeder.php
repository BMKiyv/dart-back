<?php

namespace App\Modules\WebSite\Database\Seeders;

use Illuminate\Http\UploadedFile;
use App\Modules\WebSite\Models\News;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;

final class NewsSeeder extends BaseSeeder
{
    protected string $moduleTitle = 'news';

    public function run()
    {
        News::query()->delete();

        if(! News::query()->exists()) {
            $author_uuid = ContentAdministrator::first()->value('uuid');

            foreach ($this->data as $news) {
                $image = $news['file'] . '.png';
                unset($news['file']);

                $news['author_uuid'] = $author_uuid;

                /** @var News $news */
                $news = News::create($news);
                $news->copyMedia((new UploadedFile(resource_path("images/news/$image"), $image)))->toMediaCollection();
            }
        }
    }
}
