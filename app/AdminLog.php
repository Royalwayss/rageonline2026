<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Auth;

class AdminLog extends Model
{
    protected $table = 'admin_logs';
    public $timestamps = false;
    protected $guarded = [];

    /**
     * Save one admin activity log row.
     * Never throws - a logging problem must not break the admin action.
     *
     * AdminLog::record('update', 'stores', 'Store updated: XYZ', $store->id);
     */
    public static function record($action, $module = null, $description = null, $recordId = null, $adminId = null, $adminName = null)
    {
        try {
            $admin = Auth::guard('admin')->user();
            DB::table('admin_logs')->insert([
                'admin_id'    => $adminId ?: ($admin ? $admin->id : null),
                'admin_name'  => $adminName ?: ($admin ? $admin->name : null),
                'action'      => substr($action, 0, 50),
                'module'      => $module ? substr($module, 0, 100) : null,
                'record_id'   => $recordId,
                'description' => $description ? substr($description, 0, 500) : null,
                'ip_address'  => request()->ip(),
                'user_agent'  => substr((string) request()->userAgent(), 0, 255),
                'url'         => substr(request()->fullUrl(), 0, 255),
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            // ignore
        }
    }
}