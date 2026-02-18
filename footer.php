<?php
function forFooter() {
    echo <<<HTML
    <!-- Footer -->
    <footer class="footer">
        <div class="social">
            <a href="https://www.facebook.com/mickoa12/" target="_blank">
                <img src="media/fb.png" alt="fb logo" />
            </a>
            <a href="https://www.instagram.com/amekouuu_/" target="_blank">
                <img src="media/ig.png" alt="ig logo" />
            </a>
            <a href="https://telegram.org/" target="_blank">
                <img src="media/tg.png" alt="tg logo" />
            </a>
        </div>
        
        <nav class="footer-nav">
            <a href="https://www.facebook.com/mickoa12/" target="_blank">Facebook</a>
            <a href="https://www.instagram.com/amekouuu_/" target="_blank">Instagram</a>
            <a href="https://telegram.org/" target="_blank">Telegram</a>
        </nav>
        
        <p>Copyright 2024. Owned by Cafe Crawl PH</p>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>
    HTML;
}
