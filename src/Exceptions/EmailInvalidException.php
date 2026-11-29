<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

// Excepció per quan el format de l'email d'un usuari no és vàlid
class EmailInvalidException extends Exception
{
}
