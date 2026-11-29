<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

// Excepció per quan es busca un usuari que no està registrat a la biblioteca
class UsuariNoTrobatException extends Exception
{
}
