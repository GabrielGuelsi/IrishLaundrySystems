<?php

namespace App\Support;

/**
 * Copies of the machine photos without their blank margins (scripts/build-machine-photos.mjs),
 * so machines shown side by side come out the same height.
 */
class MachinePhoto
{
    /** The cropped copy's URL, or null when that photo has none. */
    public static function cropped(string $src): ?string
    {
        $copy = '/images/_t/'.preg_replace('#^/images/#', '', rawurldecode($src)).'.webp';

        return is_file(public_path($copy)) ? implode('/', array_map('rawurlencode', explode('/', $copy))) : null;
    }
}
