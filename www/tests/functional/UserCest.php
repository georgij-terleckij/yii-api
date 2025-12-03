<?php

namespace tests\functional;

use FunctionalTester;

class UserCest
{
    public function _before(FunctionalTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
    }

    public function registerUser(FunctionalTester $I)
    {
        $I->sendPOST('/auth/register', [
            'username' => 'apitestuser',
            'email' => 'apitest@example.com',
            'password' => 'secret123'
        ]);
        $I->seeResponseCodeIs(201);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson(['success' => true]);
    }

    public function loginUser(FunctionalTester $I)
    {
        $I->sendPOST('/auth/login', [
            'username' => 'admin',
            'password' => 'admin123'
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson(['success' => true]);
        $I->seeResponseJsonMatchesJsonPath('$.token');
    }

    public function viewProfile(FunctionalTester $I)
    {
        // логин и получение токена
        $I->sendPOST('/auth/login', ['username' => 'admin', 'password' => 'admin123']);
        $token = $I->grabDataFromResponseByJsonPath('$.token')[0];

        $I->amBearerAuthenticated($token);
        $I->sendGET('/users/1');
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson(['success' => true]);
    }
}
