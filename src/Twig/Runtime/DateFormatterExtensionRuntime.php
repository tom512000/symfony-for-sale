<?php

namespace App\Twig\Runtime;

use Symfony\Component\Clock\Clock;
use Twig\Extension\RuntimeExtensionInterface;

class DateFormatterExtensionRuntime implements RuntimeExtensionInterface
{
    private Clock $clock;

    public function __construct(Clock $clock)
    {
        $this->clock = $clock;
    }

    public function formatDate(\DateTimeInterface $date): string
    {
        $now = $this->clock->now();
        $diff = $now->diff($date);

        // Moins d'une minute
        if (0 === $diff->i && 0 === $diff->h && 0 === $diff->d) {
            return 'À l\'instant';
        }

        // Moins d'une heure
        if (0 === $diff->h && 0 === $diff->d) {
            $minutes = $diff->i;

            return $minutes.' minute'.($minutes > 1 ? 's' : '').' ago';
        }

        // Moins d'un jour
        if (0 === $diff->d) {
            $hours = $diff->h;

            return $hours.' heure'.($hours > 1 ? 's' : '').' ago';
        }

        // Moins d'un mois
        if (0 === $diff->m) {
            $days = $diff->d;

            return $days.' jour'.($days > 1 ? 's' : '').' ago';
        }

        // Moins d'un an
        if (0 === $diff->y) {
            $months = $diff->m;

            return $months.' mois ago';
        }

        // Plus d'un an
        $years = $diff->y;

        return $years.' an'.($years > 1 ? 's' : '').' ago';
    }
}
