<?php

declare(strict_types=1);

namespace App\Controllers;

class CustomerController
{

    static public function getForm()
    {
        return "
            <form action='/customer' method='POST'>
                <label for='amount'>Amount:</label>
                <input type='text' id='amount' name='amount' required>

                <label for='description'>Description:</label>
                <input type='text' id='description' name='description'>

                <button type='submit'>Submit</button>
            </form>
        ";
    }
    static public function transactions()
    {
        echo "Stored Amont: " . ($_POST["amount"] ?? 0) . "Stored Description: ".( $_POST["description"] ) . "\n";

    }
}
