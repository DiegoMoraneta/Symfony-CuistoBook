<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('duree', [$this, 'formatDuree']),
        ];
    }

    public function formatDuree(int $minutes): string
    {
        if ($minutes >= 60) {
            $heures = intdiv($minutes, 60);
            $reste = $minutes % 60;

            if ($reste === 0) {
                return sprintf('%dh', $heures);
            }

            return sprintf('%dh%02d', $heures, $reste);
        }

        return sprintf('%d min', $minutes);
    }
}
