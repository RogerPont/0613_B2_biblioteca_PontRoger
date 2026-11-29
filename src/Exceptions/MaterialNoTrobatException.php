<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

// Excepció per quan es busca un ID de material que no existeix a la biblioteca
class MaterialNoTrobatException extends Exception
{
}
