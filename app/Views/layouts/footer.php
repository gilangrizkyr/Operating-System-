</div>
<!-- ./wrapper -->

<!-- Toast Container for Notifications -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="liveToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 12px;">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i id="toastIcon" class="fas"></i>
                <div>
                    <strong id="toastTitle" class="d-block"></strong>
                    <span id="toastMsg"></span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- REQUIRED SCRIPTS -->
<!-- jQuery via CDN -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Bootstrap 5 Bundle JS via CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App JS via CDN -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- REAL-TIME MOCK NOTIFICATION SYSTEM -->
<script>
    $(document).ready(function() {
        const STORAGE_KEY = 'usahain_mock_notifications';

        function getNotifs() {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        }

        function saveNotifs(notifs) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(notifs));
        }

        function updateNotifUI() {
            const notifs = getNotifs();
            const badge = $('#notifBadge');
            const list = $('#notifList');
            const noMsg = $('#noNotifMessage');

            if (notifs.length === 0) {
                badge.hide().text('0');
                noMsg.show();
                list.find('.notif-item-row').remove();
            } else {
                badge.show().text(notifs.length);
                noMsg.hide();
                list.find('.notif-item-row').remove();
                
                notifs.slice().reverse().forEach((n, idx) => {
                    let color = 'primary';
                    let icon = 'fa-info-circle';
                    if (n.type === 'warning') { color = 'warning'; icon = 'fa-exclamation-triangle'; }
                    if (n.type === 'success') { color = 'success'; icon = 'fa-check-circle'; }
                    if (n.type === 'danger') { color = 'danger'; icon = 'fa-times-circle'; }

                    const itemHtml = `
                        <div class="notif-item-row p-2 mb-1 border-bottom d-flex align-items-start gap-2" style="font-size: 0.75rem;">
                            <div class="text-${color} mt-1"><i class="fas ${icon}"></i></div>
                            <div class="flex-fill">
                                <strong class="d-block text-dark">${n.title}</strong>
                                <span class="text-secondary">${n.message}</span>
                                <small class="text-muted d-block mt-1">${n.time}</small>
                            </div>
                        </div>
                    `;
                    list.append(itemHtml);
                });
            }
        }

        window.addSystemNotification = function(title, message, type = 'info') {
            const notifs = getNotifs();
            const timestamp = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            notifs.push({ title, message, type, time: timestamp });
            if (notifs.length > 20) notifs.shift(); // Keep max 20 notifs
            saveNotifs(notifs);
            updateNotifUI();

            // Display Toast
            const toastEl = $('#liveToast');
            const iconEl = $('#toastIcon');
            
            toastEl.removeClass('bg-primary bg-success bg-warning bg-danger');
            iconEl.removeClass('fa-info-circle fa-check-circle fa-exclamation-triangle fa-times-circle');

            if (type === 'success') { toastEl.addClass('bg-success'); iconEl.addClass('fa-check-circle'); }
            else if (type === 'warning') { toastEl.addClass('bg-warning text-dark'); iconEl.addClass('fa-exclamation-triangle'); }
            else if (type === 'danger') { toastEl.addClass('bg-danger'); iconEl.addClass('fa-times-circle'); }
            else { toastEl.addClass('bg-primary'); iconEl.addClass('fa-info-circle'); }

            $('#toastTitle').text(title);
            $('#toastMsg').text(message);

            const toast = new bootstrap.Toast(toastEl[0]);
            toast.show();
        };

        $('#clearNotifBtn').on('click', function(e) {
            e.preventDefault();
            saveNotifs([]);
            updateNotifUI();
        });

        // Initialize UI
        updateNotifUI();

        // Simulate Random Real-time background notifications (e.g. Sales, stock reports) to wow the user
        setInterval(function() {
            const randomNumber = Math.random();
            if (randomNumber < 0.15) {
                // Simulate customer transaction in background
                const items = ['Espresso Coffee', 'Hazelnut Latte', 'Chocolate Croissant', 'T-Shirt Printing', 'Sponge Cake'];
                const itemSelected = items[Math.floor(Math.random() * items.length)];
                addSystemNotification(
                    'Penjualan Kasir Baru',
                    `Kasir berhasil memproses checkout 1x ${itemSelected} via QRIS.`,
                    'success'
                );
            } else if (randomNumber > 0.85) {
                // Simulate stock warning in background
                const items = ['Kopi Arabika (Gudang)', 'Susu UHT 1L', 'Sabun Cuci Detergen', 'Plastik Kemasan 5kg'];
                const itemSelected = items[Math.floor(Math.random() * items.length)];
                addSystemNotification(
                    '🚨 Alert Gudang',
                    `Stok bahan baku *${itemSelected}* mendekati batas minimal!`,
                    'warning'
                );
            }
        }, 60000); // Check/simulate every 60 seconds
    });
</script>

</body>
</html>
