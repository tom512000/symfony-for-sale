<?php

namespace App\Tests\Application;

use App\Entity\Advertisement;
use App\Entity\Category;
use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;

class SearchCest
{
    public function _before(ApplicationTester $I): void
    {
        $category = new Category();
        $category->setName('Informatique');
        $I->haveInRepository($category);
    }

    public function testSearchTerm(ApplicationTester $I): void
    {
        $category = $I->grabEntityFromRepository(Category::class, ['name' => 'Informatique']);
        $I->assertNotNull($category, 'Aucune catégorie trouvée');

        AdvertisementFactory::createOne([
            'title' => 'Auchan',
            'price' => 150,
            'description' => 'Pub pour Auchan (Bah ouais)',
            'location' => '1 rue du Couscous, Epernay, 51200',
            'category' => $category,
        ]);

        $advertisement = $I->grabEntityFromRepository(Advertisement::class, ['title' => 'Auchan']);
        $advertisementId = $advertisement->getId();

        $I->amOnPage('/advertisement?search=Auchan');
        $I->seeResponseCodeIs(200);
        $I->seeInTitle('Annonce(s) (1)');
        $I->see('Annonce(s) (1)', 'h1');
        $I->see($advertisementId, 'span.badge');
    }
}
