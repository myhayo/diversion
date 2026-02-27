<?php

namespace Myhayo\Diversion\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Myhayo\Diversion\Events\DiversionMatched;
use Myhayo\Diversion\Models\DiversionPartnerRecord;
use Myhayo\Diversion\Models\DiversionSourceRecord;
use Myhayo\Diversion\Services\DiversionAttribution;
use Myhayo\Diversion\Services\DiversionClient;
use Myhayo\Diversion\Services\SignatureService;

class DiversionController extends Controller
{
    // 接受上报
    /**
     * @throws \Exception
     */
    public function receiveClick(Request $request)
    {
        $source_app_id = $request->input('source_app_id');

        $config = config("diversion.partners.{$source_app_id}");

        SignatureService::validate($request->toArray(), $config['secret']);

        $record = new DiversionSourceRecord();

        $record->diversion_id = $request->get('diversion_id');
        $record->source_app_id = $source_app_id;
        $record->source_user_id = $request->get('source_user_id');
        $record->sys = $request->get('sys', 0);
        $record->aid = $request->get('aid');
        $record->gid = $request->get('gid');
        $record->ip_address = $request->get('ip_address');

        $record->save();

        return response()->json(['code' => 200, 'msg' => 'Click received']);
    }

    public function receiveCallback(Request $request)
    {
        $partner_app_id = $request->input('partner_app_id');
        $config = config("diversion.partners.{$partner_app_id}");

        SignatureService::validate($request->toArray(), $config['secret']);

        $diversion_id = $request->input('diversion_id');
        $source_user_id = $request->input('source_user_id');
        $event = $request->input('event');

        $is_success = false;
        DB::transaction(function () use (
            $partner_app_id,
            $diversion_id,
            $source_user_id,
            $event,
            &$is_success,
            $config
        ) {
            // 防重复发奖锁
            $record = DiversionPartnerRecord::where('diversion_id', $diversion_id)
                ->lockForUpdate()
                ->first();

            // 记录为空 创建
            if (empty($record)) {
                $record = new DiversionPartnerRecord();

                $record->diversion_id = $diversion_id;
                $record->partner_app_id = $partner_app_id;
                $record->source_user_id = $source_user_id;

                $record->save();
            }

            // 事件处理
            if ($event == DiversionAttribution::EVENT_ACTIVE) {
                if (empty($record->actived_at)) {

                    $record->actived_at = now();

                    $record->save();

                    // 获取激活处理函数
                    $active_handle = $config['callback_event'][DiversionAttribution::EVENT_ACTIVE] ?? null;

                    if ($active_handle) {
                        app()->call($active_handle, ['source_user_id' => $source_user_id]);
                    }

                    $is_success = true;
                }
            }

            if ($event == DiversionAttribution::EVENT_REGISTER) {
                if (empty($record->registered_at)) {

                    $record->registered_at = now();

                    $record->save();

                    // 获取激活处理函数
                    $register_handle = $config['callback_event'][DiversionAttribution::EVENT_REGISTER] ?? null;

                    if ($register_handle) {
                        app()->call($register_handle, ['source_user_id' => $source_user_id]);
                    }

                    $is_success = true;
                }
            }
        });

        return response()->json(['code' => 200, 'msg' => 'Reward processed']);
    }

}
