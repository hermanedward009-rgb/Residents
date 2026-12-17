<?php

$outDir = __DIR__.'/../public/icons';

if (! is_dir($outDir) && ! mkdir($outDir, 0755, true) && ! is_dir($outDir)) {
    exit(1);
}

if (! function_exists('imagecreatetruecolor')) {
    fwrite(STDERR, "GD extension required.\n");
    exit(2);
}

/**
 * Draw Block L branded app icon onto a true-color image resource.
 */
function drawBlockLIcon(GdImage $image, int $size): void
{
    $navy = imagecolorallocate($image, 15, 39, 68);
    $green = imagecolorallocate($image, 34, 197, 94);
    $light = imagecolorallocate($image, 74, 222, 128);
    $white = imagecolorallocate($image, 255, 255, 255);

    imagefilledrectangle($image, 0, 0, $size, $size, $navy);

    $pad = (int) ($size * 0.14);
    $houseLeft = $pad;
    $houseRight = $size - $pad;
    $houseBottom = $size - $pad;
    $houseTop = (int) ($size * 0.36);
    $roofPeakY = (int) ($size * 0.16);

    imagefilledrectangle($image, $houseLeft, $houseTop, $houseRight, $houseBottom, $green);

    $roof = [
        (int) ($size * 0.5), $roofPeakY,
        $houseLeft - (int) ($size * 0.04), $houseTop + (int) ($size * 0.04),
        $houseRight + (int) ($size * 0.04), $houseTop + (int) ($size * 0.04),
    ];
    imagefilledpolygon($image, $roof, $white);

    $cols = 3;
    $rows = 3;
    $winW = (int) (($houseRight - $houseLeft) * 0.16);
    $winH = (int) (($houseBottom - $houseTop) * 0.14);
    $gapX = (int) (($houseRight - $houseLeft - ($cols * $winW)) / ($cols + 1));
    $gapY = (int) (($houseBottom - $houseTop - ($rows * $winH)) / ($rows + 1));

    for ($row = 0; $row < $rows; $row++) {
        for ($col = 0; $col < $cols; $col++) {
            $x1 = $houseLeft + $gapX + ($col * ($winW + $gapX));
            $y1 = $houseTop + $gapY + ($row * ($winH + $gapY));
            imagefilledrectangle($image, $x1, $y1, $x1 + $winW, $y1 + $winH, $light);
        }
    }

    $doorW = (int) ($winW * 1.2);
    $doorH = (int) ($winH * 1.8);
    $doorX1 = (int) (($size - $doorW) / 2);
    $doorY1 = $houseBottom - $doorH - (int) ($size * 0.03);
    imagefilledrectangle($image, $doorX1, $doorY1, $doorX1 + $doorW, $houseBottom - (int) ($size * 0.03), $white);
}

foreach ([192, 512] as $size) {
    $canvas = imagecreatetruecolor($size, $size);
    imagesavealpha($canvas, true);
    drawBlockLIcon($canvas, $size);
    imagepng($canvas, "{$outDir}/icon-{$size}.png");
    imagedestroy($canvas);
}

echo "Generated PWA icons in {$outDir}\n";
