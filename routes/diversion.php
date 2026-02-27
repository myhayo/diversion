<?php

use Illuminate\Support\Facades\Route;
use Myhayo\Diversion\Http\Controllers\DiversionController;

// 接收对方发送的点击数据
Route::post('/click', [DiversionController::class, 'receiveClick']);

// 接收对方的回调通知（我方发奖励）
Route::post('/callback', [DiversionController::class, 'receiveCallback']);