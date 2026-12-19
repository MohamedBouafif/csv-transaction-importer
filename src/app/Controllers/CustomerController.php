<?php

declare(strict_types=1);

namespace App\Controllers;

class CustomerController
{
    public static function getForm()
    {
        return "Test GET Method";
    }
    public static function transactions()
    {
        return "Test POST Method";
    }
}
