@php
    $owner = $this->getOwnerRecord();
    $templateId = $owner?->id;
    $templateSlug = $owner?->slug;
    $pdfUrl = $templateId ? route('admin.templates.pdf_file', ['template' => $templateId]) : null;
@endphp

<div 
    x-data="{
        pdfUrl: '{{ $pdfUrl }}',
        pdfDoc: null,
        currentPage: 1,
        totalPages: 1,
        pageWidthMm: 210,
        pageHeightMm: 297,
        scale: 1.0,
        loading: true,
        mouseX: 0,
        mouseY: 0,
        boxX: 0,
        boxY: 0,
        boxW: 100,
        boxH: 25,
        targetPage: 1,
        canvasWidthPx: 0,
        canvasHeightPx: 0,

        init() {
            this.syncFromInputs();
            this.loadPdfJs();

            // Periodically check input values in case user typed or preset changed
            setInterval(() => {
                this.syncFromInputs();
            }, 500);
        },

        syncFromInputs() {
            const getVal = (name) => {
                const el = document.querySelector(`input[name*='${name}']`) || 
                           document.querySelector(`input[wire\\:model*='${name}']`);
                return el ? parseFloat(el.value) || 0 : null;
            };

            const x = getVal('x');
            const y = getVal('y');
            const w = getVal('width');
            const h = getVal('height');
            const p = getVal('page');

            if (x !== null) this.boxX = x;
            if (y !== null) this.boxY = y;
            if (w !== null && w > 0) this.boxW = w;
            if (h !== null && h > 0) this.boxH = h;
            if (p !== null && p > 0 && p !== this.currentPage) {
                this.targetPage = p;
                if (p <= this.totalPages) {
                    this.renderPage(p);
                }
            }
        },

        setInputValue(name, value) {
            const el = document.querySelector(`input[name*='${name}']`) || 
                       document.querySelector(`input[wire\\:model*='${name}']`);
            if (el) {
                el.value = value;
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },

        loadPdfJs() {
            if (window.pdfjsLib) {
                this.initPdf();
                return;
            }
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
            script.onload = () => {
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                this.initPdf();
            };
            document.head.appendChild(script);
        },

        initPdf() {
            if (!this.pdfUrl) {
                this.loading = false;
                return;
            }
            this.loading = true;
            window.pdfjsLib.getDocument(this.pdfUrl).promise.then(pdf => {
                this.pdfDoc = pdf;
                this.totalPages = pdf.numPages;
                this.renderPage(this.targetPage || 1);
            }).catch(err => {
                console.error('Error loading PDF:', err);
                this.loading = false;
            });
        },

        renderPage(pageNumber) {
            if (!this.pdfDoc || pageNumber < 1 || pageNumber > this.totalPages) return;
            this.loading = true;
            this.currentPage = pageNumber;

            this.pdfDoc.getPage(pageNumber).then(page => {
                const container = this.$refs.canvasContainer;
                const availableWidth = container ? container.clientWidth - 40 : 650;
                const unscaledViewport = page.getViewport({ scale: 1.0 });

                // Calculate scale to fit container width nicely
                const calcScale = Math.max(0.6, Math.min(1.5, availableWidth / unscaledViewport.width)) * this.scale;
                const viewport = page.getViewport({ scale: calcScale });

                const canvas = this.$refs.pdfCanvas;
                const context = canvas.getContext('2d');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                this.canvasWidthPx = viewport.width;
                this.canvasHeightPx = viewport.height;

                // PDF points to mm: 1 pt = 25.4 / 72 mm = 0.352778 mm
                this.pageWidthMm = (unscaledViewport.width * 25.4) / 72;
                this.pageHeightMm = (unscaledViewport.height * 25.4) / 72;

                const renderContext = {
                    canvasContext: context,
                    viewport: viewport
                };

                page.render(renderContext).promise.then(() => {
                    this.loading = false;
                });
            });
        },

        handleMouseMove(e) {
            const rect = this.$refs.pdfCanvas.getBoundingClientRect();
            const clickX = e.clientX - rect.left;
            const clickY = e.clientY - rect.top;

            if (clickX >= 0 && clickX <= rect.width && clickY >= 0 && clickY <= rect.height) {
                this.mouseX = Math.round((clickX / rect.width) * this.pageWidthMm * 10) / 10;
                this.mouseY = Math.round((clickY / rect.height) * this.pageHeightMm * 10) / 10;
            }
        },

        handleCanvasClick(e) {
            const rect = this.$refs.pdfCanvas.getBoundingClientRect();
            const clickX = e.clientX - rect.left;
            const clickY = e.clientY - rect.top;

            if (clickX >= 0 && clickX <= rect.width && clickY >= 0 && clickY <= rect.height) {
                const mmX = Math.round((clickX / rect.width) * this.pageWidthMm * 10) / 10;
                const mmY = Math.round((clickY / rect.height) * this.pageHeightMm * 10) / 10;

                this.boxX = mmX;
                this.boxY = mmY;

                this.setInputValue('x', mmX);
                this.setInputValue('y', mmY);
                this.setInputValue('page', this.currentPage);
            }
        },

        zoomIn() {
            this.scale = Math.min(this.scale + 0.15, 2.0);
            this.renderPage(this.currentPage);
        },

        zoomOut() {
            this.scale = Math.max(this.scale - 0.15, 0.6);
            this.renderPage(this.currentPage);
        },

        resetZoom() {
            this.scale = 1.0;
            this.renderPage(this.currentPage);
        },

        prevPage() {
            if (this.currentPage > 1) {
                this.setInputValue('page', this.currentPage - 1);
                this.renderPage(this.currentPage - 1);
            }
        },

        nextPage() {
            if (this.currentPage < this.totalPages) {
                this.setInputValue('page', this.currentPage + 1);
                this.renderPage(this.currentPage + 1);
            }
        }
    }"
    class="w-full bg-slate-900 border border-slate-700 rounded-xl overflow-hidden shadow-2xl p-4 text-slate-100 font-sans"
    dir="ltr"
>
    <!-- Header / Toolbar -->
    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-700/80">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
            </span>
            <div>
                <h4 class="text-sm font-bold text-white tracking-wide">
                    AAST PDF Coordinate Inspector (معاين إحداثيات PDF التفاعلي)
                </h4>
                <p class="text-xs text-slate-400">
                    اضغط مباشرة بالماوس على النموذج لتعيين إحداثيات X و Y بدقة المليمتر
                </p>
            </div>
        </div>

        <!-- Controls: Page Selector & Zoom -->
        <div class="flex items-center gap-2">
            <!-- Page Selector -->
            <div class="flex items-center bg-slate-800 rounded-lg p-1 border border-slate-700">
                <button 
                    type="button" 
                    @click="prevPage" 
                    :disabled="currentPage <= 1"
                    class="px-2 py-1 text-xs rounded hover:bg-slate-700 disabled:opacity-30 disabled:cursor-not-allowed text-slate-300"
                    title="الصفحة السابقة"
                >
                    ◀
                </button>
                <span class="px-2 text-xs font-semibold text-slate-300" x-text="`صفحة ${currentPage} من ${totalPages}`"></span>
                <button 
                    type="button" 
                    @click="nextPage" 
                    :disabled="currentPage >= totalPages"
                    class="px-2 py-1 text-xs rounded hover:bg-slate-700 disabled:opacity-30 disabled:cursor-not-allowed text-slate-300"
                    title="الصفحة التالية"
                >
                    ▶
                </button>
            </div>

            <!-- Zoom -->
            <div class="flex items-center bg-slate-800 rounded-lg p-1 border border-slate-700">
                <button type="button" @click="zoomOut" class="px-2 py-1 text-xs rounded hover:bg-slate-700 text-slate-300 font-bold" title="تصغير">-</button>
                <button type="button" @click="resetZoom" class="px-2 py-1 text-xs rounded hover:bg-slate-700 text-slate-300 font-mono" x-text="`${Math.round(scale * 100)}%`"></button>
                <button type="button" @click="zoomIn" class="px-2 py-1 text-xs rounded hover:bg-slate-700 text-slate-300 font-bold" title="تكبير">+</button>
            </div>
        </div>
    </div>

    <!-- Live Coordinate Status Bar -->
    <div class="flex flex-wrap items-center justify-between gap-2 py-2 px-3 my-2 bg-slate-800/80 rounded-lg border border-slate-700/60 text-xs font-mono">
        <!-- Mouse Live Position -->
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-slate-400">Mouse Position (المؤشر):</span>
            <span class="text-emerald-300 font-bold" x-text="`X: ${mouseX} mm | Y: ${mouseY} mm`"></span>
        </div>

        <!-- Target Box Coordinates -->
        <div class="flex items-center gap-3">
            <span class="text-slate-400">Target Field Box (موقع الحقل الحالي):</span>
            <span class="bg-blue-600/30 text-blue-300 px-2 py-0.5 rounded border border-blue-500/30 font-bold" 
                  x-text="`X: ${boxX} mm, Y: ${boxY} mm`"></span>
            <span class="bg-purple-600/30 text-purple-300 px-2 py-0.5 rounded border border-purple-500/30 font-bold" 
                  x-text="`W: ${boxW} mm, H: ${boxH} mm`"></span>
        </div>
    </div>

    <!-- Inspector Canvas & Rulers Container -->
    <div 
        x-ref="canvasContainer"
        class="relative w-full overflow-auto bg-slate-950 rounded-lg border border-slate-800 p-2 flex justify-center items-start min-h-[450px] max-h-[600px]"
    >
        <!-- Loading Spinner -->
        <div x-show="loading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/80 z-30">
            <div class="w-10 h-10 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
            <span class="mt-3 text-xs text-slate-300 font-medium">جاري تحميل صفحة النموذج ومعاينة الإحداثيات...</span>
        </div>

        <!-- PDF Wrapper with Rulers -->
        <div class="relative inline-block select-none shadow-2xl">
            <!-- Top X-Axis Ruler (0 - 210mm) -->
            <div class="sticky top-0 z-20 flex h-6 bg-slate-900 border-b border-r border-slate-700 text-[9px] font-mono text-slate-400"
                 :style="`width: ${canvasWidthPx}px;`">
                <template x-for="tick in [0, 20, 40, 60, 80, 100, 120, 140, 160, 180, 200, 210]" :key="tick">
                    <div class="absolute top-0 bottom-0 border-l border-slate-600 flex flex-col justify-between pl-0.5"
                         :style="`left: ${(tick / pageWidthMm) * 100}%;`">
                        <span x-text="`${tick}`"></span>
                        <div class="h-1.5 w-px bg-slate-500"></div>
                    </div>
                </template>
            </div>

            <div class="relative flex">
                <!-- Left Y-Axis Ruler (0 - 297mm) -->
                <div class="sticky left-0 z-20 flex flex-col w-7 bg-slate-900 border-r border-slate-700 text-[9px] font-mono text-slate-400 select-none"
                     :style="`height: ${canvasHeightPx}px;`">
                    <template x-for="tick in [0, 20, 40, 60, 80, 100, 120, 140, 160, 180, 200, 220, 240, 260, 280, 297]" :key="tick">
                        <div class="absolute left-0 right-0 border-t border-slate-600 flex justify-between pt-0.5 pr-0.5"
                             :style="`top: ${(tick / pageHeightMm) * 100}%;`">
                            <span x-text="`${tick}`" class="leading-none"></span>
                            <div class="w-1.5 h-px bg-slate-500 self-center"></div>
                        </div>
                    </template>
                </div>

                <!-- PDF Canvas & Interactive Overlay -->
                <div class="relative cursor-crosshair bg-white"
                     @mousemove="handleMouseMove($event)"
                     @click="handleCanvasClick($event)">
                    
                    <canvas x-ref="pdfCanvas" class="block"></canvas>

                    <!-- Crosshair Guide Lines on hover -->
                    <div class="absolute pointer-events-none top-0 bottom-0 border-l border-blue-400/30"
                         :style="`left: ${(mouseX / pageWidthMm) * 100}%;`"
                         x-show="mouseX > 0"></div>
                    <div class="absolute pointer-events-none left-0 right-0 border-t border-blue-400/30"
                         :style="`top: ${(mouseY / pageHeightMm) * 100}%;`"
                         x-show="mouseY > 0"></div>

                    <!-- Selected Target Box Highlight -->
                    <div 
                        x-show="boxW > 0 && boxH > 0 && currentPage === targetPage"
                        class="absolute pointer-events-none transition-all duration-75 border-2 border-red-500 bg-red-500/20 shadow-lg rounded-sm flex items-center justify-center"
                        :style="`left: ${(boxX / pageWidthMm) * 100}%; top: ${(boxY / pageHeightMm) * 100}%; width: ${(boxW / pageWidthMm) * 100}%; height: ${(boxH / pageHeightMm) * 100}%;`"
                    >
                        <span class="text-[9px] font-bold bg-red-600 text-white px-1 py-0.5 rounded shadow leading-none font-mono whitespace-nowrap">
                            <span x-text="`X:${boxX} Y:${boxY}`"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Help & Tips -->
    <div class="mt-2 flex items-center justify-between text-[11px] text-slate-400 px-1">
        <span class="flex items-center gap-1">
            <svg class="w-3.5 h-3.5 text-blue-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            نصيحة: انقر بالماوس في أي مكان على الورقة لتعديل إحداثيات الحقل تلقائياً، أو عدل القيم في الخانات أدناه لتشاهد تحرك المستطيل الأحمر مباشرة.
        </span>
        <span class="font-mono text-slate-500">A4 Dimensions: 210mm × 297mm</span>
    </div>
</div>
