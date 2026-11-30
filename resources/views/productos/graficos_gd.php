<?php

use Illuminate\Support\Str;

// Dibuja los 4 graficos estadisticos con GD y devuelve rutas PNG temporales
if (! function_exists('graficos_gd')) {
    function dibujarEjesGD($img, $x0, $y0, $x1, $y1, $color)
    {
        imageline($img, $x0, $y0, $x0, $y1, $color); // eje Y
        imageline($img, $x0, $y1, $x1, $y1, $color); // eje X
    }

    function graficos_gd($estadisticas): array
    {
        $paleta = [
            [13, 110, 253], [220, 53, 69], [255, 193, 7], [25, 135, 84],
            [111, 66, 193], [253, 126, 20], [32, 201, 151], [214, 51, 132],
        ];
        $negro = [51, 51, 51];
        $gris = [120, 120, 120];
        $fondos = [];
        $tmpDir = storage_path('app/graficos');
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }
        $stamp = md5(serialize($estadisticas)).'-'.uniqid();

        // Limpiar PNGs de ejecuciones anteriores (más de 60 segundos)
        foreach (glob("$tmpDir/*.png") as $viejo) {
            if (filemtime($viejo) < time() - 60) {
                @unlink($viejo);
            }
        }

        // Escala de grises para etiquetas - helper local
        $asignar = function ($img, $rgb) {
            return imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        };

        // ===== 1. BARRAS =====
        $barras = $estadisticas['barras']->values();
        $n = max(count($barras), 1);
        $W = 660;
        $H = 260;
        $img = imagecreatetruecolor($W, $H);
        imagefill($img, 0, 0, $asignar($img, [255, 255, 255]));
        $negroC = $asignar($img, $negro);
        $grisC = $asignar($img, $gris);
        $x0 = 55;
        $y0 = 20;
        $x1 = $W - 15;
        $y1 = $H - 45;
        dibujarEjesGD($img, $x0, $y0, $x1, $y1, $negroC);
        $maxB = $barras->max('valor') ?: 1;
        $slot = ($x1 - $x0) / $n;
        $barW = min(48, (int) ($slot * 0.65));
        foreach ($barras as $i => $item) {
            $alto = (int) (($item['valor'] / $maxB) * ($y1 - $y0));
            $bx = (int) ($x0 + $i * $slot + ($slot - $barW) / 2);
            $col = $asignar($img, $paleta[$i % count($paleta)]);
            imagefilledrectangle($img, $bx, $y1 - $alto, $bx + $barW, $y1, $col);
            $txt = '$'.number_format($item['valor'], 0);
            imagestring($img, 3, (int) ($bx + $barW / 2 - strlen($txt) * 2.4), max(2, $y1 - $alto - 14), $txt, $negroC);
            $etq = Str::limit($item['etiqueta'], 12, '');
            imagestring($img, 2, (int) ($bx + $barW / 2 - strlen($etq) * 2.5), $y1 + 6, $etq, $grisC);
        }
        $ruta1 = "$tmpDir/barras-$stamp.png";
        imagepng($img, $ruta1);
        imagedestroy($img);
        $fondos['barras'] = $ruta1;

        // ===== 2. POLIGONO DE FRECUENCIAS =====
        $pol = $estadisticas['poligono']->values();
        $W = 660;
        $H = 240;
        $img = imagecreatetruecolor($W, $H);
        imagefill($img, 0, 0, $asignar($img, [255, 255, 255]));
        $negroC = $asignar($img, $negro);
        $grisC = $asignar($img, $gris);
        $x0 = 55;
        $y0 = 25;
        $x1 = $W - 20;
        $y1 = $H - 45;
        dibujarEjesGD($img, $x0, $y0, $x1, $y1, $negroC);
        $maxP = ($pol->max('valor') ?: 1);
        $nP = max($pol->count(), 1);
        $pasoX = ($x1 - $x0) / max($nP - 1, 1);
        $puntos = [];
        foreach ($pol as $i => $item) {
            $px = (int) ($x0 + $i * $pasoX);
            $py = (int) ($y1 - ($item['valor'] / $maxP) * ($y1 - $y0));
            $puntos[] = [$px, $py, $item['valor'], $item['etiqueta']];
        }
        // lineas entre puntos
        $azul = $asignar($img, $paleta[0]);
        for ($i = 0; $i < count($puntos) - 1; $i++) {
            imageline($img, $puntos[$i][0], $puntos[$i][1], $puntos[$i + 1][0], $puntos[$i + 1][1], $azul);
        }
        foreach ($puntos as $i => $p) {
            $col = $asignar($img, $paleta[$i % count($paleta)]);
            imagefilledellipse($img, $p[0], $p[1], 9, 9, $col);
            imagestring($img, 3, $p[0] - strlen((string) $p[2]) * 2, $p[1] - 16, (string) $p[2], $negroC);
            imagestring($img, 2, $p[0] - strlen('$'.$p[3]) * 2.5, $y1 + 8, '$'.$p[3], $grisC);
        }
        $ruta2 = "$tmpDir/poligono-$stamp.png";
        imagepng($img, $ruta2);
        imagedestroy($img);
        $fondos['poligono'] = $ruta2;

        // ===== 3. TORTA =====
        $torta = $estadisticas['torta']->values();
        $W = 480;
        $H = 300;
        $img = imagecreatetruecolor($W, $H);
        imagefill($img, 0, 0, $asignar($img, [255, 255, 255]));
        $blanco = $asignar($img, [255, 255, 255]);
        $negroC = $asignar($img, $negro);
        $cx = 130;
        $cy = 150;
        $r = 105;
        $total = max($torta->sum('valor'), 1);
        $angInicio = 0;
        foreach ($torta as $i => $item) {
            $angulo = ($item['valor'] / $total) * 360;
            $col = $asignar($img, $paleta[$i % count($paleta)]);
            imagefilledarc($img, $cx, $cy, $r * 2, $r * 2, $angInicio, $angInicio + $angulo, $col, IMG_ARC_PIE);
            $angInicio += $angulo;
        }
        // leyenda
        $angInicio = 0;
        foreach ($torta as $i => $item) {
            $ly = 40 + $i * 24;
            $col = $asignar($img, $paleta[$i % count($paleta)]);
            imagefilledrectangle($img, 290, $ly, 304, $ly + 14, $col);
            $pct = round($item['valor'] / $total * 100, 1);
            imagestring($img, 3, 312, $ly + 2, $item['etiqueta'].': '.$pct.'%', $negroC);
        }
        $ruta3 = "$tmpDir/torta-$stamp.png";
        imagepng($img, $ruta3);
        imagedestroy($img);
        $fondos['torta'] = $ruta3;

        // ===== 4. LINEAS =====
        $lin = $estadisticas['lineas']->values();
        $W = 660;
        $H = 240;
        $img = imagecreatetruecolor($W, $H);
        imagefill($img, 0, 0, $asignar($img, [255, 255, 255]));
        $negroC = $asignar($img, $negro);
        $grisC = $asignar($img, $gris);
        $x0 = 60;
        $y0 = 25;
        $x1 = $W - 20;
        $y1 = $H - 45;
        dibujarEjesGD($img, $x0, $y0, $x1, $y1, $negroC);
        $maxL = ($lin->max('valor') ?: 1);
        $nL = max($lin->count(), 1);
        $pasoXL = ($x1 - $x0) / max($nL - 1, 1);
        $rojo = $asignar($img, $paleta[1]);
        $puntosL = [];
        foreach ($lin as $i => $item) {
            $px = (int) ($x0 + $i * $pasoXL);
            $py = (int) ($y1 - ($item['valor'] / $maxL) * ($y1 - $y0));
            $puntosL[] = [$px, $py, $item['valor'], $item['etiqueta']];
        }
        for ($i = 0; $i < count($puntosL) - 1; $i++) {
            imageline($img, $puntosL[$i][0], $puntosL[$i][1], $puntosL[$i + 1][0], $puntosL[$i + 1][1], $rojo);
        }
        foreach ($puntosL as $p) {
            imagefilledellipse($img, $p[0], $p[1], 9, 9, $rojo);
            $txt = '$'.number_format($p[2], 0);
            imagestring($img, 3, $p[0] - strlen($txt) * 2, $p[1] - 16, $txt, $negroC);
            imagestring($img, 2, $p[0] - strlen($p[3]) * 2.5, $y1 + 8, $p[3], $grisC);
        }
        $ruta4 = "$tmpDir/lineas-$stamp.png";
        imagepng($img, $ruta4);
        imagedestroy($img);
        $fondos['lineas'] = $ruta4;

        return $fondos;
    }
}
