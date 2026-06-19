<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesReport extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sales_reports';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'order_id',
        'channel_id',
        'product_name',
        'quantity',
        'price_per_item',
        'cogs_per_item',
        'discount',
        'gross_revenue',
        'total_cogs',
        'profit',
        'profit_margin',
        'order_date',
        'upload_history_id',
        'is_verified',
        'verified_at',
        'verified_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'order_date' => 'date',
        'price_per_item' => 'decimal:2',
        'cogs_per_item' => 'decimal:2',
        'discount' => 'decimal:2',
        'gross_revenue' => 'decimal:2',
        'total_cogs' => 'decimal:2',
        'profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profit_margin_percentage',
        'formatted_price',
        'formatted_cogs',
        'formatted_discount',
        'formatted_gross_revenue',
        'formatted_total_cogs',
        'formatted_profit',
        'channel_name',
    ];

    // ================================================
    // RELATIONSHIPS
    // ================================================

    /**
     * Get the channel that owns the sales report.
     */
    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    /**
     * Get the upload history that owns the sales report.
     */
    public function uploadHistory()
    {
        return $this->belongsTo(UploadHistory::class);
    }

    /**
     * Get the user who verified this report.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ================================================
    // SCOPES
    // ================================================

    /**
     * Scope a query to only include reports from a specific channel.
     */
    public function scopeChannel($query, $channelId)
    {
        return $query->where('channel_id', $channelId);
    }

    /**
     * Scope a query to only include reports from Shopee.
     */
    public function scopeShopee($query)
    {
        return $query->whereHas('channel', function ($q) {
            $q->where('name', 'Shopee');
        });
    }

    /**
     * Scope a query to only include reports from TikTok.
     */
    public function scopeTiktok($query)
    {
        return $query->whereHas('channel', function ($q) {
            $q->where('name', 'TikTok');
        });
    }

    /**
     * Scope a query to only include verified reports.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope a query to only include unverified reports.
     */
    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('order_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by current month.
     */
    public function scopeCurrentMonth($query)
    {
        return $query->whereMonth('order_date', now()->month)
            ->whereYear('order_date', now()->year);
    }

    /**
     * Scope a query to filter by today.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('order_date', now()->toDateString());
    }

    /**
     * Scope a query to filter by product name (search).
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('product_name', 'LIKE', "%{$search}%")
            ->orWhere('order_id', 'LIKE', "%{$search}%");
    }

    // ================================================
    // ACCESSORS & MUTATORS
    // ================================================

    /**
     * Get the profit margin percentage.
     */
    public function getProfitMarginPercentageAttribute()
    {
        if ($this->gross_revenue == 0) {
            return 0;
        }
        return round(($this->profit / $this->gross_revenue) * 100, 2);
    }

    /**
     * Get formatted price per item.
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_item, 0, ',', '.');
    }

    /**
     * Get formatted COGS per item.
     */
    public function getFormattedCogsAttribute()
    {
        return 'Rp ' . number_format($this->cogs_per_item, 0, ',', '.');
    }

    /**
     * Get formatted discount.
     */
    public function getFormattedDiscountAttribute()
    {
        if ($this->discount > 0) {
            return 'Rp ' . number_format($this->discount, 0, ',', '.');
        }
        return '-';
    }

    /**
     * Get formatted gross revenue.
     */
    public function getFormattedGrossRevenueAttribute()
    {
        return 'Rp ' . number_format($this->gross_revenue, 0, ',', '.');
    }

    /**
     * Get formatted total COGS.
     */
    public function getFormattedTotalCogsAttribute()
    {
        return 'Rp ' . number_format($this->total_cogs, 0, ',', '.');
    }

    /**
     * Get formatted profit.
     */
    public function getFormattedProfitAttribute()
    {
        return 'Rp ' . number_format($this->profit, 0, ',', '.');
    }

    /**
     * Get channel name.
     */
    public function getChannelNameAttribute()
    {
        return $this->channel ? $this->channel->name : 'Unknown';
    }

    /**
     * Get profit status (profit/loss).
     */
    public function getProfitStatusAttribute()
    {
        if ($this->profit > 0) {
            return 'profit';
        } elseif ($this->profit < 0) {
            return 'loss';
        }
        return 'break-even';
    }

    /**
     * Get profit status color.
     */
    public function getProfitStatusColorAttribute()
    {
        return match ($this->profit_status) {
            'profit' => 'text-emerald-600',
            'loss' => 'text-rose-600',
            default => 'text-amber-600',
        };
    }

    /**
     * Get profit status badge.
     */
    public function getProfitStatusBadgeAttribute()
    {
        return match ($this->profit_status) {
            'profit' => '<span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-md text-[9px] font-bold">Profit</span>',
            'loss' => '<span class="px-2 py-0.5 bg-rose-50 text-rose-600 rounded-md text-[9px] font-bold">Loss</span>',
            default => '<span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-md text-[9px] font-bold">Break Even</span>',
        };
    }

    /**
     * Set the price per item.
     */
    public function setPricePerItemAttribute($value)
    {
        $this->attributes['price_per_item'] = max(0, (float) $value);
    }

    /**
     * Set the COGS per item.
     */
    public function setCogsPerItemAttribute($value)
    {
        $this->attributes['cogs_per_item'] = max(0, (float) $value);
    }

    /**
     * Set the discount.
     */
    public function setDiscountAttribute($value)
    {
        $this->attributes['discount'] = max(0, (float) $value);
    }

    /**
     * Set the quantity.
     */
    public function setQuantityAttribute($value)
    {
        $this->attributes['quantity'] = max(1, (int) $value);
    }

    // ================================================
    // HELPERS
    // ================================================

    /**
     * Calculate profit margin.
     */
    public function calculateProfitMargin()
    {
        if ($this->gross_revenue == 0) {
            return 0;
        }
        return round(($this->profit / $this->gross_revenue) * 100, 2);
    }

    /**
     * Check if report is profitable.
     */
    public function isProfitable()
    {
        return $this->profit > 0;
    }

    /**
     * Verify the report.
     */
    public function verify($userId = null)
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => $userId ?? auth()->id(),
        ]);

        return $this;
    }

    /**
     * Unverify the report.
     */
    public function unverify()
    {
        $this->update([
            'is_verified' => false,
            'verified_at' => null,
            'verified_by' => null,
        ]);

        return $this;
    }

    /**
     * Add note to report.
     */
    public function addNote($note)
    {
        $this->update([
            'notes' => $note,
        ]);

        return $this;
    }

    /**
     * Get duplicate reports with same order_id.
     */
    public function getDuplicates()
    {
        return self::where('order_id', $this->order_id)
            ->where('id', '!=', $this->id)
            ->get();
    }

    /**
     * Check if this report has duplicates.
     */
    public function hasDuplicates()
    {
        return $this->getDuplicates()->count() > 0;
    }

    // ================================================
    // STATISTICS
    // ================================================

    /**
     * Get total gross revenue for all reports.
     */
    public static function getTotalGrossRevenue()
    {
        return self::sum('gross_revenue');
    }

    /**
     * Get total profit for all reports.
     */
    public static function getTotalProfit()
    {
        return self::sum('profit');
    }

    /**
     * Get total COGS for all reports.
     */
    public static function getTotalCogs()
    {
        return self::sum('total_cogs');
    }

    /**
     * Get total discount for all reports.
     */
    public static function getTotalDiscount()
    {
        return self::sum('discount');
    }

    /**
     * Get average profit margin.
     */
    public static function getAverageProfitMargin()
    {
        $totalRevenue = self::getTotalGrossRevenue();
        $totalProfit = self::getTotalProfit();

        if ($totalRevenue == 0) {
            return 0;
        }

        return round(($totalProfit / $totalRevenue) * 100, 2);
    }

    /**
     * Get top products by quantity.
     */
    public static function getTopProducts($limit = 5)
    {
        return self::select('product_name', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('product_name')
            ->orderBy('total_quantity', 'DESC')
            ->limit($limit)
            ->get();
    }

    /**
     * Get daily revenue summary.
     */
    public static function getDailySummary($days = 30)
    {
        return self::whereDate('order_date', '>=', now()->subDays($days))
            ->select(
                DB::raw('DATE(order_date) as date'),
                DB::raw('SUM(gross_revenue) as total_revenue'),
                DB::raw('SUM(profit) as total_profit'),
                DB::raw('COUNT(*) as total_orders')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();
    }

    /**
     * Get channel performance.
     */
    public static function getChannelPerformance()
    {
        return self::select(
            'channels.name as channel_name',
            DB::raw('SUM(gross_revenue) as total_revenue'),
            DB::raw('SUM(profit) as total_profit'),
            DB::raw('COUNT(*) as total_orders')
        )
            ->join('channels', 'sales_reports.channel_id', '=', 'channels.id')
            ->groupBy('channels.id', 'channels.name')
            ->get();
    }
}
