<?php

namespace App\Tests\Acceptance;

use App\Tests\Support\AcceptanceTester;
use Codeception\Attribute\DataProvider;
use Codeception\Attribute\Group;
use Codeception\Example;

class AvailabilityCest
{
    public function _before(AcceptanceTester $I): void
    {
    }

    // tests
    /**
     * @param Example<string, string> $url
     */
    #[Group('available')]
    #[DataProvider('urlProvider')]
    public function testPageIsAvailable(AcceptanceTester $I, Example $url): void
    {
        $I->amOnPage($url['url']);
        $I->seeResponseCodeIs(200);
    }

    /**
     * @return array<int, array<string, string>>
     */
    protected function urlProvider(): array
    {
        return [
            ['url' => '/'],
            ['url' => '/advertisement'],
            ['url' => '/category'],
        ];
    }
}
