<?php

namespace App\Models;

use Hits\Foundation\Model;

class Product extends Model
{
    protected int $id;
    protected string $name;

    public static function find(int $id): self
    {
        return (new self)->setId($id);
    }
}
