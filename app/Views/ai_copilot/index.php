<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Asisten bisnis virtual berbasis data analitik untuk membantu operasional, marketing, dan pencegahan kecurangan outlet.</p>
        </div>
    </div>

    <div class="row">
        <!-- AI Advisor Main Interface -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; height: 600px; display: flex; flex-direction: column;">
                <!-- Card Header -->
                <div class="card-header bg-dark text-white p-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary p-2 rounded-circle me-3 position-relative" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-robot fa-lg text-white"></i>
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle" style="width: 10px; height: 10px;"></span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Usahain Co-Pilot</h6>
                            <small class="text-muted text-opacity-75">AI Advisor Aktif</small>
                        </div>
                    </div>
                    <div class="spinner-border spinner-border-sm text-primary" id="aiLoadingIndicator" role="status" style="display: none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <!-- Chat Messages Body -->
                <div class="card-body p-4 flex-grow-1" id="chatContainer" style="overflow-y: auto; background-color: #F8FAFC;">
                    <!-- Bot Initial Message -->
                    <div class="d-flex mb-4">
                        <div class="bg-secondary bg-opacity-10 text-dark p-3 rounded-3 max-width-75" style="border-radius: 0 16px 16px 16px !important; max-width: 80%;">
                            <p class="mb-0 fw-semibold">Halo! Saya adalah **AI Business Co-Pilot** Usahain. Saya siap menganalisis data bisnis Anda secara instan.</p>
                            <p class="mb-0 mt-2 small text-secondary">Silakan klik salah satu rekomendasi pintasan aksi di sebelah kanan, atau ketik pertanyaan Anda sendiri di bawah.</p>
                        </div>
                    </div>
                </div>

                <!-- Chat Input Footer -->
                <div class="card-footer bg-white border-top p-3">
                    <form id="chatForm" class="d-flex gap-2">
                        <input type="text" class="form-control" name="message" id="chatInput" placeholder="Tanyakan tren omzet, selisih opname, atau minta draf promo..." required autocomplete="off">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="fas fa-paper-plane me-1"></i> Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Predefined Action Prompt Cards (Right Panel) -->
        <div class="col-lg-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-bolt text-warning me-2"></i> Pemicu Analisis AI Instan</h5>
            
            <div class="card border-0 shadow-sm mb-3 clickable-prompt-card" data-prompt="1. Analisis Omzet & Rekomendasi Bisnis" style="border-radius: 12px; cursor: pointer; transition: transform 0.2s;">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                        <i class="fas fa-chart-line fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Analisis Omzet & Rekomendasi</h6>
                        <small class="text-secondary d-block">Analisis rata-rata nilai belanja (AOV) dan jam tersibuk.</small>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 clickable-prompt-card" data-prompt="2. Deteksi Kebocoran Kas & Opname" style="border-radius: 12px; cursor: pointer; transition: transform 0.2s;">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 me-3">
                        <i class="fas fa-shield-alt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Deteksi Kebocoran Kas & Stok</h6>
                        <small class="text-secondary d-block">Pindai riwayat manipulasi stok opname & audit log.</small>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 clickable-prompt-card" data-prompt="3. Buat Draf Campaign WhatsApp Promo" style="border-radius: 12px; cursor: pointer; transition: transform 0.2s;">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-3 me-3">
                        <i class="fab fa-whatsapp fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Auto-Promo WhatsApp</h6>
                        <small class="text-secondary d-block">Buat copywriting promosi siap kirim berbasis menu populer.</small>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 clickable-prompt-card" data-prompt="4. Prediksi Stok Habis (Forecasting)" style="border-radius: 12px; cursor: pointer; transition: transform 0.2s;">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3">
                        <i class="fas fa-hourglass-half fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Peramalan Operasional Stok</h6>
                        <small class="text-secondary d-block">Estimasi sisa hari ketahanan bahan baku berdasarkan resep.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Marked.js CDN to parse markdown inside chat dynamically -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<script>
    function appendUserMessage(text) {
        const bubble = `
            <div class="d-flex justify-content-end mb-4">
                <div class="bg-primary text-white p-3 rounded-3" style="border-radius: 16px 0 16px 16px !important; max-width: 80%;">
                    <p class="mb-0">${escHtml(text)}</p>
                </div>
            </div>
        `;
        $('#chatContainer').append(bubble);
        scrollToBottom();
    }

    function appendBotMessage(markdownText) {
        // Parse markdown using marked.js library loaded via CDN
        const parsedHtml = marked.parse(markdownText);
        const bubble = `
            <div class="d-flex mb-4">
                <div class="bg-secondary bg-opacity-10 text-dark p-3 rounded-3" style="border-radius: 0 16px 16px 16px !important; max-width: 80%; overflow-x: auto;">
                    ${parsedHtml}
                </div>
            </div>
        `;
        $('#chatContainer').append(bubble);
        scrollToBottom();
    }

    function scrollToBottom() {
        const chat = document.getElementById('chatContainer');
        chat.scrollTop = chat.scrollHeight;
    }

    function escHtml(str) {
        return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    function sendChatMessage(text) {
        appendUserMessage(text);
        $('#chatInput').val('');
        $('#aiLoadingIndicator').show();

        $.ajax({
            url: '/api/v1/ai/chat',
            method: 'POST',
            data: { message: text },
            success: function(response) {
                $('#aiLoadingIndicator').hide();
                if (response && response.reply) {
                    appendBotMessage(response.reply);
                } else {
                    appendBotMessage("Maaf, terjadi kesalahan saat memproses permintaan.");
                }
            },
            error: function(xhr) {
                $('#aiLoadingIndicator').hide();
                appendBotMessage("Maaf, gagal terhubung ke mesin AI Co-Pilot.");
            }
        });
    }

    $(document).ready(function() {
        // Submit chat form
        $('#chatForm').on('submit', function(e) {
            e.preventDefault();
            const message = $('#chatInput').val().trim();
            if (message) {
                sendChatMessage(message);
            }
        });

        // Hover animations for prompt cards
        $('.clickable-prompt-card').hover(
            function() { $(this).css('transform', 'translateY(-2px)'); },
            function() { $(this).css('transform', 'translateY(0)'); }
        );

        // Clicking prompt cards triggers chat message
        $('.clickable-prompt-card').on('click', function() {
            const promptText = $(this).data('prompt');
            sendChatMessage(promptText);
        });
    });
</script>

<?= $this->endSection() ?>
