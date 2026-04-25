<?php

namespace App\Models;

class Genre
{
    public static function all()
    {
        return [
            ['id' => 1, 'name' => 'Novel'],
            ['id' => 2, 'name' => 'Komedi'],
            ['id' => 3, 'name' => 'Religi'],
            ['id' => 4, 'name' => 'Sejarah'],
            ['id' => 5, 'name' => 'Teknologi'],
        ];
    }
}