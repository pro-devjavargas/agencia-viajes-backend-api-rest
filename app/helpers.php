<?php
use Carbon\Carbon;

if (! function_exists('formatear_moneda')) {
    function formatear_moneda(float $monto, string $simbolo = '$'): string
    {
        return $simbolo . number_format($monto, 2, '.', ',');
    }
}

if(!function_exists('random_code'))
{
    function random_code($manual_length = null)
    {
        $length       = !is_null($manual_length) && is_numeric($manual_length) ? $manual_length : 12;
        $chars        = '0978546123';
        $chars_length = strlen($chars);
        $random_code  = '';

        for( $i = 0; $i < $length; $i++ )
        {
            $random_code .= $chars[rand(0, $chars_length - 1)];
        }
        return $random_code;
    }
}

if(!function_exists('fechaFormatoLatinoamericano'))
{
    function fechaFormatoLatinoamericano($date)
    {
        return Carbon::parse($date)->isoFormat('DD/MM/YYYY');
    }
}
