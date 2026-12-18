<?php

namespace App\Enums;

enum EstadoLote: string
{
    case PREPARACION = 'preparacion';
    case LISTO = 'listo';
    case ENTREGADO = 'entregado';
    case CANCELADO = 'cancelado';
}