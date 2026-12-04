<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="../../dist/bundle.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playball&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 145 150'%3E%3Cpath d='M44.5 30.96C47.82 31.15 50.88 33.74 53.37 35.78C59.8 41.06 66.81 47.16 70.31 54.83C72.65 55.19 86.28 51.03 89.57 50.13C90.9 49.76 92.39 50.1 93.76 49.87C103.19 48.28 112.49 48.03 122.17 47.91C124.98 47.88 137.15 47.13 138.83 48.5C126.13 55.5 113.42 62.5 100.71 69.5C101.14 70.83 101.56 72.17 101.98 73.5C95.19 80.84 89.01 75.92 80.59 77.15C70.07 78.7 62.3 86.24 59.92 96.48C59.24 99.43 58.44 102.53 59.16 105.69C61.86 117.55 71.21 125.11 83.5 124.99C88.28 124.95 93.24 123.32 96.65 119.81C100.07 116.3 101.34 111.31 101.26 106.5C101.23 105.03 100.76 103.57 101.27 102.17C103.49 101.84 108.45 107.23 110.4 108.75C113.52 111.18 121.24 116.15 122.83 119.64C124.02 122.27 121.98 126.26 121.16 128.62C119.22 134.24 118.56 140.28 116.7 145.99C112.19 145.99 107.68 145.99 103.17 145.99C102.74 143.1 104.14 137.72 100.68 136.17C99.23 135.52 91.71 138.4 89.77 138.88C84.91 140.09 77.42 139.86 72.51 138.95C67.05 137.94 62.5 135.23 57.58 132.9C55.54 131.93 53.88 129.06 51.5 129.14C48.72 132.76 51.73 139.28 50.6 143.43C50.38 144.26 49.32 145.71 48.48 145.97C45.26 146.97 34.34 146.17 30.5 145.99C29.98 145.49 29.47 145 28.95 144.5C28.2 134.28 27.25 126.95 19.82 119.34C17.45 116.91 14.71 115.02 11.95 113.23C10.85 112.51 8.7 112.12 8.14 110.73C7.53 109.2 12.36 99.27 12.59 95.83C12.88 91.42 9.02 88.41 9 84.5C12.25 80.66 15.29 75.4 16.84 70.7C17.6 68.39 16.9 65.6 18.2 63.36C19.55 61.05 23.19 60.08 24.75 57.6C25.79 55.95 27.21 53.89 27.85 52.05C28.37 50.56 28.32 48.69 29.11 47.27C30.48 44.83 34.33 43.49 36.43 41.6C39.83 38.53 41.48 34.21 44.5 30.96Z' fill='%230183f7'/%3E%3C/svg%3E" />
</head>

<body>
    <main>
        <nav class="bg-white border-gray-200 shadow-sm dark:bg-gray-900 sticky top-0 z-40">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <div class="inline-flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                    <div data-dial-init class="group z-10">
                        <div
                            class="group relative flex justify-center items-center text-zinc-600 text-sm font-bold">
                            <button type="button" id="openBtn"
                                class="shadow-md flex items-center group-hover:gap-2 bg-white p-3 text-black rounded-full cursor-pointer duration-300">
                                <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 6H20M4 12H20M4 18H20" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                        </div>
                    </div>
                </div>
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-cta">
                    <a href="https://flowbite.com/" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                        <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
                    </a>
                </div>
            </div>
        </nav>

        <div>

            <h3 class="mb-4 text-lg font-medium text-heading">Choose technology:</h3>
            <ul class="select-none grid w-full gap-4 md:grid-cols-3">
                <li>
                    <input type="radio" id="react-option" value="react-option" name="technologies" class="hidden peer" required="" checked>
                    <label for="react-option" class="inline-flex items-center justify-between w-full p-5 text-body bg-neutral-primary-soft border-1 border-default rounded-base cursor-pointer peer-checked:hover:bg-brand-softer peer-checked:border-brand-subtle peer-checked:bg-brand-softer hover:bg-neutral-secondary-medium peer-checked:text-fg-brand-strong">
                        <div class="block">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="120" height="120">
                                <path fill="currentColor" d="M12 4a4 4 0 1 1 0 8a4 4 0 0 1 0-8m0 16s8 0 8-2c0-2.4-3.9-5-8-5s-8 2.6-8 5c0 2 8 2 8 2" />
                            </svg>
                            <div class="w-full font-medium mb-1">React Js</div>
                            <div class="w-full text-sm">A JavaScript library for building user interfaces.</div>
                        </div>
                    </label>
                </li>
                <li>
                    <input type="radio" id="vue-option" value="vue-option" name="technologies" class="hidden peer">
                    <label for="vue-option" class="inline-flex items-center justify-between w-full p-5 text-body bg-neutral-primary-soft border-1 border-default rounded-base cursor-pointer peer-checked:hover:bg-brand-softer peer-checked:border-brand-subtle peer-checked:bg-brand-softer hover:bg-neutral-secondary-medium peer-checked:text-fg-brand-strong">
                        <div class="block">
                            <svg class="mb-2 text-success w-7 h-7" fill="currentColor" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M356.9 64.3H280l-56 88.6-48-88.6H0L224 448 448 64.3h-91.1zm-301.2 32h53.8L224 294.5 338.4 96.3h53.8L224 384.5 55.7 96.3z" />
                            </svg>
                            <div class="w-full font-medium mb-1">Vue Js</div>
                            <div class="w-full text-sm">An model–view front end JavaScript framework.</div>
                        </div>
                    </label>
                </li>
                <li>
                    <input type="radio" id="angular-option" value="angular-option" name="technologies" class="hidden peer">
                    <label for="angular-option" class="inline-flex items-center justify-between w-full p-5 text-body bg-neutral-primary-soft border-1 border-default rounded-base cursor-pointer peer-checked:hover:bg-brand-softer peer-checked:border-brand-subtle peer-checked:bg-brand-softer hover:bg-neutral-secondary-medium peer-checked:text-fg-brand-strong">
                        <div class="block">
                            <svg class="mb-2 text-danger w-7 h-7" fill="currentColor" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M185.7 268.1h76.2l-38.1-91.6-38.1 91.6zM223.8 32L16 106.4l31.8 275.7 176 97.9 176-97.9 31.8-275.7zM354 373.8h-48.6l-26.2-65.4H168.6l-26.2 65.4H93.7L223.8 81.5z" />
                            </svg>
                            <div class="w-full font-medium mb-1">Angular</div>
                            <div class="w-full text-sm">A TypeScript-based web application framework.</div>
                        </div>
                    </label>
                </li>
            </ul>
        </div>
    </main>
</body>

<script src="../../dist/bundle.js"></script>

</html>