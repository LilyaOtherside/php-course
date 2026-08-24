<?php

namespace App\Commands\Migrations\Contracts;

interface Migration
{
    public function up(): string;
    public function down(): string;
}
