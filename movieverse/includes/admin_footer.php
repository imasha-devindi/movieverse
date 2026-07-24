</div><!-- admin-content -->
</div><!-- admin-wrap -->

<script>
// Clock
function tick() {
    const el = document.getElementById('adminClock');
    if (el) el.textContent = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}
tick(); setInterval(tick, 1000);

// Sidebar toggle
const sidebar  = document.getElementById('sidebar');
const wrap     = document.getElementById('adminWrap');
const toggle   = document.getElementById('sidebarToggle');

if (toggle && sidebar && wrap) {
    toggle.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('collapsed');
        wrap.style.marginLeft = collapsed ? '66px' : '240px';
    });
}
</script>
</body>
</html>