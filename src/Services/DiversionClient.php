<?php

namespace Myhayo\Diversion\Services;

use Exception;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class DiversionClient
{
    /**
     * 上报
     *
     * @param string $partner_app_id
     * @param string $diversion_id
     * @param string $user_id
     * @param array  $payload
     *
     * @return Response
     * @throws Exception
     */
    public static function report(
        string $partner_app_id,
        string $diversion_id,
        string $user_id,
        array $payload
    ): Response {
        return self::sendRequest(
            $partner_app_id,
            config("diversion.partners.{$partner_app_id}.report_url"),
            [
                'diversion_id'   => $diversion_id,
                'source_app_id'  => config('diversion.source_app_id'),
                'source_user_id' => $user_id,
                'sys'            => $payload['sys'] ?? 0,
                'aid'            => $payload['aid'] ?? '',
                'gid'            => $payload['gid'] ?? '',
                'ip_address'     => $payload['ip'] ?? '',
                'timestamp'      => time(),
            ]
        );
    }

    /**
     * 回调
     *
     * @param string $source_app_id
     * @param string $diversion_id
     * @param string $source_user_id
     * @param string $event
     *
     * @return Response
     * @throws Exception
     */
    public static function callback(
        string $source_app_id,
        string $diversion_id,
        string $source_user_id,
        string $event
    ): Response {
        return self::sendRequest(
            $source_app_id,
            config("diversion.partners.{$source_app_id}.callback_url"),
            [
                'diversion_id'   => $diversion_id,
                'partner_app_id' => config('diversion.source_app_id'),
                'source_user_id' => $source_user_id,
                'event'          => $event,
                'timestamp'      => time(),
            ]
        );
    }

    /**
     * 发送请求
     *
     * @param string $partner_app_id
     * @param string $url
     * @param array  $payload
     *
     * @return Response
     * @throws Exception
     */
    protected static function sendRequest(string $partner_app_id, string $url, array $payload): Response
    {
        $partner_config = config("diversion.partners.{$partner_app_id}");
        if (!$partner_config) {
            throw new Exception("Partner {$partner_app_id} not found");
        }

        // 签名
        $payload['signature'] = SignatureService::sign($payload, $partner_config['secret']);

        return Http::post($url, $payload);
    }
}
