<?php

if (! function_exists('format_price')) {
    function format_price(int|float $price): string
    {
        return '$' . number_format($price);
    }
}