<?php

namespace tests\unit\models;

use app\models\Book;
use app\models\User;
use Yii;

class BookTest extends \Codeception\Test\Unit
{
    public function testBookValidation()
    {
        $book = new Book();
        $book->title = 'Sample Book';
        $book->author = 'John Doe';
        $book->isbn = '1234567890';
        $book->published_year = 2020;

        $this->assertTrue($book->validate(), 'Book should validate with correct data');

        $book->published_year = 999;
        $this->assertFalse($book->validate(['published_year']), 'Published year too small should fail');

        $book->published_year = date('Y') + 1;
        $this->assertFalse($book->validate(['published_year']), 'Published year in future should fail');
    }
}
