/**
 * PDF Reader — ใช้ PDF.js แสดงผลไฟล์ PDF บน <canvas>
 */
(function () {
  'use strict';

  let pdfDoc = null;
  let currentPage = 1;
  let scale = 1.2;
  const MIN_SCALE = 0.5;
  const MAX_SCALE = 3.0;
  let renderTask = null;

  const canvas = document.getElementById('pdfCanvas');
  const ctx = canvas.getContext('2d');
  const loadingIndicator = document.getElementById('loadingIndicator');
  const pageNumInput = document.getElementById('pageNumInput');
  const pageCountEl = document.getElementById('pageCount');
  const zoomLevelEl = document.getElementById('zoomLevel');

  function renderPage(num) {
    if (!pdfDoc) return;
    if (renderTask) {
      renderTask.cancel();
    }

    pdfDoc.getPage(num).then(function (page) {
      const viewport = page.getViewport({ scale: scale });
      canvas.height = viewport.height;
      canvas.width = viewport.width;

      renderTask = page.render({ canvasContext: ctx, viewport: viewport });
      renderTask.promise.then(function () {
        renderTask = null;
      }).catch(function (err) {
        if (err && err.name !== 'RenderingCancelledException') {
          console.error(err);
        }
      });
    });

    currentPage = num;
    pageNumInput.value = num;
  }

  function queueRenderPage(num) {
    if (num < 1 || (pdfDoc && num > pdfDoc.numPages)) return;
    renderPage(num);
  }

  document.getElementById('prevPage').addEventListener('click', function () {
    if (currentPage <= 1) return;
    queueRenderPage(currentPage - 1);
  });

  document.getElementById('nextPage').addEventListener('click', function () {
    if (!pdfDoc || currentPage >= pdfDoc.numPages) return;
    queueRenderPage(currentPage + 1);
  });

  pageNumInput.addEventListener('change', function () {
    const num = parseInt(pageNumInput.value, 10);
    if (!isNaN(num)) queueRenderPage(num);
  });

  document.getElementById('zoomIn').addEventListener('click', function () {
    scale = Math.min(MAX_SCALE, scale + 0.2);
    zoomLevelEl.textContent = Math.round((scale / 1.2) * 100) + '%';
    renderPage(currentPage);
  });

  document.getElementById('zoomOut').addEventListener('click', function () {
    scale = Math.max(MIN_SCALE, scale - 0.2);
    zoomLevelEl.textContent = Math.round((scale / 1.2) * 100) + '%';
    renderPage(currentPage);
  });

  // เปลี่ยนหน้าด้วยลูกศรซ้าย/ขวาบนคีย์บอร์ด
  document.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') document.getElementById('nextPage').click();
    if (e.key === 'ArrowLeft') document.getElementById('prevPage').click();
  });

  // โหลดไฟล์ PDF
  pdfjsLib.getDocument(PDF_URL).promise.then(function (doc) {
    pdfDoc = doc;
    pageCountEl.textContent = doc.numPages;
    pageNumInput.max = doc.numPages;
    loadingIndicator.style.display = 'none';
    canvas.style.display = 'block';
    renderPage(1);
  }).catch(function (err) {
    loadingIndicator.innerHTML =
      '<i class="bi bi-exclamation-triangle display-4 text-warning"></i>' +
      '<p class="mt-3">ไม่สามารถโหลดไฟล์ PDF ได้: ' + (err && err.message ? err.message : 'unknown error') + '</p>';
    console.error(err);
  });
})();
