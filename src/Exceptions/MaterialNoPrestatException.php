<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

// Excepció per quan s'intenta retornar un material que actualment no estava prestat
class MaterialNoPrestatException extends Exception
{
}
