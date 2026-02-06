/**
 * e-Sudnica Admin Module - Mrežna verzija sa Search i Auto-backup
 */
const ADMIN_PASSWORD = "admin123"; 

function checkAdminPassword() {
    const pass = prompt("Unesite lozinku:");
    if (pass === ADMIN_PASSWORD) {
        document.getElementById('admin-panel').classList.remove('hidden');
    } else { alert("Pogrešna lozinka!"); }
}

function closeAdminPanel() {
    document.getElementById('admin-panel').classList.add('hidden');
}

async function downloadBackup() {
    try {
        const response = await fetch('api.php?t=' + Date.now());
        const data = await response.json();
        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
        const url = window.URL.createObjectURL(blob);
        const dl = document.createElement('a');
        dl.href = url;
        dl.download = `rucni_backup_${new Date().toLocaleDateString('bs-BA')}.json`;
        document.body.appendChild(dl);
        dl.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(dl);
    } catch (err) { alert("Backup error"); }
}

async function importBackup(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = async function(e) {
        try {
            const json = JSON.parse(e.target.result);
            if (confirm("Uvoz briše sve podatke na serveru. Nastaviti?")) {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(json)
                });
                if (res.ok) { alert("Uvoz uspješan!"); location.reload(true); }
            }
        } catch (err) { alert("Format fajla ne valja."); }
    };
    reader.readAsText(file);
}

async function resetDatabase() {
    if (confirm("OBRISATI CIJELU BAZU?")) {
        await fetch('api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify([])
        });
        location.reload(true);
    }
}