// File : public/assets/js/pdfviewer.js
// Lecteur PDF sécurisé avec PDF.js
// Bloque : clic droit, copie, impression, sélection de texte

// ── Configuration PDF.js ───────────────────────────────────────
pdfjsLib.GlobalWorkerOptions.workerSrc =
    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

// ── Variables globales ─────────────────────────────────────────
let pdfDoc    = null;   // Document PDF chargé
let pageNum   = 1;      // Page courante
let pageCount = 0;      // Nombre total de pages
let scale     = 1.0;    // Zoom courant
let rendering = false;  // Verrou de rendu (évite les rendus simultanés)

const canvas  = document.getElementById('pdf-canvas');
const ctx     = canvas.getContext('2d');
const loading = document.getElementById('pdf-loading');

// ── Chargement du PDF ──────────────────────────────────────────
pdfjsLib.getDocument(PDF_URL).promise
    .then(function (doc) {
        pdfDoc    = doc;
        pageCount = doc.numPages;

        // Mettre à jour l'interface
        document.getElementById('page-count').textContent = pageCount;
        document.getElementById('btn-next').disabled = pageCount <= 1;

        // Masquer le loader et afficher le canvas
        loading.style.display = 'none';
        canvas.style.display  = 'block';

        // Rendre la première page
        renderPage(pageNum);
    })
    .catch(function (err) {
        loading.innerHTML = '<p style="color:#ef4444">Erreur lors du chargement du PDF.</p>';
        console.error('PDF load error:', err);
    });

// ── Rendu d'une page ───────────────────────────────────────────
function renderPage(num) {
    if (rendering) return;
    rendering = true;

    pdfDoc.getPage(num).then(function (page) {
        // Adapter la largeur au conteneur
        const container = canvas.parentElement;
        const viewport  = page.getViewport({ scale: scale });

        // Ajuster le canvas
        canvas.height = viewport.height;
        canvas.width  = viewport.width;

        // Rendre la page
        page.render({ canvasContext: ctx, viewport: viewport })
            .promise
            .then(function () {
                rendering = false;
                // Mettre à jour les boutons de navigation
                document.getElementById('page-num').textContent   = num;
                document.getElementById('btn-prev').disabled      = num <= 1;
                document.getElementById('btn-next').disabled      = num >= pageCount;
                document.getElementById('zoom-level').textContent = Math.round(scale * 100) + '%';
            });
    });
}

// ── Navigation ─────────────────────────────────────────────────
function prevPage() {
    if (pageNum <= 1) return;
    pageNum--;
    renderPage(pageNum);
}

function nextPage() {
    if (pageNum >= pageCount) return;
    pageNum++;
    renderPage(pageNum);
}

// ── Zoom ───────────────────────────────────────────────────────
function zoomIn() {
    if (scale >= 3.0) return;
    scale += 0.25;
    renderPage(pageNum);
}

function zoomOut() {
    if (scale <= 0.5) return;
    scale -= 0.25;
    renderPage(pageNum);
}

// ── Sécurité — blocage des actions de copie ────────────────────

// Bloquer le clic droit
document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
});

// Bloquer Ctrl+C, Ctrl+S, Ctrl+P
document.addEventListener('keydown', function (e) {
    if (e.ctrlKey && ['c', 's', 'p', 'a'].includes(e.key.toLowerCase())) {
        e.preventDefault();
    }
});

// Bloquer la sélection de texte sur le canvas
canvas.addEventListener('selectstart', function (e) {
    e.preventDefault();
});