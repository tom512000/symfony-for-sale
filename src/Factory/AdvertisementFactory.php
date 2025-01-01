<?php

namespace App\Factory;

use App\Entity\Advertisement;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Advertisement>
 */
final class AdvertisementFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Advertisement::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(100),
            'description' => self::faker()->text(1000),
            'price' => self::faker()->numberBetween(0, 2000),
            'location' => self::faker()->city(),
            'createdAt' => self::faker()->dateTimeBetween('now', '+2 months'),
            'category' => CategoryFactory::createOne(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Advertisement $advertisement): void {})
        ;
    }
}
