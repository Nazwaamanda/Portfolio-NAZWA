@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
{{-- Hero Section --}}
<section id="home" class="relative py-20">
    <div class="relative z-10 container mx-auto flex flex-col md:flex-row items-center gap-12 px-6 md:px-12">
        {{-- Left: Text --}}
        <div class="md:w-1/2 space-y-6 text-center md:text-left">
            <h1 class="text-5xl md:text-6xl font-extrabold text-purple-900 leading-tight drop-shadow-lg">
                SITI NAZWA AMANDA
            </h1>
            <p class="text-lg md:text-xl text-gray-800 leading-relaxed max-w-lg mx-auto md:mx-0 drop-shadow-md">
                I’m a 7th-semester Software Engineering student at Politeknik Negeri Bengkalis.
                I joined the MBKM program through a student exchange at Politeknik Negeri Bali.
                As a programmer for Cerdasin.id, my team won 1st Place and the Favorite Award
                at ICIF 2025. I’m passionate about technology, environmental issues, cultural
                diversity, and public speaking.
            </p>
        </div>

        {{-- Right: Image --}}
        <div class="md:w-1/2 flex justify-center relative z-10">
            <img src="{{ asset('images/nazwa.png') }}"
                 alt="Siti Nazwa Amanda"
                 class="w-80 md:w-[28rem] object-cover drop-shadow-xl">
        </div>
    </div>
</section>

{{-- Skills Floating Section --}}
<section id="skill" class="relative z-20 -mt-20">
    <div class="container mx-auto px-3">
        <div class="bg-white rounded-2xl shadow-lg flex flex-wrap justify-around items-center py-3 gap-3">
            <img src="{{ asset('images/laravel.png') }}" alt="Laravel" class="w-20 h-20 object-contain">
            <img src="{{ asset('images/php.png') }}" alt="PHP" class="w-20 h-20 object-contain">
            <img src="{{ asset('images/flutter.png') }}" alt="Flutter" class="w-20 h-20 object-contain">
            <img src="{{ asset('images/mysql.png') }}" alt="MySQL" class="w-20 h-20 object-contain">
            <img src="{{ asset('images/figma.png') }}" alt="Figma" class="w-20 h-20 object-contain">
            <img src="{{ asset('images/office.png') }}" alt="Office" class="w-20 h-20 object-contain">
        </div>
    </div>
</section>

{{-- About Me Section --}}
<section id="about" class="py-20">
    <div class="container mx-auto flex flex-col md:flex-row items-center gap-12 px-6 md:px-25">
        {{-- Foto Kiri --}}
        <div class="md:w-1/2 flex justify-center ">

            <img src="{{ asset('images/about.png') }}"
                 alt="About Me - Siti Nazwa Amanda"
                 class="w-72 md:w-96 rounded-2xl shadow-lg object-cover">
        </div>

        {{-- Teks Kanan --}}
        <div class="md:w-1/2">
            <h2 class="text-5xl font-extrabold text-purple-900 mb-8">About Me</h2>
            <ul class="list-disc list-inside space-y-4 text-lg md:text-xl text-gray-800 leading-relaxed">
                <li>7th-semester Software Engineering student at Politeknik Negeri Bengkalis</li>
                <li>Alumni MBKM Student Exchange at Politeknik Negeri Bali (PMM-3)</li>
                <li>Programmer for Cerdasin.id, winner of 1st Place & Favorite Award at ICIF 2025</li>
                <li>Active in organizations: BEM, GenBI, PERMIKOMNAS, HMTI, UKM Jurnalistik</li>
                <li>Leadership & community experience: mangrove planting project leader, campus event committees</li>
                <li>Full-stack Web & Desktop Developer (Java, PHP, Laravel)</li>
                <li>Skilled in UI/UX design, database systems, and data analysis</li>
                <li>Passionate about technology, environment, culture, and public speaking</li>
            </ul>
        </div>
    </div>
</section>
{{-- Skills Section --}}
<section id="skills" class="py-28 bg-white">
    <div class="container mx-auto text-center px-6">
        {{-- Title --}}
        <h2 class="text-4xl font-extrabold text-purple-900 mb-16">Skills</h2>

        {{-- Grid Icons --}}
        <div class="grid grid-cols-3 gap-10 place-items-center mb-28">
            <img src="{{ asset('images/skills/laravel.png') }}" alt="Laravel" class="w-28 h-28 object-contain">
            <img src="{{ asset('images/skills/php.png') }}" alt="PHP" class="w-28 h-28 object-contain">
            <img src="{{ asset('images/skills/flutter.png') }}" alt="Flutter" class="w-28 h-28 object-contain">
            <img src="{{ asset('images/skills/mysql.png') }}" alt="MySQL" class="w-28 h-28 object-contain">
            <img src="{{ asset('images/skills/figma.png') }}" alt="Figma" class="w-28 h-28 object-contain">
            <img src="{{ asset('images/skills/office.png') }}" alt="Microsoft Office" class="w-28 h-28 object-contain">
        </div>


    </div>
</section>
{{-- Projects --}}
<section id="projects" class="py-20">
    <div class="container mx-auto text-center px-6">
        <h2 class="text-5xl font-extrabold text-purple-900 mb-12">Projects</h2>
        <div class="max-w-2xl mx-auto">
            <div class="bg-white shadow-xl rounded-2xl p-8 hover:shadow-2xl transition duration-300">
                <img src="{{ asset('images/2.png') }}"
                     alt="Project 2"
                     class="w-full h-80 object-cover rounded-xl mb-6">
                <h3 class="text-3xl font-bold mb-4 text-gray-900">Project</h3>
                <p class="text-lg text-gray-700 leading-relaxed">
                    Saya telah mengembangkan berbagai proyek berbasis desktop dan web, seperti Aplikasi Perpustakaan dengan Java GUI dan Sistem Rental Mobil dalam versi desktop dan web berbasis PHP/Laravel. Saya juga merancang UI/UX Website eCommerce dengan desain responsif dan pengalaman pengguna yang intuitif. Selain itu, saya berperan sebagai programmer dalam pengembangan Cerdasin.id, platform edukasi digital yang meraih Juara 1 dan Aplikasi Terfavorit di ICIF 2025.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Contact Section --}}
<section id="contact" class="py-20">
    <div class="container mx-auto px-6">
        <h2 class="text-5xl font-extrabold text-center text-purple-900 mb-12">Contact</h2>
        <div class="max-w-2xl mx-auto space-y-6">
            {{-- Email --}}
            <a href="mailto:nazwaamanda003@gmail.com"
               class="flex items-center bg-white/90 rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">
                <img src="{{ asset('images/icons/gmail.png') }}" alt="Gmail" class="w-12 h-12 mr-5">
                <span class="text-lg md:text-xl font-semibold text-gray-800 underline">nazwaamanda003@gmail.com</span>
            </a>
            {{-- LinkedIn --}}
            <a href="https://www.linkedin.com/in/sitinazwaamanda" target="_blank"
               class="flex items-center bg-white/90 rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">
                <img src="{{ asset('images/icons/linkedin.png') }}" alt="LinkedIn" class="w-12 h-12 mr-5">
                <span class="text-lg md:text-xl font-semibold text-gray-800">Siti Nazwa Amanda</span>
            </a>
            {{-- Instagram --}}
            <a href="https://instagram.com/its.nzwamd_" target="_blank"
               class="flex items-center bg-white/90 rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">
                <img src="{{ asset('images/icons/instagram.png') }}" alt="Instagram" class="w-12 h-12 mr-5">
                <span class="text-lg md:text-xl font-semibold text-gray-800">@its.nzwamd_</span>
            </a>
            {{-- GitHub --}}
            <a href="https://github.com/Nazwaamanda" target="_blank"
               class="flex items-center bg-white/90 rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">
                <img src="{{ asset('images/icons/github.png') }}" alt="GitHub" class="w-12 h-12 mr-5">
                <span class="text-lg md:text-xl font-semibold text-gray-800 underline">https://github.com/Nazwaamanda</span>
            </a>
        </div>
    </div>
</section>
@endsection
