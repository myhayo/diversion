<?php

namespace Myhayo\Diversion\Services;

use Exception;

class SignatureService
{
    public static function sign(array $payload, string $secret): string
    {
        // 将数组按键名排序，保证双方拼接顺序一致
        ksort($payload);
        $rawString = implode('', array_values($payload)) . $secret;

        return hash('sha256', $rawString);
    }

    /**
     * @throws Exception
     */
    public static function validate(array $request_data, $secret): bool
    {
        $signature = $request_data['signature'] ?? '';
        unset($request_data['signature']); // 移除签名本身后进行计算

        $calculated = self::sign($request_data, $secret);

        if (!hash_equals($calculated, $signature)) {
            throw new Exception('Invalid Signature');
        }

        if (abs(time() - ($request_data['timestamp'] ?? 0)) > 300) {
            throw new Exception('Request Expired');
        }

        return true;
    }
}