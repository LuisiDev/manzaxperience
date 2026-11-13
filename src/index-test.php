<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a ManzaXperience</title>
    <link rel="stylesheet" href="../dist/bundle.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playball&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-100 no-scroll font-sans">

<!-- ==========================================
         SPLASH SCREEN
         ========================================== -->
    <div id="splash-screen" class="fixed inset-0 z-50 flex items-center justify-center bg-white transition-opacity duration-1000 ease-in-out">
        <!-- Contenedor central -->
        <div class="flex items-center justify-center">
            
            <!-- LOGO: Inicia transparente y abajo -->
            <img id="splash-logo" 
                 src="https://ui-avatars.com/api/?name=MX&background=1d4ed8&color=fff&rounded=true&size=128" 
                 alt="Logo ManzaXperience" 
                 class="w-24 h-24 shadow-lg rounded-full opacity-0 translate-y-8 transition-all duration-700 ease-out relative z-10">
                 
            <!-- CONTENEDOR DEL TEXTO: Inicia con ancho 0 y oculto para que el logo se centre -->
            <div id="splash-text-wrapper" class="overflow-hidden max-w-0 opacity-0 transition-all duration-1000 ease-in-out">
                <!-- TEXTO: Añadimos 'whitespace-nowrap' para que no se rompa en varias líneas al animar y 'pl-4' para separarlo del logo -->
                <h1 id="splash-text" class="text-4xl md:text-5xl font-extrabold text-blue-800 tracking-tight whitespace-nowrap pl-4 -translate-x-8 transition-all duration-700 ease-out">
                    ManzaXperience
                </h1>
            </div>
            
        </div>
    </div>

    <!-- ==========================================
         CONTENIDO PRINCIPAL (Oculto al inicio)
         ========================================== -->
    <div id="main-content">
        <!-- NAVBAR -->
        <nav class="bg-white border-gray-200 shadow-sm dark:bg-gray-900 sticky top-0 z-40">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="index.php" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <span class="self-center text-2xl font-bold whitespace-nowrap text-blue-700 dark:text-white">ManzaXperience</span>
                </a>
                <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                    <a href="registro.php" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center">Iniciar Sesión / Registro</a>
                    <button data-collapse-toggle="navbar-cta" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200" aria-controls="navbar-cta" aria-expanded="false">
                        <span class="sr-only">Abrir menú</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
                        </svg>
                    </button>
                </div>
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-cta">
                    <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                        <li><a href="#" class="block py-2 px-3 md:p-0 text-white bg-blue-700 rounded md:bg-transparent md:text-blue-700" aria-current="page">Inicio</a></li>
                        <li><a href="#" class="block py-2 px-3 md:p-0 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700">Explorar</a></li>
                        <li><a href="crear_evento.php" class="block py-2 px-3 md:p-0 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700">Crear Evento</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="max-w-screen-xl mx-auto p-4 mt-6">
            <!-- SECCIÓN: HOT TOPICS -->
            <section class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
                        <span class="text-red-600">🔥</span> Hot Topics en Manzanillo
                    </h2>
                    <a href="#" class="text-blue-600 hover:underline font-medium">Ver todos</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                        <div class="relative h-48 bg-gray-200">
                            <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1540039155732-d674d6e30092?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Evento Playa" />
                            <span class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Muy esperado</span>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center text-sm text-gray-500 mb-2 gap-2">
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Música</span>
                                <span>• 15 de Nov, 20:00 hrs</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight text-gray-900 mb-2">Festival Sunset Miramar</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Disfruta de la mejor música electrónica frente al mar con DJs invitados locales e internacionales.</p>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex -space-x-3 rtl:space-x-reverse">
                                    <img class="w-8 h-8 border-2 border-white rounded-full" src="https://i.pravatar.cc/100?img=1" alt="">
                                    <img class="w-8 h-8 border-2 border-white rounded-full" src="https://i.pravatar.cc/100?img=2" alt="">
                                    <img class="w-8 h-8 border-2 border-white rounded-full" src="https://i.pravatar.cc/100?img=3" alt="">
                                    <a class="flex items-center justify-center w-8 h-8 text-xs font-medium text-white bg-gray-700 border-2 border-white rounded-full hover:bg-gray-600" href="#">+99</a>
                                </div>
                                <a href="evento.php?id=1" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN: EVENTOS AL AIRE LIBRE -->
            <section class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="text-green-600">🌲</span> Al Aire Libre
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                        <img class="w-full h-32 object-cover rounded-t-xl" src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Evento Deportivo" />
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">Torneo Voleibol de Playa</h3>
                            <p class="text-sm text-gray-500 mb-3">Playa La Audiencia • Sábado 10:00 AM</p>
                            <a href="evento.php?id=2" class="text-blue-700 font-semibold text-sm hover:underline">Ver más &rarr;</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN: MAPA DE EVENTOS -->
            <section class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <span class="text-blue-600">🗺️</span> Explora en el Mapa
                    </h2>
                    <a href="#" class="text-blue-600 hover:underline font-medium text-sm">Ver mapa completo &rarr;</a>
                </div>

                <div class="relative w-full z-0 rounded-2xl overflow-hidden shadow-sm border border-gray-200 bg-gray-200">
                    <div id="mapa-inicio" class="w-full h-[400px] flex items-center justify-center text-gray-400">
                        [ Mapa Leaflet renderizado aquí ]
                    </div>
                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer class="bg-white rounded-lg shadow m-4 dark:bg-gray-800">
            <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
                <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2026 <a href="#" class="hover:underline">ManzaXperience™</a>. Todos los derechos reservados.</span>
                <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 md:mt-0">
                    <li><a href="#" class="hover:underline me-4 md:me-6">Políticas y Reglas</a></li>
                    <li><a href="#" class="hover:underline">Contacto</a></li>
                </ul>
            </div>
        </footer>
    </div> <!-- FIN DE CONTENIDO PRINCIPAL -->

    <script src="../dist/bundle.js"></script>
</body>

</html>