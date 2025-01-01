<?php

namespace App\Tests\Application\Advertisement;

use App\Entity\Advertisement;
use App\Entity\Category;
use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;

class CRUDCest
{
    public function _before(ApplicationTester $I): void
    {
        $category1 = new Category();
        $category1->setName('Électroménager');
        $I->haveInRepository($category1);

        $category2 = new Category();
        $category2->setName('Informatique');
        $I->haveInRepository($category2);
    }

    public function testCreateAdvertisement(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement/new');
        $I->seeResponseCodeIs(200);
        $I->seeInTitle('Nouvelle Annonce');
        $I->see('Créer une nouvelle annonce', 'span.h1');

        $category = $I->grabEntityFromRepository(Category::class, ['name' => 'Électroménager']);
        $I->assertNotNull($category, 'Aucune catégorie trouvée');
        $categoryName = $category->getName();

        $I->fillField('Titre de l\'annonce', 'Carrefour Marque Repère');
        $I->fillField('Prix', 200);
        $I->fillField('Description de l\'annonce', 'Pub pour Carrefour (J\'optimisme)');
        $I->fillField('Lieu', '1 rue du Boulgour, Cernay, 51100');
        $I->selectOption('Catégorie', $categoryName);
        $I->click('Enregistrer');

        $I->seeResponseCodeIs(200);
        $I->seeInRepository(Advertisement::class, ['title' => 'Carrefour Marque Repère']);
    }

    public function testShowAdvertisement(ApplicationTester $I): void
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

        $I->amOnPage('/advertisement/'.$advertisementId);
        $I->seeResponseCodeIs(200);
        $I->see('Auchan', 'h2.card-title');
        $I->see('150 €', 'p.btn.btn-primary');
        $I->see('Pub pour Auchan (Bah ouais)', 'p.card-text');
        $I->see('1 rue du Couscous, Epernay, 51200', 'h5.card-text');
        $I->see('Informatique', 'p.btn.btn-secondary');
    }

    public function testUpdateAdvertisement(ApplicationTester $I): void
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

        $I->amOnPage('/advertisement/'.$advertisementId);
        $I->seeResponseCodeIs(200);
        $I->click('Modifier');

        $I->seeInCurrentUrl('/advertisement/'.$advertisementId.'/edit');
        $I->seeResponseCodeIs(200);

        $category = $I->grabEntityFromRepository(Category::class, ['name' => 'Électroménager']);
        $I->assertNotNull($category, 'Aucune catégorie trouvée');
        $categoryName = $category->getName();

        $I->fillField('Titre de l\'annonce', 'Aldi');
        $I->fillField('Prix', 250);
        $I->fillField('Description de l\'annonce', 'Pub pour Aldi (Bah nan)');
        $I->fillField('Lieu', '1 rue de la Semoule, Reims, 51170');
        $I->selectOption('Catégorie', $categoryName);
        $I->click('Enregistrer');

        $I->seeInRepository(Advertisement::class, ['title' => 'Aldi']);
    }

    public function testDeleteAdvertisement(ApplicationTester $I): void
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

        $I->amOnPage('/advertisement/'.$advertisementId);
        $I->seeResponseCodeIs(200);
        $I->click('Supprimer');
        $I->dontSeeInRepository(Advertisement::class, ['title' => 'Auchan']);
        $I->seeInCurrentUrl('/advertisement');
    }
}
