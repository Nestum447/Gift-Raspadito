<?php
require 'db.php';

$tarjeta = $pdo->query("SELECT * FROM premios WHERE descubierto = 0 ORDER BY RANDOM() LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$todos = $pdo->query("SELECT * FROM premios ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raspadito Sorpresa</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            margin: 0;
            padding: 16px;
        }
        .contenedor {
            max-width: 500px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            font-size: 1.6rem;
            margin-bottom: 6px;
        }
        .subtitulo {
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .tarjeta-wrapper {
            position: relative;
            width: 100%;
            height: 200px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0,0,0,0.45);
            margin-bottom: 16px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            box-sizing: border-box;
            user-select: none;
        }
        .premio-contenido {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            text-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        canvas#raspadito {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            touch-action: none;
            cursor: crosshair;
        }
        .estado-msg {
            text-align: center;
            font-size: 14px;
            color: #38bdf8;
            min-height: 22px;
            margin-bottom: 14px;
            font-weight: 600;
        }
        .btn-siguiente {
            display: block;
            width: 100%;
            text-align: center;
            background: #10b981;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            margin-bottom: 20px;
            box-sizing: border-box;
        }
        .panel {
            background: #1e293b;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        .panel h3 {
            margin: 0 0 12px 0;
            font-size: 1rem;
            color: #cbd5e1;
        }
        form {
            display: flex;
            gap: 8px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #475569;
            background: #0f172a;
            color: white;
            font-size: 15px;
        }
        button {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #6366f1;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .item-lista {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #334155;
            font-size: 14px;
        }
        .item-lista:last-child { border-bottom: none; }
        .badge {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: 700;
            margin-left: 6px;
        }
        .badge-usado { background: #475569; color: #cbd5e1; }
        .badge-nuevo { background: #10b981; color: #064e3b; }
        .btn-del {
            color: #fb7185;
            text-decoration: none;
            font-weight: bold;
            padding: 4px 8px;
        }
        .vacio {
            background: #1e293b;
            padding: 30px 16px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Raspadito Sorpresa</h1>
        <div class="subtitulo">Desliza el dedo sobre la tarjeta plateada para descubrir tu premio</div>

        <?php if ($tarjeta): ?>
            <div class="tarjeta-wrapper" id="wrapper">
                <div class="premio-contenido"><?= htmlspecialchars($tarjeta['texto']) ?></div>
                <canvas id="raspadito"></canvas>
            </div>
            <div class="estado-msg" id="estado">¡Raspa con el dedo!</div>
            <a href="index.php" class="btn-siguiente" id="btnSiguiente" style="display:none;">Sacar otra tarjeta</a>
        <?php else: ?>
            <div class="vacio">
                <p style="margin-top:0;">¡Ya descubriste todas las tarjetas disponibles!</p>
                <a href="acciones.php?reiniciar_todos=1" class="btn-siguiente" style="margin-bottom:0;">Volver a tapar todas</a>
            </div>
        <?php endif; ?>

        <div class="panel">
            <h3>Agregar nuevo premio o reto</h3>
            <form action="acciones.php" method="POST">
                <input type="text" name="nuevo_premio" placeholder="Ej. Vale por unos tacos..." required>
                <button type="submit">Agregar</button>
            </form>
        </div>

        <div class="panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 style="margin:0;">Lista de tarjetas (<?= count($todos) ?>)</h3>
                <a href="acciones.php?reiniciar_todos=1" style="color:#38bdf8; font-size:12px; text-decoration:none;">Reiniciar estado</a>
            </div>
            <?php foreach ($todos as $item): ?>
                <div class="item-lista">
                    <div>
                        <span><?= htmlspecialchars($item['texto']) ?></span>
                        <?php if ($item['descubierto']): ?>
                            <span class="badge badge-usado">Descubierto</span>
                        <?php else: ?>
                            <span class="badge badge-nuevo">Disponible</span>
                        <?php endif; ?>
                    </div>
                    <a href="acciones.php?eliminar=<?= $item['id'] ?>" class="btn-del">✕</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($tarjeta): ?>
    <script>
        const canvas = document.getElementById('raspadito');
        const ctx = canvas.getContext('2d');
        const wrapper = document.getElementById('wrapper');
        const estado = document.getElementById('estado');
        const btnSiguiente = document.getElementById('btnSiguiente');
        const tarjetaId = <?= (int)$tarjeta['id'] ?>;

        let raspando = false;
        let revelado = false;

        function inicializarCapa() {
            canvas.width = wrapper.offsetWidth;
            canvas.height = wrapper.offsetHeight;

            const grad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
            grad.addColorStop(0, '#94a3b8');
            grad.addColorStop(0.5, '#cbd5e1');
            grad.addColorStop(1, '#64748b');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = '#1e293b';
            ctx.font = 'bold 20px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('✨ RASPA AQUÍ ✨', canvas.width / 2, canvas.height / 2);
        }

        function obtenerPosicion(e) {
            const rect = canvas.getBoundingClientRect();
            const clienteX = e.touches ? e.touches[0].clientX : e.clientX;
            const clienteY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: clienteX - rect.left,
                y: clienteY - rect.top
            };
        }

        function raspar(e) {
            if (!raspando || revelado) return;
            e.preventDefault();
            const pos = obtenerPosicion(e);
            ctx.globalCompositeOperation = 'destination-out';
            ctx.beginPath();
            ctx.arc(pos.x, pos.y, 26, 0, Math.PI * 2);
            ctx.fill();
            verificarProgreso();
        }

        function verificarProgreso() {
            const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
            let transparentes = 0;
            const total = pixels.length / 4;

            for (let i = 3; i < pixels.length; i += 32) {
                if (pixels[i] === 0) transparentes++;
            }

            const porcentaje = (transparentes / (total / 8)) * 100;
            if (porcentaje > 45 && !revelado) {
                revelado = true;
                canvas.style.transition = 'opacity 0.5s';
                canvas.style.opacity = '0';
                setTimeout(() => canvas.remove(), 500);
                estado.textContent = '🎉 ¡Premio descubierto y guardado!';
                btnSiguiente.style.display = 'block';
                fetch('acciones.php?descubrir=' + tarjetaId);
            }
        }

        canvas.addEventListener('mousedown', () => raspando = true);
        canvas.addEventListener('mouseup', () => raspando = false);
        canvas.addEventListener('mousemove', raspar);

        canvas.addEventListener('touchstart', (e) => { raspando = true; raspar(e); }, {passive: false});
        canvas.addEventListener('touchend', () => raspando = false);
        canvas.addEventListener('touchmove', raspar, {passive: false});

        window.addEventListener('load', inicializarCapa);
    </script>
    <?php endif; ?>
</body>
</html>
