<?php

namespace App\Tests\Application\Advertisement;

use App\Entity\Advertisement;
use App\Factory\AdvertisementFactory;
use App\Story\CategoryStory;
use App\Tests\Support\ApplicationTester;

class CRUDCest
{
    public function _before(ApplicationTester $I): void
    {
    }

    public function testCreateAdvertisement(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement/new');
        $I->seeResponseCodeIs(200);
        $I->seeInTitle('Nouvelle Annonce');
        $I->see('Créer une nouvelle annonce', 'span.h1');
        $categories = CategoryStory::getPool('categories');
        $randomCategory = $categories[array_rand($categories)];

        $I->submitForm('form', [
            'advertisement[title]' => 'Carrefour Marque Repère',
            'advertisement[price]' => 200,
            'advertisement[description]' => 'Pub pour Carrefour (J\'optimisme)',
            'advertisement[location]' => '1 rue du Boulgour, Cernay, 51100',
            'advertisement[category]' => $randomCategory->_real()->getId(),
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeInRepository(Advertisement::class, ['title' => 'Carrefour Marque Repère']);

        $advertisement = $I->grabEntityFromRepository(Advertisement::class, ['title' => 'Carrefour Marque Repère']);
        $advertisementId = $advertisement->getId();

        $I->amOnPage('/advertisement/'.$advertisementId);
        $I->seeResponseCodeIs(200);
        $I->see('Carrefour Marque Repère', 'h5.card-title');
        $I->see('200 €', 'p.btn.btn-primary');
        $I->see('Pub pour Carrefour (J\'optimisme)', 'p.card-text');
        $I->see($randomCategory->_real()->getName(), 'p.btn.btn-secondary');
    }

    public function testDeleteAdvertisement(ApplicationTester $I): void
    {
        AdvertisementFactory::createOne([
            'title' => 'E.LECLERC',
        ]);

        $advertisement = $I->grabEntityFromRepository(Advertisement::class, ['title' => 'E.LECLERC']);
        $advertisementId = $advertisement->getId();

        $I->amOnPage('/advertisement/'.$advertisementId);
        $I->submitForm('form', [], 'button.btn-danger');
        $I->dontSeeInRepository(Advertisement::class, ['title' => 'E.LECLERC']);
        $I->seeInCurrentUrl('/advertisement');
    }

    public function testUpdateAdvertisement(ApplicationTester $I): void
    {
        AdvertisementFactory::createOne([
            'title' => 'E.LECLERC',
        ]);
        $advertisement = $I->grabEntityFromRepository(Advertisement::class, ['title' => 'E.LECLERC']);
        $advertisementId = $advertisement->getId();

        $I->amOnPage('/advertisement/'.$advertisementId.'/edit');

        $I->submitForm('form', [
            'advertisement[title]' => 'Carrefourrrrrrrr',
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeInRepository(Advertisement::class, ['title' => 'Carrefourrrrrrrr']);

        $I->amOnPage('/advertisement/'.$advertisementId);
    }
}
