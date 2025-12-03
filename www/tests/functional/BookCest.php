<?php

namespace tests\functional;

use FunctionalTester;

class BookCest
{
    public function _before(FunctionalTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
    }

    private function loginAsAdmin(FunctionalTester $I)
    {
        $I->sendPOST('/auth/login', ['username' => 'admin', 'password' => 'admin123']);
        $token = $I->grabDataFromResponseByJsonPath('$.token')[0];
        $I->amBearerAuthenticated($token);
    }

    public function listBooks(FunctionalTester $I)
    {
        $I->sendGET('/books');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
    }

    public function createBook(FunctionalTester $I)
    {
        $this->loginAsAdmin($I);

        $I->sendPOST('/books', [
            'title' => 'Functional Test Book',
            'author' => 'Tester',
            'isbn' => '1234567890123',
            'published_year' => 2025
        ]);

        $I->seeResponseCodeIs(201);
        $I->seeResponseContainsJson(['title' => 'Functional Test Book']);
    }
}
