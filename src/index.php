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
                    <a href="login.php" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center">Iniciar Sesión / Registro</a>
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
                    <p class="text-lg font-medium text-gray-700">Bienvenido<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>!</p>
                    <p class="font-normal text-gray-500"><time id="current-datetime" datetime="<?php echo date(DATE_ATOM); ?>"><?php echo date('l j \\d\\e F \\d\\e Y H:i:s'); ?></time></p>
                    <script>
                        (() => {
                            const dateElement = document.getElementById('current-datetime');
                            const formatter = new Intl.DateTimeFormat('es-MX', {
                                weekday: 'long',
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit',
                                hour12: false
                            });

                            const updateDateTime = () => {
                                const now = new Date();
                                const formatted = formatter.format(now);
                                dateElement.textContent = formatted.charAt(0).toLocaleUpperCase('es-MX') + formatted.slice(1);
                                dateElement.dateTime = now.toISOString();
                            };

                            updateDateTime();
                            setInterval(updateDateTime, 1000);
                        })();
                    </script>
                </div>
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


        <footer class="bg-neutral-primary-soft">
            <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
                <div class="md:flex md:justify-between">
                    <div class="mb-6 md:mb-0">
                        <a href="https://flowbite.com/" class="flex items-center">
                            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7 me-3" alt="FlowBite Logo" />
                            <span class="text-heading self-center text-2xl font-semibold whitespace-nowrap">Flowbite</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                        <div>
                            <h2 class="mb-6 text-sm font-semibold text-heading uppercase">Resources</h2>
                            <ul class="text-body font-medium">
                                <li class="mb-4">
                                    <a href="https://flowbite.com/" class="hover:underline">Flowbite</a>
                                </li>
                                <li>
                                    <a href="https://tailwindcss.com/" class="hover:underline">Tailwind CSS</a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h2 class="mb-6 text-sm font-semibold text-heading uppercase">Follow us</h2>
                            <ul class="text-body font-medium">
                                <li class="mb-4">
                                    <a href="https://github.com/themesberg/flowbite" class="hover:underline ">Github</a>
                                </li>
                                <li>
                                    <a href="https://discord.gg/4eeurUVvTy" class="hover:underline">Discord</a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h2 class="mb-6 text-sm font-semibold text-heading uppercase">Legal</h2>
                            <ul class="text-body font-medium">
                                <li class="mb-4">
                                    <a href="#" class="hover:underline">Privacy Policy</a>
                                </li>
                                <li>
                                    <a href="#" class="hover:underline">Terms &amp; Conditions</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <hr class="my-6 border-default sm:mx-auto lg:my-8" />
                <div class="sm:flex sm:items-center sm:justify-between">
                    <span class="text-sm text-body sm:text-center">© 2023 <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.
                    </span>
                    <div class="flex mt-4 sm:justify-center sm:mt-0">
                        <a href="#" class="text-body hover:text-heading">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M13.135 6H15V3h-1.865a4.147 4.147 0 0 0-4.142 4.142V9H7v3h2v9.938h3V12h2.021l.592-3H12V6.591A.6.6 0 0 1 12.592 6h.543Z" clip-rule="evenodd" />
                            </svg>
                            <span class="sr-only">Facebook page</span>
                        </a>
                        <a href="#" class="text-body hover:text-heading ms-5">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.942 5.556a16.3 16.3 0 0 0-4.126-1.3 12.04 12.04 0 0 0-.529 1.1 15.175 15.175 0 0 0-4.573 0 11.586 11.586 0 0 0-.535-1.1 16.274 16.274 0 0 0-4.129 1.3 17.392 17.392 0 0 0-2.868 11.662 15.785 15.785 0 0 0 4.963 2.521c.41-.564.773-1.16 1.084-1.785a10.638 10.638 0 0 1-1.706-.83c.143-.106.283-.217.418-.331a11.664 11.664 0 0 0 10.118 0c.137.114.277.225.418.331-.544.328-1.116.606-1.71.832a12.58 12.58 0 0 0 1.084 1.785 16.46 16.46 0 0 0 5.064-2.595 17.286 17.286 0 0 0-2.973-11.59ZM8.678 14.813a1.94 1.94 0 0 1-1.8-2.045 1.93 1.93 0 0 1 1.8-2.047 1.918 1.918 0 0 1 1.8 2.047 1.929 1.929 0 0 1-1.8 2.045Zm6.644 0a1.94 1.94 0 0 1-1.8-2.045 1.93 1.93 0 0 1 1.8-2.047 1.919 1.919 0 0 1 1.8 2.047 1.93 1.93 0 0 1-1.8 2.045Z" />
                            </svg>
                            <span class="sr-only">Discord community</span>
                        </a>
                        <a href="#" class="text-body hover:text-heading ms-5">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M13.795 10.533 20.68 2h-3.073l-5.255 6.517L7.69 2H1l7.806 10.91L1.47 22h3.074l5.705-7.07L15.31 22H22l-8.205-11.467Zm-2.38 2.95L9.97 11.464 4.36 3.627h2.31l4.528 6.317 1.443 2.02 6.018 8.409h-2.31l-4.934-6.89Z" />
                            </svg>
                            <span class="sr-only">Twitter page</span>
                        </a>
                        <a href="#" class="text-body hover:text-heading ms-5">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12.006 2a9.847 9.847 0 0 0-6.484 2.44 10.32 10.32 0 0 0-3.393 6.17 10.48 10.48 0 0 0 1.317 6.955 10.045 10.045 0 0 0 5.4 4.418c.504.095.683-.223.683-.494 0-.245-.01-1.052-.014-1.908-2.78.62-3.366-1.21-3.366-1.21a2.711 2.711 0 0 0-1.11-1.5c-.907-.637.07-.621.07-.621.317.044.62.163.885.346.266.183.487.426.647.71.135.253.318.476.538.655a2.079 2.079 0 0 0 2.37.196c.045-.52.27-1.006.635-1.37-2.219-.259-4.554-1.138-4.554-5.07a4.022 4.022 0 0 1 1.031-2.75 3.77 3.77 0 0 1 .096-2.713s.839-.275 2.749 1.05a9.26 9.26 0 0 1 5.004 0c1.906-1.325 2.74-1.05 2.74-1.05.37.858.406 1.828.101 2.713a4.017 4.017 0 0 1 1.029 2.75c0 3.939-2.339 4.805-4.564 5.058a2.471 2.471 0 0 1 .679 1.897c0 1.372-.012 2.477-.012 2.814 0 .272.18.592.687.492a10.05 10.05 0 0 0 5.388-4.421 10.473 10.473 0 0 0 1.313-6.948 10.32 10.32 0 0 0-3.39-6.165A9.847 9.847 0 0 0 12.007 2Z" clip-rule="evenodd" />
                            </svg>
                            <span class="sr-only">GitHub account</span>
                        </a>
                        <a href="#" class="text-body hover:text-heading ms-5">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 2a10 10 0 1 0 10 10A10.009 10.009 0 0 0 12 2Zm6.613 4.614a8.523 8.523 0 0 1 1.93 5.32 20.093 20.093 0 0 0-5.949-.274c-.059-.149-.122-.292-.184-.441a23.879 23.879 0 0 0-.566-1.239 11.41 11.41 0 0 0 4.769-3.366ZM10 3.707a8.82 8.82 0 0 1 2-.238 8.5 8.5 0 0 1 5.664 2.152 9.608 9.608 0 0 1-4.476 3.087A45.755 45.755 0 0 0 10 3.707Zm-6.358 6.555a8.57 8.57 0 0 1 4.73-5.981 53.99 53.99 0 0 1 3.168 4.941 32.078 32.078 0 0 1-7.9 1.04h.002Zm2.01 7.46a8.51 8.51 0 0 1-2.2-5.707v-.262a31.641 31.641 0 0 0 8.777-1.219c.243.477.477.964.692 1.449-.114.032-.227.067-.336.1a13.569 13.569 0 0 0-6.942 5.636l.009.003ZM12 20.556a8.508 8.508 0 0 1-5.243-1.8 11.717 11.717 0 0 1 6.7-5.332.509.509 0 0 1 .055-.02 35.65 35.65 0 0 1 1.819 6.476 8.476 8.476 0 0 1-3.331.676Zm4.772-1.462A37.232 37.232 0 0 0 15.113 13a12.513 12.513 0 0 1 5.321.364 8.56 8.56 0 0 1-3.66 5.73h-.002Z" clip-rule="evenodd" />
                            </svg>
                            <span class="sr-only">Dribbble account</span>
                        </a>
                    </div>
                </div>
            </div>
        </footer>

    </div> <!-- FIN DE CONTENIDO PRINCIPAL -->

    <script src="../dist/bundle.js"></script>
</body>

</html>