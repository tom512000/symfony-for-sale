<?php

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;

class ListCest
{
    public function _before(ApplicationTester $I): void
    {
    }

    public function testAdvertisementList(ApplicationTester $I): void
    {
        AdvertisementFactory::createMany(40);

        $I->amOnPage('/advertisement');
        $I->seeResponseCodeIs(200);
        $I->seeInTitle('Annonce(s) (10)');
        $I->see('Annonce(s) (10)', 'h1');
        $I->seeNumberOfElements('div.list-group > div.list-group-item', 10);
    }
}
