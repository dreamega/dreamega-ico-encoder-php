# dreamega/ico-encoder

Generate multi-size ICO favicon files from PNG images in PHP.

## Installation

```bash
composer require dreamega/ico-encoder
```

## Usage

```php
use Dreamega\IcoEncoder\IcoEncoder;

$pngImages = [
    ['size' => 16, 'data' => file_get_contents('icon-16.png')],
    ['size' => 32, 'data' => file_get_contents('icon-32.png')],
    ['size' => 64, 'data' => file_get_contents('icon-64.png')],
];

$icoData = IcoEncoder::generate($pngImages);
file_put_contents('favicon.ico', $icoData);
```

## Links

- Homepage: [https://dreamega.ai](https://dreamega.ai)

## License

MIT
