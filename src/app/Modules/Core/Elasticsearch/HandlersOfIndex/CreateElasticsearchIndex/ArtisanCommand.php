<?php

namespace App\Modules\Core\Elasticsearch\HandlersOfIndex\CreateElasticsearchIndex;

use Illuminate\Console\Command;
use App\Modules\Core\Elasticsearch\ElasticsearchClient;
use App\Modules\Core\Elasticsearch\HandlersOfIndex\ElasticsearchIndexConfigurator;

final class ArtisanCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'elasticsearch:index:create {namespaceOfIndexConfigurator}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new index in elasticsearch';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            $configuratorClass = trim($this->argument('namespaceOfIndexConfigurator'));

            $indexConfigurator = new $configuratorClass;

            if(! $indexConfigurator instanceof ElasticsearchIndexConfigurator) {
                $this->sendConfiguratorError();
            }
        } catch (\Exception | \Throwable $exception) {
            $this->sendConfiguratorError();
        }

        $client = ElasticsearchClient::build();

        $client->indices()->create($this->preparePayload($indexConfigurator));

        $this->info('Index successful created!');
    }

    private function preparePayload(ElasticsearchIndexConfigurator $configurator): array
    {
        return [
            'index' => $configurator->getName(),
            'body' => $configurator->body,
        ];
    }

    private function sendConfiguratorError(): void
    {
        $this->error('This configurator is bad! :(');
    }
}
