<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem za Rezervaciju Sudnica | e-Sudnica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #F9F7F2; color: #334155; font-family: 'Segoe UI', sans-serif; }
        
        /* Header stubaca - ljepši dizajn */
        .column-header {
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 8px 0;
            font-weight: 800;
            color: #64748b;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .slot-booked {
            color: white; border-left: 2px solid rgba(0,0,0,0.3);
            cursor: pointer; display: flex; flex-direction: column; align-items: center;
            justify-content: center; font-size: 0.65rem; padding: 1px; overflow: hidden;
            transition: all 0.2s ease;
            height: 100%; flex-grow: 1;
        }
        
        .slot-free { 
            background-color: white; border: 1px solid #f1f5f9; cursor: pointer; 
            height: 100%; flex-grow: 1; position: relative;
        }
        .slot-free:hover { background-color: #EFF6FF; border-color: #BFDBFE; }
        
        .room-label-oss { background-color: #DBEAFE !important; color: #1E40AF !important; border-color: #BFDBFE !important; }
        
        /* Grid sa 8 satnih stubaca */
        .scheduler-row { display: grid; grid-template-columns: 160px repeat(8, 1fr); gap: 6px; margin-bottom: 6px; }
        
        .hour-container { display: flex; gap: 2px; height: 52px; width: 100%; }

        #currentDate { position: relative; }
        #currentDate::before { content: attr(data-placeholder); width: 100%; }
        #currentDate:focus::before, #currentDate:valid::before { display: none; }
        
        @media print {
            nav, .no-print, button, #admin-trigger, header, #searchInputContainer, .legenda { display: none !important; }
            #view-reports { display: block !important; width: 100%; border: none; box-shadow: none; padding: 0; }
            body { background-color: white; }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <nav class="bg-[#1E3A8A] text-white shadow-lg sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3 cursor-pointer hover:opacity-80 transition" onclick="goHome()">
                <img src="logo11.png" alt="Logo" class="h-10 w-10 object-contain bg-white rounded-full p-1">
                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                    <span class="text-xl md:text-2xl font-bold tracking-wider">Općinski sud u Sarajevu</span>
                    <span class="text-[10px] bg-[#B45309] px-2 py-0.5 rounded text-white uppercase font-bold w-fit">e-Sudnica</span>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="switchView('scheduler')" class="px-3 py-2 rounded-md text-sm nav-btn bg-blue-800" id="nav-scheduler">📅 Raspored</button>
                <button onclick="switchView('reports')" class="px-3 py-2 rounded-md text-sm nav-btn" id="nav-reports">🖨️ Izvještaji</button>
                <button onclick="checkAdminPassword()" id="admin-trigger" class="ml-4 opacity-30 hover:opacity-100 transition text-xs border border-white/30 px-2 py-1 rounded">🔑 Admin</button>
            </div>
        </div>
    </nav>

    <main class="flex-grow p-4 sm:p-8 max-w-7xl mx-auto w-full">
        <div id="admin-panel" class="hidden mb-6 bg-red-50 border-2 border-red-200 p-4 rounded-lg shadow-inner no-print">
            <div class="flex justify-between items-center mb-4 text-red-800 font-bold uppercase text-sm">
                <span>Administratorska kontrola</span>
                <button onclick="closeAdminPanel()" class="text-gray-400">✖</button>
            </div>
            <div class="flex flex-wrap gap-3">
                <button onclick="downloadBackup()" class="bg-green-700 text-white px-4 py-2 rounded text-xs font-bold">💾 RUČNI BACKUP</button>
                <label class="bg-blue-700 text-white px-4 py-2 rounded text-xs font-bold cursor-pointer">📂 UVOZ <input type="file" id="import-db" class="hidden" onchange="importBackup(this)"></label>
                <button onclick="resetDatabase()" class="bg-red-700 text-white px-4 py-2 rounded text-xs font-bold">🗑️ RESET BAZU</button>
            </div>
        </div>

        <section id="view-scheduler" class="view-section">
            <header class="mb-6 flex flex-col lg:flex-row justify-between items-center gap-4 bg-white p-4 rounded-lg shadow-sm border border-gray-200 no-print">
                <h1 class="text-2xl font-bold text-gray-800 uppercase tracking-tight">Upravljanje sudnicama</h1>
                <p class="text-sm text-grey-500">Pretražite broj predmeta ili izaberite datum:</p>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative" id="searchInputContainer">
                        <input type="text" id="searchInput" onkeyup="filterGrid()" placeholder="Pretraži broj predmeta..." class="border rounded px-3 py-2 text-sm w-48 pr-8 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                  
                        <button onclick="clearSearch()" class="absolute right-2 top-2.5 text-gray-400 hover:text-red-500">✕</button>
                    </div>
                    <input type="date" id="currentDate" required class="border rounded px-3 py-2 text-sm font-semibold text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" onchange="updateDateDisplay(this)">
                    <button onclick="openBookingModal()" class="bg-[#B45309] hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded shadow-md transition transform active:scale-95">➕ Nova Rezervacija</button>
                </div>
            </header>

            <div class="flex flex-wrap gap-4 mb-6 no-print text-[10px] font-bold uppercase legenda justify-center">
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full border shadow-sm"><span class="w-3 h-3 rounded-full" style="background:#991B1B"></span> Krivično</div>
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full border shadow-sm"><span class="w-3 h-3 rounded-full" style="background:#166534"></span> Parnično</div>
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full border shadow-sm"><span class="w-3 h-3 rounded-full" style="background:#854D0E"></span> Izvršno</div>
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full border shadow-sm"><span class="w-3 h-3 rounded-full" style="background:#3730A3"></span> Prekršajno</div>
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full border shadow-sm"><span class="w-3 h-3 rounded-full" style="background:#075985"></span> Privredno</div>
            </div>

            <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-x-auto p-6 min-w-[1000px]">
                <div class="grid grid-cols-[160px_repeat(8,_1fr)] gap-6 mb-4 text-center">
                    <div class="column-header bg-slate-50 border-slate-200 text-slate-600">Prostorija</div>
                    <div class="column-header">08</div>
                    <div class="column-header">09</div>
                    <div class="column-header">10</div>
                    <div class="column-header">11</div>
                    <div class="column-header">12</div>
                    <div class="column-header">13</div>
                    <div class="column-header">14</div>
                    <div class="column-header">15</div>
                </div>
                <div id="scheduler-grid" class="space-y-2"></div>
            </div>
        </section>

        <section id="view-reports" class="view-section hidden">
            <div class="bg-white p-8 rounded shadow border max-w-6xl mx-auto min-h-[600px] flex flex-col">
                <div id="report-header">
                    <img src="logo11.png" style="height: 60px; margin-bottom: 10px;">
                    <h1 style="font-size: 22px; font-weight: bold; text-transform: uppercase; text-align: center;">Općinski sud u Sarajevu</h1>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center border-b pb-4 mb-4 gap-4 no-print">
                    <h2 class="text-xl font-bold uppercase text-[#1E3A8A]">Izvještaj o ročištima</h2>
                    <div class="flex flex-wrap gap-2">
                        <select id="reportScope" class="border p-2 rounded text-sm" onchange="generateReport()"><option value="day">Dnevni</option><option value="month">Mjesečni</option></select>
                        <select id="reportRef" class="border p-2 rounded text-sm" onchange="generateReport()"><option value="all">Svi referati</option><option value="Krivično">Krivično</option><option value="Parnično">Parnično</option><option value="Izvršno">Izvršno</option><option value="Prekršajno">Prekršajno</option><option value="Privredno">Privredno</option></select>
                        <select id="reportRoom" class="border p-2 rounded text-sm" onchange="generateReport()"><option value="all">Sve sudnice</option></select>
                        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-black transition">🖨️ Štampaj</button>
                    </div>
                </div>
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-extrabold uppercase text-gray-900" id="report-main-title">Raspored ročišta</h2>
                    <p id="report-info" class="font-bold text-gray-700 text-lg mt-1"></p>
                    <p id="report-ref-label" class="text-blue-700 font-bold uppercase text-sm mt-2"></p>
                </div>
                <div class="flex-grow overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead><tr class="bg-gray-100 uppercase"><th class="p-3 border">Datum/Vrijeme</th><th class="p-3 border">Predmet/Sudija</th><th class="p-3 border">Referat</th><th class="p-3 border">Radnja</th><th class="p-3 border">Stranke</th><th class="p-3 border">Lokacija</th></tr></thead>
                        <tbody id="report-table-body"></tbody>
                    </table>
                </div>
             <div class="mt-12 pt-4 border-t border-gray-300 text-center italic text-gray-500 text-sm">
                    Napomena: Mjesto održavanja ročišta može se promjeniti prema procjeni postupajućeg Sudije
                </div>
        </section>
    </main>
 <!-- Footer -->
    <footer class="bg-[#1E3A8A] text-white py-6 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <img src="logo11.png" alt="Logo" class="h-8 w-8 object-contain bg-white rounded-full p-0.5">
                <span class="text-sm font-semibold uppercase tracking-wider">Općinski sud u Sarajevu - e-Sudnica</span>
            </div>
            <div class="text-[10px] text-blue-200 text-center md:text-right">
		<p><a href="http://10.2.1.101/help_portal_OSS/raspored/uputstvo.html" target="_blank"><b><h2>Korisničko uputstvo - e Sudnica</b></h2></a></p>
		<p>© 2026 Sva prava pridržana.</p>
                <p><a href="mailto:sa1ikt@pravosudje.ba">Za tehničku podršku kontaktirajte IKT odjel Općinskog suda u Sarajevu. </a></p>
		           
</div>
        </div>
    </footer>

    <div id="booking-modal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 border-t-8 border-[#1E3A8A]">
            <h3 class="text-xl font-bold mb-4 text-[#1E3A8A] border-b pb-2 uppercase text-center">Nova Rezervacija</h3>
            <form id="booking-form" class="space-y-4">
                <input type="text" id="caseNumber" required placeholder="Broj Predmeta" class="w-full border p-2.5 rounded shadow-sm">
                <input type="text" id="judgeName" required placeholder="Ime Sudije" class="w-full border p-2.5 rounded shadow-sm">
                <div class="grid grid-cols-2 gap-4">
                    <select id="referatSelect" class="border p-2.5 rounded shadow-sm"><option value="Krivično">Krivično</option><option value="Parnično">Parnično</option><option value="Izvršno">Izvršno</option><option value="Prekršajno">Prekršajno</option><option value="Privredno">Privredno</option></select>
                    <select id="roomSelect" class="border p-2.5 rounded shadow-sm"></select>
                </div>
                <input type="text" id="locationText" placeholder="Lokacija (opcionalno)" class="w-full border p-2.5 rounded shadow-sm">
                <input type="text" id="actionType" required placeholder="Radnja (npr. Glavni pretres)" class="w-full border p-2.5 rounded shadow-sm">
                <input type="text" id="parties" required placeholder="Stranke u postupku" class="w-full border p-2.5 rounded shadow-sm">
                <div class="grid grid-cols-2 gap-4">
                    <select id="startTime" class="border p-2.5 rounded shadow-sm font-bold">
                        <option value="8">08:00</option><option value="8.5">08:30</option>
                        <option value="9">09:00</option><option value="9.5">09:30</option>
                        <option value="10">10:00</option><option value="10.5">10:30</option>
                        <option value="11">11:00</option><option value="11.5">11:30</option>
                        <option value="12">12:00</option><option value="12.5">12:30</option>
                        <option value="13">13:00</option><option value="13.5">13:30</option>
                        <option value="14">14:00</option><option value="14.5">14:30</option>
                        <option value="15">15:00</option><option value="15.5">15:30</option>
                    </select>
                    <select id="duration" class="border p-2.5 rounded shadow-sm font-bold text-blue-700">
                        <option value="0.5">30 min</option>
                        <option value="1">1 sat</option>
                        <option value="1.5">1.5 sat</option>
                        <option value="2">2 sata</option>
                        <option value="3">3 sata</option>
                        <option value="4">4 sata</option>
                        <option value="8">Cijeli dan</option>
                    </select>
                </div>
                <div id="error-msg" class="bg-red-50 text-red-600 p-2 rounded text-xs hidden text-center font-bold">⚠️ Termin u sudnici je već zauzet!</div>
                <div class="flex justify-end gap-3 pt-4 border-t mt-4">
                    <button type="button" onclick="closeBookingModal()" class="px-4 py-2 text-gray-400 font-semibold">Odustani</button>
                    <button type="submit" class="bg-[#1E3A8A] text-white px-8 py-2 rounded-lg font-bold shadow-lg hover:bg-blue-900 transition transform active:scale-95">SAČUVAJ</button>
                </div>
            </form>
        </div>
    </div>

    <div id="details-modal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl p-6 w-96 shadow-2xl border-t-8 border-[#B45309]">
            <h3 class="font-bold text-xl text-[#1E3A8A] mb-4 border-b pb-2" id="detail-case"></h3>
            <div class="space-y-3 text-sm text-gray-700 mb-6">
                <p class="flex justify-between"><strong>Sudija:</strong> <span id="detail-judge" class="font-semibold"></span></p>
                <p class="flex justify-between"><strong>Referat:</strong> <span id="detail-ref" class="px-2 py-0.5 rounded text-[10px] text-white"></span></p>
                <p class="flex justify-between"><strong>Datum:</strong> <span id="detail-date"></span></p>
                <p class="flex justify-between"><strong>Vrijeme:</strong> <span id="detail-time" class="font-bold text-blue-800"></span></p>
                <p class="flex justify-between"><strong>Lokacija:</strong> <span id="detail-location"></span></p>
                <p class="flex justify-between"><strong>Radnja:</strong> <span id="detail-action"></span></p>
                <p class="flex justify-between border-t pt-2"><strong>Stranke:</strong> <span id="detail-parties" class="italic"></span></p>
            </div>
            <div class="flex flex-col gap-2">
                <button id="delete-btn" onclick="deleteBooking()" class="w-full bg-red-600 text-white py-2.5 rounded-lg font-bold hover:bg-red-700 transition hidden uppercase text-xs tracking-widest">❌ Obriši rezervaciju</button>
                <button onclick="closeDetailsModal()" class="w-full bg-gray-100 text-gray-600 py-2.5 rounded-lg font-semibold hover:bg-gray-200 transition">Zatvori</button>
            </div>
        </div>
    </div>

    <script src="admin.js"></script>
    <script>
        const API_URL = 'api.php';
        const rooms = ["1 OSS", "2 KS", "3 OSS", "4 OSS", "5 OSS", "6 OSS", "7 OSS", "8 KS", "9 OSS", "10 OSS", "11 KS", "12 OSS", "13 OSS", "14 OSS", "15 OSS", "Kancelarija"];
        const hours = [8, 9, 10, 11, 12, 13, 14, 15];
        const referatBoje = { "Krivično": "#991B1B", "Parnično": "#166534", "Izvršno": "#854D0E", "Prekršajno": "#3730A3", "Privredno": "#075985" };
        
        let bookings = [];
        let selectedBookingId = null;

        function playSuccessSound() {
            try {
                const context = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = context.createOscillator();
                const gain = context.createGain();
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(880, context.currentTime);
                gain.gain.setValueAtTime(0.1, context.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, context.currentTime + 0.2);
                oscillator.connect(gain);
                gain.connect(context.destination);
                oscillator.start(); oscillator.stop(context.currentTime + 0.2);
            } catch(e) {}
        }

        window.onload = async () => {
            const dateInput = document.getElementById('currentDate');
            if(!dateInput.value) dateInput.valueAsDate = new Date();
            updateDateDisplay(dateInput);
            
            // Popunjavanje dropdowna za sudnice (booking modal i izvještaj)
            const roomSelect = document.getElementById('roomSelect');
            const reportRoom = document.getElementById('reportRoom');
            
            rooms.forEach(r => {
                const opt = document.createElement('option');
                opt.value = r; opt.textContent = r.includes("Kancelarija") ? r : `Sudnica ${r}`;
                roomSelect.appendChild(opt);
                
                const optR = document.createElement('option');
                optR.value = r; optR.textContent = r;
                reportRoom.appendChild(optR);
            });
            
            await loadFromServer();
        };

        async function loadFromServer() {
            try {
                const response = await fetch(API_URL + '?t=' + Date.now());
                bookings = await response.json();
                renderGrid();
            } catch (err) {}
        }

        async function save() {
            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(bookings)
                });
                if (response.ok) playSuccessSound();
            } catch (err) {}
        }

        function formatTime(val) {
            const h = Math.floor(val);
            const m = (val % 1) === 0.5 ? "30" : "00";
            return `${h.toString().padStart(2, '0')}:${m}`;
        }

        function formatDate(iso) { if(!iso) return ""; const [y, m, d] = iso.split('-'); return `${d}.${m}.${y}.`; }
        function updateDateDisplay(input) { input.setAttribute('data-placeholder', formatDate(input.value)); renderGrid(); }
        function goHome() { clearSearch(); switchView('scheduler'); window.scrollTo({ top: 0, behavior: 'smooth' }); }
        
        function filterGrid() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.slot-booked').forEach(slot => {
                const isMatch = slot.textContent.toLowerCase().includes(query);
                slot.style.opacity = isMatch ? "1" : "0.15";
                slot.style.boxShadow = (isMatch && query !== "") ? "0 0 12px #B45309" : "none";
            });
        }
        function clearSearch() { document.getElementById('searchInput').value = ""; filterGrid(); }

        function renderGrid() {
            const grid = document.getElementById('scheduler-grid');
            const selectedDate = document.getElementById('currentDate').value;
            grid.innerHTML = '';
            
            rooms.forEach(room => {
                const row = document.createElement('div');
                row.className = 'scheduler-row';
                const labelClass = room.includes("OSS") ? "room-label-oss" : "bg-white border-gray-200";
                row.innerHTML = `<div class="flex items-center justify-center font-extrabold border-2 rounded-lg h-12 text-[11px] text-[#1E3A8A] shadow-sm ${labelClass}">${room}</div>`;
                
                hours.forEach(h => {
                    const container = document.createElement('div');
                    container.className = 'hour-container';

                    const bFirstHalf = bookings.find(x => x.room === room && x.date === selectedDate && parseFloat(x.start) === h);
                    const bSecondHalf = bookings.find(x => x.room === room && x.date === selectedDate && parseFloat(x.start) === h + 0.5);
                    const bOngoing = bookings.find(x => x.room === room && x.date === selectedDate && parseFloat(x.start) < h && (parseFloat(x.start) + parseFloat(x.duration) > h));

                    if (bOngoing) {
                        const slot = document.createElement('div');
                        slot.className = 'slot-booked rounded-lg shadow-sm';
                        slot.style.backgroundColor = referatBoje[bOngoing.referat] || "#1E3A8A";
                        slot.innerHTML = `<span class="opacity-40 text-[9px] uppercase font-bold">Produženo</span>`;
                        slot.onclick = () => openDetailsModal(bOngoing.id);
                        container.appendChild(slot);
                    } else if (bFirstHalf && bFirstHalf.duration >= 1) {
                        const slot = document.createElement('div');
                        slot.className = 'slot-booked rounded-lg shadow-sm';
                        slot.style.backgroundColor = referatBoje[bFirstHalf.referat] || "#1E3A8A";
                        slot.innerHTML = `<span class="font-bold text-[8px] truncate">${bFirstHalf.caseNum}</span>`;
                        slot.onclick = () => openDetailsModal(bFirstHalf.id);
                        container.appendChild(slot);
                    } else {
                        if (bFirstHalf) {
                            const s1 = document.createElement('div');
                            s1.className = 'slot-booked rounded-lg shadow-sm';
                            s1.style.backgroundColor = referatBoje[bFirstHalf.referat];
                            s1.innerHTML = `<span class="font-bold text-[7px] truncate">${bFirstHalf.caseNum}</span>`;
                            s1.onclick = () => openDetailsModal(bFirstHalf.id);
                            container.appendChild(s1);
                        } else {
                            const f1 = document.createElement('div');
                            f1.className = 'slot-free rounded-lg';
                            f1.onclick = () => openBookingModal(room, h);
                            container.appendChild(f1);
                        }

                        if (bSecondHalf) {
                            const s2 = document.createElement('div');
                            s2.className = 'slot-booked rounded-lg shadow-sm';
                            s2.style.backgroundColor = referatBoje[bSecondHalf.referat];
                            s2.innerHTML = `<span class="font-bold text-[7px] truncate">${bSecondHalf.caseNum}</span>`;
                            s2.onclick = () => openDetailsModal(bSecondHalf.id);
                            container.appendChild(s2);
                        } else {
                            const f2 = document.createElement('div');
                            f2.className = 'slot-free rounded-lg';
                            f2.onclick = () => openBookingModal(room, h + 0.5);
                            container.appendChild(f2);
                        }
                    }
                    row.appendChild(container);
                });
                grid.appendChild(row);
            });
            filterGrid();
        }

        document.getElementById('booking-form').onsubmit = async (e) => {
            e.preventDefault();
            const date = document.getElementById('currentDate').value;
            const start = parseFloat(document.getElementById('startTime').value);
            const duration = parseFloat(document.getElementById('duration').value);
            const room = document.getElementById('roomSelect').value;
            const end = start + duration;

            if (room !== "Kancelarija") {
                const conflict = bookings.some(b => b.date === date && b.room === room && ((start < parseFloat(b.start) + parseFloat(b.duration)) && (end > parseFloat(b.start))));
                if (conflict) { document.getElementById('error-msg').classList.remove('hidden'); return; }
            }
            if (end > 16.5) { alert("Termin prelazi radno vrijeme suda!"); return; }

            bookings.push({
                id: Date.now(), caseNum: document.getElementById('caseNumber').value, judge: document.getElementById('judgeName').value,
                referat: document.getElementById('referatSelect').value, location: document.getElementById('locationText').value || room,
                actionType: document.getElementById('actionType').value, parties: document.getElementById('parties').value,
                room, date, start, duration
            });
            await save(); closeBookingModal(); renderGrid(); e.target.reset();
        };

        function switchView(view) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.add('hidden'));
            document.getElementById(`view-${view}`).classList.remove('hidden');
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('bg-blue-800'));
            document.getElementById(`nav-${view}`).classList.add('bg-blue-800');
            if (view === 'reports') generateReport();
        }
        function openBookingModal(r, h) { document.getElementById('roomSelect').value = r || rooms[0]; document.getElementById('startTime').value = h || 8; document.getElementById('booking-modal').classList.remove('hidden'); }
        function closeBookingModal() { document.getElementById('booking-modal').classList.add('hidden'); }
        function openDetailsModal(id) {
            selectedBookingId = id; const b = bookings.find(x => x.id === id);
            document.getElementById('detail-case').textContent = b.caseNum; document.getElementById('detail-judge').textContent = b.judge;
            document.getElementById('detail-ref').textContent = b.referat; 
            document.getElementById('detail-ref').style.backgroundColor = referatBoje[b.referat];
            document.getElementById('detail-date').textContent = formatDate(b.date);
            document.getElementById('detail-time').textContent = b.duration == 8 ? "Cijeli dan" : `${formatTime(b.start)} - ${formatTime(parseFloat(b.start) + parseFloat(b.duration))}`;
            document.getElementById('detail-location').textContent = b.location; document.getElementById('detail-action').textContent = b.actionType;
            document.getElementById('detail-parties').textContent = b.parties;
            document.getElementById('delete-btn').classList.toggle('hidden', document.getElementById('admin-panel').classList.contains('hidden'));
            document.getElementById('details-modal').classList.remove('hidden');
        }
        function closeDetailsModal() { document.getElementById('details-modal').classList.add('hidden'); }
        async function deleteBooking() { if (confirm("Jeste li sigurni da želite obrisati ovu rezervaciju?")) { bookings = bookings.filter(b => b.id !== selectedBookingId); await save(); closeDetailsModal(); renderGrid(); } }
        
        function generateReport() {
            const selectedDate = document.getElementById('currentDate').value;
            const scope = document.getElementById('reportScope').value;
            const refFilter = document.getElementById('reportRef').value;
            const roomFilter = document.getElementById('reportRoom').value;
            const tbody = document.getElementById('report-table-body');
            tbody.innerHTML = '';
            let filtered = bookings;
            
            // Filter datuma
            if (scope === 'day') {
                filtered = filtered.filter(b => b.date === selectedDate);
                document.getElementById('report-info').textContent = `Za dan: ${formatDate(selectedDate)}`;
            } else {
                const parts = selectedDate.split('-');
                filtered = filtered.filter(b => b.date.startsWith(`${parts[0]}-${parts[1]}`));
                document.getElementById('report-info').textContent = `Za mjesec: ${parts[1]}.${parts[0]}. godine`;
            }
            
            // Filter referata
            if (refFilter !== 'all') filtered = filtered.filter(b => b.referat === refFilter);
            
            // Filter sudnice (prostorije)
            if (roomFilter !== 'all') filtered = filtered.filter(b => b.room === roomFilter);

            const refText = refFilter === 'all' ? 'SVI REFERATI' : `REFERAT: ${refFilter.toUpperCase()}`;
            const roomText = roomFilter === 'all' ? 'SVE SUDNICE' : `SUDNICA: ${roomFilter.toUpperCase()}`;
            document.getElementById('report-ref-label').textContent = `${refText} | ${roomText}`;
            
            filtered.sort((a,b) => a.date.localeCompare(b.date) || a.start - b.start).forEach(b => {
                const timeLabel = b.duration == 8 ? "Cijeli dan" : `${formatTime(b.start)} - ${formatTime(parseFloat(b.start) + parseFloat(b.duration))}`;
                tbody.innerHTML += `<tr class="border-b"><td class="p-3 border">${formatDate(b.date)} - ${timeLabel}</td><td class="p-3 border font-bold text-[#1E3A8A]">${b.caseNum} / ${b.judge}</td><td class="p-3 border uppercase text-[10px] font-bold">${b.referat}</td><td class="p-3 border">${b.actionType}</td><td class="p-3 border">${b.parties}</td><td class="p-3 border font-bold">${b.room}</td></tr>`;
            });
        }
    </script>
    </body>
</html>