<?php

use yii\db\Migration;

class m251203_192448_seed_test_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $time = time();

        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password_hash' => Yii::$app->security->generatePasswordHash('admin123'),
                'auth_key' => Yii::$app->security->generateRandomString(),
                'created_at' => $time,
                'updated_at' => $time,
            ],
            [
                'username' => 'john_doe',
                'email' => 'john@example.com',
                'password_hash' => Yii::$app->security->generatePasswordHash('password123'),
                'auth_key' => Yii::$app->security->generateRandomString(),
                'created_at' => $time,
                'updated_at' => $time,
            ],
            [
                'username' => 'jane_smith',
                'email' => 'jane@example.com',
                'password_hash' => Yii::$app->security->generatePasswordHash('password123'),
                'auth_key' => Yii::$app->security->generateRandomString(),
                'created_at' => $time,
                'updated_at' => $time,
            ],
            [
                'username' => 'bob_wilson',
                'email' => 'bob@example.com',
                'password_hash' => Yii::$app->security->generatePasswordHash('password123'),
                'auth_key' => Yii::$app->security->generateRandomString(),
                'created_at' => $time,
                'updated_at' => $time,
            ],
        ];

        foreach ($users as $user) {
            $this->insert('{{%user}}', $user);
        }

        $books = [
            ['Clean Code', 'Robert C. Martin', '978-0132350884', 2008, 'A Handbook of Agile Software Craftsmanship'],
            ['The Pragmatic Programmer', 'Andrew Hunt, David Thomas', '978-0201616224', 1999, 'From Journeyman to Master'],
            ['Design Patterns', 'Erich Gamma', '978-0201633612', 1994, 'Elements of Reusable Object-Oriented Software'],
            ['Refactoring', 'Martin Fowler', '978-0201485677', 1999, 'Improving the Design of Existing Code'],
            ['The Mythical Man-Month', 'Frederick Brooks Jr.', '978-0201835953', 1975, 'Essays on Software Engineering'],
            ['Code Complete', 'Steve McConnell', '978-0735619678', 2004, 'A Practical Handbook of Software Construction'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 2009, 'Comprehensive algorithms textbook'],
            ['Clean Architecture', 'Robert C. Martin', '978-0134494166', 2017, 'A Craftsman\'s Guide to Software Structure'],
            ['Domain-Driven Design', 'Eric Evans', '978-0321125217', 2003, 'Tackling Complexity in the Heart of Software'],
            ['Working Effectively with Legacy Code', 'Michael Feathers', '978-0131177055', 2004, 'Strategies for improving old code'],
            ['The Clean Coder', 'Robert C. Martin', '978-0137081073', 2011, 'A Code of Conduct for Professional Programmers'],
            ['Patterns of Enterprise Application Architecture', 'Martin Fowler', '978-0321127420', 2002, 'Enterprise design patterns'],
            ['Head First Design Patterns', 'Eric Freeman', '978-0596007126', 2004, 'Brain-Friendly Guide to Design Patterns'],
            ['Cracking the Coding Interview', 'Gayle Laakmann McDowell', '978-0984782857', 2015, '189 Programming Questions and Solutions'],
            ['You Don\'t Know JS', 'Kyle Simpson', '978-1491904244', 2014, 'Scope & Closures'],
            ['JavaScript: The Good Parts', 'Douglas Crockford', '978-0596517748', 2008, 'Unearthing the Excellence in JavaScript'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', '978-1593279509', 2018, 'A Modern Introduction to Programming'],
            ['Python Crash Course', 'Eric Matthes', '978-1593279288', 2019, 'A Hands-On, Project-Based Introduction'],
            ['Automate the Boring Stuff with Python', 'Al Sweigart', '978-1593279929', 2019, 'Practical Programming for Total Beginners'],
            ['Learning PHP, MySQL & JavaScript', 'Robin Nixon', '978-1491978917', 2018, 'With jQuery, CSS & HTML5'],
        ];

        foreach ($books as $index => $book) {
            $this->insert('{{%book}}', [
                'title' => $book[0],
                'author' => $book[1],
                'isbn' => $book[2],
                'published_year' => $book[3],
                'description' => $book[4],
                'created_by' => ($index % 4) + 1, // Распределяем книги между пользователями
                'created_at' => $time - ($index * 3600), // Разное время создания для сортировки
                'updated_at' => $time - ($index * 3600),
            ]);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%book}}');
        $this->delete('{{%user}}');
    }
}
