<?php

namespace App\Tests\Application;

use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;
use Codeception\Attribute\Skip;

class SearchCest
{
    public function _before(ApplicationTester $I): void
    {
    }

    // tests
    #[Skip]
    public function testSearchTerm(ApplicationTester $I): void
    {
        AdvertisementFactory::createMany(10, [
            'title' => 'Carrefour',
        ]);

        $I->amOnPage('/advertisement');

        $I->submitForm('form', [
            'search' => 'Carrefour',
        ]);

        $I->seeNumberOfElements('div.list-group-item', 10);
    }
}
