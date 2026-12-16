<?php

namespace App\Services\Epda;

/**
 * Evaluator rumus EPDA yang aman — TIDAK memakai eval().
 *
 * Rumus ditulis dengan placeholder {nama_variabel}, contoh:
 *   "({tarif_dasar} + {GRT} * {tarif_variabel}) * {multiplier}"
 *
 * Alur:
 *   1. Semua {nama_variabel} diganti dengan nilai numerik dari $variables
 *      (variabel yang tidak ditemukan dianggap 0).
 *   2. Hasil string yang sudah murni angka+operator di-parse sendiri
 *      dengan recursive-descent parser (+, -, *, /, (), unary minus).
 *
 * Dibuat sebagai class terpisah (bukan menempel di satu Model) supaya bisa
 * dipakai untuk item utama MAUPUN komponennya, dan supaya gampang di-unit
 * test sendiri.
 */
class FormulaEngine
{
    /**
     * @throws \InvalidArgumentException jika rumus tidak valid / berbahaya
     */
    public static function evaluate(string $expression, array $variables): float
    {
        $expression = trim($expression);
        if ($expression === '') {
            return 0.0;
        }

        // 1) Substitusi {var} -> nilai numerik.
        // Lookup TIDAK peka besar/kecil huruf: {grt}, {Grt}, {GRT} semua
        // dianggap sama. Ini supaya user yang tidak hafal / tidak tahu
        // bahwa variabel sistem (GRT/LOA/HP) harus huruf besar tidak
        // diam-diam mendapat nilai 0 hanya karena beda kapitalisasi.
        $lookup = [];
        foreach ($variables as $k => $v) {
            $lookup[strtolower($k)] = $v;
        }
        $substituted = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($m) use ($lookup) {
            $value = $lookup[strtolower($m[1])] ?? 0;
            if (!is_numeric($value)) {
                $value = 0;
            }
            // Bungkus dengan tanda kurung supaya nilai negatif aman saat
            // bertemu operator sebelahnya, mis. "5*-3" tetap valid.
            return '(' . (float) $value . ')';
        }, $expression);

        // 2) Validasi: hanya boleh ada angka, operator, kurung, titik, spasi.
        if (!preg_match('/^[0-9+\-*\/().\s]+$/', $substituted)) {
            throw new \InvalidArgumentException('Rumus mengandung karakter yang tidak diizinkan.');
        }

        // 3) Parse & hitung.
        $parser = new self($substituted);
        $result = $parser->parseExpression();
        $parser->skipWhitespace();
        if ($parser->pos < $parser->len) {
            throw new \InvalidArgumentException('Rumus tidak valid (karakter tersisa di posisi ' . $parser->pos . ').');
        }

        return round($result, 6);
    }

    /**
     * Preview rumus dengan nilai asli tersubstitusi (untuk ditampilkan ke
     * user sebagai transparansi perhitungan), tanpa dihitung.
     */
    public static function preview(string $expression, array $variables): string
    {
        $lookup = [];
        foreach ($variables as $k => $v) {
            $lookup[strtolower($k)] = $v;
        }
        return preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($m) use ($lookup) {
            $value = $lookup[strtolower($m[1])] ?? null;
            if ($value === null) {
                return '{' . $m[1] . '}';
            }
            if (is_float($value) || is_int($value)) {
                $formatted = number_format((float) $value, 4, '.', '');
                $formatted = rtrim(rtrim($formatted, '0'), '.');
                return $formatted === '' ? '0' : $formatted;
            }
            return (string) $value;
        }, $expression);
    }

    // ─── Internal recursive-descent parser ──────────────────────────────

    private string $src;
    private int $pos = 0;
    private int $len;

    private function __construct(string $src)
    {
        $this->src = $src;
        $this->len = strlen($src);
    }

    public function skipWhitespace(): void
    {
        while ($this->pos < $this->len && ctype_space($this->src[$this->pos])) {
            $this->pos++;
        }
    }

    private function peek(): ?string
    {
        $this->skipWhitespace();
        return $this->pos < $this->len ? $this->src[$this->pos] : null;
    }

    // expression := term (('+' | '-') term)*
    public function parseExpression(): float
    {
        $value = $this->parseTerm();
        while (true) {
            $c = $this->peek();
            if ($c === '+' || $c === '-') {
                $this->pos++;
                $rhs = $this->parseTerm();
                $value = $c === '+' ? $value + $rhs : $value - $rhs;
            } else {
                break;
            }
        }
        return $value;
    }

    // term := factor (('*' | '/') factor)*
    private function parseTerm(): float
    {
        $value = $this->parseFactor();
        while (true) {
            $c = $this->peek();
            if ($c === '*' || $c === '/') {
                $this->pos++;
                $rhs = $this->parseFactor();
                if ($c === '*') {
                    $value = $value * $rhs;
                } else {
                    if (abs($rhs) < 1e-12) {
                        throw new \InvalidArgumentException('Pembagian dengan nol.');
                    }
                    $value = $value / $rhs;
                }
            } else {
                break;
            }
        }
        return $value;
    }

    // factor := '-' factor | '(' expression ')' | number
    private function parseFactor(): float
    {
        $c = $this->peek();
        if ($c === '-') {
            $this->pos++;
            return -$this->parseFactor();
        }
        if ($c === '+') {
            $this->pos++;
            return $this->parseFactor();
        }
        if ($c === '(') {
            $this->pos++;
            $value = $this->parseExpression();
            $this->skipWhitespace();
            if ($this->peek() !== ')') {
                throw new \InvalidArgumentException('Kurung tidak seimbang.');
            }
            $this->pos++;
            return $value;
        }
        return $this->parseNumber();
    }

    private function parseNumber(): float
    {
        $this->skipWhitespace();
        $start = $this->pos;
        while (
            $this->pos < $this->len &&
            (ctype_digit($this->src[$this->pos]) || $this->src[$this->pos] === '.')
        ) {
            $this->pos++;
        }
        if ($this->pos === $start) {
            throw new \InvalidArgumentException('Rumus tidak valid: angka diharapkan di posisi ' . $this->pos . '.');
        }
        return (float) substr($this->src, $start, $this->pos - $start);
    }
}
