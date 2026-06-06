# Alt Text Generator

Generate alt text for images using AI. Ideal for Statamic sites. [Alt Text Generator AI](https://alttextgeneratorai.com).

![Generate Alt Text in the Statamic Control Panel](screenshot.png)

## Features

- Automatically generates alt text for images using AI.
- Works with JPG, JPEG, PNG, WebP and SVG files.
- Bulk alt text generation.
- Extensive Language Support: Supports the following languages: English, Arabic, Bulgarian, Chinese, Croatian, Czech, Danish, Dutch, Finnish, French, German, Greek, Hebrew, Hindi, Hungarian, Indonesian, Italian, Japanese, Korean, Malay, Norwegian, Polish, Portuguese, Romanian, Russian, Serbian, Spanish, Swedish, Thai, Turkish, Ukrainian, Vietnamese.

## Requirements

- Statamic 4.0+
- PHP 8.1+
- Alt Text Generator AI API key

## Installation

```bash
composer require balt1794/alt-text-generator
```

## Configuration

Set your API key in the Control Panel under **Addons → Alt Text Generator → Settings**, or in `.env`:

```env
ALT_TEXT_GENERATOR_API_URL=https://alttextgeneratorai.com/api/statamic
ALT_TEXT_GENERATOR_API_KEY=your-api-key-here
ALT_TEXT_GENERATOR_LANGUAGE=english
```

## Usage

In the Control Panel, go to **Assets**, select one or more images, then run **Generate Alt Text** from the actions menu. The alt text will be generated and saved to your assets.


## License

MIT — see [LICENSE.txt](LICENSE.txt).
