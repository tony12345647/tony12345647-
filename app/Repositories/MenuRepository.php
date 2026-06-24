<?php

namespace App\Repositories;

use App\Models\Menu;

class MenuRepository
{
        public function create(array $data) { 
        return Menu::create($data); }
}