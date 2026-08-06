        </div>
    </div>
    
    <script>
    // =============================================
    // ADMIN PANEL - JavaScript
    // =============================================
    
    document.addEventListener('DOMContentLoaded', function() {
        'use strict';
        
        // ---------- Sidebar Toggle ----------
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');
        
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
        
        if (toggleBtn) {
            toggleBtn.addEventListener('click', toggleSidebar);
        }
        
        if (overlay) {
            overlay.addEventListener('click', toggleSidebar);
        }
        
        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                toggleSidebar();
            }
        });
        
        // ---------- Flash Messages Auto-Dismiss ----------
        const flashMessages = document.querySelectorAll('.flash-message');
        flashMessages.forEach(function(msg) {
            setTimeout(function() {
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-10px)';
                msg.style.transition = 'all 0.5s ease';
                setTimeout(function() {
                    msg.style.display = 'none';
                }, 500);
            }, 4000);
        });
        
        // ---------- Confirm Delete ----------
        document.querySelectorAll('[data-confirm]').forEach(function(el) {
            el.addEventListener('click', function(e) {
                if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                    e.preventDefault();
                }
            });
        });
        
        console.log('✅ Admin panel loaded successfully!');
    });
    </script>
</body>
</html>