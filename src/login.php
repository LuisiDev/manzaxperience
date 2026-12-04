<!DOCTYPE html>
<html lang="es" dir="ltr" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Luis Flores</title>
    <link rel="stylesheet" href="styles/main.css" />
    <link rel="icon" href="img/logo-b.svg" type="image/x-icon">
    <style>
        .mask1 {
            -webkit-mask-image: linear-gradient(to right, transparent 25%, black 75%);
            mask-image: linear-gradient(to right, transparent 2.5%, black 40%);
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900">

    <section class="h-dvh">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
            <div class="flex justify-center items-start h-screen">
                <div class="p-8 w-[33rem]">
                    <div class="flex z-40 justify-center items-center mt-7 mb-10 md:mb-20 lg:mb-34">
                        <svg viewBox="0 0 366 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="block h-auto w-full max-w-[266px]">
                            <path d="M170.95 54L184.35 35.9L171.7 19H179.1L188 31.25L196.9 19H204.05L191.55 35.85L205.1 54H197.7L187.9 40.5L178.1 54H170.95Z" fill="#247385" />
                            <path d="M60.61 47V26H65.2L72.82 38.39L69.58 38.36L77.29 26H81.73V47H76.75V40.64C76.75 38.8 76.79 37.15 76.87 35.69C76.97 34.21 77.13 32.76 77.35 31.34L77.92 32.9L72.13 41.87H70.09L64.42 32.96L64.99 31.34C65.23 32.68 65.39 34.07 65.47 35.51C65.57 36.93 65.62 38.64 65.62 40.64V47H60.61Z" fill="#9000C9" />
                            <path d="M84.3379 47L92.6479 26H96.9979L105.248 47H100.088L96.0979 36.35C95.9579 35.93 95.7979 35.48 95.6179 35C95.4579 34.52 95.2979 34.02 95.1379 33.5C94.9779 32.98 94.8279 32.48 94.6879 32C94.5479 31.52 94.4279 31.07 94.3279 30.65L95.1979 30.62C95.0779 31.12 94.9479 31.61 94.8079 32.09C94.6679 32.57 94.5179 33.05 94.3579 33.53C94.1979 34.01 94.0279 34.49 93.8479 34.97C93.6879 35.43 93.5179 35.91 93.3379 36.41L89.3779 47H84.3379ZM88.2979 42.98L89.9179 39.08H99.5179L101.138 42.98H88.2979Z" fill="#C93336" />
                            <path d="M107.866 47V26H112.456L123.496 40.97L122.506 40.85C122.366 39.73 122.246 38.69 122.146 37.73C122.046 36.75 121.976 35.73 121.936 34.67C121.916 33.61 121.906 32.39 121.906 31.01V26H126.886V47H122.236L110.776 31.58L112.246 31.79C112.386 33.01 112.496 34.02 112.576 34.82C112.656 35.62 112.716 36.31 112.756 36.89C112.796 37.45 112.826 37.98 112.846 38.48C112.866 38.96 112.876 39.5 112.876 40.1V47H107.866Z" fill="#D37407" />
                            <path d="M131.284 47V43.58L142.504 28.67L144.244 30.68H132.064V26H147.904V29.39L136.774 44.33L134.974 42.5H148.234V47H131.284Z" fill="#D2D216" />
                            <path d="M149.963 47L158.273 26H162.623L170.873 47H165.713L161.723 36.35C161.583 35.93 161.423 35.48 161.243 35C161.083 34.52 160.923 34.02 160.763 33.5C160.603 32.98 160.453 32.48 160.313 32C160.173 31.52 160.053 31.07 159.953 30.65L160.823 30.62C160.703 31.12 160.573 31.61 160.433 32.09C160.293 32.57 160.143 33.05 159.983 33.53C159.823 34.01 159.653 34.49 159.473 34.97C159.313 35.43 159.143 35.91 158.963 36.41L155.003 47H149.963ZM153.923 42.98L155.543 39.08H165.143L166.763 42.98H153.923Z" fill="#0DBD21" />
                            <path d="M207.61 47V26H216.7C218.02 26 219.2 26.3 220.24 26.9C221.28 27.5 222.1 28.32 222.7 29.36C223.3 30.38 223.6 31.55 223.6 32.87C223.6 34.21 223.3 35.42 222.7 36.5C222.1 37.58 221.28 38.43 220.24 39.05C219.2 39.67 218.02 39.98 216.7 39.98H212.74V47H207.61ZM212.68 35.45H216.01C216.45 35.45 216.84 35.35 217.18 35.15C217.54 34.93 217.83 34.63 218.05 34.25C218.27 33.87 218.38 33.44 218.38 32.96C218.38 32.46 218.27 32.03 218.05 31.67C217.83 31.31 217.54 31.03 217.18 30.83C216.84 30.63 216.45 30.53 216.01 30.53H212.68V35.45ZM227.473 47V26H242.113V30.38H232.483V42.62H242.443V47H227.473ZM229.903 38.42V34.22H240.793V38.42H229.903ZM246.809 47V26H256.319C257.679 26 258.899 26.29 259.979 26.87C261.059 27.45 261.909 28.25 262.529 29.27C263.169 30.27 263.489 31.42 263.489 32.72C263.489 34.04 263.169 35.22 262.529 36.26C261.909 37.3 261.059 38.13 259.979 38.75C258.899 39.35 257.679 39.65 256.319 39.65H251.699V47H246.809ZM258.479 47L253.139 37.49L258.389 36.74L264.329 47.03L258.479 47ZM251.699 35.66H255.869C256.389 35.66 256.839 35.55 257.219 35.33C257.619 35.09 257.919 34.77 258.119 34.37C258.339 33.97 258.449 33.51 258.449 32.99C258.449 32.45 258.319 31.98 258.059 31.58C257.819 31.18 257.469 30.87 257.009 30.65C256.569 30.41 256.039 30.29 255.419 30.29H251.699V35.66ZM267.542 47V42.68H271.082V30.32H267.542V26H279.752V30.32H276.212V42.68H279.752V47H267.542ZM284.573 47V26H299.213V30.38H289.583V42.62H299.543V47H284.573ZM287.003 38.42V34.22H297.893V38.42H287.003ZM303.909 47V26H308.499L319.539 40.97L318.549 40.85C318.409 39.73 318.289 38.69 318.189 37.73C318.089 36.75 318.019 35.73 317.979 34.67C317.959 33.61 317.949 32.39 317.949 31.01V26H322.929V47H318.279L306.819 31.58L308.289 31.79C308.429 33.01 308.539 34.02 308.619 34.82C308.699 35.62 308.759 36.31 308.799 36.89C308.839 37.45 308.869 37.98 308.889 38.48C308.909 38.96 308.919 39.5 308.919 40.1V47H303.909ZM337.677 47.3C336.097 47.3 334.637 47.04 333.297 46.52C331.977 45.98 330.827 45.23 329.847 44.27C328.887 43.29 328.137 42.14 327.597 40.82C327.077 39.48 326.817 38.02 326.817 36.44C326.817 34.88 327.087 33.44 327.627 32.12C328.187 30.8 328.967 29.65 329.967 28.67C330.967 27.69 332.137 26.93 333.477 26.39C334.837 25.85 336.307 25.58 337.887 25.58C338.887 25.58 339.867 25.71 340.827 25.97C341.787 26.23 342.677 26.62 343.497 27.14C344.337 27.64 345.057 28.25 345.657 28.97L342.507 32.54C341.887 31.86 341.187 31.33 340.407 30.95C339.647 30.57 338.797 30.38 337.857 30.38C337.057 30.38 336.297 30.52 335.577 30.8C334.877 31.08 334.267 31.49 333.747 32.03C333.227 32.57 332.817 33.21 332.517 33.95C332.217 34.69 332.067 35.53 332.067 36.47C332.067 37.39 332.207 38.23 332.487 38.99C332.787 39.73 333.207 40.37 333.747 40.91C334.307 41.43 334.967 41.83 335.727 42.11C336.507 42.39 337.367 42.53 338.307 42.53C338.927 42.53 339.517 42.45 340.077 42.29C340.657 42.11 341.197 41.86 341.697 41.54C342.197 41.22 342.627 40.86 342.987 40.46L345.477 44.42C344.997 44.96 344.337 45.45 343.497 45.89C342.677 46.33 341.757 46.68 340.737 46.94C339.737 47.18 338.717 47.3 337.677 47.3ZM348.938 47V26H363.578V30.38H353.948V42.62H363.908V47H348.938ZM351.368 38.42V34.22H362.258V38.42H351.368Z" fill="url(#paint0_linear_47_2)" />
                            <path d="M19.2544 16C20.3717 16.0642 21.4015 16.9387 22.2395 17.6275C24.4034 19.4103 26.7626 21.47 27.9404 24.0598C28.7279 24.1813 33.315 22.7767 34.4222 22.4728C34.8698 22.3479 35.3712 22.4627 35.8323 22.385C39.0058 21.8481 42.1356 21.7637 45.3933 21.7232C46.339 21.7131 50.4346 21.4598 51 21.9224C46.726 24.286 42.4486 26.6496 38.1712 29.0131C38.3159 29.4622 38.4572 29.9147 38.5986 30.3637C36.3135 32.8421 34.2337 31.1809 31.4001 31.5962C27.8597 32.1195 25.2448 34.6654 24.4438 38.123C24.215 39.1191 23.9457 40.1658 24.1881 41.2328C25.0967 45.2373 28.2433 47.79 32.3794 47.7495C33.988 47.736 35.6573 47.1856 36.8048 46.0004C37.9558 44.8153 38.3832 43.1304 38.3563 41.5063C38.3462 41.0099 38.188 40.517 38.3596 40.0442C39.1068 39.9328 40.776 41.7528 41.4322 42.266C42.4822 43.0865 45.0803 44.7646 45.6154 45.943C46.0159 46.8311 45.3293 48.1783 45.0534 48.9752C44.4005 50.8728 44.1784 52.9122 43.5524 54.8402C42.0346 54.8402 40.5169 54.8402 38.9991 54.8402C38.8544 53.8644 39.3255 52.0478 38.1611 51.5244C37.6731 51.305 35.1424 52.2774 34.4895 52.4395C32.8539 52.848 30.3332 52.7704 28.6808 52.4631C26.8433 52.1221 25.3121 51.207 23.6563 50.4203C22.9698 50.0928 22.4111 49.1237 21.6102 49.1507C20.6746 50.373 21.6876 52.5745 21.3073 53.9758C21.2333 54.256 20.8765 54.7456 20.5938 54.8334C19.5102 55.1711 15.8352 54.901 14.5429 54.8402C14.3679 54.6714 14.1963 54.5059 14.0213 54.3371C13.7689 50.8863 13.4491 48.4113 10.9487 45.8417C10.1511 45.0212 9.22896 44.3831 8.30012 43.7787C7.92993 43.5356 7.20637 43.4039 7.01791 42.9346C6.81262 42.4179 8.4381 39.0651 8.5155 37.9035C8.6131 36.4145 7.31406 35.3981 7.30733 34.0779C8.40108 32.7813 9.42415 31.0053 9.94579 29.4183C10.2016 28.6383 9.96598 27.6963 10.4035 26.9399C10.8578 26.16 12.0828 25.8324 12.6078 24.9951C12.9578 24.4379 13.4357 23.7424 13.6511 23.1211C13.8261 22.618 13.8092 21.9866 14.0751 21.5071C14.5362 20.6832 15.8318 20.2308 16.5386 19.5926C17.6828 18.556 18.2381 17.0974 19.2544 16Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0183F7" stroke-width="0.25" stroke-linejoin="round" stroke="#0183F7" />
                            <line x1="201" y1="20.5" x2="366" y2="20.5" stroke-width="3" stroke="#247385" />
                            <line x1="60" y1="52.5" x2="178" y2="52.5" stroke-width="3" stroke="#247385" />
                            <defs>
                                <linearGradient id="paint0_linear_47_2" x1="205" y1="17" x2="366.197" y2="54.1441" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#33ABC9" />
                                    <stop offset="1" stop-color="#003E4D" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <div class="hidden justify-center flex" id="loginValidation" role="alert">
                        <span
                            class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-green-900 dark:text-green-300">Autorización
                            valida, ingresando...</span>
                    </div>

                    <div class="mx-auto w-full px-4 py-8 sm:px-6 lg:px-8">

                        <form id="loginForm" class="slide-in" method="POST" autocomplete="off">
                            <div>

                                <h2 class="text-gray-800 dark:text-gray-100 text-2xl font-bold mb-4">Iniciar sesión</h2>
                                <div class="mb-4">
                                    <label for="username"
                                        class="block text-gray-700 dark:text-gray-200 text-sm mb-2">Correo Electrónico</label>
                                    <input type="email" id="usuario" name="username" autocomplete="off"
                                        class="w-full p-2.5 border bg-gray-50 border-gray-300 text-gray-700 dark:border-gray-600 dark:text-white rounded-lg focus:outline-none focus:ring-gray-600 focus:border-gray-600 dark:bg-gray-700 dark:placeholder-gray-500"
                                        required>
                                </div>
                                <div class="mb-4">
                                    <label for="password"
                                        class="block text-gray-700 dark:text-gray-200 text-sm mb-2">Contraseña</label>
                                    <input type="password" id="password" name="password" autocomplete="off"
                                        class="w-full p-2.5 border bg-gray-50 border-gray-300 text-gray-700 dark:border-gray-600 dark:text-white rounded-lg focus:outline-none focus:ring-gray-600 focus:border-gray-600 dark:bg-gray-700 dark:placeholder-gray-500"
                                        required>
                                </div>
                                <div class="flex justify-between items-center mb-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="rememberUser" value="true"
                                            class="w-4 h-4 text-gray-900 bg-white border-gray-300 rounded focus:ring-gray-900 focus:ring-2">
                                        <label for="rememberUser"
                                            class="ms-2 text-xs font-normal text-gray-900 dark:text-gray-50 cursor-pointer">Recordar mi sesión</label>
                                    </div>
                                    <a class="text-xs text-gray-700 dark:text-gray-50 hover:underline cursor-pointer"
                                        onclick="showForgotPasswordForm()">¿Olvidaste tu contraseña?</a>
                                </div>
                                <button type="submit"
                                    class="w-full bg-gray-700 text-white py-2 px-4 rounded hover:bg-gray-900 focus:ring-gray-300 cursor-pointer">Iniciar sesión</button>
                                <div class="my-4 flex items-center justify-between">
                                    <span class="border-b border-gray-300 w-1/3 lg:w-1/4"></span>
                                    <span class="text-xs text-center text-gray-500 uppercase">O</span>
                                    <span class="border-b border-gray-300 w-1/3 lg:w-1/4"></span>
                                </div>
                                <button type="button" onclick="showRegistrationForm()"
                                    class="w-full bg-gray-700 text-white py-2 px-4 rounded hover:bg-gray-900 focus:ring-gray-300 cursor-pointer">Crear cuenta</button>
                            </div>
                        </form>

                        <form id="registrationForm" style="display: none;" class="slide-in" method="POST"
                            autocomplete="off">
                            <div>

                                <h2 class="text-gray-800 dark:text-gray-100 text-2xl font-bold mb-4">Registro</h2>
                                <div class="mb-4 grid grid-cols-1 gap-4">
                                    <button type="button" class="text-gray-700 bg-gray-100 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300 box-border border border-transparent font-medium leading-5 rounded-base text-sm px-4 py-2.5 text-center inline-flex items-center dark:focus:ring-gray-300/55 justify-center mb-2">
                                        <svg class="w-4 h-4 me-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="24" height="24">
                                            <g fill="none" fill-rule="evenodd" clip-rule="evenodd">
                                                <path fill="#f44336" d="M7.209 1.061c.725-.081 1.154-.081 1.933 0a6.57 6.57 0 0 1 3.65 1.82a100 100 0 0 0-1.986 1.93q-1.876-1.59-4.188-.734q-1.696.78-2.362 2.528a78 78 0 0 1-2.148-1.658a.26.26 0 0 0-.16-.027q1.683-3.245 5.26-3.86" opacity=".987" />
                                                <path fill="#ffc107" d="M1.946 4.92q.085-.013.161.027a78 78 0 0 0 2.148 1.658A7.6 7.6 0 0 0 4.04 7.99q.037.678.215 1.331L2 11.116Q.527 8.038 1.946 4.92" opacity=".997" />
                                                <path fill="#448aff" d="M12.685 13.29a26 26 0 0 0-2.202-1.74q1.15-.812 1.396-2.228H8.122V6.713q3.25-.027 6.497.055q.616 3.345-1.423 6.032a7 7 0 0 1-.51.49" opacity=".999" />
                                                <path fill="#43a047" d="M4.255 9.322q1.23 3.057 4.51 2.854a3.94 3.94 0 0 0 1.718-.626q1.148.812 2.202 1.74a6.62 6.62 0 0 1-4.027 1.684a6.4 6.4 0 0 1-1.02 0Q3.82 14.524 2 11.116z" opacity=".993" />
                                            </g>
                                        </svg>
                                        Registrarme con Google
                                    </button>
                                    <button type="button" class="text-white bg-[#0f1419] hover:bg-[#0f1419]/90 focus:ring-4 focus:outline-none focus:ring-[#0f1419]/50 box-border border border-transparent font-medium leading-5 rounded-base text-sm px-4 py-2.5 text-center inline-flex items-center dark:hover:bg-[#24292F] dark:focus:ring-[#24292F]/55 justify-center mb-2">
                                        <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.537 12.625a4.421 4.421 0 0 0 2.684 4.047 10.96 10.96 0 0 1-1.384 2.845c-.834 1.218-1.7 2.432-3.062 2.457-1.34.025-1.77-.794-3.3-.794-1.531 0-2.01.769-3.275.82-1.316.049-2.317-1.318-3.158-2.532-1.72-2.484-3.032-7.017-1.27-10.077A4.9 4.9 0 0 1 8.91 6.884c1.292-.025 2.51.869 3.3.869.789 0 2.27-1.075 3.828-.917a4.67 4.67 0 0 1 3.66 1.984 4.524 4.524 0 0 0-2.16 3.805m-2.52-7.432A4.4 4.4 0 0 0 16.06 2a4.482 4.482 0 0 0-2.945 1.516 4.185 4.185 0 0 0-1.061 3.093 3.708 3.708 0 0 0 2.967-1.416Z" />
                                        </svg>
                                        Registrarme con Apple
                                    </button>
                                </div>
                                <div class="my-4 flex justify-center">
                                    <span class="text-xs text-center text-gray-500 uppercase">O registrarme con</span>
                                </div>
                                <div class="mb-4">
                                    <label for="username"
                                        class="block text-gray-700 dark:text-gray-200 text-sm mb-2">Email</label>
                                    <input type="email" id="email" name="email" autocomplete="off"
                                        class="w-full p-2.5 border bg-gray-50 border-gray-300 text-gray-700 dark:border-gray-600 dark:text-white rounded-lg focus:outline-none focus:ring-gray-600 focus:border-gray-600 dark:bg-gray-700 dark:placeholder-gray-500"
                                        required>
                                </div>
                                <button type="submit"
                                    class="w-full bg-gray-700 text-white py-2 px-4 rounded hover:bg-gray-900 focus:ring-gray-300 cursor-pointer" id="registrationSubmitBtn">Crear cuenta</button>
                                <div class="my-4 flex items-center justify-between">
                                    <span class="border-b border-gray-300 w-1/3 lg:w-1/4"></span>
                                    <span class="text-xs text-center text-gray-500 uppercase">O</span>
                                    <span class="border-b border-gray-300 w-1/3 lg:w-1/4"></span>
                                </div>
                                <button type="button" onclick="showLoginForm()"
                                    class="w-full bg-gray-700 text-white py-2 px-4 rounded hover:bg-gray-900 focus:ring-gray-300 cursor-pointer">Iniciar sesión</button>
                            </div>
                        </form>

                        <form id="forgotPasswordForm" style="display: none;" class="slide-in" method="POST">
                            <h2 class="text-gray-800 dark:text-gray-100 text-2xl font-bold mb-4">Recover password</h2>
                            <div class="mb-4">
                                <label for="email"
                                    class="block text-gray-700 dark:text-gray-200 text-sm mb-2">Email</label>
                                <input type="email" id="recoveryEmail" name="email"
                                    class="w-full p-2.5 border bg-gray-50 border-gray-300 text-gray-700 dark:border-gray-600 dark:text-white rounded-lg focus:outline-none focus:ring-gray-600 focus:border-gray-600 dark:bg-gray-700 dark:placeholder-gray-500"
                                    value=""
                                    pattern="[a-zA-Z0-9]+([.][a-zA-Z0-9]+)*@[a-zA-Z0-9]+\.[a-zA-Z]{2,4}(\.[a-zA-Z]{2})?"
                                    required>
                            </div>
                            <div class="flex justify-between items-center mb-4">
                                <a class="text-xs text-gray-700 dark:text-gray-50 hover:underline cursor-pointer"
                                    onclick="showLoginForm()">Go to Login</a>
                            </div>
                            <button type="submit" name="send" id="recuperacionSubmitBtn"
                                class="w-full bg-gray-700 text-white py-2 px-4 rounded hover:bg-gray-900 focus:ring-gray-300 cursor-pointer">Recover</button>
                        </form>

                    </div>

                    <div class="flex justify-center items-center mt-16 lg:mt-24 slide-in">
                        <a href="#" class="text-sm font-light text-gray-700 dark:text-gray-50 hover:underline">Terms &
                            conditions</a>
                    </div>

                    <div class="flex justify-center items-center mt-4 lg:mt-4 slide-in">
                        <button type="button" data-animation="circle-blur-top-left"
                            class="cursor-pointer theme-toggle text-sm font-light text-gray-700 dark:text-gray-50 hover:underline">Dark
                            mode</button>
                    </div>
                </div>

            </div>
            <div class="hidden lg:flex h-dvh rounded-l-4xl">
                <div class="">
                    <div class="h-full">
                        <div class="transition-opacity duration-1000">
                            <div class="flex h-dvh justify-center p-6">
                                <video autoplay loop muted playsinline
                                    class="mask1 rounded-r-4xl p-5 relative w-full object-cover object-center">
                                    <source
                                        src="https://www.pexels.com/download/video/8179018/"
                                        type="video/mp4">
                                    Tu navegador no soporta la reproducción de video.
                                </video>
                                <!-- <img class="mask1 rounded-r-4xl p-5 relative w-full object-cover object-center"
                                    src="https://thf.bing.com/th/id/OIP.2N3yUqpMYG6VHxj1maGVpAHaEo?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3"
                                    alt=""> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Modal Error Inicio de sesión -->
    <div id="errorModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#000000d4] bg-opacity-50 hidden">
        <div
            class="bg-white rounded-lg shadow-lg w-96 px-6 py-3 animate-fade-up animate-once animate-ease-out animate-duration-900">
            <img id="modalImage" class="w-100 mx-auto mb-4">
            <h2 id="modalTitle" class="text-lg font-bold text-center text-gray-500 mb-2"></h2>
            <p id="modalMessage" class="text-sm text-center text-gray-500 mb-6"></p>
            <div class="flex justify-center">
                <button type="button" id="closeModalButton"
                    class="focus:outline-none text-white bg-[#903F98] hover:bg-[#7c4481] focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 cursor-pointer">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal Recuperación de contraseña -->
    <div id="recuperacionModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#000000d4] bg-opacity-50 hidden">
        <div
            class="bg-white rounded-lg shadow-lg w-96 px-6 py-3 animate-fade-up animate-once animate-ease-out animate-duration-900">
            <img id="modalRecuperacionImage" class="w-100 mx-auto mb-4">
            <h2 id="modalRecuperacionTitle" class="text-lg font-bold text-center text-gray-500 mb-2"></h2>
            <p id="modalRecuperacionMessage" class="text-sm text-center text-gray-500 mb-6"></p>
            <div class="flex justify-center">
                <button type="button" id="closeModalRecuperacionButton"
                    class="focus:outline-none text-white bg-[#903F98] hover:bg-[#7c4481] focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 cursor-pointer">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal Registro -->
    <div id="confirmacionModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#000000d4] bg-opacity-50 hidden">
        <div
            class="bg-white rounded-lg shadow-lg w-96 px-6 py-3 animate-fade-up animate-once animate-ease-out animate-duration-900">
            <img id="modalRegistroImage" class="w-100 mx-auto mb-4">
            <h2 id="modalRegistroTitle" class="text-lg font-bold text-center text-gray-500 mb-2"></h2>
            <p id="modalRegistroMessage" class="text-sm text-center text-gray-500 mb-6"></p>
            <div class="flex justify-center">
                <button type="button" id="closeModalRegistroButton"
                    class="focus:outline-none text-white bg-[#903F98] hover:bg-[#7c4481] focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 cursor-pointer">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        // Remember user functionality
        const rememberUserCheckbox = document.getElementById('rememberUser');
        const usernameInput = document.getElementById('usuario');
        const passwordInput = document.getElementById('password');

        // Cargar credenciales almacenadas al cargar la página
        window.addEventListener('DOMContentLoaded', () => {
            const remember = localStorage.getItem('rememberCredentials') === 'true';
            const savedUsername = localStorage.getItem('rememberedUsername');
            const savedPassword = localStorage.getItem('rememberedPassword');

            rememberUserCheckbox.checked = remember;

            if (remember && savedUsername) {
                usernameInput.value = savedUsername;
            }

            if (remember && savedPassword) {
                passwordInput.value = savedPassword;
            }
        });

        // Actualizar almacenamiento cuando cambian los campos
        usernameInput.addEventListener('input', () => {
            if (rememberUserCheckbox.checked) {
                localStorage.setItem('rememberedUsername', usernameInput.value);
            }
        });

        passwordInput.addEventListener('input', () => {
            if (rememberUserCheckbox.checked) {
                localStorage.setItem('rememberedPassword', passwordInput.value);
            }
        });

        // Manejar cambios en el checkbox
        rememberUserCheckbox.addEventListener('change', (e) => {
            if (e.target.checked) {
                localStorage.setItem('rememberCredentials', 'true');
                localStorage.setItem('rememberedUsername', usernameInput.value);
                localStorage.setItem('rememberedPassword', passwordInput.value);
            } else {
                localStorage.removeItem('rememberCredentials');
                localStorage.removeItem('rememberedUsername');
                localStorage.removeItem('rememberedPassword');
            }
        });
    </script>
    <script>
        // Función para mostrar el modal Inicio de sesión
        function showModal(title, message) {
            const modal = document.getElementById('errorModal');
            const modalImage = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');

            modalTitle.textContent = title;
            modalImage.src = './assets/img/w193m3d.svg';
            modalMessage.textContent = message;

            modal.classList.remove('hidden'); // Mostrar el modal
        }

        // Función para mostrar el modal Recuperación de contraseña
        function showModalRecuperacion(title, message) {
            const modalRecuperacion = document.getElementById('recuperacionModal');
            const modalRecuperacionImage = document.getElementById('modalRecuperacionImage');
            const modalRecuperacionTitle = document.getElementById('modalRecuperacionTitle');
            const modalRecuperacionMessage = document.getElementById('modalRecuperacionMessage');

            modalRecuperacionTitle.textContent = title;
            modalRecuperacionImage.src = './assets/img/am15fv3g.svg';
            modalRecuperacionMessage.textContent = message;

            modalRecuperacion.classList.remove('hidden'); // Mostrar el modal
        }

        // Función para mostrar el modal de confirmación de registro
        function showModalConfirmacion(title, message) {
            const modalConfirmacion = document.getElementById('confirmacionModal');
            const modalConfirmacionImage = document.getElementById('modalConfirmacionImage');
            const modalConfirmacionTitle = document.getElementById('modalConfirmacionTitle');
            const modalConfirmacionMessage = document.getElementById('modalConfirmacionMessage');

            modalConfirmacionTitle.textContent = title;
            modalConfirmacionImage.src = './assets/img/confirmacion.svg';
            modalConfirmacionMessage.textContent = message;

            modalConfirmacion.classList.remove('hidden'); // Mostrar el modal
        }

        // Función para ocultar el modal Inicio de sesión
        function closeModal() {
            const modal = document.getElementById('errorModal');
            modal.classList.add('hidden'); // Ocultar el modal
        }

        // Función para ocultar el modal Recuperación de contraseña
        function closeModalRecuperacion() {
            const modalRecuperacion = document.getElementById('recuperacionModal');
            modalRecuperacion.classList.add('hidden'); // Ocultar el modal
        }

        // Agregar evento al botón de cerrar Inicio de sesión
        document.getElementById('closeModalButton').addEventListener('click', closeModal);

        // Agregar evento al botón de cerrar Recuperación de contraseña
        document.getElementById('closeModalRecuperacionButton').addEventListener('click', closeModalRecuperacion);

        // Manejar el envío del formulario de inicio de sesión
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault(); // Evitar el envío tradicional del formulario

            const formData = new FormData(this); // Obtener los datos del formulario

            fetch('./procesos/login.php', {
                    method: 'POST',
                    body: formData,
                })
                .then(response => {
                    // Primero obtener como texto
                    return response.text().then(text => {
                        // console.log('Respuesta cruda:', text);

                        try {
                            // Eliminar posibles caracteres no JSON
                            const cleanText = text.trim();

                            // Verificar si es JSON válido
                            if (!/^[\{\[]/.test(cleanText)) {
                                throw new Error('Respuesta no comienza como JSON');
                            }

                            return JSON.parse(cleanText);
                        } catch (e) {
                            console.error('Error parseando:', e);
                            throw new Error(`Respuesta inválida: ${text.substring(0, 50)}`);
                        }
                    });
                })
                .then(data => {
                    console.log('Parsed Response:', data);
                    if (data.success) {
                        if (data.tfa) {
                            // Normalización de la ruta de redirección
                            const redirectUrl = new URL(data.redirect, window.location.origin);
                            window.location.href = redirectUrl.href;
                        } else {
                            // Mostrar el mensaje de autorización válida
                            document.getElementById('loginValidation').classList.remove('hidden');
                            setTimeout(() => {
                                document.getElementById('loginValidation').classList.add('hidden');
                            }, 3000);
                            // Redirigir al usuario si las credenciales son correctas y no tiene 2FA
                            setTimeout(() => {
                                window.location.href = './software/inicio';
                            }, 1000); // Esperar 3 segundos antes de redirigir
                        }
                    } else {
                        // Mostrar el modal con el mensaje de error
                        showModal('Usuario o contraseña incorrectos', data.message || 'Usuario o contraseña incorrectos.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showModal('Error', 'Ocurrió un error al procesar la solicitud.');
                });
        });

        // Manejar el envío del formulario de recuperación de contraseña
        document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('recoveryEmail').value;
            const formData = new FormData(this);

            try {
                // Mostrar loader o estado de carga
                document.getElementById('recuperacionSubmitBtn').disabled = true;
                document.getElementById('recuperacionSubmitBtn').innerHTML = 'Enviando...';

                const response = await fetch('./procesos/recuperacion.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showModalRecuperacion(
                        'Correo enviado',
                        'Se ha enviado un enlace de recuperación a tu correo electrónico. Por favor revisa tu bandeja de entrada.'
                    );

                    // Opcional: Ocultar formulario después de éxito
                    setTimeout(() => {
                        showLoginForm();
                    }, 3000);
                } else {
                    showModalRecuperacion('Error', data.message || 'Ocurrió un error al procesar tu solicitud');
                }
            } catch (error) {
                console.error('Error:', error);
                showModalRecuperacion('Error', 'No se pudo conectar con el servidor');
            } finally {
                document.getElementById('recuperacionSubmitBtn').disabled = false;
                document.getElementById('recuperacionSubmitBtn').innerHTML = 'Recuperar contraseña';
            }
        });

        // Manejar el envío del formulario de registro
        document.getElementById('registrationForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {
                // Mostrar loader o estado de carga
                document.getElementById('registrationSubmitBtn').disabled = true;
                document.getElementById('registrationSubmitBtn').innerHTML = 'Generando código de verificación...';

                const response = await fetch('./procesos/registro.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showModalConfirmacion(
                        'Registro exitoso',
                        'Te has registrado correctamente. Por favor, inicia sesión.'
                    );

                    // Opcional: Ocultar formulario después de éxito
                    setTimeout(() => {
                        showLoginForm();
                    }, 3000);
                } else {
                    showModalConfirmacion('Error', data.message || 'Ocurrió un error al procesar tu solicitud');
                }
            } catch (error) {
                console.error('Error:', error);
                showModalConfirmacion('Error', 'No se pudo conectar con el servidor');
            } finally {
                document.getElementById('registrationSubmitBtn').disabled = false;
                document.getElementById('registrationSubmitBtn').innerHTML = 'Crear cuenta';
            }
        });

        // Funciones para mostrar/ocultar formularios
        function showRegistrationForm() {
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("forgotPasswordForm").style.display = "none";
            document.getElementById("registrationForm").style.display = "block";
        }

        function showLoginForm() {
            document.getElementById("loginForm").style.display = "block";
            document.getElementById("forgotPasswordForm").style.display = "none";
            document.getElementById("registrationForm").style.display = "none";
        }

        function showForgotPasswordForm() {
            document.getElementById("forgotPasswordForm").style.display = "block";
            document.getElementById("forgotPasswordForm").classList.add("slide-in");
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("registrationForm").style.display = "none";
        }
    </script>
    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('passwordConfirm');

        function validatePassword() {
            if (passwordInput.value !== confirmInput.value) {
                confirmInput.setCustomValidity("Las contraseñas no coinciden");
            } else {
                confirmInput.setCustomValidity('');
            }
        }
        passwordInput.addEventListener('change', validatePassword);
        confirmInput.addEventListener('keyup', validatePassword);
    </script>
    <script src="../dist/bundle.js"></script>
</body>

</html>