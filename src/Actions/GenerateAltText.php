<?php

namespace Balt1794\AltTextGenerator\Actions;

use Balt1794\AltTextGenerator\Services\AltTextGeneratorClient;
use Statamic\Actions\Action;
use Statamic\Assets\Asset;
use Throwable;

class GenerateAltText extends Action
{
    public static function title()
    {
        return 'Generate Alt Text';
    }

    public function visibleTo($item)
    {
        return $item instanceof Asset && $item->isImage();
    }

    public function authorize($user, $item)
    {
        return $user->can('edit', $item);
    }

    public function run($items, $values)
    {
        $client = app(AltTextGeneratorClient::class);
        $count = 0;
        $errors = [];

        foreach ($items as $item) {
            if (! $item instanceof Asset) {
                continue;
            }

            try {
                $item->set('alt', $client->generate($item));
                $item->save();
                $count++;
            } catch (Throwable $exception) {
                $errors[] = $item->basename().': '.$exception->getMessage();
            }
        }

        if ($count === 0) {
            throw new \Exception($errors[0] ?? 'Alt text generation failed.');
        }

        $message = $count === 1
            ? 'Alt text has been generated.'
            : "Alt text has been generated for {$count} assets.";

        if ($errors !== []) {
            $message .= ' Failed: '.implode('; ', $errors);
        }

        return ['message' => $message];
    }
}
