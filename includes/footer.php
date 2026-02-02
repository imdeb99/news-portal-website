<footer>
    <div class="container">
        <div class="footer-top">
            <div class="footer-logo">
                <h2><?php echo isset($site_settings['site_title']) ? $site_settings['site_title'] : 'আজকালের খবর'; ?></h2>
            </div>
            <div class="footer-links">
                <a href="#">আমাদের সম্পর্কে</a>
                <a href="#">যোগাযোগ</a>
                <a href="#">গোপনীয়তা নীতি</a>
                <a href="#">শর্তাবলী</a>
            </div>
        </div>
        
        <div class="copyright">
            <p>সম্পাদক ও প্রকাশক: মোঃ মফিজুর রহমান খান</p>
            <p>অফিস: মগবাজার, ঢাকা। ফোন: ০১৭... ইমেইল: info@ajkalerkhobor.net</p>
            <br>
            <p><?php echo isset($site_settings['footer_text']) ? $site_settings['footer_text'] : '&copy; '.en2bn(date('Y')).' আজকালের খবর | সর্বস্বত্ব সংরক্ষিত'; ?></p>
        </div>
    </div>
</footer>

<script>
// Sidebar Toggle
function toggleSidebar() {
    var sidebar = document.getElementById('mobileSidebar');
    var overlay = document.querySelector('.mobile-overlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Dark Mode Toggle
function toggleTheme() {
    var body = document.body;
    var icon = document.querySelector('.theme-toggle i');
    
    body.classList.toggle('dark-mode');
    
    if(body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
        icon.classList.remove('fa-moon');
        icon.classList.add('fa-sun');
    } else {
        localStorage.setItem('theme', 'light');
        icon.classList.remove('fa-sun');
        icon.classList.add('fa-moon');
    }
}

// Search Toggle
function toggleSearch() {
    var searchBox = document.getElementById('search-box');
    if (searchBox.style.display === "none") {
        searchBox.style.display = "block";
    } else {
        searchBox.style.display = "none";
    }
}

// Check Local Storage on Load
document.addEventListener('DOMContentLoaded', function() {
    var savedTheme = localStorage.getItem('theme');
    var icon = document.querySelector('.theme-toggle i');
    
    if(savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        icon.classList.remove('fa-moon');
        icon.classList.add('fa-sun');
    }
});
</script>

</body>
</html>
