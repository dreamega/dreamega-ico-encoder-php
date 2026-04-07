<?php

declare(strict_types=1);

namespace Dreamega\IcoEncoder;

/**
 * ICO favicon file generator.
 *
 * Generates ICO files from PNG image data. The ICO format consists of a 6-byte
 * header, 16-byte directory entries per image, and concatenated PNG data.
 */
class IcoEncoder
{
    /** @var int[] Default icon sizes */
    public const DEFAULT_SIZES = [16, 32, 48, 64, 128, 256];

    /**
     * Generate an ICO file from an array of PNG images.
     *
     * @param array<array{size: int, data: string}> $pngImages Array of associative arrays
     *        with 'size' (int) and 'data' (string of PNG bytes) keys.
     * @return string Binary ICO file data.
     */
    public static function generate(array $pngImages): string
    {
        $count = count($pngImages);

        // ICO header (6 bytes)
        $header = pack('v3', 0, 1, $count); // reserved, type=ICO, count

        // Data offset base: header(6) + directory(16 * count)
        $dataOffsetBase = 6 + 16 * $count;
        $currentOffset = $dataOffsetBase;

        $directory = '';
        $imageData = '';

        foreach ($pngImages as $image) {
            $size = $image['size'];
            $pngData = $image['data'];
            $dataLength = strlen($pngData);

            // Width and height: 0 means 256
            $w = $size >= 256 ? 0 : $size;
            $h = $w;

            // Directory entry (16 bytes)
            $directory .= pack('C4', $w, $h, 0, 0);          // width, height, colors, reserved
            $directory .= pack('v2', 1, 32);                   // color planes, bits per pixel
            $directory .= pack('V2', $dataLength, $currentOffset); // data size, offset

            $imageData .= $pngData;
            $currentOffset += $dataLength;
        }

        return $header . $directory . $imageData;
    }
}
