<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uputstvo za korištenje | e-Sudnica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #F9F7F2; color: #334155; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .guide-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #E2E8F0; transition: transform 0.2s; }
        .guide-card:hover { transform: translateY(-2px); }
        .step-number { background: #1E3A8A; color: white; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; font-size: 14px; }
        .highlight { color: #B45309; font-weight: bold; }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <header class="text-center mb-12 border-b-4 border-[#1E3A8A] pb-6">
            <div class="flex justify-center mb-4">
                <img src="logo11.png" alt="Sud Logo" class="h-16 w-16">
            </div>
            <h1 class="text-3xl font-extrabold text-[#1E3A8A] uppercase tracking-tight">e-Sudnica: Korisničko uputstvo</h1>
            <p class="text-gray-500 mt-2 italic">Sistem za digitalno upravljanje i rezervaciju sudnica</p>
        </header>

        <!-- Sekcija 1: Pregled i Navigacija -->
        <section class="mb-10">
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                1. Navigacija i Datum
            </h2>
            <div class="guide-card p-6">
                <ul class="space-y-4">
                    <li class="flex gap-4">
                        <div class="step-number">1</div>
                        <div>
                            <p><strong>Odabir datuma:</strong> Koristite polje za datum da biste vidjeli raspored za željeni dan, tj. odabrali dan za koji želite uraditi rezervaciju sudnice. Uvijek se otvara <span class="highlight">današnji datum</span>.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="step-number">2</div>
                        <div>
                            <p><strong>Pretraga:</strong> Brzo pronađite sudiju ili broj predmeta upisivanjem teksta u polje <span class="highlight">"Pretraži..."</span>. Sistem će automatski istaknuti odgovarajuća ročišta.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Sekcija 2: Proces Rezervacije -->
        <section class="mb-10">
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                2. Kako rezervisati termin?
            </h2>
            <div class="guide-card p-6">
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <p class="text-sm">Rezervaciju možete izvršiti na dva načina:</p>
                        <div class="p-3 bg-blue-50 border-l-4 border-blue-500 rounded text-sm">
                            <strong>Način A:</strong> Kliknite na dugme <span class="highlight">"+ Nova Rezervacija"</span>.
                        </div>
                        <div class="p-3 bg-green-50 border-l-4 border-green-500 rounded text-sm">
                            <strong>Način B:</strong> Direktno kliknite na <span class="highlight">prazno polje</span> u mreži ispod željenog sata i sudnice.
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border text-sm italic">
                        <p class="font-bold mb-2 text-gray-700 underline">Obavezni podaci:</p>
                        <ul class="list-disc ml-5 space-y-1">
                            <li>Broj predmeta (npr. 65 0 P 123456)</li>
                            <li>Ime postupajućeg sudije</li>
                            <li>Referat (za bojenje termina)</li>
                            <li>Trajanje ročišta (30 min do 8h)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sekcija 3: Savjeti za odabir sudnica -->
        <section class="mb-10">
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                3. Pametan odabir sudnice
            </h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div class="guide-card p-5 border-l-4 border-blue-800">
                    <h3 class="font-bold text-blue-900 mb-2">OSS Sudnice</h3>
                    <p class="text-xs leading-relaxed text-gray-600">Sudnice Općinskog suda u Sarajevu. Označene su <span class="bg-blue-100 px-1 font-bold">svjetloplavom</span> bojom u naslovu reda.</p>
                </div>
                <div class="guide-card p-5 border-l-4 border-red-800">
                    <h3 class="font-bold text-red-900 mb-2">KS Sudnice</h3>
                    <p class="text-xs leading-relaxed text-gray-600">Sudnice Kantonalnog suda u Sarajevu. Pružaju adekvatan prostor za veći broj stranaka.</p>
                </div>
                <div class="guide-card p-5 border-l-4 border-gray-400">
                    <h3 class="font-bold text-gray-700 mb-2">Kancelarija</h3>
                    <p class="text-xs leading-relaxed text-gray-600">Koristite za kraće sastanke ili ročišta sa malim brojem učesnika koja ne zahtijevaju sudnicu.</p>
                </div>
            </div>
        </section>

        <!-- Sekcija 4: Legenda Boja -->
        <section class="mb-10">
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-4">4. Legenda referata (Boje)</h2>
            <div class="guide-card p-6 flex flex-wrap justify-center gap-6">
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full" style="background:#991B1B"></span> <span class="text-sm font-bold">Krivično</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full" style="background:#166534"></span> <span class="text-sm font-bold">Parnično</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full" style="background:#854D0E"></span> <span class="text-sm font-bold">Izvršno</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full" style="background:#3730A3"></span> <span class="text-sm font-bold">Prekršajno</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full" style="background:#075985"></span> <span class="text-sm font-bold">Privredno</span></div>
            </div>
        </section>

        <!-- Sekcija 5: Izvještaji -->
        <section class="mb-10">
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                5. Štampanje izvještaja
            </h2>
            <div class="guide-card p-6 bg-slate-50">
                <p class="mb-3 text-sm">Klikom na dugme <span class="bg-slate-200 px-2 py-1 rounded">🖨️ Izvještaji</span> ulazite u modul za pripremu štampe:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="flex gap-3">
                        <div class="text-blue-600 font-bold">A</div>
                        <p class="text-xs">Možete filtrirati izvještaj po <span class="font-bold">danu ili mjesecu</span>, te po specifičnom <span class="font-bold">referatu</span> ili <span class="font-bold">sudnici</span>.</p>
                    </div>
                    <div class="flex gap-3">
                        <div class="text-blue-600 font-bold">B</div>
                        <p class="text-xs">Dugme "Štampaj" automatski generiše format prilagođen za papir bez navigacijskih elemenata aplikacije. Izvještaj možete "spasiti" i u pdf format.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="mt-20 text-center text-gray-400 text-xs border-t pt-6">
            <p>© 2026 Općinski sud u Sarajevu - e-Sudnica</p>
            <p><a href="mailto:sa1ikt@pravosudje.ba">Za tehničku podršku kontaktirajte IKT odjel Općinskog suda u Sarajevu. </a></p>
        </footer>
    </div>

</body>
</html>