<?php

namespace App\Support;

use App\Enums\ToastType;
use Illuminate\Http\RedirectResponse;

class Flash
{

    public static function send(RedirectResponse $response, ToastType $type, string $message, int $durationMs = 4000): RedirectResponse
    {
        return $response
                ->with('toast', (new FlashMessage($type, $message, $durationMs))
                ->toSessioninArray());
    }

    public static function success(RedirectResponse $response, string $message): RedirectResponse
    {
        return self::send($response, ToastType::Success, $message);
        
    }
    public static function error(RedirectResponse $response, string $message): RedirectResponse
        {
            return self::send($response, ToastType::Error, $message);
        }
}