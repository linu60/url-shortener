<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Fade-in animation */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.7s forwards;
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Smooth scale on hover */
        .hover-scale:hover {
            transform: scale(1.03);
            transition: transform 0.2s ease-in-out;
        }

        /* Pulse animation for buttons */
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        /* Floating bubbles */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            pointer-events: none;
            animation-name: float;
            animation-iteration-count: infinite;
            animation-timing-function: linear;
        }
        @keyframes float {
            0% { transform: translateY(100vh) translateX(0) scale(0); opacity: 0; }
            10% { opacity: 0.2; }
            50% { opacity: 0.4; }
            100% { transform: translateY(-10vh) translateX(50px) scale(1); opacity: 0; }
        }

        /* Floating glow behind the container */
        .glow-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 960px;
            height: 100%;
            max-height: 600px;
            border-radius: 2rem;
            background: radial-gradient(circle, rgba(255,255,200,0.15) 0%, rgba(255,255,200,0) 70%);
            filter: blur(60px);
            z-index: 5;
            pointer-events: none;
            animation: glowPulse 3s infinite alternate;
        }
        @keyframes glowPulse {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 0.7; }
            100% { transform: translate(-50%, -50%) scale(1.05); opacity: 1; }
        }

        /* Table responsiveness */
        .responsive-table {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Prevent heading wrapping and scale it dynamically */
        .header-text {
            white-space: nowrap;
            font-size: 1.75rem;
        }

        @media (min-width: 640px) {
            .header-text {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .header-text {
                font-size: 1.5rem;
            }
        }

        /* Reduce bubble count on small screens */
        @media (max-width: 640px) {
            .bubble {
                display: none;
            }
        }

        /* Table text adjustments */
        table td, table th {
            font-size: 0.875rem; /* small on mobile */
        }
        @media (min-width: 640px) {
            table td, table th {
                font-size: 1rem; /* normal on desktop */
            }
        }

        /* Form input text size */
        input[type="url"] {
            font-size: 0.9rem;
        }
        @media (min-width: 640px) {
            input[type="url"] {
                font-size: 1rem;
            }
        }

        /* Button text size */
        button {
            font-size: 0.875rem;
        }
        @media (min-width: 640px) {
            button {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-cover bg-center flex items-center justify-center relative"
      style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80');">

    <!-- Dynamic Floating Bubbles -->
    @for ($i = 0; $i < 20; $i++)
        @php
            $size = rand(20, 80);
            $left = rand(0, 95);
            $delay = rand(0, 15);
            $duration = rand(12, 25);
            $xOffset = rand(-50, 50);
        @endphp
        <div class="bubble"
             style="width: {{ $size }}px; height: {{ $size }}px; left: {{ $left }}%; animation-delay: {{ $delay }}s; animation-duration: {{ $duration }}s; transform: translateX({{ $xOffset }}px);">
        </div>
    @endfor

    <!-- Floating Glow -->
    <div class="glow-container"></div>

    <div class="bg-white/20 backdrop-blur-lg shadow-2xl rounded-2xl p-6 sm:p-10 w-full max-w-5xl text-center text-gray-800 fade-in relative z-10">

        <!-- Header -->
        <h1 class="header-text font-extrabold mb-6 tracking-wide drop-shadow-md text-gray-900">
            <span class="hidden sm:inline">🔗 Laravel URL Shortener</span>
            <span class="inline sm:hidden">🔗 URL Shortener</span>
        </h1>

        <!-- Display Success / Error Messages -->
        @if(session('short_url'))
            <div class="mt-6 p-4 bg-green-100 border border-green-400 rounded-lg shadow-md hover-scale">
                <p class="text-lg font-semibold text-green-800">✅ Short URL:</p>
                <a href="{{ session('short_url') }}" target="_blank"
                   class="text-green-900 font-bold hover:text-green-700 transition no-underline break-all">
                    {{ session('short_url') }}
                </a>
            </div>
        @endif

        @if(session('success'))
            <div class="mt-6 p-4 bg-green-100 border border-green-400 rounded-lg shadow-md hover-scale">
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-6 p-4 bg-red-100 border border-red-400 rounded-lg shadow-md hover-scale">
                @foreach($errors->all() as $error)
                    <p class="text-red-800 break-words">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- URL Shortener Form -->
        <form action="{{ route('shorten') }}" method="POST" class="flex flex-col sm:flex-row gap-3 mt-6 fade-in" style="animation-delay: 0.2s;">
            @csrf
            <input type="url" name="original_url" placeholder="Enter your long URL..."
                   class="flex-1 px-4 py-3 rounded-lg border-2 border-gray-300 bg-white/70 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-yellow-300 hover:shadow-lg transition">
            <button type="submit"
                    class="px-6 py-3 mt-2 sm:mt-0 bg-yellow-400 text-gray-900 font-bold rounded-lg hover:bg-yellow-300 transition duration-300 shadow-lg hover-scale pulse">
                Shorten
            </button>
        </form>

        <!-- URLs Table / Cards -->
        @if(isset($urls) && $urls->count() > 0)
            <div class="mt-10 fade-in" style="animation-delay: 0.4s;">
                <h2 class="text-xl sm:text-2xl font-bold mb-4 drop-shadow-md text-gray-900">📊 Your Shortened Links</h2>

                <!-- Desktop Table -->
                <div class="hidden sm:block">
                    <table class="min-w-full bg-white/70 backdrop-blur-md rounded-lg shadow-lg text-gray-800 text-sm sm:text-base">
                        <thead>
                            <tr class="bg-yellow-200/70">
                                <th class="py-2 px-3 text-left">Original URL</th>
                                <th class="py-2 px-3">Short URL</th>
                                <th class="py-2 px-3">Clicks</th>
                                <th class="py-2 px-3">Created At</th>
                                <th class="py-2 px-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($urls as $url)
                                <tr class="border-b border-gray-300 hover:bg-yellow-50 transition hover-scale">
                                    <td class="py-2 px-3 text-left truncate max-w-xs break-all">
                                        <a href="{{ $url->original_url }}" target="_blank" class="text-blue-700 hover:text-blue-500 no-underline break-words">
                                            {{ $url->original_url }}
                                        </a>
                                    </td>
                                    <td class="py-2 px-3 break-all">
                                        <a href="{{ url($url->short_code) }}" target="_blank" class="text-green-900 hover:text-green-700 no-underline break-words">
                                            {{ url($url->short_code) }}
                                        </a>
                                    </td>
                                    <td class="py-2 px-3 text-center font-semibold text-gray-800">{{ $url->clicks }}</td>
                                    <td class="py-2 px-3 text-gray-700">{{ $url->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="py-2 px-3">
                                        <form action="{{ route('urls.destroy', $url->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this URL?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-lg shadow hover:bg-red-400 transition hover-scale text-sm sm:text-base">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="sm:hidden space-y-4">
                    @foreach($urls as $url)
                        <div class="bg-white/70 backdrop-blur-md p-4 rounded-lg shadow hover-scale">
                            <p class="font-semibold text-gray-800">Original URL:</p>
                            <a href="{{ $url->original_url }}" target="_blank" class="text-blue-700 hover:text-blue-500 no-underline break-words">
                                {{ $url->original_url }}
                            </a>

                            <p class="mt-2 font-semibold text-gray-800">Short URL:</p>
                            <a href="{{ url($url->short_code) }}" target="_blank" class="text-green-900 hover:text-green-700 no-underline break-words">
                                {{ url($url->short_code) }}
                            </a>

                            <p class="mt-2 text-gray-800 font-semibold">Clicks: {{ $url->clicks }}</p>
                            <p class="text-gray-700 text-sm">Created: {{ $url->created_at->format('d M Y, h:i A') }}</p>

                            <form action="{{ route('urls.destroy', $url->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to delete this URL?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-4 py-2 mt-1 bg-red-500 text-white rounded-lg shadow hover:bg-red-400 transition hover-scale">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

            </div>
        @endif
        <!-- End of URLs Table / Cards -->

        <!-- Footer -->
        <div class="mt-10 text-gray-600 text-sm">
            <p> © Created with Laravel</p>
        </div>

    </div>

</body>
</html>
