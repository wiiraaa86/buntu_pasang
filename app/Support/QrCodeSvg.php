<?php

namespace App\Support;

/**
 * Generator QR Code SVG Murni (Standar ISO/IEC 18004, Byte Mode, ECC Level L, Versi 1–5).
 * Menghasilkan Kode QR asli yang 100% dapat dipindai kamera HP (Android/iOS/Web Scanner) tanpa dependensi eksternal.
 */
class QrCodeSvg
{
    /**
     * Kapasitas versi 1 s/d 5 untuk Error Correction Level L (semua 1 blok Reed-Solomon).
     *
     * @var array<int, array{max_bytes: int, data_codewords: int, ecc_codewords: int}>
     */
    private const VERSION_TABLE_L = [
        1 => ['max_bytes' => 17, 'data_codewords' => 19, 'ecc_codewords' => 7],
        2 => ['max_bytes' => 32, 'data_codewords' => 34, 'ecc_codewords' => 10],
        3 => ['max_bytes' => 53, 'data_codewords' => 55, 'ecc_codewords' => 15],
        4 => ['max_bytes' => 78, 'data_codewords' => 80, 'ecc_codewords' => 20],
        5 => ['max_bytes' => 106, 'data_codewords' => 108, 'ecc_codewords' => 26],
    ];

    public static function generate(string $text, int $sizePx = 192, string $darkColor = '#111827', string $lightColor = '#ffffff'): string
    {
        $payload = trim($text) !== '' ? $text : 'BUNTUPASANG';
        if (strlen($payload) > 106) {
            $payload = substr($payload, 0, 106);
        }

        $matrix = self::encodeMatrix($payload);
        $n = count($matrix);
        $quietZone = 4;
        $total = $n + ($quietZone * 2);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$total.' '.$total.'" width="'.$sizePx.'" height="'.$sizePx.'" shape-rendering="crispEdges" role="img" aria-label="QR Code">';
        $svg .= '<rect width="'.$total.'" height="'.$total.'" fill="'.$lightColor.'"/>';
        $svg .= '<path fill="'.$darkColor.'" d="';

        for ($r = 0; $r < $n; $r++) {
            for ($c = 0; $c < $n; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = $c + $quietZone;
                    $y = $r + $quietZone;
                    $svg .= 'M'.$x.','.$y.'h1v1h-1z';
                }
            }
        }

        $svg .= '"/></svg>';

        return $svg;
    }

    /**
     * @return array<int, array<int, int>>
     */
    public static function encodeMatrix(string $data): array
    {
        $bytes = array_values(unpack('C*', $data) ?: []);
        $len = count($bytes);

        $version = 5;
        foreach (self::VERSION_TABLE_L as $ver => $spec) {
            if ($len <= $spec['max_bytes']) {
                $version = $ver;
                break;
            }
        }

        $spec = self::VERSION_TABLE_L[$version];
        $dataCodewords = self::encodeDataCodewords($bytes, $spec['data_codewords']);
        $eccCodewords = self::computeReedSolomon($dataCodewords, $spec['ecc_codewords']);
        $allCodewords = array_merge($dataCodewords, $eccCodewords);

        $bits = [];
        foreach ($allCodewords as $byte) {
            for ($b = 7; $b >= 0; $b--) {
                $bits[] = ($byte >> $b) & 1;
            }
        }

        // Remainder bits (0 untuk V1, 7 untuk V2–V5)
        $remainderBits = $version === 1 ? 0 : 7;
        for ($i = 0; $i < $remainderBits; $i++) {
            $bits[] = 0;
        }

        $size = 17 + (4 * $version);
        [$baseMatrix, $isFunction] = self::buildFunctionPatterns($version, $size);

        // Pasang bit data secara zig-zag dari kanan bawah ke kiri
        $bitIndex = 0;
        $upward = true;
        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col = 5; // Lewati kolom timing vertikal
            }

            for ($step = 0; $step < $size; $step++) {
                $row = $upward ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx <= 1; $dx++) {
                    $c = $col - $dx;
                    if (! $isFunction[$row][$c]) {
                        $baseMatrix[$row][$c] = $bits[$bitIndex] ?? 0;
                        $bitIndex++;
                    }
                }
            }
            $upward = ! $upward;
        }

        // Evaluasi 8 pola mask dan pilih penalti terendah agar mudah dipindai kamera
        $bestMask = 0;
        $bestScore = PHP_INT_MAX;
        $bestMatrix = $baseMatrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = self::applyMaskAndFormat($baseMatrix, $isFunction, $size, $mask);
            $penalty = self::calculatePenalty($candidate, $size);
            if ($penalty < $bestScore) {
                $bestScore = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    /**
     * @param  array<int, int>  $bytes
     * @return array<int, int>
     */
    private static function encodeDataCodewords(array $bytes, int $targetCodewords): array
    {
        $bits = [];

        // Mode indicator Byte = 0100
        array_push($bits, 0, 1, 0, 0);

        // Character count indicator (8 bit untuk versi 1–9)
        $count = count($bytes);
        for ($i = 7; $i >= 0; $i--) {
            $bits[] = ($count >> $i) & 1;
        }

        // Data bytes
        foreach ($bytes as $byte) {
            for ($i = 7; $i >= 0; $i--) {
                $bits[] = ($byte >> $i) & 1;
            }
        }

        $maxBits = $targetCodewords * 8;

        // Terminator hingga 4 bit 0
        $terminator = min(4, $maxBits - count($bits));
        for ($i = 0; $i < $terminator; $i++) {
            $bits[] = 0;
        }

        // Ratakan ke kelipatan 8 bit
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $codewords = [];
        $totalBits = count($bits);
        for ($i = 0; $i < $totalBits; $i += 8) {
            $val = 0;
            for ($b = 0; $b < 8; $b++) {
                $val = ($val << 1) | $bits[$i + $b];
            }
            $codewords[] = $val;
        }

        // Pad alternating 0xEC, 0x11
        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($codewords) < $targetCodewords) {
            $codewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        return $codewords;
    }

    /**
     * Hitung Reed-Solomon Error Correction Codewords pada GF(256) (polinom primitif 0x11D).
     *
     * @param  array<int, int>  $data
     * @return array<int, int>
     */
    private static function computeReedSolomon(array $data, int $eccCount): array
    {
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $x;
            $log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }

        $gfMul = static function (int $a, int $b) use ($exp, $log): int {
            if ($a === 0 || $b === 0) {
                return 0;
            }

            return $exp[$log[$a] + $log[$b]];
        };

        // Bangun generator polynomial g(x) = (x - a^0)(x - a^1)...(x - a^(eccCount-1))
        $gen = [1];
        for ($i = 0; $i < $eccCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $root = $exp[$i];
            foreach ($gen as $idx => $coef) {
                $next[$idx] ^= $coef;
                $next[$idx + 1] ^= $gfMul($coef, $root);
            }
            $gen = $next;
        }

        // Pembagian polinomial pesan terhadap g(x)
        $rem = array_fill(0, $eccCount, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($rem);
            $rem[] = 0;
            if ($factor !== 0) {
                for ($j = 0; $j < $eccCount; $j++) {
                    $rem[$j] ^= $gfMul($gen[$j + 1], $factor);
                }
            }
        }

        return $rem;
    }

    /**
     * @return array{0: array<int, array<int, int>>, 1: array<int, array<int, bool>>}
     */
    private static function buildFunctionPatterns(int $version, int $size): array
    {
        $matrix = array_fill(0, $size, array_fill(0, $size, 0));
        $isFunc = array_fill(0, $size, array_fill(0, $size, false));

        $placeFinder = static function (int $top, int $left) use (&$matrix, &$isFunc, $size): void {
            for ($dr = -1; $dr <= 7; $dr++) {
                for ($dc = -1; $dc <= 7; $dc++) {
                    $r = $top + $dr;
                    $c = $left + $dc;
                    if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                        continue;
                    }
                    $inOuter = ($dr >= 0 && $dr <= 6 && $dc >= 0 && $dc <= 6);
                    $inWhiteRing = ($dr >= 1 && $dr <= 5 && $dc >= 1 && $dc <= 5);
                    $inInner = ($dr >= 2 && $dr <= 4 && $dc >= 2 && $dc <= 4);

                    $matrix[$r][$c] = ($inOuter && (! $inWhiteRing || $inInner)) ? 1 : 0;
                    $isFunc[$r][$c] = true;
                }
            }
        };

        $placeFinder(0, 0);
        $placeFinder(0, $size - 7);
        $placeFinder($size - 7, 0);

        // Alignment pattern untuk versi 2–5 pada (size - 7, size - 7)
        if ($version >= 2) {
            $center = $size - 7;
            for ($dr = -2; $dr <= 2; $dr++) {
                for ($dc = -2; $dc <= 2; $dc++) {
                    $r = $center + $dr;
                    $c = $center + $dc;
                    $dist = max(abs($dr), abs($dc));
                    $matrix[$r][$c] = ($dist === 2 || $dist === 0) ? 1 : 0;
                    $isFunc[$r][$c] = true;
                }
            }
        }

        // Timing patterns (baris 6 & kolom 6)
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            if (! $isFunc[6][$i]) {
                $matrix[6][$i] = $val;
                $isFunc[6][$i] = true;
            }
            if (! $isFunc[$i][6]) {
                $matrix[$i][6] = $val;
                $isFunc[$i][6] = true;
            }
        }

        // Dark module tetap di (size - 8, 8)
        $matrix[$size - 8][8] = 1;
        $isFunc[$size - 8][8] = true;

        // Reservasi area Format Information (15 bit x 2 salinan)
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                $isFunc[8][$i] = true;
                $isFunc[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $isFunc[8][$size - 1 - $i] = true;
        }
        for ($i = 0; $i < 7; $i++) {
            $isFunc[$size - 1 - $i][8] = true;
        }

        return [$matrix, $isFunc];
    }

    /**
     * @param  array<int, array<int, int>>  $baseMatrix
     * @param  array<int, array<int, bool>>  $isFunction
     * @return array<int, array<int, int>>
     */
    private static function applyMaskAndFormat(array $baseMatrix, array $isFunction, int $size, int $mask): array
    {
        $m = $baseMatrix;

        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($isFunction[$r][$c]) {
                    continue;
                }

                $invert = match ($mask) {
                    0 => ($r + $c) % 2 === 0,
                    1 => $r % 2 === 0,
                    2 => $c % 3 === 0,
                    3 => ($r + $c) % 3 === 0,
                    4 => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
                    5 => (($r * $c) % 2) + (($r * $c) % 3) === 0,
                    6 => ((($r * $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                    default => ((($r + $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                };

                if ($invert) {
                    $m[$r][$c] ^= 1;
                }
            }
        }

        // Format Information BCH(15,5) untuk ECC Level L (0b01)
        $data = (0b01 << 3) | $mask;
        $rem = $data << 10;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem & (1 << $i)) !== 0) {
                $rem ^= (0x537 << ($i - 10));
            }
        }
        $formatBits = (($data << 10) | $rem) ^ 0x5412;

        // Salinan 1 (sekitar finder kiri atas): bit 14 (MSB) -> bit 0 (LSB)
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];

        // Salinan 2 (kiri bawah vertikal + kanan atas horizontal): bit 14 (MSB) -> bit 0 (LSB)
        $coords2 = [
            [$size - 1, 8], [$size - 2, 8], [$size - 3, 8], [$size - 4, 8],
            [$size - 5, 8], [$size - 6, 8], [$size - 7, 8],
            [8, $size - 8], [8, $size - 7], [8, $size - 6], [8, $size - 5],
            [8, $size - 4], [8, $size - 3], [8, $size - 2], [8, $size - 1],
        ];

        for ($i = 0; $i < 15; $i++) {
            $bit = ($formatBits >> (14 - $i)) & 1;
            [$r1, $c1] = $coords1[$i];
            [$r2, $c2] = $coords2[$i];
            $m[$r1][$c1] = $bit;
            $m[$r2][$c2] = $bit;
        }

        return $m;
    }

    /**
     * @param  array<int, array<int, int>>  $m
     */
    private static function calculatePenalty(array $m, int $size): int
    {
        $penalty = 0;

        // Rule 1: 5+ modul sewarna berurutan pada baris & kolom
        for ($r = 0; $r < $size; $r++) {
            $runColor = $m[$r][0];
            $runLen = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($m[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $m[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }

        for ($c = 0; $c < $size; $c++) {
            $runColor = $m[0][$c];
            $runLen = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($m[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $m[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }

        // Rule 2: Blok 2x2 sewarna
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $v = $m[$r][$c];
                if ($v === $m[$r][$c + 1] && $v === $m[$r + 1][$c] && $v === $m[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }
}
