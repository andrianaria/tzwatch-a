<?php

namespace App\Helpers;

class StarRatingHelper
{
    public static function convertToStars($rating)
    {
        $stars = '';

        switch ($rating) {
            case 'ONE':
                $stars = '⭐';
                break;
            case 'TWO':
                $stars = '⭐⭐';
                break;
            case 'THREE':
                $stars = '⭐⭐⭐';
                break;
            case 'FOUR':
                $stars = '⭐⭐⭐⭐';
                break;
            case 'FIVE':
                $stars = '⭐⭐⭐⭐⭐';
                break;
            default:
                $stars = '';
        }

        return $stars;
    }
}
