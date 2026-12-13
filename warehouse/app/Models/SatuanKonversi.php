<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanKonversi extends Model
{
    protected $connection = 'mysql';

    protected $fillable = ['kategori', 'jenis_barang', 'dari_satuan', 'ke_satuan', 'multiplier'];

    protected $casts = [
        'multiplier' => 'float',
    ];

    const TIPE_LAPANGAN = 'lapangan';
    const TIPE_LAB      = 'lab';

    /**
     * In-memory conversion graph cache keyed by category during a single request.
     */
    protected static array $graphCache = [];

    protected static function booted(): void
    {
        static::saved(fn () => self::clearGraphCache());
        static::deleted(fn () => self::clearGraphCache());
    }

    public static function clearGraphCache(): void
    {
        self::$graphCache = [];
    }

    public function scopeLapangan($query)
    {
        return $query->where('jenis_barang', self::TIPE_LAPANGAN);
    }

    public function scopeLab($query)
    {
        return $query->where('jenis_barang', self::TIPE_LAB);
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenis_barang === self::TIPE_LAB ? 'Barang Lab' : 'Barang Lapangan';
    }

    /**
     * Build a bidirectional weighted conversion graph from an iterable of rules.
     * Edge u -> v stores the factor such that: 1 u = factor * v.
     */
    public static function buildGraphFromRules(iterable $rules): array
    {
        $graph = [];
        $parsedRules = [];

        foreach ($rules as $rule) {
            $from = strtolower(trim((string) (is_array($rule) ? ($rule['dari_satuan'] ?? '') : ($rule->dari_satuan ?? ''))));
            $to   = strtolower(trim((string) (is_array($rule) ? ($rule['ke_satuan'] ?? '') : ($rule->ke_satuan ?? ''))));
            $mult = (float) (is_array($rule) ? ($rule['multiplier'] ?? 0) : ($rule->multiplier ?? 0));

            if ($from === '' || $to === '' || $from === $to || $mult <= 0) {
                continue;
            }

            $parsedRules[] = [$from, $to, $mult];
            $graph[$from][$to] = $mult;
        }

        // Populate reverse edges (1 v = (1/mult) * u) unless explicitly defined.
        foreach ($parsedRules as [$from, $to, $mult]) {
            if (!isset($graph[$to][$from])) {
                $graph[$to][$from] = self::cleanFloat(1.0 / $mult);
            }
        }

        return $graph;
    }

    /**
     * Retrieve (and cache) the bidirectional conversion graph for a category.
     */
    public static function getGraph(?string $kategori = null): array
    {
        $cleanKat = trim((string) ($kategori ?? ''));
        $cacheKey = $cleanKat !== '' ? strtolower($cleanKat) : '__all__';

        if (isset(self::$graphCache[$cacheKey])) {
            return self::$graphCache[$cacheKey];
        }

        $query = self::query();
        if ($cleanKat !== '') {
            $query->where('kategori', $cleanKat);
        }

        $rules = $query->get(['dari_satuan', 'ke_satuan', 'multiplier']);
        return self::$graphCache[$cacheKey] = self::buildGraphFromRules($rules);
    }

    /**
     * Traverse the graph via BFS to compute the transitive multiplier from $fromSatuan to $toSatuan.
     * Supports arbitrary chains A -> B -> C -> ... -> Z in either direction.
     */
    public static function findMultiplierInGraph(array $graph, string $fromSatuan, string $toSatuan): ?float
    {
        $from = strtolower(trim($fromSatuan));
        $to   = strtolower(trim($toSatuan));

        if ($from === '' || $to === '') {
            return null;
        }
        if ($from === $to) {
            return 1.0;
        }
        if (!isset($graph[$from])) {
            return null;
        }

        $queue   = [[$from, 1.0]];
        $visited = [$from => true];
        $head    = 0;

        while ($head < count($queue)) {
            [$current, $acc] = $queue[$head++];

            foreach ($graph[$current] ?? [] as $next => $weight) {
                if (isset($visited[$next])) {
                    continue;
                }

                $nextMult = $acc * $weight;
                if ($next === $to) {
                    return self::cleanFloat($nextMult);
                }

                $visited[$next] = true;
                $queue[] = [$next, $nextMult];
            }
        }

        return null;
    }

    /**
     * Return all units transitively reachable from $fromSatuan along with their multiplier
     * (1 $fromSatuan = $multiplier $unit).
     */
    public static function getConnectedUnitsInGraph(array $graph, string $fromSatuan): array
    {
        $from = strtolower(trim($fromSatuan));
        if ($from === '') {
            return [];
        }

        $result = [$from => 1.0];
        if (!isset($graph[$from])) {
            return $result;
        }

        $queue = [[$from, 1.0]];
        $head  = 0;

        while ($head < count($queue)) {
            [$current, $acc] = $queue[$head++];
            foreach ($graph[$current] ?? [] as $next => $weight) {
                if (isset($result[$next])) {
                    continue;
                }
                $nextMult = self::cleanFloat($acc * $weight);
                $result[$next] = $nextMult;
                $queue[] = [$next, $nextMult];
            }
        }

        return $result;
    }

    public static function getConnectedUnits(?string $kategori, string $fromSatuan): array
    {
        return self::getConnectedUnitsInGraph(self::getGraph($kategori), $fromSatuan);
    }

    /**
     * Get the multiplier to convert $fromSatuan TO $toSatuan for a specific category.
     * Returns 1.0 if same unit, transitive graph multiplier if connected,
     * standard metric/packaging fallback if applicable, or null if unrelated.
     */
    public static function getMultiplier($kategori, $fromSatuan, $toSatuan)
    {
        $fromSatuan = strtolower(trim((string) $fromSatuan));
        $toSatuan   = strtolower(trim((string) $toSatuan));

        if ($fromSatuan === '' || $toSatuan === '') {
            return null;
        }

        if ($fromSatuan === $toSatuan) {
            return 1.0;
        }

        // 1. Transitive BFS over admin-defined conversion rules in this category
        $graph = self::getGraph($kategori);
        $graphMultiplier = self::findMultiplierInGraph($graph, $fromSatuan, $toSatuan);
        if ($graphMultiplier !== null) {
            return $graphMultiplier;
        }

        // If category filter was used and yielded no path, try cross-category graph as secondary lookup
        if ($kategori !== null && trim((string) $kategori) !== '') {
            $globalMult = self::findMultiplierInGraph(self::getGraph(null), $fromSatuan, $toSatuan);
            if ($globalMult !== null) {
                return $globalMult;
            }
        }

        // 2. Standard SI metric fallback (when no explicit DB rule overrides it)
        $massUnits = [
            'ton' => 1000000.0, 'kuintal' => 100000.0, 'kwintal' => 100000.0,
            'kg' => 1000.0, 'kilo' => 1000.0, 'kilogram' => 1000.0,
            'hg' => 100.0, 'ons' => 100.0, 'dag' => 10.0,
            'g' => 1.0, 'gram' => 1.0,
            'dg' => 0.1, 'cg' => 0.01,
            'mg' => 0.001, 'miligram' => 0.001,
            'ug' => 0.000001, 'mcg' => 0.000001, 'mikrogram' => 0.000001,
            'ng' => 0.000000001, 'nanogram' => 0.000000001,
        ];
        $volUnits = [
            'kl' => 1000.0, 'kiloliter' => 1000.0,
            'l' => 1.0, 'liter' => 1.0,
            'dl' => 0.1, 'cl' => 0.01,
            'ml' => 0.001, 'mililiter' => 0.001, 'cc' => 0.001,
            'ul' => 0.000001, 'microliter' => 0.000001, 'mikroliter' => 0.000001,
            'nl' => 0.000000001, 'nanoliter' => 0.000000001,
        ];

        $metricMatch = function (string $from, string $to) use ($massUnits, $volUnits): ?float {
            if (isset($massUnits[$from], $massUnits[$to])) {
                return self::cleanFloat($massUnits[$from] / $massUnits[$to]);
            }
            if (isset($volUnits[$from], $volUnits[$to])) {
                return self::cleanFloat($volUnits[$from] / $volUnits[$to]);
            }
            return null;
        };

        $directMetric = $metricMatch($fromSatuan, $toSatuan);
        if ($directMetric !== null) {
            return $directMetric;
        }

        // 3. Fallback parsing for formatted capacity units, e.g. "botol (500 ml)" -> "ml" or "l"
        if (preg_match('/\((\d+(?:[.,]\d+)?|\d+\/\d+)\s*([a-z]+)\)/i', $fromSatuan, $mFrom)) {
            $rawVal   = str_replace(',', '.', $mFrom[1]);
            $innerVal = str_contains($rawVal, '/')
                ? ((float) explode('/', $rawVal)[0] / max(1, (float) explode('/', $rawVal)[1]))
                : (float) $rawVal;
            $baseUnit = strtolower($mFrom[2]);
            if ($baseUnit === $toSatuan) {
                return self::cleanFloat($innerVal);
            }
            $innerMetric = $metricMatch($baseUnit, $toSatuan);
            if ($innerMetric !== null) {
                return self::cleanFloat($innerVal * $innerMetric);
            }
        }

        if (preg_match('/\((\d+(?:[.,]\d+)?|\d+\/\d+)\s*([a-z]+)\)/i', $toSatuan, $mTo)) {
            $rawVal   = str_replace(',', '.', $mTo[1]);
            $innerVal = str_contains($rawVal, '/')
                ? ((float) explode('/', $rawVal)[0] / max(1, (float) explode('/', $rawVal)[1]))
                : (float) $rawVal;
            $baseUnit = strtolower($mTo[2]);
            if ($baseUnit === $fromSatuan && $innerVal > 0) {
                return self::cleanFloat(1.0 / $innerVal);
            }
            $innerMetric = $metricMatch($fromSatuan, $baseUnit);
            if ($innerMetric !== null && $innerVal > 0) {
                return self::cleanFloat($innerMetric / $innerVal);
            }
        }

        return null;
    }

    /**
     * Trim floating-point noise while keeping both tiny chemical and large scale factors exact.
     */
    protected static function cleanFloat(float $val): float
    {
        return (float) sprintf('%.15G', $val);
    }
}
