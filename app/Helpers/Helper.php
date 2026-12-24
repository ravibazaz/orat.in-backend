<?php // Code within app\Helpers\helper.php

namespace App\Helpers;

use Cache;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Request;
use Validator;
use Carbon\Carbon;
use App\Models\admin\GiftCard;
use Illuminate\Support\Str;


class Helper
{ 
    public static function changedate($data)
    {
       //$date=date('d-m-Y', strtotime($data) );
        return Carbon::parse($data)->format('d-m-Y');
    }
    public static function generateUniqueCode()
    {
        do {
            //$code=Str::random(40);
            $code = strtoupper(bin2hex(random_bytes(8))); // Generates a 16-character code
        } while (GiftCard::where('gift_card_code', $code)->exists());

        return $code;
    }

}
