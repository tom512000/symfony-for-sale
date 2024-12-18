<?php

namespace App\Tests\Application;

use App\Tests\Support\AcceptanceTester;
use App\Tests\Support\ApplicationTester;

class HomeCest
{
    public function _before(ApplicationTester $I): void
    {
    }

    // tests
    public function testHomePageRedirection(AcceptanceTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeInCurrentUrl('/advertisement');
    }
}
