<?php

namespace App\Contracts;

use App\Models\Song;

interface IWritableRepository
{
    public function create(array $data): Song;
    
    public function update(string $id, array $data): bool;
    
    public function delete(string $id): bool;
}
