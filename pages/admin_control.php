<?php
session_start();
require '../php/conexion.php';
require '../php/admin_contra.php';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_control.php');
    exit;
}

// Procesar login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
        header('Location: admin_control.php');
        exit;
    } else {
        $error = 'Contraseña incorrecta';
    }
}

// Verificar autenticación
$authenticated = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

// Procesar eliminación
if ($authenticated && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare('DELETE FROM contactos WHERE id = ?');
        $stmt->execute([$id]);
        header('Location: admin_control.php');
        exit;
    } catch (Exception $e) {
        $error = 'Error al eliminar';
    }
}

// Procesar marcar como leído
if ($authenticated && isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    try {
        $stmt = $pdo->prepare('UPDATE contactos SET leido = 1 WHERE id = ?');
        $stmt->execute([$id]);
        header('Location: admin_control.php');
        exit;
    } catch (Exception $e) {
        $error = 'Error al actualizar';
    }
}

// Obtener contactos si está autenticado
$contactos = [];
$estadisticas = ['total' => 0, 'no_leidos' => 0, 'leidos' => 0];

if ($authenticated) {
    try {
        $stmt = $pdo->query('SELECT * FROM contactos ORDER BY fecha_envio DESC');
        $contactos = $stmt->fetchAll();
        
        $estadisticas['total'] = count($contactos);
        $estadisticas['no_leidos'] = count(array_filter($contactos, fn($c) => $c['leido'] == 0));
        $estadisticas['leidos'] = $estadisticas['total'] - $estadisticas['no_leidos'];
    } catch (Exception $e) {
        $error = 'Error al obtener contactos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $authenticated ? 'Panel Admin' : 'Login Admin'; ?> - Portafolio</title>
    <link href="../css/output.css" rel="stylesheet">
    <link rel="icon" href="../src/brand-vscode.svg" type="image/png"></head>
</head>
<body class="min-h-screen text-white bg-linear-to-b from-cyan-950 to-blue-950">
    <div class="mx-auto max-w-5xl px-4">
        <?php if (!$authenticated): ?>
            <!-- LOGIN -->
            <div class="flex items-center justify-center min-h-screen">
                <div class="w-full max-w-md rounded-3xl bg-white/5 p-8 sm:p-10 ring-1 ring-white/10">
                    <h1 class="text-3xl font-bold text-center mb-2">Panel Admin</h1>
                    <p class="text-center text-white/60 mb-8">Ingresa tu contraseña para continuar</p>
                    
                    <?php if ($error): ?>
                        <div class="mb-6 rounded-xl bg-red-500/20 px-4 py-3 text-red-200 border border-red-500/30">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-white/90 mb-2">Contraseña</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                autofocus
                                class="w-full rounded-xl bg-black/20 px-4 py-3 text-white border border-white/10 focus:border-[#FEF08A] focus:outline-none"
                            />
                        </div>
                        <button 
                            type="submit"
                            class="w-full rounded-xl bg-[#FEF08A] py-3 font-semibold text-black hover:bg-yellow-300 transition"
                        >
                            Ingresar
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t border-white/10 text-center">
                        <a href="../index.html" class="text-white/60 hover:text-white text-sm">← Volver al portafolio</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- PANEL ADMIN -->
            <nav class="flex justify-between items-center py-6 border-b border-white/10 max-[515px]:flex-col gap-y-1">
                <h1 class="text-2xl font-bold">Panel de Contactos</h1>
                <div class="flex gap-3">
                    <a href="../index.html" class="rounded-full bg-white/10 px-4 py-2 text-sm font-medium hover:bg-white/20 transition">
                        Portafolio
                    </a>
                    <a href="?logout" class="rounded-full bg-red-500/20 px-4 py-2 text-sm font-medium hover:bg-red-500/30 transition">
                        Salir
                    </a>
                </div>
            </nav>

            <?php if ($error): ?>
                <div class="mt-6 rounded-xl bg-red-500/20 px-4 py-3 text-red-200 border border-red-500/30">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Estadísticas -->
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white/5 p-6 border border-white/10 text-center">
                    <div class="text-4xl font-bold text-[#FEF08A]"><?php echo $estadisticas['total']; ?></div>
                    <div class="mt-2 text-white/70 text-sm">Total de Mensajes</div>
                </div>
                <div class="rounded-2xl bg-white/5 p-6 border border-white/10 text-center">
                    <div class="text-4xl font-bold text-orange-400"><?php echo $estadisticas['no_leidos']; ?></div>
                    <div class="mt-2 text-white/70 text-sm">No Leídos</div>
                </div>
                <div class="rounded-2xl bg-white/5 p-6 border border-white/10 text-center">
                    <div class="text-4xl font-bold text-green-400"><?php echo $estadisticas['leidos']; ?></div>
                    <div class="mt-2 text-white/70 text-sm">Leídos</div>
                </div>
            </div>

            <!-- Lista de Contactos -->
            <div class="mt-10 space-y-4 pb-10">
                <h2 class="text-xl font-bold">Mensajes Recibidos</h2>
                
                <?php if (empty($contactos)): ?>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-8 text-center text-white/60">
                        <p>No hay mensajes aún</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($contactos as $contacto): ?>
                        <div class="rounded-2xl bg-white/5 border <?php echo $contacto['leido'] == 0 ? 'border-yellow-500/50 bg-yellow-500/5' : 'border-white/10'; ?> p-6 hover:bg-white/8 transition">
                            <div class="flex justify-between items-start gap-4 flex-wrap mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="text-lg font-bold text-[#FEF08A]"><?php echo htmlspecialchars($contacto['nombre']); ?></h3>
                                        <?php if ($contacto['leido'] == 0): ?>
                                            <span class="inline-block bg-orange-500/80 text-white text-xs font-bold px-2 py-1 rounded-full">NUEVO</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-white/60 text-sm"><?php echo htmlspecialchars($contacto['email']); ?></p>
                                    <p class="text-white/40 text-xs mt-1"><?php echo date('d/m/Y H:i', strtotime($contacto['fecha_envio'])); ?></p>
                                </div>
                            </div>

                            <div class="bg-black/30 rounded-lg p-4 my-4 border-l-2 border-[#FEF08A]">
                                <p class="text-white/90 whitespace-pre-wrap"><?php echo htmlspecialchars($contacto['mensaje']); ?></p>
                            </div>

                            <div class="flex gap-2 flex-wrap">
                                <?php if ($contacto['leido'] == 0): ?>
                                    <a 
                                        href="?read=<?php echo $contacto['id']; ?>" 
                                        class="inline-flex items-center gap-2 rounded-lg bg-green-500/20 px-4 py-2 text-sm font-medium text-green-300 hover:bg-green-500/30 transition border border-green-500/30"
                                    >
                                        Marcar como leído
                                    </a>
                                <?php endif; ?>
                                <a 
                                    href="?delete=<?php echo $contacto['id']; ?>" 
                                    class="inline-flex items-center gap-2 rounded-lg bg-red-500/20 px-4 py-2 text-sm font-medium text-red-300 hover:bg-red-500/30 transition border border-red-500/30"
                                    onclick="return confirm('¿Eliminar este mensaje?')"
                                >
                                    Eliminar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
