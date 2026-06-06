<?php

namespace Balt1794\AltTextGenerator\Jobs;

use Balt1794\AltTextGenerator\Services\AltTextGeneratorClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Statamic\Facades\Asset;

class GenerateAltTextJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected string $assetId) {}

    public function handle(AltTextGeneratorClient $client): void
    {
        if (! $asset = Asset::find($this->assetId)) {
            return;
        }

        $asset->set('alt', $client->generate($asset));
        $asset->save();
    }
}
