<?php

namespace Myhayo\Diversion\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DiversionAttribution
{
    // 系统 - 安卓
    const SYS_ANDROID = 1;
    //系统 - iOS
    const SYS_IOS = 2;

    // 事件 - 激活
    const EVENT_ACTIVE = 'active';

    // 事件 - 注册
    const EVENT_REGISTER = 'register';

    public static function active(int $sys, string $aid, string $gid, string $ip)
    {
        $record = null;

        if ($sys == self::SYS_ANDROID && (!empty($aid) || !empty($gid))) {
            $record = self::androidActive($aid, $gid);
        } elseif ($sys == self::SYS_IOS) {
            $record = self::iosActive($ip);
        }

        // 找到记录
        if ($record) {
            // 上报
            DiversionClient::callback(
                $record->source_app_id,
                $record->diversion_id,
                $record->source_user_id,
                self::EVENT_ACTIVE
            );

            // 记录激活时间
            DB::table('diversion_source_records')
                ->where('id', $record->id)
                ->update(['actived_at' => now()]);
        }

        return $record;
    }

    public static function registered(int $sys, string $aid, string $gid, string $ip)
    {
        $record = null;

        if ($sys == self::SYS_ANDROID && (!empty($aid) || !empty($gid))) {
            $record = self::androidRegistered($aid, $gid);
        } elseif ($sys == self::SYS_IOS) {
            $record = self::iosRegistered($ip);
        }

        // 找到记录
        if ($record) {
            // 上报
            DiversionClient::callback(
                $record->source_app_id,
                $record->diversion_id,
                $record->source_user_id,
                self::EVENT_REGISTER
            );

            // 记录激活时间
            DB::table('diversion_source_records')
                ->where('id', $record->id)
                ->update(['registered_at' => now()]);
        }

        return $record;
    }

    protected static function androidActive($aid, $gid)
    {
        $ignore_gid_list = [
            '00000000-0000-0000-0000-000000000000',
            '0000-0000',
            'null',
        ];

        // 忽略通用gid
        if ($gid && in_array($gid, $ignore_gid_list)) {
            $gid = '';
        }

        if (empty($aid) && empty($gid)) {
            return null;
        }

        // aid gid 都不为空
        if (!empty($aid) && !empty($gid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('aid', $aid)
                ->where('gid', $gid)
                ->whereNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        if (!empty($aid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('aid', $aid)
                ->whereNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        if (!empty($gid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('gid', $gid)
                ->whereNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        return null;
    }

    protected static function androidRegistered($aid, $gid)
    {
        $ignore_gid_list = [
            '00000000-0000-0000-0000-000000000000',
            '0000-0000',
            'null',
        ];

        // 忽略通用gid
        if ($gid && in_array($gid, $ignore_gid_list)) {
            $gid = '';
        }

        if (empty($aid) && empty($gid)) {
            return null;
        }

        // aid gid 都不为空
        if (!empty($aid) && !empty($gid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('aid', $aid)
                ->where('gid', $gid)
                ->whereNotNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        if (!empty($aid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('aid', $aid)
                ->whereNotNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        if (!empty($gid)) {
            $record = DB::table('diversion_source_records')
                ->where('sys', self::SYS_ANDROID)
                ->where('gid', $gid)
                ->whereNotNull('actived_at')
                ->latest()
                ->first();

            if (!empty($record)) {
                return $record;
            }
        }

        return null;
    }

    protected static function iosActive($ip)
    {
        if (empty($ip)) {
            return null;
        }

        $valid_time = Carbon::now()->subMinutes(config('diversion.ios_time_window_hours', 30));

        $record = null;
        $has_actived = false;
        DB::table('diversion_source_records')
            ->where('sys', self::SYS_IOS)
            ->where('ip_address', $ip)
            ->where('created_at', '>=', $valid_time)
            ->orderByDesc('id')
            ->get()
            ->each(function ($item) use (&$record, &$has_actived) {
                if ($item->actived_at) {
                    $has_actived = true;
                }

                $record = $item;
            });

        return $has_actived ? null : $record;
    }

    protected static function iosRegistered($ip)
    {
        if (empty($ip)) {
            return null;
        }

        $valid_time = Carbon::now()->subMinutes(config('diversion.ios_time_window_hours', 30));

        return DB::table('diversion_source_records')
            ->where('sys', self::SYS_IOS)
            ->where('ip_address', $ip)
            ->where('created_at', '>=', $valid_time)
            ->whereNotNull('actived_at')
            ->orderByDesc('id')
            ->first();
    }
}
