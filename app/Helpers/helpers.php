<?php

if(!function_exists('moneyFormat'))
{
    function moneyFormat(string $str)
    {
        return 'Rp. '.number_format($str, 0, '', '.');
    }
}
