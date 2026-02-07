<?php

namespace App\Helpers;

class DataTableHelper
{
    /**
     * Generate status badge HTML for DataTables
     * 
     * @param string $status Status value (e.g., 'active', 'inactive', 'pending')
     * @param array $colorMap Custom color mapping [status => color_class]
     * @param bool $showIcon Whether to show an icon
     * @return string HTML string for status badge
     */
    public static function statusBadge(
        string $status, 
        array $colorMap = [], 
        bool $showIcon = true
    ): string {
        $defaultColorMap = [
            'active' => 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white',
            'inactive' => 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white',
            'pending' => 'bg-yellow-50 text-yellow-600 dark:bg-white/10 dark:text-white',
            'verified' => 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white',
            'completed' => 'bg-blue-50 text-blue-600 dark:bg-white/10 dark:text-white',
            'cancelled' => 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white',
        ];

        $colorMap = array_merge($defaultColorMap, $colorMap);
        $color = $colorMap[$status] ?? $defaultColorMap['inactive'];
        $icon = $showIcon ? '<i class="fa-duotone fa-circle-check fa-lg"></i> ' : '';

        return sprintf(
            '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium %s">%s%s</span>',
            $color,
            $icon,
            ucfirst($status)
        );
    }

    /**
     * Generate payment status badge HTML for DataTables
     * 
     * @param string $paymentStatus Payment status (e.g., 'paid', 'unpaid', 'pending')
     * @return string HTML string for payment status badge
     */
    public static function paymentStatusBadge(string $paymentStatus): string
    {
        $colorMap = [
            'paid' => 'bg-emerald-50 text-emerald-600',
            'unpaid' => 'bg-red-50 text-red-600',
            'pending' => 'bg-yellow-50 text-yellow-600',
            'refunded' => 'bg-blue-50 text-blue-600',
        ];

        return self::statusBadge($paymentStatus, $colorMap, true);
    }
}
