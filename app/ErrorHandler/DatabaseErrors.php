<?php

namespace App\ErrorHandler;

use Illuminate\Database\QueryException;

class DatabaseErrors
{
    public static function handle(QueryException $exception)
    {
        $errorCode = $exception->errorInfo[1];

        $errorColumn = self::extractErrorColumn($exception->getMessage());

        switch ($errorCode) {
            case 'HY000':
                return 'Error general de MySQL';
            case 2002:
                return 'No se pudo conectar al servidor de MySQL';
            case 2003:
                return 'No se pudo conectar al servidor de MySQL';
            case 1044:
                return 'Acceso denegado para el usuario en la base de datos';
            case 1045:
                return 'Acceso denegado para el usuario en el servidor';
            case 1054:
                return 'Columna no encontrada ' .$errorColumn;
            case 1062:
                return 'Registro duplicado: clave única ya existe';
            case 1364:
                return 'Valor predeterminado no válido en columna ' .$errorColumn;
            case 1452:
                return 'Violación de clave foránea en columna' .$errorColumn;
            case 1048:
                return 'Columna ' .$errorColumn .' no puede ser nula';
            case 1406:
                return 'Longitud de datos demasiado larga para el campo ' .$errorColumn;
            case 1264:
                return 'Valor fuera de rango en la columna ' .$errorColumn;
            case 1366:
                return 'Valor incorrecto para columna ' .$errorColumn;
            case 1136:
                return 'Conteo de columnas no coincide';
            case 1292:
                return 'Valor de fecha y hora no válido en columna ' .$errorColumn;
            default:
                return 'Error de base de datos';
        }
    }

    private static function extractErrorColumn($errorMessage)
    {
        if (preg_match("/column\s+([^ ]+)/", $errorMessage, $matches)) {
            $columnName = $matches[1];

            return $columnName;
        } else if (preg_match("/Field\s+([^ ]+)/", $errorMessage, $matches)){
            $columnName = $matches[1];

            return $columnName;
        }

        return 'Columna desconocida';
    }
}