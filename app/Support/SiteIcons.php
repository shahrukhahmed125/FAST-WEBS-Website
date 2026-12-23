<?php

namespace App\Support;

/**
 * The icons available on the website: the symbols in the shared SVG sprite
 * (resources/views/partials/sprite.blade.php), offered as a dropdown.
 */
class SiteIcons
{
    public static function options(): array
    {
        static $options = null;

        if ($options === null) {
            preg_match_all('/<symbol id="(i-[a-z0-9-]+)"/', (string) @file_get_contents(resource_path('views/partials/sprite.blade.php')), $matches);
            $options = [];
            foreach ($matches[1] as $id) {
                $options[$id] = ucwords(str_replace('-', ' ', substr($id, 2)));
            }
            asort($options);
        }

        return $options;
    }
}
