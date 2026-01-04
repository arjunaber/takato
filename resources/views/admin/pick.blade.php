<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Access - Takato Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #436360;
            /* Accent/Button Hover BG */
            --secondary-color: #F7F5EB;
            /* Background/Card Front BG */
            --accent-color: #557A76;
            /* Button BG */
            --text-color: #5D5A53;
            /* Main Text */
            --border-color: #A3A39A;
            /* Subtle Border */
        }

        /* --- Global & Layout --- */
        .min-h-screen {
            min-height: 100vh;
        }

        body {
            background-color: var(--secondary-color);
        }

        /* Latar Belakang Gambar Penuh - Ganti dengan warna solid elegan atau gambar yang sesuai dengan skema warna baru */
        .bg-img-fixed {
            background-color: var(--primary-color);
            /* Menggunakan warna solid untuk tampilan yang lebih bersih */
            /* Jika ingin tetap pakai gambar, ganti: */
            /* background-image: url('img2.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; */
        }

        /* --- Efek Kartu Megah/Clean Baru --- */
        .modern-card-clean {
            background-color: var(--secondary-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1), 0 0 0 1px var(--border-color);
        }

        /* --- Teks Judul Baru (Minimalis) --- */
        .title-accent-text {
            color: var(--primary-color);
            letter-spacing: 0.15em;
            font-weight: 600;
        }

        /* --- Flip Card Effect Container --- */
        .flip-card-container {
            perspective: 1000px;
        }

        .flip-card {
            transition: transform 0.8s;
            transform-style: preserve-3d;
            height: 100%;
            width: 100%;
        }

        .flip-card-container:hover .flip-card {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            /* Safari */
            backface-visibility: hidden;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1rem;
            border: 1px solid var(--border-color);
        }

        .flip-card-front {
            background-color: var(--accent-color);
            /* Warna yang lebih gelap untuk kartu depan */
            color: var(--secondary-color);
            /* Teks terang */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        }

        .flip-card-back {
            background-color: var(--primary-color);
            /* Warna terang untuk kartu belakang saat di-flip */
            color: var(--secondary-color);
            transform: rotateY(180deg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2), 0 2px 4px -2px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="bg-secondary-color text-text-color">

    <div class="relative min-h-screen flex items-center justify-center bg-img-fixed">

        <div class="absolute inset-0 z-0 bg-primary-color opacity-10"></div>
        <div class="absolute inset-0 z-0 bg-black opacity-10"></div>


        <div class="relative z-10 w-full max-w-sm p-8 m-4 rounded-2xl modern-card-clean text-center text-text-color">

            <div class="mb-10 pt-4 border-b border-border-color pb-6">
                <p class="text-xs font-medium text-text-color tracking-widest mb-2">
                    E X C L U S I V E &nbsp; A C C E S S
                </p>

                <h1 class="text-3xl font-bold uppercase title-accent-text">
                    OWNER DASHBOARD
                </h1>

                <p class="mt-4 text-xl font-medium text-text-color/90">
                    Welcome, Owner!
                </p>
            </div>

            <form class="space-y-6">
                <div class="space-y-5">

                    <a href="/admin/grand-schedules"
                        class="flip-card-container block w-full h-20 rounded-lg focus:outline-none focus:ring-4 focus:ring-accent-color focus:ring-opacity-50">
                        <div class="flip-card">
                            <div class="flip-card-front">
                                <span class="flex items-center text-xl font-semibold">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    Grand Schedules
                                </span>
                            </div>
                            <div class="flip-card-back">
                                <span class="text-lg font-light italic">
                                    View Master Time Management
                                </span>
                            </div>
                        </div>
                    </a>
                    <a href="/admin/accounts"
                        class="flip-card-container block w-full h-20 rounded-lg focus:outline-none focus:ring-4 focus:ring-accent-color focus:ring-opacity-50">
                        <div class="flip-card">
                            <div class="flip-card-front">
                                <span class="flex items-center text-xl font-semibold">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                    Manage Accounts
                                </span>
                            </div>
                            <div class="flip-card-back">
                                <span class="text-lg font-light italic">
                                    Manage Account Owner & Admin
                                </span>
                            </div>
                        </div>
                    </a>

                </div>
            </form>

            <div class="mt-10 text-center text-xs text-text-color/70 pt-6 border-t border-border-color">
                <p>
                    <span class="title-accent-text font-bold">TAKATO</span> &bull; Management Control System
                </p>
            </div>
        </div>

    </div>

</body>

</html>
