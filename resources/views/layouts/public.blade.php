
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'MGB Online Application Portal')</title>

    @vite(['resources/css/public.css', 'resources/js/app.js'])

    <style>
        .government-header {
            background: linear-gradient(110deg, #003b36, #08766f);
            color: white;
            padding: 17px 0;
            border-bottom: 7px solid #003b36;
        }

        .government-brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .government-seal {
            width: 75px;
            height: 75px;
            min-width: 75px;
            border: 3px dashed #003b36;
            border-radius: 50%;
            background: white;
            color: #003b36;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.3;
        }

        .government-text .republic {
            font-family: Georgia, serif;
            font-size: 17px;
        }

        .government-text .department {
            font-size: 14px;
            margin-top: 3px;
        }

        .government-text .bureau {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .government-text .office {
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .government-brand {
                gap: 10px;
            }

            .government-seal {
                width: 57px;
                height: 57px;
                min-width: 57px;
                font-size: 9px;
            }

            .government-text .republic {
                font-size: 13px;
            }

            .government-text .department {
                font-size: 10px;
            }

            .government-text .bureau {
                font-size: 14px;
                letter-spacing: .3px;
            }

            .government-text .office {
                font-size: 10px;
            }
        }
    </style>
</head>

<body class="bg-slate-50">

    <!-- MGB GOVERNMENT HEADER -->
    <header class="government-header">
        <div class="public-container">
            <div class="government-brand">

                <div class="government-seal">
                    INSERT<br>
                    OFFICIAL<br>
                    SEAL
                </div>

                <div class="government-text">
                    <div class="republic">
                        Republic of the Philippines
                    </div>

                    <div class="department">
                        Department of Environment and Natural Resources
                    </div>

                    <div class="bureau">
                        MINES AND GEOSCIENCES BUREAU
                    </div>

                    <div class="office">
                        Regional Office No. X — Online Application Portal
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="w-full min-h-[75vh]">

        @if (session('success'))
            <div class="public-container pt-6">
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="public-container pt-6">
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <p class="font-semibold">Please check the following:</p>

                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 bg-white">
        <div class="public-container py-6 text-center">
            <p class="text-sm text-slate-500">
                © {{ date('Y') }} MGB Regional Office X. All rights reserved.
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Online Recruitment and Application System
            </p>
        </div>
    </footer>

</body>
</html>
