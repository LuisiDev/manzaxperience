<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ManzaXperience - Detalles del Evento</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 font-sans">
    <!-- NAVBAR (Copiar del index.php) -->

    <main class="max-w-screen-lg mx-auto p-4 mt-6">
        <!-- Imagen Hero del Evento -->
        <div class="relative w-full h-64 md:h-96 rounded-2xl overflow-hidden mb-8 shadow-md">
            <img src="https://images.unsplash.com/photo-1540039155732-d674d6e30092?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="object-cover w-full h-full" alt="Evento">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-6 md:p-8 w-full">
                <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase mb-3 inline-block">Música</span>
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-2">Festival Sunset Miramar</h1>
                <p class="text-gray-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"/></svg>
                    Playa Miramar, Manzanillo
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Columna Principal: Info y Comentarios -->
            <div class="md:col-span-2 space-y-8">
                <!-- Descripción -->
                <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Acerca del evento</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Ven a disfrutar de la mejor música electrónica frente al mar con DJs invitados. Habrá foodtrucks, barras de bebidas y zonas de descanso.
                    </p>
                    
                    <!-- Reglamento -->
                    <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 border border-yellow-200">
                        <span class="font-bold flex items-center gap-2 mb-2">⚠️ Reglamento del evento:</span>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Prohibido el ingreso de alimentos y bebidas externas.</li>
                            <li>Evento exclusivo para mayores de 18 años (INE requerida).</li>
                            <li>Cero tolerancia a la violencia.</li>
                        </ul>
                    </div>
                </section>

                <!-- Sección de Comentarios -->
                <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Comentarios (12)</h2>
                    
                    <!-- Formulario de comentario -->
                    <form class="mb-6">
                        <div class="py-2 px-4 mb-4 bg-gray-50 rounded-lg border border-gray-200">
                            <label for="comment" class="sr-only">Tu comentario</label>
                            <textarea id="comment" rows="3" class="px-0 w-full text-sm text-gray-900 border-0 bg-transparent focus:ring-0" placeholder="Escribe un comentario..." required></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <input id="anonimo" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                <label for="anonimo" class="text-sm font-medium text-gray-900">Comentar anónimamente</label>
                            </div>
                            <button type="submit" class="inline-flex items-center py-2.5 px-4 text-xs font-medium text-center text-white bg-blue-700 rounded-lg focus:ring-4 focus:ring-blue-200 hover:bg-blue-800">
                                Publicar
                            </button>
                        </div>
                    </form>

                    <!-- Lista de Comentarios -->
                    <article class="p-4 mb-4 text-base border-b border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center">
                                <p class="inline-flex items-center mr-3 text-sm text-gray-900 font-semibold"><img class="mr-2 w-8 h-8 rounded-full" src="https://i.pravatar.cc/150?u=1" alt="Perfil">Carlos G.</p>
                                <p class="text-xs text-gray-600"><time datetime="2026-11-12 10:00">12 Nov, 10:00 AM</time></p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">¡El año pasado estuvo increíble! Definitivamente voy este año.</p>
                    </article>

                    <!-- Comentario Anónimo -->
                    <article class="p-4 text-base border-b border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center">
                                <div class="relative w-8 h-8 overflow-hidden bg-gray-100 rounded-full mr-2">
                                    <svg class="absolute w-10 h-10 text-gray-400 -left-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                </div>
                                <p class="inline-flex items-center mr-3 text-sm text-gray-500 italic">Usuario Anónimo</p>
                                <p class="text-xs text-gray-600"><time datetime="2026-11-11">Ayer</time></p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">¿Saben si habrá estacionamiento cerca?</p>
                    </article>
                </section>
            </div>

            <!-- Columna Lateral: Confirmación y Datos extra -->
            <div class="space-y-6">
                <!-- Tarjeta de Asistencia -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">¿Asistirás al evento?</h3>
                    <p class="text-sm text-gray-500 mb-4">Confirmar ayuda a que el evento sea tendencia.</p>
                    
                    <div class="text-4xl font-extrabold text-blue-700 mb-4 flex items-center justify-center gap-2">
                        🔥 1,245 
                        <span class="text-sm text-gray-500 font-normal">asistirán</span>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button type="button" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center">
                            Confirmar Asistencia
                        </button>
                        <!-- Botón en caso de que ya haya confirmado (Oculto por defecto, manejar con PHP) -->
                        <button type="button" class="w-full text-red-700 bg-red-100 hover:bg-red-200 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-3 text-center hidden">
                            Cancelar Asistencia
                        </button>
                    </div>

                    <hr class="h-px my-6 bg-gray-200 border-0">
                    <div class="text-left text-sm text-gray-700 space-y-3">
                        <p><strong>Organiza:</strong> <a href="#" class="text-blue-600 hover:underline">Eventos Colima S.A.</a></p>
                        <p><strong>Fecha:</strong> Viernes 15, Nov 2026</p>
                        <p><strong>Hora:</strong> 20:00 hrs</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>