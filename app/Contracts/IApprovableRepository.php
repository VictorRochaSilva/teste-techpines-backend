<?php

namespace App\Contracts;

interface IApprovableRepository
{
    public function approve(string $id): bool;
    
    public function reject(string $id): bool;
}
