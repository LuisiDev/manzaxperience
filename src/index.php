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
            <svg id="splash-logo"
                alt="Logo ManzaXperience"
                class="opacity-0 translate-y-8 transition-all duration-700 ease-out relative z-10"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145 180" width="145" height="180">
                <path d="M44.5 30.96C47.82 31.15 50.88 33.74 53.37 35.78C59.8 41.06 66.81 47.16 70.31 54.83C72.65 55.19 86.28 51.03 89.57 50.13C90.9 49.76 92.39 50.1 93.76 49.87C103.19 48.28 112.49 48.03 122.17 47.91C124.98 47.88 137.15 47.13 138.83 48.5C126.13 55.5 113.42 62.5 100.71 69.5C101.14 70.83 101.56 72.17 101.98 73.5C95.19 80.84 89.01 75.92 80.59 77.15C70.07 78.7 62.3 86.24 59.92 96.48C59.24 99.43 58.44 102.53 59.16 105.69C61.86 117.55 71.21 125.11 83.5 124.99C88.28 124.95 93.24 123.32 96.65 119.81C100.07 116.3 101.34 111.31 101.26 106.5C101.23 105.03 100.76 103.57 101.27 102.17C103.49 101.84 108.45 107.23 110.4 108.75C113.52 111.18 121.24 116.15 122.83 119.64C124.02 122.27 121.98 126.26 121.16 128.62C119.22 134.24 118.56 140.28 116.7 145.99C112.19 145.99 107.68 145.99 103.17 145.99C102.74 143.1 104.14 137.72 100.68 136.17C99.23 135.52 91.71 138.4 89.77 138.88C84.91 140.09 77.42 139.86 72.51 138.95C67.05 137.94 62.5 135.23 57.58 132.9C55.54 131.93 53.88 129.06 51.5 129.14C48.72 132.76 51.73 139.28 50.6 143.43C50.38 144.26 49.32 145.71 48.48 145.97C45.26 146.97 34.34 146.17 30.5 145.99C29.98 145.49 29.47 145 28.95 144.5C28.2 134.28 27.25 126.95 19.82 119.34C17.45 116.91 14.71 115.02 11.95 113.23C10.85 112.51 8.7 112.12 8.14 110.73C7.53 109.2 12.36 99.27 12.59 95.83C12.88 91.42 9.02 88.41 9 84.5C12.25 80.66 15.29 75.4 16.84 70.7C17.6 68.39 16.9 65.6 18.2 63.36C19.55 61.05 23.19 60.08 24.75 57.6C25.79 55.95 27.21 53.89 27.85 52.05C28.37 50.56 28.32 48.69 29.11 47.27C30.48 44.83 34.33 43.49 36.43 41.6C39.83 38.53 41.48 34.21 44.5 30.96Z" fill="#0183f7" fill-rule="evenodd" stroke="#0183f7" stroke-width="0.25" stroke-linejoin="round" />
            </svg>

            <!-- CONTENEDOR DEL TEXTO: Inicia con ancho 0 y oculto para que el logo se centre -->
            <div id="splash-text-wrapper" class="overflow-hidden max-w-0 opacity-0 transition-all duration-1000 ease-in-out">
                <!-- TEXTO: Añadimos 'whitespace-nowrap' para que no se rompa en varias líneas al animar y 'pl-4' para separarlo del logo -->
                <svg id="splash-text"
                     class="tracking-tight whitespace-nowrap pl-4 -translate-x-8 transition-all duration-700 ease-out"
                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 138" width="820" height="138">
                    <path d="M994.87 56.03C1005.22 56 1015.57 55.96 1025.92 55.93C1025.92 56.06 1025.92 56.19 1025.92 56.32C1015.57 56.22 1005.22 56.13 994.87 56.03ZM1025.92 63.72C1025.92 63.86 1025.92 63.99 1025.92 64.12C1015.57 64.11 1005.22 64.09 994.87 64.08C1005.22 63.96 1015.57 63.84 1025.92 63.72ZM568.04 64.98C544.28 65 520.52 65.01 496.76 65.03C520.52 65.01 544.28 65 568.04 64.98ZM958.51 92.72C955.21 96.68 951.92 100.64 948.62 104.61C944.77 102.84 942.23 99.21 937.81 98.26C924.44 95.38 913.89 104.82 913.73 117.99C913.55 133.06 927.71 141.58 941.75 137C944.7 136.04 947.17 133.7 949.52 131.8C951.57 132.74 957.42 142.26 958.01 144.61C953.59 149.84 946.57 152.23 940.05 153.36C916.25 157.49 895.6 142.58 895.86 117.53C896.12 93.7 918.92 76.98 941.93 82.85C947.87 84.37 954.85 87.32 958.51 92.72ZM499.08 83.47C510.21 83.4 521.34 83.34 532.48 83.27C535.1 83.15 537.91 84.62 540.19 85.84C553.38 92.9 556.24 111.91 545.82 122.83C541.42 127.44 535.33 129.67 529.02 129.94C525.09 130.12 519.54 128.84 515.93 130.39C515.94 137.84 515.95 145.28 515.96 152.73C510.39 152.88 504.81 153.04 499.24 153.2C499.18 129.95 499.13 106.71 499.08 83.47ZM565.3 83.3C581.4 83.35 597.51 83.41 613.61 83.47C614.71 86.83 614.77 94.41 613.39 97.68C602.86 97.9 592.33 98.13 581.81 98.36C581.81 102.27 581.81 106.18 581.81 110.09C590.68 110.15 599.55 110.2 608.43 110.26C610.2 113.16 609.69 120.85 608.88 124.13C599.85 124.41 590.83 124.7 581.81 124.98C581.88 129.42 581.96 133.85 582.03 138.29C590.2 138.11 598.43 138.28 606.62 138.28C608.91 138.28 613.36 137.39 614.69 139.43C614.63 143.92 614.58 148.41 614.52 152.9C598.05 152.94 581.58 152.99 565.11 153.04C565.17 129.79 565.24 106.54 565.3 83.3ZM629.84 83.29C641.44 83.29 653.03 83.28 664.63 83.28C679.04 82.81 688.68 101.01 683.86 113.41C680.98 120.82 677.16 121.59 672.49 126.51C677.45 135.25 682.4 143.99 687.35 152.73C681.05 152.9 674.74 153.07 668.43 153.23C663.77 145.13 659.11 137.02 654.45 128.92C651.8 128.88 649.15 128.85 646.51 128.81C645.29 130.74 645.86 133.76 645.86 136.03C645.86 141.58 646.07 147.19 645.79 152.73C642.91 153.91 632.1 153.87 629.2 152.73C628.56 135.78 629.15 118.7 629.15 101.74C629.15 98.17 628.12 85.5 629.84 83.29ZM698.92 83.35C712.17 83.33 725.41 83.3 738.66 83.28C738.71 87.89 738.77 92.5 738.82 97.1C735.06 97.43 731.3 97.76 727.54 98.09C727.6 111.49 727.66 124.89 727.72 138.29C731.42 138.56 735.12 138.84 738.82 139.12C738.82 143.78 738.82 148.45 738.82 153.11C725.37 152.98 711.92 152.86 698.47 152.73C698.6 148.22 698.74 143.7 698.87 139.19C702.56 138.97 706.25 138.74 709.94 138.51C709.88 124.9 709.81 111.29 709.75 97.68C706.05 97.4 702.36 97.12 698.66 96.84C698.75 92.34 698.84 87.84 698.92 83.35ZM755.34 83.47C771.44 83.45 787.54 83.42 803.64 83.4C803.66 88.07 803.69 92.75 803.72 97.42C793.17 97.73 782.63 98.05 772.09 98.36C770.87 99.91 770.88 108 772.03 109.64C773.32 111 777.16 110.26 778.97 110.26C783.43 110.26 795.88 108.93 799.28 110.84C799.41 115.18 799.54 119.52 799.67 123.85C795.9 125.83 784.13 124.47 779.43 124.47C777.37 124.47 773.29 123.64 772.01 125.43C772.02 129.49 772.02 133.55 772.02 137.61C773.48 139.21 778.66 138.28 780.78 138.28C788.4 138.28 797.26 137.06 804.69 138.55C804.69 143.44 804.69 148.32 804.69 153.21C788.14 153.05 771.59 152.89 755.04 152.73C755.14 129.64 755.24 106.56 755.34 83.47ZM820.22 83.3C825.18 83.33 830.13 83.37 835.08 83.4C845.86 97.88 856.63 112.36 867.41 126.84C867.91 124.29 866.85 121.53 866.87 118.89C866.93 110.78 866.48 102.65 866.48 94.52C866.48 92.36 865.87 84.4 867.12 83.28C872.37 83.34 877.62 83.41 882.87 83.47C882.83 106.71 882.79 129.94 882.75 153.18C877.63 153.15 872.52 153.12 867.41 153.08C856.73 138.88 846.05 124.67 835.37 110.47C835.06 113.38 836.12 116.36 836.12 119.34C836.13 130.44 836.76 141.62 836.28 152.73C830.86 152.82 825.45 152.92 820.03 153.01C820.1 129.78 820.16 106.54 820.22 83.3ZM970.09 83.47C986.15 83.42 1002.22 83.37 1018.28 83.32C1019.28 84.91 1019.26 95.92 1018.1 97.54C1007.58 97.82 997.05 98.09 986.52 98.36C986.52 102.12 986.52 105.88 986.52 109.64C988.32 110.99 991.99 110.26 994.19 110.26C1000.64 110.26 1007.15 110.03 1013.59 110.32C1014.94 113.19 1015.05 121.47 1013.7 124.3C1004.82 124.45 995.95 124.6 987.08 124.75C986.98 129.11 986.88 133.48 986.78 137.84C997.68 138.16 1008.57 138.47 1019.46 138.79C1019.62 143.44 1019.79 148.08 1019.96 152.73C1003.4 152.89 986.84 153.05 970.28 153.21C970.22 129.96 970.15 106.72 970.09 83.47ZM646.1 114.98C651.36 115.03 656.63 115.07 661.89 115.11C667.86 112.89 671.07 103.4 664.69 99.38C660.66 96.84 650.42 96.23 646 97.68C646.03 103.45 646.07 109.22 646.1 114.98ZM515.87 98.5C515.87 103.79 515.87 109.08 515.87 114.38C522.69 115.01 534.62 116.11 534.64 106.25C534.67 97.04 522.27 97.02 515.87 98.5ZM0.08 175.04C123.98 175.07 247.88 175.1 371.78 175.13C247.88 175.23 123.98 175.33 0.08 175.43C0.08 175.3 0.08 175.17 0.08 175.04ZM0.08 182.84C130.94 182.88 261.81 182.93 392.67 182.98C261.81 183.07 130.94 183.15 0.08 183.24C0.08 183.1 0.08 182.97 0.08 182.84ZM488.64 183.15C480.21 183.14 471.79 183.14 463.37 183.13C471.79 183.14 480.21 183.14 488.64 183.15Z" fill="#35acc9" fill-rule="evenodd" stroke="#35acc9" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M994.87 56.03C1005.22 56.13 1015.57 56.22 1025.92 56.32C1025.92 58.79 1025.92 61.25 1025.92 63.72C1015.57 63.84 1005.22 63.96 994.87 64.08C852.59 64.38 710.32 64.68 568.04 64.98C544.28 65 520.52 65.01 496.76 65.03C492.46 65.55 483.87 63.81 480.3 65.33C477.66 66.45 472.91 75.09 470.89 77.69C463.51 87.12 456.24 96.82 449.25 106.58C446.67 110.17 444.27 114.38 441.16 117.53C457.06 138.97 472.96 160.41 488.86 181.85C488.79 182.28 488.71 182.72 488.64 183.15C480.21 183.14 471.79 183.14 463.37 183.13C459.9 180.13 457.22 175.2 454.6 171.42C448.99 163.31 443.12 155.22 437.07 147.44C434.74 144.43 430.7 136.54 427.5 135.09C415.89 151.06 404.28 167.02 392.67 182.98C261.81 182.93 130.94 182.88 0.08 182.84C0.08 180.37 0.08 177.9 0.08 175.43C123.98 175.33 247.88 175.23 371.78 175.13C374.24 174.54 381.62 163.4 383.35 160.71C389.57 151.09 397 141.7 404.04 132.64C407.57 128.07 412.71 122.92 414.83 117.53C399.88 97.53 384.92 77.53 369.97 57.53C371.65 56.33 374.91 56.95 376.97 56.95C382.24 56.95 391.62 55.71 396.37 57.29C407.05 71.77 417.72 86.25 428.4 100.73C439.03 86.18 449.67 71.63 460.3 57.08C638.49 56.73 816.68 56.38 994.87 56.03ZM348.82 83.45C343.97 83.42 339.12 83.4 334.27 83.37C339.12 83.4 343.97 83.42 348.82 83.45ZM532.48 83.27C521.34 83.34 510.21 83.4 499.08 83.47C510.21 83.4 521.34 83.34 532.48 83.27ZM613.61 83.47C597.51 83.41 581.4 83.35 565.3 83.3C581.4 83.35 597.51 83.41 613.61 83.47ZM664.63 83.28C653.03 83.28 641.44 83.29 629.84 83.29C641.44 83.29 653.03 83.28 664.63 83.28ZM738.66 83.28C725.41 83.3 712.17 83.33 698.92 83.35C712.17 83.33 725.41 83.3 738.66 83.28ZM803.64 83.4C787.54 83.42 771.44 83.45 755.34 83.47C771.44 83.45 787.54 83.42 803.64 83.4ZM835.08 83.4C830.13 83.37 825.18 83.33 820.22 83.3C825.18 83.33 830.13 83.37 835.08 83.4ZM882.87 83.47C877.62 83.41 872.37 83.34 867.12 83.28C872.37 83.34 877.62 83.41 882.87 83.47ZM1018.28 83.32C1002.22 83.37 986.15 83.42 970.09 83.47C986.15 83.42 1002.22 83.37 1018.28 83.32ZM803.64 83.4C803.66 88.07 803.69 92.75 803.72 97.42C803.69 92.75 803.66 88.07 803.64 83.4ZM772.09 98.36C772.07 102.12 772.05 105.88 772.03 109.64C770.88 108 770.87 99.91 772.09 98.36ZM646.1 114.98C651.36 115.03 656.63 115.07 661.89 115.11C656.63 115.07 651.36 115.03 646.1 114.98ZM772.01 125.43C772.02 129.49 772.02 133.55 772.02 137.61C772.02 133.55 772.02 129.49 772.01 125.43ZM614.69 139.43C614.63 143.92 614.58 148.41 614.52 152.9C614.58 148.41 614.63 143.92 614.69 139.43Z" fill="#257486" fill-rule="evenodd" stroke="#257486" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M23.95 83.03C28.59 90.48 33.17 97.98 37.84 105.43C39.57 108.19 41.42 113.52 44.44 114.83C51.03 104.23 57.63 93.63 64.22 83.03C69.17 83.03 74.12 83.03 79.07 83.03C79.07 106.42 79.07 129.81 79.07 153.2C73.58 153.2 68.09 153.2 62.59 153.2C62.59 139.51 62.59 125.81 62.59 112.12C59.76 114.64 53.82 125.63 51.25 129.51C50.12 131.21 48.78 135.06 46.84 135.96C45.22 136.7 42.21 136.14 40.47 136.03C35.4 128.27 30.32 120.51 25.25 112.74C25.25 126.23 25.25 139.71 25.25 153.2C19.77 153.2 14.3 153.2 8.82 153.2C8.82 129.81 8.82 106.42 8.82 83.03C13.86 83.03 18.9 83.03 23.95 83.03Z" fill="#9204ca" fill-rule="evenodd" stroke="#9204ca" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M166.41 83.39C171.55 83.43 176.68 83.46 181.82 83.5C192.43 97.8 203.03 112.11 213.64 126.42C213.52 122.63 213.41 118.84 213.3 115.05C213.28 104.47 213.27 93.89 213.25 83.31C218.61 83.32 223.96 83.34 229.32 83.35C229.44 106.47 229.57 129.6 229.69 152.73C227.65 153.52 216.07 153.9 214.17 152.96C211.69 151.73 206.72 143.17 204.81 140.6C197.86 131.26 188.3 120.29 182.51 110.55C182.66 124.61 182.82 138.67 182.97 152.73C177.4 152.78 171.83 152.83 166.26 152.87C166.31 129.71 166.36 106.55 166.41 83.39Z" fill="#d3750a" fill-rule="evenodd" stroke="#d3750a" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M115.96 83.14C120.62 83.2 125.29 83.26 129.96 83.32C125.29 83.26 120.62 83.2 115.96 83.14ZM181.82 83.5C176.68 83.46 171.55 83.43 166.41 83.39C171.55 83.43 176.68 83.46 181.82 83.5ZM229.32 83.35C223.96 83.34 218.61 83.32 213.25 83.31C218.61 83.32 223.96 83.34 229.32 83.35ZM299.45 82.98C300.31 85.88 300.4 91.1 299.64 94.06C298.73 97.61 294.37 101.77 292.11 104.61C286.47 111.66 281.71 119.46 275.97 126.41C274.04 128.74 268.18 135.38 267.78 138.04C278.83 138.04 289.88 138.04 300.92 138.04C300.92 143.11 300.92 148.18 300.92 153.25C282.05 153.25 263.19 153.25 244.32 153.25C242.28 141.88 245.78 139.76 251.88 131.61C257.62 123.96 263.21 116.17 269 108.59C271.2 105.72 274.41 102.66 275.9 99.39C266.25 99.12 256.59 98.85 246.94 98.58C246.94 93.38 246.94 88.18 246.94 82.98C264.44 82.98 281.94 82.98 299.45 82.98ZM213.25 83.31C213.27 93.89 213.28 104.47 213.3 115.05C213.28 104.47 213.27 93.89 213.25 83.31Z" fill="#d2cf20" fill-rule="evenodd" stroke="#d2cf20" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M115.96 83.14C120.62 83.2 125.29 83.26 129.96 83.32C139.02 106.46 148.09 129.59 157.15 152.73C151.46 152.79 145.78 152.85 140.09 152.91C138.44 148.7 136.78 144.5 135.13 140.29C126.56 140.29 117.99 140.29 109.41 140.3C107.76 144.56 106.1 148.82 104.45 153.09C98.97 152.97 93.49 152.85 88.01 152.73C89.27 147.03 92.52 141.36 94.65 135.94C99.33 124.07 103.82 112.11 108.71 100.35C110.44 96.17 112.07 91.95 113.66 87.72C114.18 86.32 114.62 83.81 115.96 83.14ZM122.5 104.75C120.73 108.59 114.99 123.18 115.19 126.75C120.07 126.75 124.94 126.75 129.82 126.75C127.38 119.42 124.94 112.08 122.5 104.75Z" fill="#ca383a" fill-rule="evenodd" stroke="#ca383a" stroke-width="0.25" stroke-linejoin="round" />
                    <path d="M334.27 83.37C339.12 83.4 343.97 83.42 348.82 83.45C357.87 106.54 366.92 129.63 375.97 152.73C370.43 152.86 364.9 153 359.37 153.14C357.42 148.72 355.46 144.3 353.51 139.88C345.14 139.95 336.78 140.02 328.42 140.09C326.83 144.3 325.25 148.52 323.67 152.73C318.07 152.73 312.47 152.73 306.87 152.73C316 129.61 325.14 106.49 334.27 83.37ZM341.32 105.17C338.83 112.37 336.34 119.57 333.85 126.77C338.8 126.77 343.75 126.77 348.7 126.77C346.24 119.57 343.78 112.37 341.32 105.17Z" fill="#10be24" fill-rule="evenodd" stroke="#10be24" stroke-width="0.25" stroke-linejoin="round" />
                </svg>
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